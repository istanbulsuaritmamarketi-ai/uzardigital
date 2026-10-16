<x-frontend-layout 
    :title="'Mühendislik & Yazılım Blogu - ' . config('app.name', 'Uzar Digital')" 
    description="Mobil oyun geliştirme, iOS & Android optimizasyonu, mikroservis mimarileri ve modern SaaS yazılımları hakkında teknik rehberler.">
    
    <!-- Bütünleşik Blog Alanı (Doğrudan Arka Plana Gömülü) -->
    <div class="relative bg-slate-950 text-white min-h-[75vh] py-12 sm:py-20 overflow-hidden">
        <!-- Arka Plan Ambient Işıkları -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-96 bg-gradient-to-b from-indigo-600/10 via-purple-600/5 to-transparent blur-3xl pointer-events-none -z-10"></div>
        <div class="absolute top-24 right-10 w-80 h-80 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Breadcrumb Gezinme -->
            <nav class="flex items-center gap-2 text-xs sm:text-sm text-slate-400 font-medium mb-6">
                <a href="/" class="hover:text-indigo-400 transition-colors">Ana Sayfa</a>
                <span class="text-slate-600">/</span>
                <span class="text-slate-200 font-semibold truncate">Blog &amp; Rehber</span>
            </nav>

            <div class="text-center max-w-3xl mx-auto mb-12">
                <h1 class="text-3xl sm:text-5xl font-black text-white tracking-tight leading-tight mb-3">Yazılım &amp; Oyun Mimarisi Blogu</h1>
                <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                    Oyun motorları optimizasyonu, mobil uygulama mimarileri, bulut altyapıları ve modern yazılım pratikleri hakkında teknik makaleler.
                </p>

                <!-- Arama Kutusu & Hızlı Etiketler -->
                <div class="mt-8 max-w-xl mx-auto">
                    <form action="{{ route('blog.index') }}" method="GET" class="relative flex items-center bg-slate-900/80 rounded-2xl shadow-2xl p-1.5 border border-slate-750">
                        <span class="pl-3.5 pr-2 text-slate-400">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Unity, iOS, Android, Flutter veya SaaS ara..."
                            class="w-full bg-transparent border-0 text-white placeholder-slate-400 text-xs sm:text-sm font-medium focus:ring-0 py-2">
                        <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-black transition-all flex items-center gap-1.5 shadow-md flex-shrink-0 cursor-pointer">
                            <i class="fas fa-search text-[11px]"></i>
                            <span>Ara</span>
                        </button>
                    </form>

                    <!-- Popüler Arama Önerileri -->
                    <div class="mt-3 flex items-center justify-center flex-wrap gap-1.5 text-xs text-slate-300">
                        <span class="font-semibold text-slate-400 mr-1"><i class="fas fa-code text-indigo-400"></i> Konular:</span>
                        <a href="{{ route('blog.index', ['search' => 'Unity']) }}" class="px-2.5 py-0.5 rounded-full bg-white/10 hover:bg-white/20 text-white transition-colors">Unity</a>
                        <a href="{{ route('blog.index', ['search' => 'Mobil']) }}" class="px-2.5 py-0.5 rounded-full bg-white/10 hover:bg-white/20 text-white transition-colors">Mobil App</a>
                        <a href="{{ route('blog.index', ['search' => 'SaaS']) }}" class="px-2.5 py-0.5 rounded-full bg-white/10 hover:bg-white/20 text-white transition-colors">SaaS Mimari</a>
                        <a href="{{ route('blog.index', ['search' => 'Cross-Platform']) }}" class="px-2.5 py-0.5 rounded-full bg-white/10 hover:bg-white/20 text-white transition-colors">Cross-Platform</a>
                    </div>
                </div>
            </div>

            @if(request('search'))
                <div class="mb-8 flex items-center justify-between">
                    <p class="text-slate-300 text-sm">
                        "<strong>{{ request('search') }}</strong>" için arama sonuçları ({{ $posts->total() }} makale bulundu)
                    </p>
                    <a href="{{ route('blog.index') }}" class="text-indigo-400 text-sm font-bold hover:text-cyan-400 hover:underline flex items-center gap-1">
                        <i class="fas fa-times-circle"></i> Aramayı Temizle
                    </a>
                </div>
            @endif

            @if($posts->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($posts as $post)
                        <article class="bg-slate-900/90 rounded-3xl shadow-xl border border-slate-800 overflow-hidden hover:border-indigo-500/50 hover:shadow-indigo-500/10 transition-all duration-300 flex flex-col group">
                            <a href="{{ route('blog.show', $post->slug) }}" class="block relative aspect-[16/9] overflow-hidden bg-slate-950">
                                @if($post->image)
                                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-slate-900 to-indigo-950 flex items-center justify-center text-indigo-400">
                                        <i class="fas fa-terminal text-4xl opacity-60"></i>
                                    </div>
                                @endif
                                <div class="absolute top-3 right-3 bg-slate-900/90 backdrop-blur-sm text-slate-200 text-xs font-semibold px-2.5 py-1 rounded-full shadow-sm flex items-center gap-1 border border-slate-700">
                                    <i class="far fa-clock text-indigo-400"></i> {{ $post->estimated_reading_time }} dk okuma
                                </div>
                            </a>

                            <div class="p-6 flex-1 flex flex-col justify-between">
                                <div>
                                    <div class="text-xs text-slate-400 mb-2 flex items-center gap-3">
                                        <span><i class="far fa-calendar-alt mr-1 text-indigo-400"></i> {{ $post->created_at->translatedFormat('d F Y') }}</span>
                                        <span><i class="far fa-eye mr-1 text-cyan-400"></i> {{ $post->views_count }} okuma</span>
                                    </div>

                                    <h2 class="text-lg font-bold text-white group-hover:text-indigo-400 transition-colors line-clamp-2 mb-2 leading-snug">
                                        <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                                    </h2>

                                    <p class="text-slate-300 text-sm line-clamp-3 mb-4 leading-relaxed font-normal">
                                        {{ $post->excerpt ?: Str::limit(strip_tags($post->content), 120) }}
                                    </p>
                                </div>

                                <div class="pt-4 border-t border-slate-800 flex items-center justify-between">
                                    <a href="{{ route('blog.show', $post->slug) }}" class="text-indigo-400 text-sm font-bold inline-flex items-center gap-1 group-hover:gap-2 hover:text-cyan-400 transition-all">
                                        Makaleyi İncele <i class="fas fa-arrow-right text-xs"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Sayfalama -->
                <div class="mt-12">
                    {{ $posts->links() }}
                </div>
            @else
                <div class="text-center py-16 bg-slate-900/80 rounded-3xl border border-slate-800 p-8 max-w-md mx-auto text-white">
                    <div class="w-16 h-16 bg-indigo-950 text-indigo-400 rounded-2xl flex items-center justify-center mx-auto mb-4 text-2xl border border-indigo-800/50">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <h3 class="text-base font-bold text-white">Aramanıza Uygun Makale Bulunamadı</h3>
                    <p class="text-xs text-slate-400 mt-1">Farklı anahtar kelimeler deneyebilir veya tüm makalelere dönebilirsiniz.</p>
                    <a href="{{ route('blog.index') }}" class="mt-4 inline-block px-5 py-2.5 bg-indigo-600 text-white text-xs font-bold rounded-xl hover:bg-indigo-500 transition">
                        Tüm Yazıları Gör
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-frontend-layout>
