<x-frontend-layout 
    :title="$page->title . ' - ' . config('app.name', 'Uzar Digital')" 
    :description="Str::limit(strip_tags($page->content), 155)">

    <!-- Bütünleşik Stüdyo Arka Planı (Bloksuz, Doğrudan Tuvale Gömülü) -->
    <div class="relative bg-slate-950 text-white min-h-[75vh] py-12 sm:py-20 overflow-hidden">
        <!-- Arka Plan Derinlik & Ambient Işıkları -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-96 bg-gradient-to-b from-indigo-600/10 via-purple-600/5 to-transparent blur-3xl pointer-events-none -z-10"></div>
        <div class="absolute top-24 right-10 w-80 h-80 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Breadcrumb Gezinme -->
            <nav class="flex items-center gap-2 text-xs sm:text-sm text-slate-400 font-medium mb-6">
                <a href="/" class="hover:text-indigo-400 transition-colors">Ana Sayfa</a>
                <span class="text-slate-600">/</span>
                <span class="text-slate-200 font-semibold truncate">{{ $page->title }}</span>
            </nav>

            <!-- Başlık Alanı -->
            <div class="pb-6 mb-8 border-b border-slate-800/80">
                <h1 class="text-3xl sm:text-5xl font-black text-white tracking-tight leading-tight">
                    {{ $page->title }}
                </h1>
            </div>
            
            <!-- Sayfa İçeriği - Doğrudan Arka Plana Gömülü -->
            <div class="prose prose-invert prose-indigo max-w-none text-slate-300 text-base sm:text-lg leading-relaxed space-y-6 font-normal">
                {!! $page->content !!}
            </div>

            <!-- Küçük & Sade İletişim Aksiyonu -->
            <div class="mt-12 pt-6 border-t border-slate-800/80 flex items-center justify-between gap-4 flex-wrap">
                <span class="text-xs text-slate-400">Projeniz hakkında görüşmek için:</span>
                <div class="flex items-center gap-2.5">
                    <a href="{{ route('contact') }}" class="px-3.5 py-1.5 bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs rounded-xl transition shadow-sm flex items-center gap-1.5">
                        <i class="far fa-envelope text-[11px]"></i>
                        <span>İletişime Geçin</span>
                    </a>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteSettings['whatsapp'] ?? '905321112233') }}?text={{ urlencode('Merhaba, ' . $page->title . ' sayfası üzerinden iletişime geçiyorum.') }}" target="_blank" class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs rounded-xl transition shadow-sm flex items-center gap-1.5">
                        <i class="fab fa-whatsapp text-xs"></i>
                        <span>WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-frontend-layout>
