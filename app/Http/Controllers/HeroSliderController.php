<?php

namespace App\Http\Controllers;

use App\Models\HomepageSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class HeroSliderController extends Controller
{
    private function heroSection(): HomepageSection
    {
        return HomepageSection::firstOrCreate(
            ['section_type' => 'hero_slider'],
            [
                'title' => 'Hero Slider',
                'content' => json_encode([
                    'slides' => [
                        [
                            'title' => 'Luxe Essence',
                            'subtitle' => 'Signature Collection',
                            'description' => 'Timeless elegance meets modern sophistication. Discover fragrances that define who you are.',
                            'button_text' => 'Discover Now',
                            'button_link' => '#shop',
                            'image' => 'https://images.unsplash.com/photo-1594035910387-fea47794261f?w=1920&q=95',
                            'target_page' => 'home',
                            'is_active' => true,
                        ],
                    ],
                ]),
                'settings' => ['autoplay' => true, 'delay' => 5000, 'height' => '85vh'],
                'sort_order' => 0,
                'is_active' => true,
            ]
        );
    }

    private function normalizeSlides(array $slides): array
    {
        return collect($slides)->map(function ($slide) {
            return [
                'title' => (string) ($slide['title'] ?? ''),
                'subtitle' => (string) ($slide['subtitle'] ?? ''),
                'description' => (string) ($slide['description'] ?? ''),
                'button_text' => (string) ($slide['button_text'] ?? ''),
                'button_link' => (string) ($slide['button_link'] ?? ''),
                'image' => (string) ($slide['image'] ?? ''),
                'target_page' => (string) ($slide['target_page'] ?? 'home'),
                'is_active' => (bool) ($slide['is_active'] ?? true),
            ];
        })->values()->all();
    }

    public function index()
    {
        $heroSection = $this->heroSection();
        $payload = json_decode((string) $heroSection->content, true) ?: [];
        $slides = $this->normalizeSlides($payload['slides'] ?? []);
        $settings = $heroSection->settings ?? [];

        return view('admin.hero-slider.index', compact('heroSection', 'slides', 'settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'slides' => 'required|array',
            'slides.*.title' => 'required|string|max:255',
            'slides.*.subtitle' => 'nullable|string|max:255',
            'slides.*.description' => 'nullable|string',
            'slides.*.button_text' => 'nullable|string|max:100',
            'slides.*.button_link' => 'nullable|string|max:255',
            'slides.*.image' => 'nullable|string|max:500',
        ]);

        $section = $this->heroSection();
        $content = json_decode((string) $section->content, true) ?: [];
        $content['slides'] = $this->normalizeSlides($request->slides);

        $settings = $request->only(['autoplay', 'delay', 'height']);
        $settings['autoplay'] = $request->boolean('autoplay', true);
        $settings['delay'] = (int) ($request->delay ?? 6000);
        $settings['height'] = $request->height ?? '90vh';

        $section->update([
            'content' => json_encode($content),
            'settings' => $settings,
        ]);

        Cache::forget('homepage_sections');
        Cache::forget('website_settings');

        return response()->json([
            'success' => true,
            'message' => 'Hero slider updated successfully!',
            'data' => [
                'slides' => $content['slides'],
                'settings' => $settings,
                'updated_at' => now()->toIso8601String(),
            ],
        ]);
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ($request->file('image')->isValid()) {
            $filename = 'hero_'.Str::uuid().'.'.$request->file('image')->getClientOriginalExtension();
            $path = $request->file('image')->storeAs('hero-sliders', $filename, 'public');

            return response()->json([
                'success' => true,
                'url' => '/storage/'.$path,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid file upload',
        ], 400);
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'slides' => 'required|array',
        ]);

        $section = $this->heroSection();
        $content = json_decode((string) $section->content, true) ?: [];
        $content['slides'] = $this->normalizeSlides($request->slides);

        $section->update([
            'content' => json_encode($content),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Slides reordered successfully!',
            'data' => $content['slides'],
        ]);
    }
}
