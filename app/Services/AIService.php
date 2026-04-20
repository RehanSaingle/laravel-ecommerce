<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class AIService
{
    protected string $apiKey;

    protected string $baseUrl;

    protected string $model;

    public function __construct()
    {
        $this->apiKey = env('OPENAI_API_KEY', '');
        $this->baseUrl = env('OPENAI_API_BASE', 'https://api.openai.com');
        $this->model = env('OPENAI_MODEL', 'gpt-4o-mini');
    }

    /**
     * Generate product content using an LLM (OpenAI-compatible).
     * Expects $input: ['name'=>string, 'category'=>string|null, 'brand'=>string|null, 'audience'=>string|null, 'mode'=> 'all'|'seo'|'basic']
     * Returns array with keys: title, description, long_description, meta_title, meta_description, focus_keywords, meta_keywords, search_phrases, price_suggestion, marketing_copy, cta, tags, image_alt, og_title, og_description, faq, schema_json, intent_clusters, brand_story, benefits, objections, internal_links
     */
    public function generateProductAI(array $input): array
    {
        if (empty($this->apiKey)) {
            return ['error' => 'AI API key not configured'];
        }

        $name = $input['name'] ?? '';
        $category = $input['category'] ?? '';
        $brand = $input['brand'] ?? '';
        $audience = $input['audience'] ?? '';
        $mode = $input['mode'] ?? 'all';
        $imageUrl = $input['image_url'] ?? '';
        $imageAnalysis = $input['image_analysis'] ?? '';

        $system = 'You are an elite image-aware SEO strategist, ecommerce copywriter, and conversion specialist. Generate a complete JSON object only. Required keys: title, description, long_description, meta_title, meta_description, focus_keywords, meta_keywords, search_phrases, price_suggestion, marketing_copy, cta, tags, image_alt, og_title, og_description, faq, schema_json, intent_clusters, brand_story, benefits, objections, internal_links. Rules: 1) Use the product name, category, and image cues in a powerful, title-aware way. 2) If an image analysis is provided, infer scent mood, audience, style, packaging quality, and luxury level from it. 3) title should be polished and conversion-friendly. 4) description should be 1-2 strong sentences. 5) long_description must be rich HTML, highly persuasive, and at least 220 words with headings, bullets, benefits, use-cases, and trust copy. 6) meta_title should be 50-60 characters. 7) meta_description should be 150-160 characters. 8) meta_keywords should be 8-15 comma-separated high-intent phrases. 9) search_phrases should include buyer-intent phrases. 10) marketing_copy should be ad-ready and emotional. 11) cta should be short and actionable. 12) image_alt should describe the image in SEO-friendly language. 13) og_title and og_description must be social-ready. 14) faq should be concise but useful. 15) schema_json should be schema-ready JSON-LD text. 16) intent_clusters should group search intent. 17) brand_story should be premium and memorable. 18) benefits should be a compact benefits list. 19) objections should address common buyer concerns. 20) internal_links should suggest related site pages. Return valid JSON only, no markdown, no commentary.';

        $currentDesc = $input['current_description'] ?? 'None';
        $user = "Product Name: {$name}\nCategory: {$category}\nBrand: {$brand}\nAudience: {$audience}\nCurrent Description: {$currentDesc}\nImage URL: {$imageUrl}\nImage Analysis: {$imageAnalysis}\nMode: {$mode}\n\nCreate premium SEO content from the title and image cues. Make the output highly specific, emotionally compelling, conversion-focused, keyword-rich, and visually consistent with the product image. Ensure all fields are filled completely.";

        try {
            $resp = Http::withHeaders([
                'Authorization' => 'Bearer '.$this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl.'/v1/chat/completions', [
                'model' => $this->model,
                'messages' => [
                    ['role' => 'system', 'content' => $system],
                    ['role' => 'user', 'content' => $user],
                ],
                'temperature' => 0.6,
                'max_tokens' => 700,
                'n' => 1,
            ]);

            if (! $resp->successful()) {
                return ['error' => 'AI service error: '.$resp->status()];
            }

            $body = $resp->json();

            $content = $body['choices'][0]['message']['content'] ?? ($body['choices'][0]['text'] ?? null);
            if (! $content) {
                return ['error' => 'No content returned from AI'];
            }

            // Try to extract JSON from the content
            $json = $this->extractJson($content);
            if ($json === null) {
                return ['error' => 'Failed to parse AI response as JSON', 'raw' => $content];
            }

            $result = array_merge([
                'title' => '',
                'description' => '',
                'long_description' => '',
                'meta_title' => '',
                'meta_description' => '',
                'focus_keywords' => '',
                'meta_keywords' => '',
                'search_phrases' => '',
                'price_suggestion' => '',
                'marketing_copy' => '',
                'cta' => '',
                'tags' => '',
                'image_alt' => '',
                'og_title' => '',
                'og_description' => '',
                'faq' => '',
                'schema_json' => '',
                'intent_clusters' => '',
                'brand_story' => '',
                'benefits' => '',
                'objections' => '',
                'internal_links' => '',
            ], $json);

            return $this->normalizeSeoResult($result, $name, $category, 'product', $imageAnalysis);
        } catch (\Exception $e) {
            return ['error' => 'Exception: '.$e->getMessage()];
        }
    }

    /**
     * Generate category SEO/content with stronger long-form output.
     * Expects $input: ['name'=>string, 'current_description'=>string|null]
     * Returns array with keys: meta_title, meta_description, meta_keywords, description, long_description, focus_keywords, search_phrases, marketing_copy, cta, tags, image_alt, og_title, og_description, faq, schema_json, intent_clusters, brand_story, benefits, objections, internal_links
     */
    public function generateCategoryAI(array $input): array
    {
        if (empty($this->apiKey)) {
            return ['error' => 'AI API key not configured'];
        }

        $name = $input['name'] ?? '';
        $currentDesc = $input['current_description'] ?? 'None';
        $imageAnalysis = $input['image_analysis'] ?? '';

        $system = 'You are an elite image-aware SEO strategist and ecommerce category copywriter. Generate a single valid JSON object only with these keys: meta_title, meta_description, meta_keywords, description, long_description, focus_keywords, search_phrases, marketing_copy, cta, tags, image_alt, og_title, og_description, faq, schema_json, intent_clusters, brand_story, benefits, objections, internal_links. Rules: 1) Use the category name as the primary keyword. 2) If image analysis is provided, infer style, tone, and luxury cues from it. 3) meta_title must be 50-60 characters and title-aware. 4) meta_description must be 150-160 characters, persuasive, and keyword-rich. 5) meta_keywords must contain 8-15 high-intent comma-separated keywords. 6) description should be 2-4 persuasive sentences. 7) long_description must be rich HTML, at least 250 words, with headings, benefits, trust signals, and shopping intent. 8) marketing_copy should be ad-ready. 9) cta should be short and action-oriented. 10) image_alt should describe the category visual. 11) og_title and og_description must be social-ready. 12) faq should be useful FAQ copy. 13) schema_json should be schema-ready JSON-LD text. 14) intent_clusters should group search intent by stage. 15) brand_story should be premium and memorable. 16) benefits should be a compact benefits list. 17) objections should address common buyer concerns. 18) internal_links should suggest related pages. Return valid JSON only.';

        $user = "Category: {$name}\nCurrent Description: {$currentDesc}\nImage Analysis: {$imageAnalysis}\n\nGenerate premium, conversion-focused SEO content for this category page using the title and image cues.";

        try {
            $resp = Http::withHeaders([
                'Authorization' => 'Bearer '.$this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl.'/v1/chat/completions', [
                'model' => $this->model,
                'messages' => [
                    ['role' => 'system', 'content' => $system],
                    ['role' => 'user', 'content' => $user],
                ],
                'temperature' => 0.6,
                'max_tokens' => 900,
                'n' => 1,
            ]);

            if (! $resp->successful()) {
                return ['error' => 'AI service error: '.$resp->status()];
            }

            $body = $resp->json();
            $content = $body['choices'][0]['message']['content'] ?? ($body['choices'][0]['text'] ?? null);

            if (! $content) {
                return ['error' => 'No content returned from AI'];
            }

            $json = $this->extractJson($content);
            if ($json === null) {
                return ['error' => 'Failed to parse AI response as JSON', 'raw' => $content];
            }

            $result = array_merge([
                'meta_title' => '',
                'meta_description' => '',
                'meta_keywords' => '',
                'description' => '',
                'long_description' => '',
                'focus_keywords' => '',
                'search_phrases' => '',
                'marketing_copy' => '',
                'cta' => '',
                'tags' => '',
                'image_alt' => '',
                'og_title' => '',
                'og_description' => '',
                'faq' => '',
                'schema_json' => '',
                'intent_clusters' => '',
                'brand_story' => '',
                'benefits' => '',
                'objections' => '',
                'internal_links' => '',
            ], $json);

            return $this->normalizeSeoResult($result, $name, '', 'category', $imageAnalysis);
        } catch (\Exception $e) {
            return ['error' => 'Exception: '.$e->getMessage()];
        }
    }

    protected function normalizeSeoResult(array $result, string $name, string $category = '', string $type = 'product', string $imageAnalysis = ''): array
    {
        $brand = 'Luxe Essence';
        $cleanName = trim(strip_tags($name));
        $cleanCategory = trim(strip_tags($category));

        $metaTitle = $result['meta_title'] ?? '';
        if (strlen($metaTitle) < 20) {
            $metaTitle = $type === 'category'
                ? $cleanName . ' | Premium Perfume Collection | ' . $brand
                : $cleanName . ' | Premium Fragrance | ' . $brand;
        }

        $metaDescription = $result['meta_description'] ?? '';
        if (strlen($metaDescription) < 80) {
            $metaDescription = $type === 'category'
                ? 'Shop ' . $cleanName . ' at ' . $brand . '. Premium fragrances, luxury selections, and trusted quality for every preference.'
                : 'Buy ' . $cleanName . ' at ' . $brand . '. Premium fragrance, long-lasting scent, and luxury appeal with fast delivery.';
        }

        $metaKeywords = $result['meta_keywords'] ?? '';
        if (strlen($metaKeywords) < 20) {
            $metaKeywords = $type === 'category'
                ? implode(', ', array_filter([$cleanName, 'perfume collection', 'luxury fragrance', 'premium perfume', 'buy perfume online', $brand]))
                : implode(', ', array_filter([$cleanName, $cleanCategory, 'perfume', 'fragrance', 'luxury perfume', 'premium cologne', $brand]));
        }

        $longDescription = $result['long_description'] ?? '';
        if (strlen(strip_tags($longDescription)) < 220) {
            $longDescription = $type === 'category'
                ? $this->buildCategoryLongDescription($cleanName, $brand)
                : $this->buildProductLongDescription($cleanName, $cleanCategory, $brand);
        }

        $description = $result['description'] ?? '';
        if (strlen(strip_tags($description)) < 50) {
            $description = $type === 'category'
                ? 'Explore ' . $cleanName . ' with premium fragrance choices curated for elegance and everyday luxury.'
                : 'Discover ' . $cleanName . ' with premium fragrance quality and a refined luxury experience.';
        }

        $focusKeywords = $result['focus_keywords'] ?? $metaKeywords;
        $searchPhrases = $result['search_phrases'] ?? ($type === 'category'
            ? 'buy ' . strtolower($cleanName) . ', shop ' . strtolower($cleanName) . ', premium perfume collection'
            : 'buy ' . strtolower($cleanName) . ', premium perfume, luxury fragrance, best fragrance');
        $marketingCopy = $result['marketing_copy'] ?? ($type === 'category'
            ? 'Explore ' . $cleanName . ' with luxury positioning, trusted quality, and a premium shopping experience.'
            : 'Make ' . $cleanName . ' your signature fragrance with elevated luxury appeal and high-conversion storytelling.');
        $cta = $result['cta'] ?? ($type === 'category' ? 'Explore Collection' : 'Shop Now');
        $tags = $result['tags'] ?? $metaKeywords;
        $imageAlt = $result['image_alt'] ?? '';
        if ($imageAlt === '') {
            $imageAlt = $type === 'category'
                ? $cleanName . ' category image at ' . $brand
                : $cleanName . ' luxury fragrance product image';
        }
        $ogTitle = $result['og_title'] ?? $metaTitle;
        $ogDescription = $result['og_description'] ?? $metaDescription;
        $faq = $result['faq'] ?? '';
        $schemaJson = $result['schema_json'] ?? '';
        $intentClusters = $result['intent_clusters'] ?? '';
        $brandStory = $result['brand_story'] ?? '';
        $benefits = $result['benefits'] ?? '';
        $objections = $result['objections'] ?? '';
        $internalLinks = $result['internal_links'] ?? '';

        if ($imageAnalysis !== '') {
            $marketingCopy = trim($marketingCopy . ' ' . $imageAnalysis);
        }

        return [
            'title' => (string) ($result['title'] ?? $cleanName),
            'description' => (string) $description,
            'long_description' => (string) $longDescription,
            'meta_title' => (string) $metaTitle,
            'meta_description' => (string) $metaDescription,
            'focus_keywords' => is_array($focusKeywords) ? implode(', ', $focusKeywords) : (string) $focusKeywords,
            'meta_keywords' => is_array($metaKeywords) ? implode(', ', $metaKeywords) : (string) $metaKeywords,
            'search_phrases' => is_array($searchPhrases) ? implode(', ', $searchPhrases) : (string) $searchPhrases,
            'marketing_copy' => is_array($marketingCopy) ? implode(' ', $marketingCopy) : (string) $marketingCopy,
            'cta' => (string) $cta,
            'tags' => is_array($tags) ? implode(', ', $tags) : (string) $tags,
            'price_suggestion' => (string) ($result['price_suggestion'] ?? ''),
            'image_alt' => (string) $imageAlt,
            'og_title' => (string) $ogTitle,
            'og_description' => (string) $ogDescription,
            'faq' => is_array($faq) ? implode(' ', $faq) : (string) $faq,
            'schema_json' => is_array($schemaJson) ? json_encode($schemaJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : (string) $schemaJson,
            'intent_clusters' => is_array($intentClusters) ? implode(', ', $intentClusters) : (string) $intentClusters,
            'brand_story' => is_array($brandStory) ? implode(' ', $brandStory) : (string) $brandStory,
            'benefits' => is_array($benefits) ? implode(' ', $benefits) : (string) $benefits,
            'objections' => is_array($objections) ? implode(' ', $objections) : (string) $objections,
            'internal_links' => is_array($internalLinks) ? implode(', ', $internalLinks) : (string) $internalLinks,
        ];
    }

    public function analyzeImageContext(array $input): array
    {
        $name = $input['name'] ?? '';
        $imageUrl = $input['image_url'] ?? '';
        $category = $input['category'] ?? '';

        if (empty($this->apiKey) || empty($imageUrl)) {
            return [
                'summary' => 'Luxury fragrance product with premium visual presentation.',
                'style' => 'premium',
                'mood' => 'elegant',
                'audience' => 'luxury shoppers',
                'colors' => 'neutral and luxury tones',
                'packaging' => 'premium packaging',
                'notes' => 'Use the product title and category to create an elevated SEO narrative.',
                'visual_keywords' => 'luxury, premium, elegant, fragrance, perfume',
                'use_cases' => 'daily wear, gifting, special occasions',
                'alt_text' => trim($name . ' luxury fragrance image'),
            ];
        }

        try {
            $resp = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl . '/v1/chat/completions', [
                'model' => $this->model,
                'messages' => [
                    ['role' => 'system', 'content' => 'You analyze product images for ecommerce SEO. Return valid JSON only with keys: summary, style, mood, audience, colors, packaging, notes, visual_keywords, use_cases.'],
                    ['role' => 'user', 'content' => "Product Name: {$name}\nCategory: {$category}\nImage URL: {$imageUrl}\nAnalyze this image for ecommerce SEO and describe what the image communicates about the product."],
                ],
                'temperature' => 0.2,
                'max_tokens' => 300,
                'n' => 1,
            ]);

            if (! $resp->successful()) {
                return ['error' => 'AI image analysis failed'];
            }

            $body = $resp->json();
            $content = $body['choices'][0]['message']['content'] ?? null;
            if (! $content) {
                return ['error' => 'No image analysis returned'];
            }

            $json = $this->extractJson($content);
            if ($json === null) {
                return ['error' => 'Failed to parse image analysis'];
            }

            return array_merge([
                'summary' => '',
                'style' => '',
                'mood' => '',
                'audience' => '',
                'colors' => '',
                'packaging' => '',
                'notes' => '',
                'visual_keywords' => '',
                'use_cases' => '',
                'alt_text' => '',
            ], $json);
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    protected function buildProductLongDescription(string $name, string $category, string $brand): string
    {
        return '<h2>About ' . e($name) . '</h2>'
            . '<p>' . e($name) . ' by ' . e($brand) . ' is crafted for shoppers who want a signature scent with luxury presence and lasting performance. ' . ($category ? 'This ' . e($category) . ' selection is designed to feel premium from the first spray.' : '') . '</p>'
            . '<h3>Why it stands out</h3>'
            . '<ul>'
            . '<li>Premium fragrance profile with a refined opening, heart, and dry-down</li>'
            . '<li>Built for daily wear, gifting, and special occasions</li>'
            . '<li>Elegant presentation with strong luxury appeal</li>'
            . '<li>High-intent buying value for customers looking for quality and performance</li>'
            . '</ul>'
            . '<h3>Perfect for</h3>'
            . '<p>Customers searching for premium perfumes, luxury colognes, and a confident fragrance experience that feels polished, memorable, and elevated.</p>'
            . '<h3>FAQ</h3>'
            . '<p><strong>Q:</strong> Is this suitable for gifting? <strong>A:</strong> Yes, it is positioned as a premium gift-ready fragrance.</p>'
            . '<p><strong>Q:</strong> What makes it premium? <strong>A:</strong> Luxury styling, strong presentation, and polished product messaging.</p>';
    }

    protected function buildCategoryLongDescription(string $name, string $brand): string
    {
        return '<h2>Explore ' . e($name) . '</h2>'
            . '<p>Discover a premium ' . e($name) . ' collection curated for luxury shoppers who want elegant fragrance choices, trusted quality, and a refined buying journey at ' . e($brand) . '.</p>'
            . '<h3>What you can expect</h3>'
            . '<ul>'
            . '<li>Premium fragrance options for every taste</li>'
            . '<li>High-quality selections with luxury positioning</li>'
            . '<li>Great gifting, daily wear, and special occasion picks</li>'
            . '<li>Fast, confident, and conversion-ready shopping intent</li>'
            . '</ul>'
            . '<h3>Shop with confidence</h3>'
            . '<p>Every item in this category is presented to help customers quickly find the right fragrance with clear value, strong appeal, and premium trust signals.</p>'
            . '<h3>FAQ</h3>'
            . '<p><strong>Q:</strong> Are these fragrances premium? <strong>A:</strong> Yes, the category is curated to feel luxury-forward and high-value.</p>'
            . '<p><strong>Q:</strong> Is this good for gifting? <strong>A:</strong> Absolutely, this category is built around elegant and giftable options.</p>';
    }

    protected function extractJson(string $text): ?array
    {
        // Try direct json_decode
        $decoded = json_decode($text, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }

        // Find first { ... } block
        $start = strpos($text, '{');
        $end = strrpos($text, '}');
        if ($start !== false && $end !== false && $end > $start) {
            $substr = substr($text, $start, $end - $start + 1);
            $decoded = json_decode($substr, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
        }

        // Try to recover simple key: value lines into array
        $lines = preg_split('/\r?\n/', $text);
        $out = [];
        foreach ($lines as $line) {
            if (preg_match('/^\s*"?([a-zA-Z0-9_ -]+)"?\s*[:=]\s*"?(.*)"?\s*$/', $line, $m)) {
                $key = trim($m[1]);
                $val = trim($m[2]);
                $key = strtolower(str_replace(' ', '_', $key));
                $out[$key] = $val;
            }
        }

        return empty($out) ? null : $out;
    }
}
