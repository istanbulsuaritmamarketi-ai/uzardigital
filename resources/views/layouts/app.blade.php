<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Uzar Digital') }} | Yönetim Paneli</title>

        <!-- Standalone Desktop App / PWA Meta -->
        <link rel="manifest" href="{{ asset('manifest.json') }}">
        <meta name="theme-color" content="#4f46e5">
        <meta name="mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
        <meta name="apple-mobile-web-app-title" content="Uzar Digital">

        <!-- Favicon -->
        @if(!empty($siteSettings['favicon']))
            <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . $siteSettings['favicon']) }}">
            <link rel="shortcut icon" type="image/x-icon" href="{{ asset('storage/' . $siteSettings['favicon']) }}">
        @elseif(!empty($siteSettings['logo']))
            <link rel="icon" href="{{ asset('storage/' . $siteSettings['logo']) }}">
            <link rel="shortcut icon" href="{{ asset('storage/' . $siteSettings['logo']) }}">
        @else
            <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
            <link rel="shortcut icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        @endif

        <!-- Fonts & Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Dynamic Theme CSS Variables -->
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
            .border-theme-primary { border-color: var(--color-primary) !important; }
            .bg-theme-light { background-color: var(--color-primary-light) !important; }
            .ring-theme-primary:focus { --tw-ring-color: var(--color-primary) !important; }
            body { 
                font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
                font-size: 14px;
            }
        </style>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-gray-900 bg-slate-100 flex h-screen overflow-hidden" x-data="{ open: false }">
        
        <!-- Mobile Sidebar Overlay -->
        <div x-show="open" @click="open = false" class="fixed inset-0 bg-black/60 backdrop-blur-xs z-30 lg:hidden" style="display: none;"></div>

        <!-- Sidebar -->
        @include('layouts.navigation')

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
            
            <!-- Modern Header (Top bar) -->
            <header class="bg-white sticky top-0 z-20 border-b border-gray-200 px-4 sm:px-6 py-2.5 shadow-xs">
                <div class="flex items-center justify-between gap-4">
                    
                    <!-- Left: Header / Breadcrumb -->
                    <div class="flex items-center gap-3 min-w-0">
                        <!-- Mobile Hamburger Button -->
                        <button @click="open = ! open" class="lg:hidden p-1.5 rounded-lg text-gray-500 hover:text-gray-900 hover:bg-gray-100 focus:outline-none transition">
                            <i class="fas fa-bars text-base"></i>
                        </button>

                        @isset($header)
                            <div class="min-w-0">
                                {{ $header }}
                            </div>
                        @else
                            <h1 class="text-sm font-bold text-gray-900 tracking-tight truncate">
                                {{ config('app.name', 'Uzar Digital') }}
                            </h1>
                        @endisset
                    </div>

                    <!-- Right: Quick Status & Actions -->
                    <div class="flex items-center gap-2 shrink-0">
                        
                        <!-- Aktif Mod Rozeti -->
                        @if($siteMode === 'core')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold uppercase tracking-wider bg-indigo-50 text-indigo-700 border border-indigo-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 animate-pulse"></span>
                                Master Engine (Nötr)
                            </span>
                        @elseif($siteMode === 'service')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold uppercase tracking-wider bg-cyan-50 text-cyan-800 border border-cyan-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-cyan-500 animate-pulse"></span>
                                Stüdyo &amp; Yazılım
                            </span>
                        @elseif($siteMode === 'corporate')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                Kurumsal Mod
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                E-Ticaret
                            </span>
                        @endif

                        <!-- Tema Rozeti -->
                        <span class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-theme-light text-theme-primary border border-theme-primary/20">
                            <span class="w-1.5 h-1.5 rounded-full bg-theme-primary"></span>
                            {{ $currentTheme['name'] ?? 'Aktif Tema' }}
                        </span>

                        <!-- Siteyi Önizle / Görüntüle Butonu -->
                        <a href="{{ url('/') }}" target="_blank" 
                           class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-900 hover:bg-slate-800 text-white shadow-xs transition"
                           title="Sitenin canlı ön yüzünü yeni sekmede aç">
                            <span>Siteye Git</span>
                            <i class="fas fa-external-link-alt text-[9px] text-gray-300"></i>
                        </a>

                    </div>
                </div>
            </header>

            <!-- Main Page Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-50 p-4 sm:p-6 lg:p-8">
                
                <!-- Otomatik Flash Mesajları (Başarı & Hata) -->
                @if(session('success'))
                    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl p-4 shadow-xs flex items-center justify-between gap-3 text-xs font-bold animate-fadeIn">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-emerald-600 text-base"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-800 rounded-2xl p-4 shadow-xs flex items-center justify-between gap-3 text-xs font-bold animate-fadeIn">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-exclamation-triangle text-red-600 text-base"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                {{ $slot }}
            </main>

        </div>
    </body>
</html>
