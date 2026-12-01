<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="content-language" content="tr">
    <meta name="language" content="Turkish">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <meta name="HandheldFriendly" content="true">
    <meta name="MobileOptimized" content="width">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="theme-color" content="#2563eb">
    <meta name="format-detection" content="telephone=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $pageTitle = $title ?? ($siteSettings['seo_title'] ?? (config('app.name', 'Uzar Digital') . ' | Mobil Oyun, Mobil Uygulama ve Yazılım Stüdyosu'));
        $pageDescription = $description ?? ($siteSettings['seo_description'] ?? 'Mobil oyun geliştirme, iOS & Android mobil uygulama ve ölçeklenebilir bulut yazılım çözümleri üreten yeni nesil dijital teknoloji stüdyosu.');
        $pageKeywords = $keywords ?? ($siteSettings['seo_keywords'] ?? 'mobil oyun yapımı, oyun geliştirme şirketi, ios uygulama geliştirme, android app, unity oyun, yazılım firması');
        $pageRobots = $robots ?? ($siteSettings['seo_robots'] ?? 'index, follow');
        $canonicalUrl = $canonical ?? url()->current();
        $ogImage = $image ?? (!empty($siteSettings['logo']) ? asset('storage/' . $siteSettings['logo']) : asset('images/logo.png'));
    @endphp

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="keywords" content="{{ $pageKeywords }}">
    <meta name="robots" content="{{ $pageRobots }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">

    <!-- Favicon & Web App Manifest -->
    <link rel="manifest" href="/manifest.json">
    <meta name="apple-mobile-web-app-title" content="{{ config('app.name', 'Uzar Digital') }}">
    @if(!empty($siteSettings['favicon']))
        <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . $siteSettings['favicon']) }}">
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('storage/' . $siteSettings['favicon']) }}">
        <link rel="apple-touch-icon" href="{{ asset('storage/' . $siteSettings['favicon']) }}">
    @elseif(!empty($siteSettings['logo']))
        <link rel="icon" href="{{ asset('storage/' . $siteSettings['logo']) }}">
        <link rel="shortcut icon" href="{{ asset('storage/' . $siteSettings['logo']) }}">
        <link rel="apple-touch-icon" href="{{ asset('storage/' . $siteSettings['logo']) }}">
    @else
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="shortcut icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @endif

    <!-- Open Graph (Facebook, WhatsApp, LinkedIn) -->
    <meta property="og:locale" content="tr_TR">
    <meta property="og:type" content="{{ $ogType ?? 'website' }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:site_name" content="{{ config('app.name', 'Uzar Digital') }}">
    <meta property="og:image" content="{{ $ogImage }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <!-- Webmaster Doğrulama Kodları -->
    @if(!empty($siteSettings['google_verification']))
        <meta name="google-site-verification" content="{{ $siteSettings['google_verification'] }}">
    @endif
    @if(!empty($siteSettings['yandex_verification']))
        <meta name="yandex-verification" content="{{ $siteSettings['yandex_verification'] }}">
    @endif
    @if(!empty($siteSettings['bing_verification']))
        <meta name="msvalidate.01" content="{{ $siteSettings['bing_verification'] }}">
    @endif

    <!-- Fonts & Icons (0 Render-Blocking & Yerel Ultra Hızlı Türkçe Uyumlu Fontlar) -->
    <link rel="preload" href="/fonts/figtree-latin-400.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/fonts/figtree-latin-ext-400.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/fonts/figtree-latin-600.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/fonts/figtree-latin-ext-600.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/fonts/figtree-latin-700.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/fonts/figtree-latin-ext-700.woff2" as="font" type="font/woff2" crossorigin>
    
    <!-- FontAwesome 6 (Gecikmeli Yükleme - 0 Unused CSS Kilitlenmesi) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"></noscript>

    <style>
        :root {
            --color-primary: {{ $currentTheme['primary'] ?? '#4f46e5' }};
            --color-primary-hover: {{ $currentTheme['primary_hover'] ?? '#4338ca' }};
            --color-primary-light: {{ $currentTheme['primary_light'] ?? '#e0e7ff' }};
            --color-primary-dark: {{ $currentTheme['primary_dark'] ?? '#312e81' }};
            --color-accent: {{ $currentTheme['accent'] ?? '#06b6d4' }};
            --color-accent-hover: {{ $currentTheme['accent_hover'] ?? '#0891b2' }};
        }
        .bg-theme-primary { background-color: var(--color-primary) !important; }
        .bg-theme-primary-hover:hover { background-color: var(--color-primary-hover) !important; }
        .text-theme-primary { color: var(--color-primary) !important; }
        .text-theme-primary-hover:hover { color: var(--color-primary-hover) !important; }
        .border-theme-primary { border-color: var(--color-primary) !important; }
        .bg-theme-light { background-color: var(--color-primary-light) !important; }
        .text-theme-dark { color: var(--color-primary-dark) !important; }
        .bg-theme-accent { background-color: var(--color-accent) !important; }
        .text-theme-accent { color: var(--color-accent) !important; }
        body { font-family: 'Figtree', system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; }

        /* Studio Dark Navbar & Navigation Overrides (100% Guaranteed Contrast & Visibility) */
        .studio-navbar {
            background-color: #020617 !important;
            background-color: rgba(2, 6, 23, 0.94) !important;
            border-bottom: 1px solid rgba(30, 41, 59, 0.8) !important;
            backdrop-filter: blur(16px) !important;
            -webkit-backdrop-filter: blur(16px) !important;
        }
        .studio-nav-link {
            color: #cbd5e1 !important;
            font-weight: 700 !important;
            font-size: 0.875rem !important;
            padding: 0.5rem 1rem !important;
            border-radius: 0.75rem !important;
            transition: all 0.2s ease !important;
            text-decoration: none !important;
            display: inline-block !important;
            white-space: nowrap !important;
        }
        .studio-nav-link:hover {
            color: #ffffff !important;
            background-color: rgba(30, 41, 59, 0.8) !important;
        }
        .studio-cta-btn {
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%) !important;
            color: #ffffff !important;
            padding: 0.625rem 1.5rem !important;
            border-radius: 0.75rem !important;
            font-weight: 900 !important;
            font-size: 0.875rem !important;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.4) !important;
            transition: all 0.2s ease !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 0.5rem !important;
            text-decoration: none !important;
            border: none !important;
            white-space: nowrap !important;
        }
        .studio-cta-btn:hover {
            background: linear-gradient(135deg, #4338ca 0%, #4f46e5 100%) !important;
            transform: translateY(-1px) !important;
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.6) !important;
            color: #ffffff !important;
        }
    </style>

    <!-- Scripts & Minified Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Google Analytics (GA4) -->
    @if(!empty($siteSettings['google_analytics_id']))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $siteSettings['google_analytics_id'] }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ $siteSettings['google_analytics_id'] }}');
        </script>
    @endif

    <!-- Meta Pixel Code -->
    @if(!empty($siteSettings['meta_pixel_id']))
        <script>
            !function(f,b,e,v,n,t,s)
            {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
            n.callMethod.apply(n,arguments):n.queue.push(arguments)};
            if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
            n.queue=[];t=b.createElement(e);t.async=!0;
            t.src=v;s=b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t,s)}(window, document,'script',
            'https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '{{ $siteSettings['meta_pixel_id'] }}');
            fbq('track', 'PageView');
        </script>
        <noscript><img height="1" width="1" class="hidden"
            src="https://www.facebook.com/tr?id={{ $siteSettings['meta_pixel_id'] }}&ev=PageView&noscript=1"
        /></noscript>
    @endif

    <!-- Özel Header Scriptleri -->
    @if(!empty($siteSettings['header_scripts']))
        {!! $siteSettings['header_scripts'] !!}
    @endif
</head>
<body class="font-sans antialiased {{ ($siteMode === 'service' || $siteMode === 'corporate') ? 'text-slate-100 bg-slate-950' : 'text-gray-900 bg-gray-50' }} flex flex-col min-h-screen overflow-x-hidden w-full max-w-full" style="{{ ($siteMode === 'service' || $siteMode === 'corporate') ? 'background-color: #020617; color: #f8fafc;' : '' }}">
    @if(!empty($siteSettings['body_scripts']))
        {!! $siteSettings['body_scripts'] !!}
    @endif
    
    <!-- ⚡ SABİT DUYURU ŞERİDİ (KAYITSIZ & KART BİLGİSİZ GÜVENLİ SİPARİŞ) -->
    <!-- Sabit Duyuru Şeridi (Sadece E-ticaret modunda görünür, stüdyo modunda ferah tutulur) -->
    @if(($siteSettings['top_bar_active'] ?? '1') == '1' && $siteMode === 'ecommerce')
    <div class="bg-slate-900 border-b border-slate-800 text-slate-300 text-[11px] sm:text-xs font-semibold py-2 px-4 shadow-xs relative z-50 select-none text-center">
        <div class="max-w-7xl mx-auto flex items-center justify-center gap-2">
            <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></span>
            <span>{{ $siteSettings['top_bar_text'] ?? 'Uzar Digital — Mobil Oyun, Mobil Uygulama ve Kurumsal Web Yazılım Çözümleri' }}</span>
        </div>
    </div>
    @endif

    <!-- Header (Modern Glassmorphic Navbar) -->
    <header class="{{ ($siteMode === 'service' || $siteMode === 'corporate') ? 'studio-navbar sticky top-0 z-40 text-white' : 'bg-white shadow-sm sticky top-0 z-40 border-b border-gray-100 text-gray-900' }}" style="{{ ($siteMode === 'service' || $siteMode === 'corporate') ? 'background-color: #020617; border-bottom: 1px solid rgba(30, 41, 59, 0.8);' : '' }}" x-data="{ mobileOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="/" class="flex items-center group transition-transform hover:scale-102">
                        @if(!empty($siteSettings['logo']))
                            <img src="{{ asset('storage/' . $siteSettings['logo']) }}" alt="{{ config('app.name', 'Uzar Digital') }}" class="h-10 sm:h-12 w-auto object-contain">
                        @else
                            @if($siteMode === 'service' || $siteMode === 'corporate')
                                <img src="{{ asset('images/logo-white.svg') }}" alt="{{ config('app.name', 'Uzar Digital') }}" class="h-10 sm:h-12 w-auto">
                            @else
                                <img src="{{ asset('images/logo.svg') }}" alt="{{ config('app.name', 'Uzar Digital') }}" class="h-10 sm:h-12 w-auto">
                            @endif
                        @endif
                    </a>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden lg:flex items-center space-x-1 xl:space-x-3">
                    @if($siteMode === 'corporate' || $siteMode === 'service')
                        <a href="{{ route('projects.index') }}" class="studio-nav-link">Projelerimiz</a>
                        <a href="{{ url('/#hizmetler') }}" class="studio-nav-link">Hizmetlerimiz</a>
                        <a href="{{ route('page.show', 'hakkimizda') }}" class="studio-nav-link">Hakkımızda</a>
                        <a href="{{ route('blog.index') }}" class="studio-nav-link">Blog &amp; Rehber</a>
                        <a href="{{ route('contact') }}" class="studio-nav-link">İletişim</a>
                        <a href="{{ route('service.create') }}" class="studio-cta-btn">
                            <span>Teklif Al</span>
                            <i class="fas fa-arrow-right text-[10px]"></i>
                        </a>
                    @else
                        @php
                            $menuCategories = \App\Models\Category::where('is_active', true)->orderBy('sort_order')->take(4)->get();
                        @endphp
                        @foreach($menuCategories as $menuCat)
                            <a href="{{ route('category.show', $menuCat->slug) }}" class="text-gray-700 hover:text-theme-primary px-3 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors whitespace-nowrap">{{ $menuCat->name }}</a>
                        @endforeach
                        <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-theme-primary px-3 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors whitespace-nowrap">Ürünler</a>
                        <a href="{{ route('blog.index') }}" class="text-gray-700 hover:text-theme-primary px-3 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors whitespace-nowrap">Blog &amp; Rehber</a>
                        <a href="{{ route('order.track') }}" class="text-theme-primary bg-theme-light px-3 py-2 rounded-xl font-black text-xs sm:text-sm transition-colors whitespace-nowrap">
                            <i class="fas fa-truck mr-1"></i> Takip
                        </a>
                    @endif
                </div>

                <!-- Sağ Alan: Hesap, Sepet & Mobil Buton -->
                <div class="flex items-center gap-2 sm:gap-3">
                    @auth
                        @if(auth()->user()->is_admin || in_array(auth()->user()->role, ['admin', 'superadmin']))
                            <a href="{{ route('dashboard') }}" class="hidden sm:flex items-center gap-2 p-2 px-3.5 bg-slate-900 hover:bg-slate-800 text-white rounded-2xl text-xs font-black transition-all shadow-md">
                                <i class="fas fa-shield-alt text-amber-400"></i>
                                <span>Yönetim Paneli</span>
                            </a>
                        @else
                            <a href="{{ route('customer.account') }}" class="hidden sm:flex items-center gap-2 p-2 px-3.5 bg-purple-50 hover:bg-purple-100 text-purple-900 rounded-2xl border border-purple-200 text-xs font-black transition-all shadow-2xs">
                                <i class="fas fa-ticket-alt text-purple-600"></i>
                                <span>Hesabım &amp; Kuponlarım</span>
                            </a>
                        @endif
                    @else
                        @if($siteMode === 'ecommerce' || config('app.enable_customer_registration', false))
                            <a href="{{ route('login') }}" class="hidden sm:flex items-center gap-1.5 p-2 px-3 bg-gray-50 hover:bg-gray-100 text-gray-700 rounded-2xl border border-gray-200 text-xs font-bold transition-all">
                                <i class="fas fa-user-circle text-gray-500"></i>
                                <span>Giriş</span>
                            </a>
                        @endif
                    @endauth

                    @if($siteMode === 'ecommerce')
                    <!-- Sepet İkonu -->
                    <a href="{{ route('cart.index') }}" aria-label="Alışveriş Sepetim" title="Alışveriş Sepeti" class="relative p-2.5 bg-gray-50 hover:bg-theme-light text-gray-700 hover:text-theme-primary rounded-2xl border border-gray-200/80 transition-all flex items-center justify-center">
                        <i class="fas fa-shopping-cart text-lg"></i>
                        @php $cartCount = count(session()->get('cart', [])); @endphp
                        @if($cartCount > 0)
                            <span class="absolute -top-1.5 -right-1.5 inline-flex items-center justify-center px-2 py-0.5 text-[11px] font-black text-white bg-theme-primary rounded-full shadow-md">{{ $cartCount }}</span>
                        @endif
                    </a>
                    @endif

                    <!-- Mobil Hamburger Butonu -->
                    <button type="button" @click="mobileOpen = !mobileOpen"
                        class="inline-flex lg:hidden items-center justify-center p-2.5 rounded-2xl text-slate-300 bg-slate-900 hover:bg-slate-800 border border-slate-800 focus:outline-none transition" aria-label="Menü">
                        <i x-show="!mobileOpen" class="fas fa-bars text-lg"></i>
                        <i x-show="mobileOpen" class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- 🔍 Alt Arama Çubuğu Bandı (E-Ticaret Modunda Açılır) -->
        @if($siteMode === 'ecommerce')
        <div class="bg-gray-50/90 border-t border-b border-gray-200/70 py-3 px-4 sm:px-6 lg:px-8 shadow-inner">
            <div class="max-w-7xl mx-auto">
                <form action="{{ route('products.index') }}" method="GET" class="w-full max-w-3xl mx-auto">
                    <div class="relative flex items-center shadow-sm rounded-2xl group focus-within:shadow-md transition-shadow">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Ürün veya kategori ara..."
                            class="w-full pl-11 pr-24 py-2.5 sm:py-3 rounded-2xl border border-gray-300 bg-white text-xs sm:text-sm font-medium shadow-sm focus:outline-none focus:ring-2 focus:ring-theme-primary focus:border-theme-primary transition-all">
                        <div class="absolute left-4 text-gray-400 group-focus-within:text-theme-primary transition-colors">
                            <i class="fas fa-search text-sm"></i>
                        </div>
                        <button type="submit" class="absolute right-1.5 bg-theme-primary hover:bg-theme-primary-hover text-white font-black text-xs px-5 py-2 rounded-xl shadow transition-all transform active:scale-95">
                            Ara
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif

        <!-- Mobile Menu Panel (Açılır Çekmece) -->
        <div x-show="mobileOpen" x-transition x-cloak class="lg:hidden bg-slate-950 border-b border-slate-800 shadow-2xl" style="background-color: #020617 !important; border-bottom: 1px solid rgba(30, 41, 59, 0.8) !important;">
            <div class="px-4 py-4 space-y-1.5">
                @auth
                    @if(auth()->user()->is_admin || in_array(auth()->user()->role, ['admin', 'superadmin']))
                        <a href="{{ route('dashboard') }}" class="block px-3 py-2.5 rounded-xl text-sm font-black text-white bg-slate-900 hover:bg-slate-800 border border-slate-800 transition-colors">
                            <i class="fas fa-shield-alt text-amber-400 mr-2"></i> Yönetim Paneli (Admin)
                        </a>
                    @else
                        <a href="{{ route('customer.account') }}" class="block px-3 py-2.5 rounded-xl text-sm font-black text-purple-400 bg-purple-950/40 hover:bg-purple-900/50 border border-purple-800/40 transition-colors">
                            <i class="fas fa-ticket-alt mr-2"></i> Hesabım &amp; Kuponlarım
                        </a>
                    @endif
                @else
                    @if($siteMode === 'ecommerce' || config('app.enable_customer_registration', false))
                    <div class="grid grid-cols-2 gap-2 pb-2 mb-2 border-b border-slate-800">
                        <a href="{{ route('login') }}" class="text-center px-3 py-2 rounded-xl text-xs font-bold text-slate-300 bg-slate-900 hover:bg-slate-800 transition-colors">
                            <i class="fas fa-sign-in-alt mr-1"></i> Giriş Yap
                        </a>
                        <a href="{{ route('register') }}" class="text-center px-3 py-2 rounded-xl text-xs font-black text-white bg-indigo-600 hover:bg-indigo-700 transition-colors shadow-xs">
                            <i class="fas fa-gift mr-1"></i> Üye Ol
                        </a>
                    </div>
                    @endif
                @endauth
                @if($siteMode === 'corporate' || $siteMode === 'service')
                    <a href="{{ route('projects.index') }}" class="block px-3.5 py-2.5 rounded-xl text-sm font-bold text-slate-200 hover:bg-slate-900 hover:text-indigo-400 transition-colors">Projelerimiz &amp; Portföy</a>
                    <a href="{{ url('/#hizmetler') }}" class="block px-3.5 py-2.5 rounded-xl text-sm font-bold text-slate-200 hover:bg-slate-900 hover:text-indigo-400 transition-colors">Hizmetlerimiz</a>
                    <a href="{{ route('page.show', 'hakkimizda') }}" class="block px-3.5 py-2.5 rounded-xl text-sm font-bold text-slate-200 hover:bg-slate-900 hover:text-indigo-400 transition-colors">Hakkımızda</a>
                    <a href="{{ route('blog.index') }}" class="block px-3.5 py-2.5 rounded-xl text-sm font-bold text-slate-200 hover:bg-slate-900 hover:text-indigo-400 transition-colors">Blog &amp; Rehber</a>
                    <a href="{{ route('contact') }}" class="block px-3.5 py-2.5 rounded-xl text-sm font-bold text-slate-200 hover:bg-slate-900 hover:text-indigo-400 transition-colors">İletişim</a>
                    <a href="{{ route('service.create') }}" class="block px-4 py-3 rounded-xl text-sm font-black text-white bg-indigo-600 hover:bg-indigo-500 transition-all text-center mt-3 shadow-lg shadow-indigo-600/30">
                        Proje Teklifi Al
                    </a>
                @else
                    @php $menuCategories2 = \App\Models\Category::where('is_active', true)->orderBy('sort_order')->take(6)->get(); @endphp
                    @foreach($menuCategories2 as $menuCat)
                        <a href="{{ route('category.show', $menuCat->slug) }}" class="block px-3 py-2.5 rounded-xl text-sm font-bold text-slate-200 hover:bg-slate-900 hover:text-indigo-400 transition-colors">{{ $menuCat->name }}</a>
                    @endforeach
                    <a href="{{ route('blog.index') }}" class="block px-3 py-2.5 rounded-xl text-sm font-bold text-slate-200 hover:bg-slate-900 hover:text-indigo-400 transition-colors">Blog &amp; Rehber</a>
                    <a href="{{ route('service.create') }}" class="block px-3 py-2.5 rounded-xl text-sm font-black text-emerald-400 bg-emerald-950/40 hover:bg-emerald-900/50 transition-colors">
                        <i class="fas fa-wrench mr-2"></i> Servis &amp; Montaj Randevusu
                    </a>
                    <a href="{{ route('order.track') }}" class="block px-3 py-2.5 rounded-xl text-sm font-black text-indigo-400 bg-indigo-950/40 hover:bg-indigo-900/50 transition-colors">
                        <i class="fas fa-truck mr-2"></i> Sipariş Takibi
                    </a>
                    <a href="{{ route('districts.index') }}" class="block px-3 py-2.5 rounded-xl text-sm font-bold text-slate-200 hover:bg-slate-900 hover:text-indigo-400 transition-colors">
                        <i class="fas fa-map-marker-alt text-indigo-400 mr-2"></i> Hizmet Bölgelerimiz (39 İlçe)
                    </a>
                    <a href="{{ route('contact') }}" class="block px-3 py-2.5 rounded-xl text-sm font-bold text-slate-300 hover:bg-slate-900 hover:text-indigo-400 transition-colors">İletişim &amp; Adres</a>
                @endif
            </div>
        </div>
    </header>

    <!-- Ana İçerik -->
    <main class="flex-grow overflow-x-hidden w-full max-w-full">
        {{ $slot }}
    </main>

    <!-- Footer (Ultra Sade Modern Stüdyo Footer) -->
    <footer class="bg-slate-950 text-white mt-16 border-t border-slate-900">
        <div class="max-w-7xl mx-auto pt-12 pb-8 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-10">
                <!-- Col 1: Brand -->
                <div class="col-span-2 md:col-span-1">
                    <a href="/" class="inline-block mb-3">
                        @if(!empty($siteSettings['logo']))
                            <img src="{{ asset('storage/' . $siteSettings['logo']) }}" alt="{{ config('app.name') }}" class="h-8 brightness-0 invert">
                        @else
                            <img src="{{ asset('images/logo-white.svg') }}" alt="{{ config('app.name', 'Uzar Digital') }}" class="h-8 w-auto">
                        @endif
                    </a>
                    <p class="text-slate-400 text-xs leading-relaxed max-w-xs">
                        Mobil oyun, uygulama ve kurumsal web yazılım stüdyosu.
                    </p>
                </div>

                <!-- Col 2: Hızlı Linkler -->
                <div>
                    <h3 class="text-xs font-black uppercase tracking-wider text-slate-300 mb-3">Hızlı Linkler</h3>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('projects.index') }}" class="text-slate-400 hover:text-white transition-colors">Projelerimiz</a></li>
                        <li><a href="{{ url('/#hizmetler') }}" class="text-slate-400 hover:text-white transition-colors">Hizmetlerimiz</a></li>
                        <li><a href="{{ route('blog.index') }}" class="text-slate-400 hover:text-white transition-colors">Blog &amp; Rehber</a></li>
                        <li><a href="{{ route('service.create') }}" class="text-indigo-400 hover:text-indigo-300 font-semibold transition-colors">Teklif Al &rarr;</a></li>
                    </ul>
                </div>

                <!-- Col 3: Kurumsal & Yasal -->
                <div>
                    <h3 class="text-xs font-black uppercase tracking-wider text-slate-300 mb-3">Kurumsal</h3>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('page.show', 'hakkimizda') }}" class="text-slate-400 hover:text-white transition-colors">Hakkımızda</a></li>
                        <li><a href="{{ route('page.show', 'kvkk-aydinlatma-metni') }}" class="text-slate-400 hover:text-white transition-colors">KVKK Aydınlatma</a></li>
                        <li><a href="{{ route('page.show', 'gizlilik-ve-cerez-politikasi') }}" class="text-slate-400 hover:text-white transition-colors">Gizlilik &amp; Çerez</a></li>
                        <li><a href="{{ route('contact') }}" class="text-slate-400 hover:text-white transition-colors">İletişim</a></li>
                    </ul>
                </div>

                <!-- Col 4: İletişim -->
                <div class="col-span-2 md:col-span-1">
                    <h3 class="text-xs font-black uppercase tracking-wider text-slate-300 mb-3">İletişim</h3>
                    <ul class="space-y-2.5 text-xs text-slate-400">
                        @if(!empty($siteSettings['phone']))
                        <li>
                            <a href="tel:{{ $siteSettings['phone'] }}" class="hover:text-white transition-colors flex items-center gap-2">
                                <i class="fas fa-phone text-[11px] text-indigo-400"></i>
                                <span>{{ $siteSettings['phone'] }}</span>
                            </a>
                        </li>
                        @endif
                        @if(!empty($siteSettings['email']))
                        <li>
                            <!--email_off-->
                            <a href="mailto:{{ $siteSettings['email'] }}" class="hover:text-white transition-colors flex items-center gap-2">
                                <i class="fas fa-envelope text-[11px] text-indigo-400"></i>
                                <span>{{ $siteSettings['email'] }}</span>
                            </a>
                            <!--/email_off-->
                        </li>
                        @endif
                        @if(!empty($siteSettings['address']))
                        <li class="flex items-start gap-2">
                            <i class="fas fa-map-marker-alt text-[11px] text-indigo-400 mt-0.5 shrink-0"></i>
                            <span>{{ $siteSettings['address'] }}</span>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>

            <!-- Bottom Bar (Minimal & Sade) -->
            <div class="border-t border-slate-900 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
                <span>&copy; {{ date('Y') }} {{ config('app.name', 'Uzar Digital') }}. Tüm hakları saklıdır.</span>
                <div class="flex items-center gap-4 text-slate-400">
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteSettings['whatsapp'] ?? '905321112233') }}?text={{ urlencode('Merhaba, Uzar Digital ile iletişime geçmek istiyorum.') }}" target="_blank" class="hover:text-emerald-400 transition-colors flex items-center gap-1.5">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </a>
                    <span>&bull;</span>
                    <a href="{{ route('contact') }}" class="hover:text-white transition-colors">Bize Ulaşın</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- 🌟 YÜZEN İLETİŞİM & HIZLI ERİŞİM DOKU (WhatsApp, Telefon Arama & En Üste Çık) -->
    @if(!request()->routeIs('arimo'))
        @php
            $rawPhone = $siteSettings['phone'] ?? '0212 909 42 10';
            $cleanPhone = preg_replace('/[^0-9]/', '', $rawPhone);
            $rawWhatsApp = $siteSettings['whatsapp'] ?? '905321112233';
            $cleanWhatsApp = preg_replace('/[^0-9]/', '', $rawWhatsApp);
            $waMessage = urlencode('Merhaba, Uzar Digital ile mobil oyun / yazılım geliştirme projemiz hakkında görüşmek istiyorum.');
        @endphp

        <div x-data="{ showTopBtn: false }" 
             @scroll.window="showTopBtn = (window.pageYOffset > 300)"
             class="fixed bottom-5 right-5 sm:bottom-6 sm:right-6 z-50 flex flex-col items-end gap-3 select-none">
            
            <!-- 🔝 En Üste Çık Butonu (Aşağı kaydırınca görünür) -->
            <button type="button"
                    x-show="showTopBtn"
                    x-cloak
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-3 scale-90"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                    x-transition:leave-end="opacity-0 translate-y-3 scale-90"
                    @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                    title="Sayfa Başına Dön"
                    aria-label="Sayfa Başına Dön"
                    class="flex items-center justify-center w-11 h-11 rounded-full bg-slate-900/95 hover:bg-slate-800 text-slate-300 hover:text-white border border-slate-700/80 hover:border-slate-500 shadow-xl shadow-black/50 backdrop-blur-md transition-all duration-200 transform hover:scale-105 active:scale-95 cursor-pointer">
                <i class="fas fa-arrow-up text-sm font-bold text-slate-300 group-hover:text-cyan-400 transition-colors"></i>
            </button>

            <!-- 📞 YÜZEN TELEFONLA ARAMA BUTONU (Site Renkleriyle Uyumlu: Lüks Koyu Slate + İndigo Vurgu) -->
            <a href="tel:{{ $cleanPhone }}" 
               title="Bizi Arayın: {{ $rawPhone }}"
               aria-label="Telefonla Arayın: {{ $rawPhone }}"
               class="group relative flex items-center justify-center w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-slate-900/95 hover:bg-indigo-600 text-indigo-400 hover:text-white border-2 border-indigo-500/50 hover:border-indigo-400 shadow-2xl shadow-indigo-950/60 backdrop-blur-md transition-all duration-300 transform hover:scale-110 active:scale-95 cursor-pointer">
                <i class="fas fa-phone text-lg sm:text-xl group-hover:scale-110 transition-transform"></i>
                
                <!-- Masaüstü Açılır Bilgi Etiketi -->
                <span class="hidden sm:block absolute right-full mr-3.5 top-1/2 -translate-y-1/2 bg-slate-950/95 text-white border border-slate-800 text-xs font-bold px-3 py-1.5 rounded-xl shadow-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none whitespace-nowrap">
                    Hemen Arayın: {{ $rawPhone }}
                </span>
            </a>

            <!-- 💬 YÜZEN WHATSAPP BUTONU (Site Renkleriyle Uyumlu: Koyu Slate + Zümrüt Vurgu) -->
            <a href="https://wa.me/{{ $cleanWhatsApp }}?text={{ $waMessage }}" 
               target="_blank" 
               rel="noopener noreferrer"
               title="WhatsApp'tan Yazın"
               aria-label="WhatsApp Destek Hattı"
               class="group relative flex items-center justify-center w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-slate-900/95 hover:bg-emerald-600 text-emerald-400 hover:text-white border-2 border-emerald-500/50 hover:border-emerald-400 shadow-2xl shadow-emerald-950/60 backdrop-blur-md transition-all duration-300 transform hover:scale-110 active:scale-95 cursor-pointer">
                <i class="fab fa-whatsapp text-2xl sm:text-3xl group-hover:scale-110 transition-transform"></i>
                
                <!-- Masaüstü Açılır Bilgi Etiketi -->
                <span class="hidden sm:block absolute right-full mr-3.5 top-1/2 -translate-y-1/2 bg-slate-950/95 text-white border border-slate-800 text-xs font-bold px-3 py-1.5 rounded-xl shadow-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none whitespace-nowrap">
                    WhatsApp'tan Yazın
                </span>
            </a>

        </div>
    @endif

    <!-- Yapay Zeka Asistanı (Sadece E-Ticaret Modunda) -->
    @if($siteMode === 'ecommerce' && !request()->routeIs('arimo'))
        @php
            $aiName = $siteSettings['ai_name'] ?? 'Danışman AI';
            $aiSubtitle = $siteSettings['ai_subtitle'] ?? 'Doğru seçimi 30 sn\'de bulun';
        @endphp
        <div class="fixed bottom-6 left-6 z-40">
            <a href="{{ url('/arimo') }}" 
               aria-label="{{ $aiName }}" 
               title="{{ $aiName }}"
               class="group flex items-center gap-2.5 sm:gap-3 bg-gradient-to-r from-slate-900 via-gray-900 to-slate-900 text-white p-2.5 sm:px-4 sm:py-3 rounded-2xl shadow-2xl hover:scale-105 transition-all duration-300 border border-white/20">
                <div class="relative">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-theme-primary text-white flex items-center justify-center text-xl shadow-md">
                        <i class="fas fa-robot"></i>
                    </div>
                    <span class="absolute -top-1 -right-1 w-3 h-3 bg-emerald-400 border-2 border-slate-900 rounded-full animate-pulse"></span>
                </div>
                <div class="flex flex-col text-left">
                    <div class="flex items-center gap-1.5">
                        <span class="font-black text-xs sm:text-sm text-white tracking-wide">{{ $aiName }}</span>
                        <span class="text-[9px] bg-theme-light text-theme-primary font-bold px-1.5 py-0.5 rounded-md">AI</span>
                    </div>
                    <span class="text-[10px] text-gray-300 font-medium whitespace-nowrap">
                        {{ $aiSubtitle }}
                    </span>
                </div>
            </a>
        </div>
    @endif

    <!-- Şans Çarkı (Sadece E-Ticaret Modunda) -->
    @if($siteMode === 'ecommerce')
    <x-lucky-wheel />
    @endif

    <!-- 🍪 KVKK ÇEREZ AÇIK RIZA BANNERI & İSPAT KÜTÜĞÜ -->
    <x-cookie-banner />

    <!-- 🎯 Otomatik WhatsApp & Telefon Tıklama Google Ads Dönüşüm Takipçisi -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            window.dataLayer = window.dataLayer || [];
            if (typeof window.gtag !== 'function') {
                window.gtag = function () { window.dataLayer.push(arguments); };
            }

            document.addEventListener('click', function (e) {
                var link = e.target.closest('a');
                if (!link || !link.href) return;

                var href = link.href.toLowerCase();
                var isWhatsApp = href.includes('wa.me') || href.includes('whatsapp.com') || href.includes('api.whatsapp.com');
                var isPhone = href.startsWith('tel:');

                if (isWhatsApp || isPhone) {
                    // 1. Google Ads Doğrudan Dönüşüm Gönder
                    window.gtag('event', 'conversion', {
                        'send_to': 'AW-307666873/stSeCJX98sEbELm_2pIB',
                        'event_category': isWhatsApp ? 'WhatsApp' : 'Telefon',
                        'event_label': isWhatsApp ? 'WhatsApp Tıklaması' : 'Telefon Araması'
                    });

                    // 2. DataLayer Etkinliği Fırlat (GTM & GA4 için)
                    window.dataLayer.push({
                        'event': isWhatsApp ? 'wp_tiklandi' : 'tel_tiklandi',
                        'conversion_type': isWhatsApp ? 'whatsapp' : 'phone',
                        'click_url': link.href
                    });
                }
            }, true);
        });
    </script>
</body>
</html>
