<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Page;
use App\Models\Product;
use App\Services\AIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SeoController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->get('type', 'products');
        $search = $request->get('search');
        $filter = $request->get('filter');

        switch ($type) {
            case 'products':
                $items = $this->getProductsSeo($search, $filter);
                break;
            case 'categories':
                $items = $this->getCategoriesSeo($search, $filter);
                break;
            case 'pages':
                $items = $this->getPagesSeo($search);
                break;
            default:
                $items = $this->getProductsSeo($search, $filter);
        }

        $stats = $this->getSeoStats();

        if ($request->ajax() || $request->get('ajax') == '1' || $request->wantsJson()) {
            return response()->json([
                'html' => view('admin.seo.partials.table-rows', compact('items', 'type'))->render(),
                'pagination' => $items->links('pagination::bootstrap-5')->render(),
                'stats' => $stats,
                'type' => $type,
            ]);
        }

        $categoryItems = $type === 'categories' ? $items : null;

        return view('admin.seo.index', compact('items', 'categoryItems', 'type', 'stats', 'search', 'filter'));
    }

    private function getProductsSeo($search, $filter)
    {
        $query = Product::with('category')
            ->select('id', 'name', 'slug', 'meta_title', 'meta_description', 'meta_keywords', 'long_description', 'status', 'image')
            ->when($search, fn ($q) => $q->where('name', 'like', '%'.$search.'%'))
            ->when($filter === 'complete', fn ($q) => $q->whereNotNull('meta_title')->whereNotNull('meta_description')->whereNotNull('meta_keywords'))
            ->when($filter === 'incomplete', fn ($q) => $q->where(fn ($q2) => $q2->whereNull('meta_title')->orWhereNull('meta_description')->orWhereNull('meta_keywords')));

        return $query->latest()->paginate(15);
    }

    private function getCategoriesSeo($search, $filter)
    {
        $select = ['id', 'name', 'slug', 'description', 'status', 'image'];

        if (Schema::hasColumn('categories', 'meta_title')) {
            $select[] = 'meta_title';
        }
        if (Schema::hasColumn('categories', 'meta_description')) {
            $select[] = 'meta_description';
        }
        if (Schema::hasColumn('categories', 'meta_keywords')) {
            $select[] = 'meta_keywords';
        }

        $query = Category::select($select)
            ->withCount('products')
            ->when($search, fn ($q) => $q->where('name', 'like', '%'.$search.'%'));

        if ($filter === 'complete') {
            $query->whereNotNull('meta_title')->whereNotNull('meta_description');
        }

        if ($filter === 'incomplete') {
            $query->where(function ($q2) {
                $q2->whereNull('meta_title')->orWhereNull('meta_description');
            });
        }

        return $query->latest()->paginate(15);
    }

    private function getPagesSeo($search)
    {
        return Page::select('id', 'title', 'slug', 'meta_title', 'meta_description', 'meta_keywords', 'status')
            ->when($search, fn ($q) => $q->where('title', 'like', '%'.$search.'%'))
            ->latest()
            ->paginate(15);
    }

    private function getSeoStats()
    {
        $categoryHasMetaTitle = Schema::hasColumn('categories', 'meta_title');
        $categoryHasMetaDescription = Schema::hasColumn('categories', 'meta_description');

        $complete = Product::whereNotNull('meta_title')
            ->whereNotNull('meta_description')
            ->whereNotNull('meta_keywords')
            ->count();
        $total = Product::count();

        return [
            'products_total' => $total,
            'products_seo_complete' => $complete,
            'products_seo_incomplete' => $total - $complete,
            'categories_total' => Category::count(),
            'categories_seo_complete' => ($categoryHasMetaTitle && $categoryHasMetaDescription)
                ? Category::whereNotNull('meta_title')->whereNotNull('meta_description')->count()
                : 0,
            'avg_seo_score' => $total > 0 ? round(($complete / $total) * 100) : 0,
        ];
    }

    public function ajaxIndex(Request $request)
    {
        $type = $request->get('type', 'products');
        $search = $request->get('search');
        $filter = $request->get('filter');
        $categoryId = $request->get('category_id');
        $sortBy = $request->get('sort', 'created_at');
        $sortDir = $request->get('dir', 'desc');
        
        switch ($type) {
            case 'products':
                $items = Product::with('category:id,name,image')
                    ->select('id', 'name', 'slug', 'category_id', 'meta_title', 'meta_description', 'meta_keywords', 'status', 'image', 'price', 'created_at')
                    ->when($search, fn($q) => $q->where('name', 'like', '%'.$search.'%'))
                    ->when($categoryId, fn($q) => $q->where('category_id', $categoryId))
                    ->when($filter === 'complete', fn($q) => $q->whereNotNull('meta_title')->whereNotNull('meta_description'))
                    ->when($filter === 'incomplete', fn($q) => $q->where(fn($q2) => $q2->whereNull('meta_title')->orWhereNull('meta_description')))
                    ->orderBy($sortBy === 'score' ? 'meta_title' : $sortBy, $sortDir)
                    ->paginate(20);
                break;
            case 'categories':
                $items = Category::withCount('products')
                    ->select('id', 'name', 'slug', 'image', 'meta_title', 'meta_description', 'meta_keywords', 'status')
                    ->when($search, fn($q) => $q->where('name', 'like', '%'.$search.'%'))
                    ->orderBy($sortBy, $sortDir)
                    ->paginate(20);
                break;
            default:
                $items = collect();
        }

        return response()->json([
            'html' => view('admin.seo.partials.table-rows', compact('items', 'type'))->render(),
            'pagination' => $items->links('pagination::bootstrap-5')->render(),
            'stats' => $this->getSeoStats(),
        ]);
    }

    public function calculateSeoScore($item)
    {
        $score = 0;
        $maxScore = 100;

        if (! empty($item->meta_title)) {
            $titleLength = strlen($item->meta_title);
            if ($titleLength >= 30 && $titleLength <= 60) {
                $score += 30;
            } elseif ($titleLength > 60) {
                $score += 20;
            } else {
                $score += 10;
            }
        }

        if (! empty($item->meta_description)) {
            $descLength = strlen($item->meta_description);
            if ($descLength >= 120 && $descLength <= 160) {
                $score += 30;
            } elseif ($descLength > 160) {
                $score += 20;
            } else {
                $score += 10;
            }
        }

        if (! empty($item->meta_keywords)) {
            $keywords = array_filter(array_map('trim', explode(',', $item->meta_keywords)));
            if (count($keywords) >= 3 && count($keywords) <= 10) {
                $score += 20;
            } elseif (count($keywords) > 0) {
                $score += 10;
            }
        }

        if (! empty($item->long_description) && strlen(strip_tags($item->long_description)) > 200) {
            $score += 10;
        }

        if (! empty($item->image)) {
            $score += 10;
        }

        return min($score, $maxScore);
    }

    private function calculateAverageSeoScore()
    {
        $products = Product::select('meta_title', 'meta_description', 'meta_keywords', 'long_description', 'image')->get();
        $totalScore = 0;

        foreach ($products as $product) {
            $totalScore += $this->calculateSeoScore($product);
        }

        return $products->count() > 0 ? round($totalScore / $products->count(), 0) : 0;
    }

    public function updateProductSeo(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'meta_title' => 'nullable|max:255',
            'meta_description' => 'nullable|max:500',
            'meta_keywords' => 'nullable|max:255',
            'long_description' => 'nullable',
        ]);

        $product->update([
            'meta_title' => $request->meta_title ?: null,
            'meta_description' => $request->meta_description ?: null,
            'meta_keywords' => $request->meta_keywords ?: null,
            'long_description' => $request->long_description ?: null,
        ]);

        Cache::forget('product_'.$product->slug);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true, 
                'message' => 'SEO settings updated for '.$product->name,
                'data' => $product->fresh()->toArray()
            ]);
        }

        return back()->with('success', 'SEO settings updated for '.$product->name);
    }

    public function updateCategorySeo(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'meta_title' => 'nullable|max:255',
            'meta_description' => 'nullable|max:500',
            'meta_keywords' => 'nullable|max:255',
            'description' => 'nullable',
        ]);

        $category->update([
            'meta_title' => $request->meta_title ?: null,
            'meta_description' => $request->meta_description ?: null,
            'meta_keywords' => $request->meta_keywords ?: null,
            'description' => $request->description ?: null,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true, 
                'message' => 'SEO settings updated for '.$category->name,
                'data' => $category->fresh()->toArray()
            ]);
        }

        return back()->with('success', 'SEO settings updated for '.$category->name);
    }

    public function bulkSeo(Request $request)
    {
        $request->validate([
            'type' => 'required|in:products,categories',
            'action' => 'required|in:auto_generate,clear',
            'field' => 'nullable|in:title,description,keywords,all',
        ]);

        $count = 0;

        switch ($request->type) {
            case 'products':
                $count = $this->bulkProductsSeo($request->action, $request->field);
                break;
            case 'categories':
                $count = $this->bulkCategoriesSeo($request->action, $request->field);
                break;
        }

        if ($request->expectsJson() || $request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => "SEO bulk action completed for {$count} items.", 'count' => $count]);
        }

        return back()->with('success', "SEO bulk action completed for {$count} items.");
    }

    /**
     * Return JSON data for a single product or category SEO record.
     */
    public function data($type, $id)
    {
        if (in_array($type, ['product', 'products'], true)) {
            $product = Product::select('meta_title', 'meta_description', 'meta_keywords', 'long_description')->findOrFail($id);

            return response()->json([
                'meta_title' => $product->meta_title,
                'meta_description' => $product->meta_description,
                'meta_keywords' => $product->meta_keywords,
                'long_description' => $product->long_description,
            ]);
        }

        if (in_array($type, ['category', 'categories'], true)) {
            $category = Category::select('meta_title', 'meta_description', 'meta_keywords', 'description')->findOrFail($id);

            return response()->json([
                'meta_title' => $category->meta_title ?? null,
                'meta_description' => $category->meta_description ?? null,
                'meta_keywords' => $category->meta_keywords ?? null,
                'description' => $category->description ?? null,
            ]);
        }

        return response()->json(['message' => 'Invalid type'], 400);
    }

    private function bulkProductsSeo($action, $field)
    {
        $products = Product::all();
        $count = 0;

        foreach ($products as $product) {
            $update = [];

            if ($action === 'auto_generate') {
                if ($field === 'title' || $field === 'all') {
                    $update['meta_title'] = $product->name.' | Premium Perfumes | Luxe Essence';
                }
                if ($field === 'description' || $field === 'all') {
                    $desc = strip_tags($product->description ?? '');
                    $update['meta_description'] = substr($desc, 0, 155) ?: 'Discover '.$product->name.' - Premium luxury fragrance. Shop now at Luxe Essence for exclusive perfumes.';
                }
                if ($field === 'keywords' || $field === 'all') {
                    $update['meta_keywords'] = $this->generateKeywords($product->name, $product->category?->name);
                }
            } elseif ($action === 'clear') {
                if ($field === 'title' || $field === 'all') {
                    $update['meta_title'] = null;
                }
                if ($field === 'description' || $field === 'all') {
                    $update['meta_description'] = null;
                }
                if ($field === 'keywords' || $field === 'all') {
                    $update['meta_keywords'] = null;
                }
            }

            if (! empty($update)) {
                $product->update($update);
                $count++;
            }
        }

        return $count;
    }

    private function bulkCategoriesSeo($action, $field)
    {
        $categories = Category::all();
        $count = 0;

        foreach ($categories as $category) {
            $update = [];

            if ($action === 'auto_generate') {
                if ($field === 'title' || $field === 'all') {
                    $update['meta_title'] = $category->name.' | Luxury Perfume Collection | Luxe Essence';
                }
                if ($field === 'description' || $field === 'all') {
                    $desc = strip_tags($category->description ?? '');
                    $update['meta_description'] = substr($desc, 0, 155) ?: 'Shop our exclusive '.$category->name.' collection. Premium fragrances for every occasion.';
                }
                if ($field === 'keywords' || $field === 'all') {
                    $update['meta_keywords'] = $this->generateKeywords($category->name, 'perfume');
                }
            } elseif ($action === 'clear') {
                if ($field === 'title' || $field === 'all') {
                    $update['meta_title'] = null;
                }
                if ($field === 'description' || $field === 'all') {
                    $update['meta_description'] = null;
                }
                if ($field === 'keywords' || $field === 'all') {
                    $update['meta_keywords'] = null;
                }
            }

            if (! empty($update)) {
                $category->update($update);
                $count++;
            }
        }

        return $count;
    }

    private function generateKeywords($name, $category = null)
    {
        $keywords = [$name, 'perfume', 'fragrance'];

        if ($category) {
            $keywords[] = $category;
        }

        $keywords[] = 'luxury';
        $keywords[] = 'premium';
        $keywords[] = 'best seller';
        $keywords[] = 'gift';
        $keywords[] = 'Luxe Essence';
        $keywords[] = 'authentic';

        return implode(', ', array_unique($keywords));
    }

    public function previewSeo($type, $id)
    {
        $item = match ($type) {
            'product' => Product::findOrFail($id),
            'category' => Category::findOrFail($id),
            default => abort(404),
        };

        return view('admin.seo.preview', compact('item', 'type'));
    }

