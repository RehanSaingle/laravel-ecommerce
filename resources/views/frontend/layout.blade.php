<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $siteSettings['seo_home_title'] ?? 'Luxe Essence - Premium Perfumes' }}</title>
    <meta name="description" content="{{ $siteSettings['seo_home_description'] ?? 'Discover luxury fragrances at Luxe Essence' }}">
    <meta name="keywords" content="{{ $siteSettings['seo_home_keywords'] ?? 'perfume, fragrance, luxury' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Google tag (gtag.js) -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-X2PPPMQ4KY"></script>
	<script>
  		window.dataLayer = window.dataLayer || [];
 		function gtag(){dataLayer.push(arguments);}
  	    gtag('js', new Date());
  	    gtag('config', 'G-X2PPPMQ4KY');
    </script>
    
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=GT-WKRHC3QP"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'GT-WKRHC3QP');
    </script>

    <!-- Critical CSS - Inline for fast load -->
    <style>
        /* Critical CSS - Above the fold */
        *{margin:0;padding:0;box-sizing:border-box;box-shadow:none!important;text-shadow:none!important}
        body{font-family:'Montserrat', Arial, sans-serif; background:#FFFFFF; color:#000; overflow-x: hidden;}
        .hero-section,.shop-slider,.page-slider{min-height:50vh;display:flex;align-items:center;justify-content:center;position:relative}
    </style>
    <!-- Local CSS Files -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
    
    @php
        $themePrimary = $siteSettings['primary_color'] ?? '#FF9900';
        $themeSecondary = $siteSettings['secondary_color'] ?? '#8B0000';
        $themeAccent = $siteSettings['accent_color'] ?? '#E8A4B8';
        $themeBackground = $siteSettings['background_color'] ?? '#FFFFFF';
        $themeSurface = $siteSettings['surface_color'] ?? '#FDF5E6';
        $themeText = $siteSettings['text_color'] ?? '#000000';
        $themeMutedText = $siteSettings['muted_text_color'] ?? '#555555';
        $layoutCandidate = $siteSettings['layout_mode'] ?? 'wide';
        $headerCandidate = $siteSettings['header_style'] ?? 'default';
        $footerCandidate = $siteSettings['footer_style'] ?? 'default';
        $buttonCandidate = $siteSettings['button_style'] ?? 'rounded';
        $shadowCandidate = $siteSettings['shadow_level'] ?? '2';
        $animationCandidate = $siteSettings['animation_level'] ?? 'normal';

        $themeLayoutMode = in_array($layoutCandidate, ['wide', 'boxed', 'compact'], true) ? $layoutCandidate : 'wide';
        $themeHeaderStyle = in_array($headerCandidate, ['default', 'transparent', 'minimal', 'compact'], true) ? $headerCandidate : 'default';
        $themeFooterStyle = in_array($footerCandidate, ['default', 'compact', 'centered'], true) ? $footerCandidate : 'default';
        $themeButtonStyle = in_array($buttonCandidate, ['rounded', 'square', 'pill'], true) ? $buttonCandidate : 'rounded';
        $themeShadowLevel = in_array($shadowCandidate, ['0', '1', '2', '3'], true) ? $shadowCandidate : '2';
        $themeAnimationLevel = in_array($animationCandidate, ['reduced', 'normal', 'vivid'], true) ? $animationCandidate : 'normal';
        $themeContentWidth = (int) ($siteSettings['content_width'] ?? 1320);
        $themeSectionSpacing = (int) ($siteSettings['section_spacing'] ?? 80);
        $themeFontScale = (int) ($siteSettings['font_scale'] ?? 100);

        $themeContentWidth = max(960, min(1600, $themeContentWidth));
        $themeSectionSpacing = max(40, min(160, $themeSectionSpacing));
        $themeFontScale = max(85, min(120, $themeFontScale));

        $themeBodyFont = match ($siteSettings['font_family'] ?? 'montserrat') {
            'poppins' => '"Poppins", sans-serif',
            'playfair' => '"Playfair Display", serif',
            'lora' => '"Lora", serif',
            'system' => 'system-ui, -apple-system, "Segoe UI", sans-serif',
            default => '"Montserrat", Arial, sans-serif',
        };

        $themeHeadingFont = match ($siteSettings['heading_font'] ?? 'cinzel') {
            'playfair' => '"Playfair Display", serif',
            'montserrat' => '"Montserrat", Arial, sans-serif',
            'poppins' => '"Poppins", sans-serif',
            'system' => 'system-ui, -apple-system, "Segoe UI", sans-serif',
            default => '"Cinzel", serif',
        };

        $themeBorderRadius = $siteSettings['border_radius'] ?? '12px';
    @endphp

    <style>
        :root {
            --primary-gold: {{ $themePrimary }};
            --deep-black: #131921;
            --rich-burgundy: {{ $themeSecondary }};
            --champagne: #FFF8DC;
            --pearl-white: {{ $themeBackground }};
            --soft-pink: #FFE4E1;
            --rose-gold: {{ $themeAccent }};
            --dark-charcoal: #232F3E;
            --text-light: #ffffff;
            --text-dark: {{ $themeText }};
            --royal-purple: #4A0E4E;
            --elegant-cream: {{ $themeSurface }};
            --muted-text: {{ $themeMutedText }};
            --theme-body-font: {!! json_encode($themeBodyFont) !!};
            --theme-heading-font: {!! json_encode($themeHeadingFont) !!};
            --theme-border-radius: {{ $themeBorderRadius }};
            --theme-content-width: {{ $themeContentWidth }}px;
            --theme-section-spacing: {{ $themeSectionSpacing }}px;
            --theme-font-scale: {{ $themeFontScale }}%;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: var(--theme-heading-font);
        }

        .brand-font {
            font-family: var(--theme-heading-font);
        }

        body {
            font-family: var(--theme-body-font) !important;
            background: var(--pearl-white);
            color: var(--text-dark);
            font-size: calc(var(--theme-font-scale) / 100 * 1rem);
        }

        .section-padding {
            padding-top: var(--theme-section-spacing) !important;
            padding-bottom: var(--theme-section-spacing) !important;
        }

        body.theme-layout-boxed .container,
        body.theme-layout-boxed .container-fluid {
            max-width: var(--theme-content-width) !important;
            margin-left: auto;
            margin-right: auto;
        }

        body.theme-layout-compact .container,
        body.theme-layout-compact .container-fluid {
            max-width: calc(var(--theme-content-width) - 180px) !important;
            margin-left: auto;
            margin-right: auto;
        }

        body.theme-button-square .btn,
        body.theme-button-square .btn-gold,
        body.theme-button-square .btn-outline-gold,
        body.theme-button-square .btn-add-cart,
        body.theme-button-square .btn-wishlist-new,
        body.theme-button-square .btn-buy-now-new {
            border-radius: 2px !important;
        }

        body.theme-button-pill .btn,
        body.theme-button-pill .btn-gold,
        body.theme-button-pill .btn-outline-gold,
        body.theme-button-pill .btn-add-cart,
        body.theme-button-pill .btn-wishlist-new,
        body.theme-button-pill .btn-buy-now-new {
            border-radius: 999px !important;
        }

        body.theme-shadow-0 .product-card,
        body.theme-shadow-0 .amz-cat-card {
            box-shadow: none !important;
        }

        body.theme-shadow-1 .product-card,
        body.theme-shadow-1 .amz-cat-card {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08) !important;
        }

        body.theme-shadow-3 .product-card,
        body.theme-shadow-3 .amz-cat-card {
            box-shadow: 0 14px 26px rgba(0, 0, 0, 0.18) !important;
        }

        body.theme-motion-reduced * {
            animation: none !important;
            transition: none !important;
        }

        body.theme-motion-vivid .product-card,
        body.theme-motion-vivid .amz-cat-card,
        body.theme-motion-vivid .btn {
            transition-duration: 0.35s !important;
        }

        p,
        .text-muted {
            color: var(--muted-text);
        }

        .text-gold {
            color: var(--primary-gold) !important;
        }

        .bg-black {
            background: var(--deep-black) !important;
        }

        .bg-burgundy {
            background: var(--rich-burgundy) !important;
        }

        /* ---------------------------------------------------
           AMAZON STYLE HEADER CSS
        --------------------------------------------------- */
        .amz-header-container {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 9999;
        }
        
        .amz-header-main {
            background-color: var(--deep-black);
            padding: 5px 15px;
            display: flex;
            align-items: center;
            flex-wrap: nowrap;
            height: 60px;
        }

        .amz-nav-item {
            border: 1px solid transparent;
            border-radius: 2px;
            padding: 5px 8px;
            color: var(--text-light);
            text-decoration: none;
            display: flex;
            flex-direction: column;
            justify-content: center;
            cursor: pointer;
            transition: border-color 0.1s;
        }

        .amz-nav-item:hover {
            border-color: var(--text-light);
            color: var(--text-light);
        }

        .amz-logo {
            display: flex;
            align-items: center;
            height: 100%;
            margin-right: 5px;
            font-family: 'Cinzel', serif;
            font-weight: 700;
            font-size: 1.4rem;
            color: var(--primary-gold);
            letter-spacing: 1px;
            white-space: nowrap;
        }
        .amz-logo:hover { color: var(--primary-gold); }

        .amz-logo img {
            max-height: 35px;
            width: auto;
            margin-top: 5px;
        }

        /* Amazon Location Block */
        .amz-location-block {
            display: flex;
            flex-direction: row;
            align-items: flex-end;
            padding: 5px 8px;
            margin-right: 10px;
        }
        .amz-location-icon {
            margin-right: 3px;
            margin-bottom: 2px;
        }
        .amz-location-icon i {
            font-size: 1.1rem;
            color: white;
        }

        .amz-search-wrapper {
            flex-grow: 1;
            margin: 0 15px;
            
            display: flex;
        }

        .amz-search-form {
            display: flex;
            width: 95%;
            height: 40px;
            border-radius: 4px;
            overflow: hidden;
        }

        .amz-search-input {
            flex-grow: 1;
            border: none;
            padding: 0 15px;
            font-size: 15px;
            color: #333;
            outline: none;
            width: 100%;
        }
        
        .amz-search-input:focus {
            box-shadow: inset 0 0 0 2px #E68A00 !important;
        }

        .amz-search-btn {
            background-color: var(--primary-gold);
            border: none;
            width: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--deep-black);
            font-size: 1.2rem;
            cursor: pointer;
            transition: background 0.2s;
        }

        .amz-search-btn:hover {
            background-color: #E68A00;
        }

        .amz-text-small {
            font-size: 12px;
            line-height: 14px;
            color: #CCC;
            font-weight: 400;
            white-space: nowrap;
        }

        .amz-text-bold {
            font-size: 14px;
            line-height: 15px;
            font-weight: 700;
            color: #FFF;
            white-space: nowrap;
        }

        .amz-cart-container {
            position: relative;
            display: flex;
            align-items: flex-end;
            padding-bottom: 2px;
        }

        .amz-cart-icon {
            font-size: 30px;
            line-height: 1;
            margin-right: 2px;
            color: white;
        }

        .amz-cart-count {
            position: absolute;
            top: -4px;
            left: 12px;
            color: var(--primary-gold);
            font-weight: 700;
            font-size: 15px;
            width: 20px;
            text-align: center;
        }

        .amz-subheader {
            background-color: var(--dark-charcoal);
            padding: 5px 15px;
            display: flex;
            align-items: center;
            gap: 5px;
            overflow-x: auto;
            white-space: nowrap;
        }
        
        .amz-subheader::-webkit-scrollbar {
            display: none;
        }

        .amz-sub-link {
            color: #FFF;
            text-decoration: none;
            font-size: 14px;
            padding: 5px 8px;
            border: 1px solid transparent;
            border-radius: 2px;
        }

        .amz-sub-link:hover {
            border-color: #FFF;
            color: #FFF;
        }

        .header-spacer {
            height: 95px;
        }

        .amz-dropdown-menu {
            margin-top: 5px;
            border-radius: 3px;
            border: 1px solid #ccc;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2) !important;
        }

        @media (max-width: 768px) {
            .amz-header-main {
                flex-wrap: wrap;
                height: auto;
                padding: 10px 10px 5px 10px;
            }
            .amz-logo {
                flex-grow: 1;
                font-size: 1.1rem;
                margin-left: 5px;
            }
            .amz-logo img {
                max-height: 52px;
            }
            .amz-search-wrapper {
                order: 4;
                width: 100%;
                margin: 8px 0 0 0;
            }
            .amz-search-form {
                height: 38px;
                border-radius: 6px;
            }
            .amz-search-input {
                font-size: 14px;
                padding: 0 12px;
            }
            .amz-search-btn {
                width: 38px;
                font-size: 1rem;
            }
            .header-spacer {
                height: 100px;
            }
        }
        @media (max-width: 576px) {
            .amz-search-form {
                height: 36px;
            }
            .amz-search-input {
                font-size: 13px;
                padding: 0 10px;
            }
            .amz-search-btn {
                width: 36px;
                font-size: 0.95rem;
            }
            .header-spacer {
                height: 95px;
            }
            .amz-cart-count {
                font-size: 16px;
                left: 10px;
                top: -2px;
            }
            .amz-cart-icon {
                font-size: 28px;
            }
        }

        /* ---------------------------------------------------
           AMAZON STYLE CATEGORY GRID (Below Content)
        --------------------------------------------------- */
        .amz-category-wrapper {
            background-color: #E3E6E6;
            padding: 20px 0;
        }
        .amz-cat-card {
            background: #FFFFFF;
            padding: 20px;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s ease;
        }
        .amz-cat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .amz-cat-title {
            font-size: 21px;
            font-weight: 700;
            color: #0F1111;
            margin-bottom: 10px;
            font-family: Arial, sans-serif;
            text-transform: capitalize;
        }
        .amz-cat-img-wrap {
            flex-grow: 1;
            margin-bottom: 15px;
            overflow: hidden;
        }
        .amz-cat-img {
            width: 100%;
            height: 260px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        .amz-cat-card:hover .amz-cat-img {
            transform: scale(1.03);
        }
        .amz-cat-link {
            color: #007185;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            font-family: Arial, sans-serif;
        }
        .amz-cat-link:hover {
            color: #C45500;
            text-decoration: underline;
        }
        @media (max-width: 576px) {
            .amz-category-wrapper { padding: 10px 0; }
            .amz-cat-card { padding: 15px; }
            .amz-cat-img { height: 180px; }
            .amz-cat-title { font-size: 18px; }
        }

        /* ---------------------------------------------------
           YOUR ORIGINAL BUTTONS AND CONTENT STYLES
        --------------------------------------------------- */
        .btn-gold {
            background: var(--primary-gold);
            color: #131921;
            border: none;
            padding: 12px 32px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border-radius: var(--theme-border-radius);
            font-size: 0.85rem;
        }

        .btn-gold:hover {
            background: var(--primary-gold);
            filter: brightness(0.92);
            transform: translateY(-2px);
            color: #131921;
        }

        .btn-outline-gold {
            background: transparent;
            color: var(--primary-gold);
            border: 1.5px solid rgba(255,153,0,0.5);
            padding: 10px 28px;
            font-weight: 500;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: all 0.3s ease;
            border-radius: var(--theme-border-radius);
            font-size: 0.85rem;
        }

        .btn-add-cart, .btn-wishlist-new, .btn-buy-now-new {
            color: white;
            border: none;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            border-radius: var(--theme-border-radius);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-add-cart {
            background: linear-gradient(135deg, var(--primary-gold), #E8C547);
            padding: 14px 30px;
            font-size: 1rem;
        }

        .btn-wishlist-new {
            background: linear-gradient(135deg, var(--rose-gold), #D4869A);
            padding: 14px 35px;
            font-size: 0.95rem;
        }

        .btn-buy-now-new {
            background: linear-gradient(135deg, var(--rich-burgundy), #9B3A42);
            padding: 14px 35px;
            font-size: 0.95rem;
        }

        @media (max-width: 576px) {
            .btn-add-cart, .btn-wishlist-new, .btn-buy-now-new {
                padding: 6px 12px;
                font-size: 0.7rem;
                display: inline-flex !important;
                align-items: center;
                gap: 4px;
            }
        }

        /* Hero Section Original */
        .hero-section {
            min-height: 90vh;
            height: auto;
            background: #131921;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            padding: 50px 20px;
        }

        .hero-content {
            text-align: center;
            z-index: 10;
            position: relative;
            max-width: 800px;
            animation: fadeInUp 1.2s ease;
        }

        .hero-content h1 {
            font-size: 5rem;
            color: white;
            font-weight: 700;
            letter-spacing: 8px;
            text-transform: uppercase;
            margin-bottom: 10px;
            font-family: 'Cinzel', serif;
            line-height: 1.1;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Page Slider / Banners Original */
        .page-slider {
            position: relative;
            height: 180px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: #131921;
        }
        
        .royal-slider {
            margin-top: 0;
            position: relative;
            overflow: hidden;
            height: 210px;
        }
        
        @media (min-width: 992px) {
            .royal-slider { height: 550px; }
            .page-slider { height: 320px; }
        }

        .royal-slide {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            opacity: 0; transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex; align-items: center; justify-content: center;
        }

        .royal-slide.active { opacity: 1; }

        .royal-slide-bg {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background-size: cover; background-position: center;
            transform: scale(1); transition: transform 8s ease;
        }

        .royal-slide.active .royal-slide-bg { transform: scale(1.1); }

        .royal-overlay {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.35);
        }

        .royal-content {
            position: relative; z-index: 2; text-align: center; color: white; padding: 20px;
        }

        /* ---------------------------------------------------
           YOUR ORIGINAL FOOTER CSS 
        --------------------------------------------------- */
        .footer-section {
            background: #232F3E;
            padding: 60px 0 25px;
            color: white;
            position: relative;
        }

        .footer-brand {
            font-family: 'Cinzel', serif;
            font-size: 1.6rem;
            color: #FF9900;
            letter-spacing: 3px;
            margin-bottom: 18px;
        }

        .footer-logo {
            max-height: 55px;
            width: auto;
        }

        .footer-about {
            color: rgba(255, 255, 255, 0.75);
            line-height: 1.8;
            font-size: 0.9rem;
        }

        .footer-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            color: #FF9900;
            margin-bottom: 20px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background: #FF9900;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 10px;
            position: relative;
            padding-left: 12px;
        }

        .footer-links li::before {
            content: '>';
            position: absolute;
            left: 0;
            color: #FF9900;
            font-size: 0.75rem;
            top: 3px;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
            font-size: 0.85rem;
        }

        .footer-links a:hover {
            color: #FF9900;
            transform: translateX(5px);
        }

        .footer-contact li {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 10px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 0.85rem;
        }

        .footer-contact li i {
            color: #D4AF37;
            font-size: 0.85rem;
        }

        .payment-options {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .payment-item {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255,255,255,0.05);
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid rgba(212, 175, 55, 0.2);
            transition: all 0.3s ease;
        }

        .payment-item:hover {
            background: rgba(212, 175, 55, 0.1);
            border-color: #D4AF37;
            transform: translateX(4px);
        }

        .payment-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .payment-label {
            color: #D4AF37;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .payment-number {
            color: white;
            font-size: 0.95rem;
            font-weight: 700;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,153,0,0.3);
            padding-top: 20px;
            margin-top: 35px;
            text-align: center;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.85rem;
        }

        .footer-bottom i {
            color: #FF9900;
        }

        @media (max-width: 576px) {
            .footer-section { padding: 25px 0 12px; }
            .footer-section .row > div { flex: 0 0 50%; max-width: 50%; margin-bottom: 15px; }
            .footer-brand { font-size: 0.9rem; letter-spacing: 1px; }
            .footer-logo { max-height: 25px; }
            .footer-title { font-size: 0.75rem; margin-bottom: 6px; font-weight: 600; color: #fff; }
            .footer-about { font-size: 0.65rem; line-height: 1.3; color: #aaa; }
            .footer-links a { font-size: 0.65rem; color: #aaa; }
            .footer-contact li { font-size: 0.6rem; gap: 4px; color: #aaa; }
            .payment-item { padding: 3px 5px; font-size: 0.55rem; }
        }

        body.theme-header-transparent .amz-header-main {
            background: linear-gradient(180deg, rgba(19,25,33,0.8), rgba(19,25,33,0.25));
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
        }

        body.theme-header-minimal .amz-header-main,
        body.theme-header-minimal .amz-subheader {
            background: var(--elegant-cream);
            color: var(--text-dark);
            border-bottom: 1px solid rgba(0,0,0,0.08);
        }

        body.theme-header-compact .amz-header-main {
            height: 52px;
            padding-top: 2px;
            padding-bottom: 2px;
        }

        body.theme-footer-compact .footer-section {
            padding-top: 35px;
            padding-bottom: 12px;
        }

        body.theme-footer-centered .footer-section,
        body.theme-footer-centered .footer-links,
        body.theme-footer-centered .footer-contact {
            text-align: center;
            justify-content: center;
        }

        body.theme-footer-centered .footer-title::after {
            left: 50%;
            transform: translateX(-50%);
        }
    </style>
    @stack('styles')
</head>
<body class="theme-layout-{{ $themeLayoutMode }} theme-button-{{ $themeButtonStyle }} theme-header-{{ $themeHeaderStyle }} theme-footer-{{ $themeFooterStyle }} theme-shadow-{{ $themeShadowLevel }} theme-motion-{{ $themeAnimationLevel }}">

    <!-- ==========================================
         AMAZON STYLE NEW HEADER WITH LOCATION
    =========================================== -->
    <div class="amz-header-container">
        <!-- Main Top Bar -->
        <div class="amz-header-main">
            <!-- Mobile Hamburger -->
            <div class="amz-nav-item d-md-none" data-bs-toggle="collapse" data-bs-target="#mobileMenuDropdown">
                <i class="bi bi-list" style="font-size: 1.6rem;"></i>
            </div>

            <!-- Logo -->
            <a href="{{ route('index') }}" class="amz-nav-item amz-logo">
                @if(!empty($siteSettings['logo']))
                    @if(substr($siteSettings['logo'], 0, 4) == 'http')
                        <img src="{{ $siteSettings['logo'] }}" alt="{{ $siteSettings['site_name'] ?? 'Luxe Essence' }}">
                    @else
                        <img src="{{ asset($siteSettings['logo']) }}" alt="{{ $siteSettings['site_name'] ?? 'Luxe Essence' }}">
                    @endif
                @else
                    {{ strtoupper($siteSettings['site_name'] ?? 'LUXE ESSENCE') }}
                @endif
            </a>

            <!-- Amazon Style Location Block -->
            @php
                $rawAddress = $siteSettings['address'] ?? 'Your Default Address Here';
                $parts = array_values(array_filter(array_map('trim', preg_split('/[,|\-]/', $rawAddress))));
                $displayLocation = $parts[0] ?? $rawAddress;
                $displayRegion = $parts[1] ?? ($siteSettings['contact_phone'] ?? 'Available Nationwide');
            @endphp
            <div class="amz-nav-item amz-location-block d-none d-sm-flex" title="{{ $rawAddress }}">
                <div class="amz-location-icon">
                    <i class="bi bi-geo-alt"></i>
                </div>
                <div class="d-flex flex-column" style="line-height: 14px;">
                    <span class="amz-text-small">Deliver to</span>
                    <span class="amz-text-bold">{{ $displayLocation }}</span>
                    <span class="amz-text-small">{{ $displayRegion }}</span>
                </div>
            </div>

            <!-- Search Bar -->
            @if(($siteSettings['header_search_enabled'] ?? '1') == '1')
            <div class="amz-search-wrapper">
                <form method="GET" action="{{ route('products') }}" class="amz-search-form">
                    <input type="text" name="search" class="amz-search-input" placeholder="Search perfumes..." value="{{ request('search') }}">
                    <button type="submit" class="amz-search-btn">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>
            @endif

            <!-- Account & Sign In Dropdown -->
            @if(($siteSettings['header_account_enabled'] ?? '1') == '1')
            <div class="dropdown amz-hide-mobile">
                <div class="amz-nav-item text-start" data-bs-toggle="dropdown" aria-expanded="false">
                    @auth
                        <span class="amz-text-small">Hello, {{ explode(' ', Auth::user()->name)[0] }}</span>
                        <span class="amz-text-bold">Account & Lists <i class="bi bi-caret-down-fill" style="font-size:10px; color:#a7acb2;"></i></span>
                    @else
                        <span class="amz-text-small">Hello, sign in</span>
                        <span class="amz-text-bold">Account & Lists <i class="bi bi-caret-down-fill" style="font-size:10px; color:#a7acb2;"></i></span>
                    @endauth
                </div>
                <ul class="dropdown-menu dropdown-menu-end amz-dropdown-menu px-2" style="min-width: 200px;">
                    @auth
                        <li class="px-3 py-2 text-center border-bottom mb-2">
                            <span style="font-size:14px;">Welcome back, <strong>{{ Auth::user()->name }}</strong></span>
                        </li>
                        <li><a class="dropdown-item" href="{{ route('user.dashboard') }}">Your Account</a></li>
                        <li><a class="dropdown-item" href="{{ route('wishlist') }}">Your Wishlist</a></li>
                        @if(Auth::user()->is_admin)
                        <li><a class="dropdown-item text-primary" href="{{ route('admin.dashboard') }}">Admin Panel</a></li>
                        @endif
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">Sign Out</button>
                            </form>
                        </li>
                    @else
                        <li class="px-3 py-2 text-center border-bottom mb-2">
                            <a href="{{ route('login') }}" class="btn w-100" style="background:var(--primary-gold); border:1px solid #a88734; border-radius:3px; font-weight:bold; font-size:13px; color: black;">Sign in</a>
                            <div class="mt-2" style="font-size: 11px;">New customer? <a href="{{ route('register') }}" style="color:#007185; text-decoration:none;">Start here.</a></div>
                        </li>
                        <li><a class="dropdown-item" href="{{ route('login') }}">Your Account</a></li>
                    @endauth
                </ul>
            </div>
            
            <!-- Mobile Sign in icon -->
            <a href="{{ auth()->check() ? route('user.dashboard') : route('login') }}" class="amz-nav-item d-md-none me-1">
                <span class="amz-text-small d-block text-end">@auth {{ explode(' ', Auth::user()->name)[0] }} @else Sign in @endauth<i class="bi bi-person ms-1" style="font-size: 1.2rem; color: white;"></i></span>
            </a>
            @endif

            <!-- Cart -->
            @if(($siteSettings['header_cart_enabled'] ?? '1') == '1')
            @php
                $headerCartCount = collect(Session::get('cart', []))->sum(function ($item) {
                    return (int) ($item['quantity'] ?? 0);
                });
            @endphp
            <a href="{{ route('cart') }}" class="amz-nav-item amz-cart-container" style="flex-direction: row; padding-bottom: 5px;">
                <div style="position: relative; height: 35px; width: 38px;">
                    <span class="amz-cart-count" id="cartCount">{{ $headerCartCount }}</span>
                    <i class="bi bi-cart3 amz-cart-icon position-absolute bottom-0 start-0"></i>
                </div>
                <span class="amz-text-bold amz-hide-mobile" style="margin-bottom: -2px;"></span>
            </a>
            @endif
        </div>

        <!-- Sub Header Bar -->
        <div class="amz-subheader">
            <!-- Mobile Collapse Menu Placeholder -->
            <div class="collapse w-100 d-md-none" id="mobileMenuDropdown" style="position: absolute; top: 100%; left: 0; background: #232f3e; z-index: 999; padding: 10px;">
                <a class="d-block text-white py-2 border-bottom border-secondary" href="{{ route('index') }}">Home</a>
                <a class="d-block text-white py-2 border-bottom border-secondary" href="{{ route('products') }}">All Perfumes</a>
                <a class="d-block text-white py-2 border-bottom border-secondary" href="{{ route('products') }}?category=men">Men's Fragrance</a>
                <a class="d-block text-white py-2 border-bottom border-secondary" href="{{ route('products') }}?category=women">Women's Fragrance</a>
                <a class="d-block text-white py-2 border-bottom border-secondary" href="{{ route('about') }}">About Us</a>
                <a class="d-block text-white py-2" href="{{ route('contact') }}">Contact Us</a>
            </div>

            <!-- Desktop Links -->
            <a href="#" class="amz-sub-link d-none d-md-flex align-items-center"><i class="bi bi-list me-1" style="font-size: 1.2rem;"></i> All</a>
            <a href="{{ route('index') }}" class="amz-sub-link">Home</a>
            <a href="{{ route('products') }}" class="amz-sub-link">Perfumes</a>
            <a href="{{ route('about') }}" class="amz-sub-link">About</a>
            <a href="{{ route('contact') }}" class="amz-sub-link">Contact</a>
            <a href="{{ route('products') }}?category=men" class="amz-sub-link">Men</a>
            <a href="{{ route('products') }}?category=women" class="amz-sub-link">Women</a>
            <a href="{{ route('products') }}?category=unisex" class="amz-sub-link">Unisex</a>
        </div>
    </div>

    <!-- Spacer for fixed header -->
    <div class="header-spacer"></div>

    <!-- Announcement Bar -->
    @if(($siteSettings['header_announcement_bar'] ?? '1') == '1' && !empty($siteSettings['header_announcement_text']))
    <div style="background-color: #fafafa; border-bottom: 1px solid #ddd; padding: 8px 15px; text-align: center; font-size: 13px;">
        @if(!empty($siteSettings['header_announcement_link']))
        <a href="{{ $siteSettings['header_announcement_link'] }}" style="color: #007185; text-decoration: none;">{{ $siteSettings['header_announcement_text'] }} <i class="bi bi-chevron-right" style="font-size: 10px;"></i></a>
        @else
        <span style="color: #111;">{{ $siteSettings['header_announcement_text'] }}</span>
        @endif
    </div>
    @endif

    <!-- MAIN CONTENT -->
    @yield('content')



    



    <!-- ==========================================
         YOUR ORIGINAL EXACT FOOTER
    =========================================== -->
    <footer class="mt-5 footer-section">
        <div class="container">
            <div class="row g-2">
                <!-- Brand Column -->
                <div class="col-6 col-lg-3 mb-3">
                @if(!empty($siteSettings['logo']))
                        @if(substr($siteSettings['logo'], 0, 4) == 'http')
                            <img src="{{ $siteSettings['logo'] }}" alt="{{ $siteSettings['site_name'] ?? 'Luxe Essence' }}" class="footer-logo mb-2" style="max-height: 35px;">
                        @else
                            <img src="{{ asset($siteSettings['logo']) }}" alt="{{ $siteSettings['site_name'] ?? 'Luxe Essence' }}" class="footer-logo mb-2" style="max-height: 35px;">
                        @endif
                    @else
                    <div class="footer-brand mb-2">{{ strtoupper($siteSettings['site_name'] ?? 'LUXE ESSENCE') }}</div>
                    @endif
                    <p class="footer-about mb-2">Discover the art of fine fragrance.</p>
                </div>
                
                <!-- Quick Links -->
                <div class="col-6 col-lg-2 mb-3">
                    <h4 class="footer-title">Shop</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('products') }}">All Perfumes</a></li>
                        <li><a href="{{ route('products') }}?category=men">Men's Fragrance</a></li>
                        <li><a href="{{ route('products') }}?category=women">Women's Fragrance</a></li>
                        <li><a href="{{ route('products') }}?category=unisex">Unisex</a></li>
                        <li><a href="{{ route('products') }}?sort=newest">New Arrivals</a></li>
                        <li><a href="{{ route('products') }}?sort=price_asc">Under ₹1000</a></li>
                    </ul>
                </div>
                
                <!-- Service -->
                <div class="col-6 col-lg-2 mb-3">
                    <h4 class="footer-title">Service</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('contact') }}">Contact Us</a></li>
                        <li><a href="{{ route('track') }}">Track Order</a></li>
                        <li><a href="{{ route('returns') }}">Returns</a></li>
                        <li><a href="{{ route('shipping') }}">Shipping Info</a></li>
                        <li><a href="{{ route('faq') }}">FAQs</a></li>
                        <li><a href="{{ route('wishlist') }}">Wishlist</a></li>
                    </ul>
                </div>
                
                <!-- Company -->
                <div class="col-6 col-lg-2 mb-3">
                    <h4 class="footer-title">Company</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li><a href="{{ route('careers') }}">Careers</a></li>
                        <li><a href="{{ route('blog') }}">Blog</a></li>
                        <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                        <li><a href="{{ route('terms') }}">Terms</a></li>
                    </ul>
                </div>
                
                <!-- Contact -->
                <div class="col-lg-3 mb-3">
                    <h4 class="footer-title">Contact Us</h4>
                    <ul class="footer-contact">
                        <li><i class="bi bi-geo-alt-fill"></i><span>{{ $siteSettings['address'] ?? 'Your Default Address Here' }}</span></li>
                        @if(!empty($siteSettings['whatsapp_number']))
                        <li><i class="bi bi-whatsapp"></i><span>{{ $siteSettings['whatsapp_number'] }}</span></li>
                        @endif
                        @if(!empty($siteSettings['contact_email']))
                        <li><i class="bi bi-envelope-fill"></i><span>{{ $siteSettings['contact_email'] }}</span></li>
                        @endif
                        @if(!empty($siteSettings['contact_phone']))
                        <li><i class="bi bi-telephone-fill"></i><span>{{ $siteSettings['contact_phone'] }}</span></li>
                        @endif
                    </ul>
                </div>
            </div>
            
            <!-- Social Icons - Bottom -->
            <div class="social-footer" style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 15px; margin-top: 10px;">
                <div class="social-icons" style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                    @if(!empty($siteSettings['facebook_url']))
                    <a href="{{ $siteSettings['facebook_url'] }}" target="_blank" style="width: 28px; height: 28px; border-radius: 50%; background: #1877F2; color: white; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; text-decoration: none;"><i class="bi bi-facebook"></i></a>
                    @endif
                    @if(!empty($siteSettings['instagram_url']))
                    <a href="{{ $siteSettings['instagram_url'] }}" target="_blank" style="width: 28px; height: 28px; border-radius: 50%; background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888); color: white; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; text-decoration: none;"><i class="bi bi-instagram"></i></a>
                    @endif
                    @if(!empty($siteSettings['twitter_url']))
                    <a href="{{ $siteSettings['twitter_url'] }}" target="_blank" style="width: 28px; height: 28px; border-radius: 50%; background: #000000; color: white; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; text-decoration: none;"><i class="bi bi-twitter-x"></i></a>
                    @endif
                    @if(!empty($siteSettings['youtube_url']))
                    <a href="{{ $siteSettings['youtube_url'] }}" target="_blank" style="width: 28px; height: 28px; border-radius: 50%; background: #FF0000; color: white; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; text-decoration: none;"><i class="bi bi-youtube"></i></a>
                    @endif
                    @if(!empty($siteSettings['whatsapp_number']))
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteSettings['whatsapp_number']) }}" target="_blank" style="width: 28px; height: 28px; border-radius: 50%; background: #25D366; color: white; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; text-decoration: none;"><i class="bi bi-whatsapp"></i></a>
                    @endif
                </div>
            </div>
            
            <!-- Footer Bottom -->
            <div class="footer-bottom" style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 12px; margin-top: 15px;">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                        <p class="mb-0">&copy; {{ date('Y') }} {{ $siteSettings['site_name'] ?? 'Luxe Essence' }}. All rights reserved.</p>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <div class="payment-icons" style="display: flex; justify-content: center; gap: 8px;">
                            <span class="payment-item">Visa</span>
                            <span class="payment-item">Master</span>
                            <span class="payment-item">Amex</span>
                            <span class="payment-item">PayPal</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script>
        // Royal Slider functionality
        (function() {
            const slides = document.querySelectorAll('.royal-slide');
            const dots = document.querySelectorAll('.royal-dot');
            let currentSlide = 0;
            let slideInterval;
            
            if (slides.length === 0) return;
            
            function showSlide(index) {
                slides.forEach(slide => slide.classList.remove('active'));
                if (dots) dots.forEach(dot => dot.classList.remove('active'));
                
                if (slides[index]) slides[index].classList.add('active');
                if (dots && dots[index]) dots[index].classList.add('active');
                currentSlide = index;
            }

            function nextSlide() {
                showSlide((currentSlide + 1) % slides.length);
            }

            function startAutoSlide() {
                slideInterval = setInterval(nextSlide, 5000);
            }

            function stopAutoSlide() {
                clearInterval(slideInterval);
            }

            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    showSlide(index);
                    stopAutoSlide();
                    startAutoSlide();
                });
            });

            startAutoSlide();
    })();

        document.querySelectorAll('img').forEach((img) => {
            if (!img.hasAttribute('loading')) {
                img.loading = 'lazy';
            }
            img.decoding = 'async';
        });
    </script>
    <script>
        // Ensure images without loading attribute use native lazy-loading
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('img:not([loading])').forEach(function(img) {
                img.setAttribute('loading', 'lazy');
            });
        });
    </script>
    @stack('scripts')
    
    <!-- Cookie Consent -->
    @if(!empty($siteSettings['cookie_consent_enabled']))
    <div class="cookie-consent" id="cookieConsent">
        <div class="cookie-content">
            <p>{{ $siteSettings['cookie_consent_text'] ?? 'We use cookies to improve your experience. By continuing to visit this site you agree to our use of cookies.' }}</p>
            <button class="btn btn-gold btn-sm" onclick="acceptCookies()">Accept</button>
            <button class="btn btn-outline-dark btn-sm" onclick="rejectCookies()" style="color:white; border-color:white;">Decline</button>
        </div>
    </div>
    <style>
        .cookie-consent {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #131921;
            color: white;
            padding: 20px;
            border-top: 1px solid rgba(0,0,0,0.08);
            z-index: 9999;
            display: none;
        }
        .cookie-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }
        .cookie-content p {
            margin: 0;
            flex: 1;
            min-width: 200px;
        }
    </style>
<script>
        function acceptCookies() {
            localStorage.setItem('cookie_consent', 'accepted');
            document.getElementById('cookieConsent').style.display = 'none';
        }
        function rejectCookies() {
            localStorage.setItem('cookie_consent', 'rejected');
            document.getElementById('cookieConsent').style.display = 'none';
        }
        if (!localStorage.getItem('cookie_consent')) {
            document.getElementById('cookieConsent').style.display = 'block';
        }
    </script>
    @endif
</body>
</html>
