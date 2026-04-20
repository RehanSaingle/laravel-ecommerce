<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\HomepageSection;
use App\Models\Product;
use App\Models\Testimonial;
use App\Services\AIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class HomepageSectionController extends Controller
{
    public function index()
    {
        $sections = HomepageSection::ordered()->get();
        $hasFeaturedColumn = Schema::hasColumn('products', 'is_featured');
        $hasBestsellerColumn = Schema::hasColumn('products', 'is_bestseller');

        $availableSectionTypes = [
            'hero_slider' => ['title' => 'Hero Slider', 'description' => 'Main banner slider with autoplay'],
            'categories' => ['title' => 'Categories Grid', 'description' => 'Browse by category section'],
            'products' => ['title' => 'Products Section', 'description' => 'Display products with different layouts'],
            'banner' => ['title' => 'Banner Section', 'description' => 'Promotional banner with CTA'],
            'testimonials' => ['title' => 'Testimonials', 'description' => 'Customer reviews and ratings'],
            'newsletter' => ['title' => 'Newsletter Signup', 'description' => 'Email subscription form'],
            'text_content' => ['title' => 'Text Content', 'description' => 'Rich text content section'],
            'features' => ['title' => 'Features List', 'description' => 'Highlight key features or benefits'],
        ];

        $products = Product::where('status', 'active')
            ->select(array_filter([
                'id', 'name', 'slug', 'image', 'price',
                $hasFeaturedColumn ? 'is_featured' : null,
                $hasBestsellerColumn ? 'is_bestseller' : null,
            ]))
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();

        $categories = Category::where('status', 'active')
            ->select('id', 'name', 'slug', 'image')
            ->withCount('products')
            ->get();

        $testimonialSelect = ['id', 'name', 'content', 'rating'];
        if (Schema::hasColumn('testimonials', 'image')) {
            $testimonialSelect[] = 'image';
        }

        $testimonialsQuery = Testimonial::query();
        if (Schema::hasColumn('testimonials', 'is_visible')) {
            $testimonialsQuery->where('is_visible', true);
        }

        $testimonials = $testimonialsQuery->select($testimonialSelect)->get();

        return view('admin.sections.index', compact('sections', 'availableSectionTypes', 'products', 'categories', 'testimonials'));
    }

    /**
     * Return the HTML editor fragment for a section (AJAX)
     */
    public function edit(HomepageSection $section)
    {
        return view('admin.sections._editor', compact('section'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'section_type' => 'required|string',
            'title' => 'required|string|max:255',
        ]);

        $maxOrder = HomepageSection::max('sort_order') ?? 0;

        HomepageSection::create([
            'section_type' => $request->section_type,
            'title' => $request->title,
            'content' => json_encode($this->getDefaultContent($request->section_type)),
            'settings' => $this->getDefaultSettings($request->section_type),
            'sort_order' => $maxOrder + 1,
            'is_active' => true,
        ]);

        Cache::forget('front:home:sections');
        Cache::forget('homepage_sections');

        return response()->json([
            'success' => true,
            'message' => 'Section created successfully',
            'data' => HomepageSection::ordered()->get(),
        ]);
    }

    public function update(Request $request, HomepageSection $section)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'settings' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $section->update([
            'title' => $request->title,
            'content' => $request->content,
            'settings' => $request->settings,
            'is_active' => $request->is_active ?? true,
        ]);

        Cache::forget('front:home:sections');
        Cache::forget('homepage_sections');

        return response()->json([
            'success' => true,
            'message' => 'Section updated successfully',
            'data' => $section->fresh(),
        ]);
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'sections' => 'required|array',
            'sections.*.id' => 'required|integer|exists:homepage_sections,id',
            'sections.*.sort_order' => 'required|integer',
        ]);

        foreach ($request->sections as $sectionData) {
            HomepageSection::where('id', $sectionData['id'])
                ->update(['sort_order' => $sectionData['sort_order']]);
        }

        Cache::forget('front:home:sections');
        Cache::forget('homepage_sections');

        return response()->json(['success' => true, 'message' => 'Sections reordered successfully']);
    }

    public function destroy(HomepageSection $section)
    {
        $section->delete();

        // Reorder remaining sections
        $remainingSections = HomepageSection::ordered()->get();
        foreach ($remainingSections as $index => $sec) {
            $sec->update(['sort_order' => $index + 1]);
        }

        Cache::forget('front:home:sections');
        Cache::forget('homepage_sections');

        return response()->json(['success' => true, 'message' => 'Section deleted successfully']);
    }

    public function generateAI(Request $request, HomepageSection $section)
    {
        $ai = new AIService;

        $prompt = "Generate compelling content for a {$section->section_type} section titled '{$section->title}' for a luxury perfume website. Include headline, description, SEO-optimized text, FAQ, OG text, and image-alt-ready copy.";

        $result = $ai->generateProductAI([
            'name' => $section->title,
            'category' => 'website content',
            'mode' => 'all',
            'current_description' => $section->description ?? '',
        ]);

        if (! empty($result['error'])) {
            return response()->json(['success' => false, 'message' => $result['error']], 500);
        }

        $content = json_decode($section->content, true) ?? [];
        $content['title'] = $result['title'] ?? $content['title'];
        $content['description'] = $result['description'] ?? $content['description'];
        $content['seo_title'] = $result['meta_title'] ?? $content['seo_title'];
        $content['seo_description'] = $result['meta_description'] ?? $content['seo_description'];
        $content['image_alt'] = $result['image_alt'] ?? ($content['image_alt'] ?? null);
        $content['faq'] = $result['faq'] ?? ($content['faq'] ?? null);
        $content['og_title'] = $result['og_title'] ?? ($content['og_title'] ?? null);
        $content['og_description'] = $result['og_description'] ?? ($content['og_description'] ?? null);

        $section->update([
            'content' => json_encode($content),
            'seo_title' => $result['meta_title'] ?? $section->seo_title,
            'seo_description' => $result['meta_description'] ?? $section->seo_description,
        ]);

        Cache::forget('front:home:sections');
        Cache::forget('homepage_sections');

        return response()->json([
            'success' => true,
            'content' => $content,
            'message' => 'AI content generated successfully',
        ]);
    }

    private function getDefaultContent($type)
    {
        $defaults = [
            'hero_slider' => [
                'slides' => [
                    [
                        'title' => 'Welcome to Our Store',
                        'subtitle' => 'Premium Collection',
                        'description' => 'Discover our exclusive collection',
                        'button_text' => 'Shop Now',
                        'button_link' => '#shop',
                    ],
                ],
            ],
            'categories' => [
                'subtitle' => 'Explore Collections',
                'title' => 'Shop by Category',
                'display_type' => 'grid',
            ],
            'products' => [
                'subtitle' => 'Featured Items',
                'title' => 'Our Products',
                'product_type' => 'featured',
                'layout' => 'grid',
            ],
            'banner' => [
                'title' => 'Special Offer',
                'description' => 'Limited time offer',
                'button_text' => 'Learn More',
                'button_link' => '#',
            ],
            'text_content' => [
                'title' => 'About Us',
                'content' => 'Welcome to our luxury perfume store...',
            ],
        ];

        return $defaults[$type] ?? [];
    }

    private function getDefaultSettings($type)
    {
        $defaults = [
            'hero_slider' => ['autoplay' => true, 'delay' => 5000, 'height' => '90vh'],
            'categories' => ['columns' => 4, 'limit' => 8],
            'products' => ['limit' => 8, 'show_price' => true, 'show_rating' => true],
            'banner' => ['height' => '400px', 'text_align' => 'center'],
            'text_content' => ['max_width' => '800px', 'text_align' => 'center'],
        ];

        return $defaults[$type] ?? [];
    }

    public function preview()
    {
        return redirect()->route('index');
    }

    // API endpoint for dynamic homepage rendering
    public function renderSections()
    {
        $sections = HomepageSection::active()->ordered()->get();

        $renderedSections = [];
        foreach ($sections as $section) {
            $renderedSections[] = [
                'id' => $section->id,
                'type' => $section->section_type,
                'content' => json_decode($section->content, true),
                'settings' => $section->settings,
                'background_image' => $section->background_image,
                'background_color' => $section->background_color,
            ];
        }

        return response()->json(['sections' => $renderedSections]);
    }
}