private function generateFallbackSeo($name, $category = null)
    {
        $cleanName = strip_tags($name);
        $catName = $category ?: 'Perfume';
        
        return [
            'meta_title' => $cleanName . ' | Premium ' . $catName . ' - Buy Online | Luxe Essence',
            'meta_description' => 'Shop ' . $cleanName . ' at Luxe Essence - Premium quality luxury fragrance with long-lasting scent. Perfect for men and women. Free shipping on orders over $50. 100% authentic. Order now!',
            'meta_keywords' => strtolower($cleanName) . ', ' . strtolower($catName) . ', luxury fragrance, premium perfume, best perfume, online perfume shop, buy perfume, authentic fragrance, Luxe Essence',
            'long_description' => '<h2>About ' . $cleanName . '</h2>
<p>Discover the essence of luxury with ' . $cleanName . ' from Luxe Essence. This exquisite premium fragrance is crafted for the modern individual who appreciates quality, sophistication, and timeless elegance.</p>

<h3>Fragrance Profile</h3>
<p>Top notes: Fresh citrus and aromatic herbs create an inviting opening that awaken your senses. The heart reveals delicate florals and spices that add depth and character. The base notes of warm woods and musks provide a memorable, long-lasting dry-down that lingers for hours.</p>

<h3>Why Choose ' . $cleanName . '?</h3>
<ul>
<li><strong>Long-lasting fragrance</strong> - Enjoy 6-8 hours of continuous scent</li>
<li><strong>Premium quality</strong> - Made with the finest ingredients from around the world</li>
<li><strong>Versatile</strong> - Perfect for any occasion, from casual to formal</li>
<li><strong>Great gift</strong> - An ideal present for loved ones</li>
<li><strong>100% Authentic</strong> - Direct from authorized dealers</li>
</ul>

<h3>Shipping & Returns</h3>
<p>Free shipping on orders over $50. Easy 30-day returns. Your satisfaction is guaranteed with our hassle-free return policy.</p>

<h3>Customer Reviews</h3>
<p>Join thousands of satisfied customers who have experienced the luxury of ' . $cleanName . '. Our customers love the quality, longevity, and elegant scent profile.</p>',
        ];
    }

    private function generateFallbackCategorySeo($name)
    {
        $cleanName = strip_tags($name);
        
        return [
            'meta_title' => $cleanName . ' | Premium Perfume Collection | Buy Online | Luxe Essence',
            'meta_description' => 'Shop our exclusive ' . $cleanName . ' collection of premium fragrances. Discover luxury perfumes for men and women at best prices. Free shipping on orders over $50. 100% authentic products. Browse now!',
            'meta_keywords' => strtolower($cleanName) . ', perfume collection, luxury fragrance, premium perfume, women perfume, men cologne, best fragrance, online perfume shop, buy perfume, Luxe Essence',
            'long_description' => '<h2>Welcome to Our ' . $cleanName . ' Collection</h2>
<p>Discover our curated selection of premium fragrances in the ' . $cleanName . ' category at Luxe Essence. We offer the finest luxury perfumes and colognes from world-renowned brands, all at competitive prices.</p>

<h3>Why Shop Our ' . $cleanName . ' Collection?</h3>
<ul>
<li><strong>100% Authentic</strong> - Every product is genuine and verified</li>
<li><strong>Best Prices</strong> - Competitive pricing with exclusive deals</li>
<li><strong>Free Shipping</strong> - On orders over $50</li>
<li><strong>Easy Returns</strong> - 30-day hassle-free returns</li>
<li><strong>Fast Delivery</strong> - Quick shipping to your doorstep</li>
<li><strong>Expert Support</strong> - Our team is here to help</li>
</ul>

<h3>Popular Fragrances</h3>
<p>Explore our bestselling ' . strtolower($cleanName) . ' fragrances that customers love. From fresh and fruity to deep and woody, we have something for every taste and occasion.</p>

<h3>Gift Options</h3>
<p>Looking for the perfect gift? Our ' . strtolower($cleanName) . ' collection includes beautiful gift sets and luxury fragrance bundles, ideal for birthdays, anniversaries, holidays, or any special occasion.</p>

<h3>Shipping Information</h3>
<p>Free standard shipping on orders over $50. Express shipping available at checkout. International shipping to select countries.</p>

<h3>Our Promise</h3>
<p>We are committed to providing exceptional customer service and helping you find the perfect fragrance. Your satisfaction is our top priority.</p>',
        ];
    }

    public function generateProductSEOAI(Request $request, $id)
    {
        $product = Product::with('category')->findOrFail($id);
        $category = $product->category?->name;
        $service = new AIService();
        $imageUrl = $product->image ? asset($product->image) : '';

        $imageAnalysis = $service->analyzeImageContext([
            'name' => $product->name,
            'category' => $category,
            'image_url' => $imageUrl,
        ]);

        $result = $service->generateProductAI([
            'name' => $product->name,
            'category' => $category,
            'current_description' => $product->description,
            'image_url' => $imageUrl,
            'image_analysis' => $imageAnalysis['summary'] ?? '',
            'mode' => 'all',
        ]);

        if (isset($result['error'])) {
            $result = $this->generateFallbackSeo($product->name, $category);
        }

        $normalized = $this->normalizeProductSeoPayload($product, $category, $result);
        $normalized['image_analysis'] = $imageAnalysis;

        $product->update([
            'meta_title' => $normalized['meta_title'],
            'meta_description' => $normalized['meta_description'],
            'meta_keywords' => $normalized['meta_keywords'],
            'long_description' => $normalized['long_description'],
        ]);

        Cache::forget('product_' . $product->slug);

        return response()->json([
            'success' => true,
            'message' => 'SEO generated for ' . $product->name,
            'data' => $normalized,
            'fallback_used' => isset($result['error']),
            'image_analysis' => $imageAnalysis,
        ]);
    }

    public function generateCategorySEOAI(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $service = new AIService();
        $imageUrl = $category->image ? asset($category->image) : '';

        $imageAnalysis = $service->analyzeImageContext([
            'name' => $category->name,
            'category' => $category->name,
            'image_url' => $imageUrl,
        ]);

        $result = $service->generateCategoryAI([
            'name' => $category->name,
            'current_description' => $category->description,
            'image_analysis' => $imageAnalysis['summary'] ?? '',
        ]);

        if (isset($result['error'])) {
            $result = $this->generateFallbackCategorySeo($category->name);
        }

        $normalized = $this->normalizeCategorySeoPayload($category, $result);
        $normalized['image_analysis'] = $imageAnalysis;

        $category->update([
            'meta_title' => $normalized['meta_title'],
            'meta_description' => $normalized['meta_description'],
            'meta_keywords' => $normalized['meta_keywords'],
            'description' => $normalized['description'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'SEO generated for ' . $category->name,
            'data' => $normalized,
            'fallback_used' => isset($result['error']),
            'image_analysis' => $imageAnalysis,
        ]);
    }

    private function normalizeProductSeoPayload(Product $product, $category = null, array $data = []): array
    {
        $fallback = $this->generateFallbackSeo($product->name, $category);

        return [
            'title' => $data['title'] ?? $product->name,
            'description' => $data['description'] ?? $data['long_description'] ?? $fallback['long_description'],
            'long_description' => $data['long_description'] ?? $fallback['long_description'],
            'meta_title' => $data['meta_title'] ?? $fallback['meta_title'],
            'meta_description' => $data['meta_description'] ?? $fallback['meta_description'],
            'focus_keywords' => $data['focus_keywords'] ?? $data['meta_keywords'] ?? $fallback['meta_keywords'],
            'meta_keywords' => $data['meta_keywords'] ?? $fallback['meta_keywords'],
            'search_phrases' => $data['search_phrases'] ?? ('buy ' . $product->name . ', premium perfume, luxury fragrance'),
            'marketing_copy' => $data['marketing_copy'] ?? ('Discover ' . $product->name . ' with premium fragrance appeal.'),
            'cta' => $data['cta'] ?? 'Shop Now',
            'tags' => $data['tags'] ?? $fallback['meta_keywords'],
            'image_alt' => $data['image_alt'] ?? ($product->name . ' luxury fragrance image'),
            'og_title' => $data['og_title'] ?? ($data['meta_title'] ?? $fallback['meta_title']),
            'og_description' => $data['og_description'] ?? ($data['meta_description'] ?? $fallback['meta_description']),
            'faq' => $data['faq'] ?? '',
            'schema_json' => $data['schema_json'] ?? '',
            'intent_clusters' => $data['intent_clusters'] ?? '',
            'brand_story' => $data['brand_story'] ?? '',
            'benefits' => $data['benefits'] ?? '',
            'objections' => $data['objections'] ?? '',
            'internal_links' => $data['internal_links'] ?? '',
        ];
    }

    private function normalizeCategorySeoPayload(Category $category, array $data = []): array
    {
        $fallback = $this->generateFallbackCategorySeo($category->name);

        return [
            'title' => $data['title'] ?? $category->name,
            'description' => $data['description'] ?? $data['long_description'] ?? $fallback['long_description'],
            'long_description' => $data['long_description'] ?? $fallback['long_description'],
            'meta_title' => $data['meta_title'] ?? $fallback['meta_title'],
            'meta_description' => $data['meta_description'] ?? $fallback['meta_description'],
            'focus_keywords' => $data['focus_keywords'] ?? $data['meta_keywords'] ?? $fallback['meta_keywords'],
            'meta_keywords' => $data['meta_keywords'] ?? $fallback['meta_keywords'],
            'search_phrases' => $data['search_phrases'] ?? ('buy ' . $category->name . ', perfume collection, luxury fragrance'),
            'marketing_copy' => $data['marketing_copy'] ?? ('Explore ' . $category->name . ' collection with premium positioning.'),
            'cta' => $data['cta'] ?? 'Explore Collection',
            'tags' => $data['tags'] ?? $fallback['meta_keywords'],
            'image_alt' => $data['image_alt'] ?? ($category->name . ' category image'),
            'og_title' => $data['og_title'] ?? ($data['meta_title'] ?? $fallback['meta_title']),
            'og_description' => $data['og_description'] ?? ($data['meta_description'] ?? $fallback['meta_description']),
            'faq' => $data['faq'] ?? '',
            'schema_json' => $data['schema_json'] ?? '',
            'intent_clusters' => $data['intent_clusters'] ?? '',
            'brand_story' => $data['brand_story'] ?? '',
            'benefits' => $data['benefits'] ?? '',
            'objections' => $data['objections'] ?? '',
            'internal_links' => $data['internal_links'] ?? '',
        ];
    }

    private function generateTemplateSEO($name, $type = 'product', $currentDesc = '')
    {
        $brand = 'Luxe Essence';
        $cleanName = strip_tags($name);
        
        if ($type === 'category') {
            return [
                'meta_title' => $cleanName . ' | Premium Perfume Collection | Buy Online | ' . $brand,
                'meta_description' => 'Shop our exclusive ' . $cleanName . ' collection of premium fragrances. Discover luxury perfumes for men and women at ' . $brand . '. Free shipping on orders over $50. 100% authentic.',
                'meta_keywords' => strtolower($cleanName) . ', perfume collection, luxury fragrance, premium perfume, women perfume, men cologne, best fragrance, online perfume shop, ' . strtolower($brand),
                'long_description' => '<h2>Welcome to Our ' . $cleanName . ' Collection</h2><p>Discover the finest selection of premium fragrances in our ' . $cleanName . ' collection at ' . $brand . '. Our curated collection features the latest and most beloved scents from top brands.</p><h3>Why Choose Our Fragrances?</h3><ul><li>100% Authentic Products</li><li>Free Shipping on Orders Over $50</li><li>30-Day Easy Returns</li><li>Expert Customer Support</li><li>Fast Delivery</li></ul><h3>Perfect Gift</h3><p>Our ' . strtolower($cleanName) . ' fragrances make perfect gifts for birthdays, anniversaries, and special occasions.</p>',
            ];
        }
        
        return [
            'title' => $cleanName . ' | Premium Fragrance | ' . $brand,
            'meta_title' => $cleanName . ' | Premium Fragrance | Buy Online | ' . $brand,
            'meta_description' => 'Buy ' . $cleanName . ' at ' . $brand . '. Premium quality luxury fragrance with long-lasting scent. Perfect for men & women. Free shipping on orders over $50. 100% authentic.',
            'meta_keywords' => strtolower($cleanName) . ', perfume, fragrance, luxury perfume, premium cologne, best perfume, buy perfume online, ' . strtolower($brand),
            'long_description' => '<h2>About ' . $cleanName . '</h2><p>Discover the essence of luxury with ' . $cleanName . ' from ' . $brand . '. This exquisite premium fragrance is crafted for the modern individual who appreciates quality, sophistication, and timeless elegance.</p><h3>Fragrance Notes</h3><p><strong>Top Notes:</strong> Fresh citrus and aromatic herbs create an invigorating opening that awakens your senses.</p><p><strong>Heart Notes:</strong> Delicate florals and spices add depth and character to the fragrance.</p><p><strong>Base Notes:</strong> Warm woods and musks provide a memorable, long-lasting dry-down.</p><h3>Why Choose ' . $cleanName . '?</h3><ul><li>Long-lasting fragrance (6-8 hours)</li><li>Premium quality ingredients</li><li>Perfect for all occasions</li><li>Great gift choice</li><li>100% authentic</li></ul><h3>Shipping & Returns</h3><p>Free shipping on orders over $50. 30-day easy returns. Your satisfaction is guaranteed.</p>',
        ];
    }

    public function exportSeoReport()
    {
        $products = Product::with('category')
            ->select('name', 'slug', 'meta_title', 'meta_description', 'meta_keywords', 'status')
            ->get();

        $csvData = "Name,Slug,Meta Title,Meta Description,Meta Keywords,SEO Score,Status\n";

        foreach ($products as $product) {
            $score = $this->calculateSeoScore($product);
            $csvData .= "\"{$product->name}\",\"{$product->slug}\",\"{$product->meta_title}\",\"{$product->meta_description}\",\"{$product->meta_keywords}\",{$score},\"{$product->status}\"\n";
        }

        return response()->streamDownload(function () use ($csvData) {
            echo $csvData;
        }, 'seo-report-'.date('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }
}
