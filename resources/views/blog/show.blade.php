<x-frontend-layout 
    :title="$post->title . ' - ' . config('app.name', 'Uzar Digital')" 
    :description="$post->meta_description ?: Str::limit(strip_tags($post->content), 155)"
    :image="$post->image ? asset('storage/' . $post->image) : null"
    ogType="article">
    <!-- Google Schema (BlogPosting JSON-LD) -->
    @php
        $blogSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $post->title,
            'image' => $post->image ? asset('storage/' . $post->image) : null,
            'datePublished' => $post->created_at->toIso8601String(),
            'dateModified' => $post->updated_at->toIso8601String(),
            'author' => [
                '@type' => 'Organization',
                'name' => config('app.name', 'Uzar Digital')
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => config('app.name', 'Uzar Digital')
            ],
            'description' => $post->meta_description ?: Str::limit(strip_tags($post->content), 160)
        ];
    @endphp
    <script type="application/ld+json">
    {!! json_encode($blogSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>

    <!-- Bütünleşik Makale Alanı (Doğrudan Arka Plana Gömülü) -->
    <div class="relative bg-slate-950 py-10 sm:py-16 text-white min-h-[75vh] overflow-hidden">
        <!-- Arka Plan Ambient Işıkları -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-96 bg-gradient-to-b from-indigo-600/10 via-purple-600/5 to-transparent blur-3xl pointer-events-none -z-10"></div>
        <div class="absolute top-24 right-10 w-80 h-80 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Breadcrumb Gezinme -->
            <nav class="flex text-xs sm:text-sm text-slate-400 font-medium overflow-x-auto whitespace-nowrap mb-6">
                <a href="{{ route('home') }}" class="hover:text-indigo-400 transition-colors">Ana Sayfa</a>
                <span class="mx-2 text-slate-600">/</span>
                <a href="{{ route('blog.index') }}" class="hover:text-indigo-400 transition-colors">Teknoloji Blogu</a>
                <span class="mx-2 text-slate-600">/</span>
                <span class="text-slate-200 truncate font-semibold">{{ $post->title }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

                <!-- Sol Ana Makale -->
                <main class="lg:col-span-8">
                    <article>
                        <!-- Başlık & Meta -->
                        <header class="mb-8">
                            <div class="flex items-center gap-3 text-xs sm:text-sm text-slate-400 mb-3 flex-wrap">
                                <span class="bg-indigo-500/10 text-indigo-400 font-semibold px-2.5 py-0.5 rounded-full border border-indigo-500/20">
                                    <i class="fas fa-code mr-1 text-xs"></i> Yazılım &amp; Oyun Mühendisliği
                                </span>
                                <span><i class="far fa-calendar-alt mr-1 text-indigo-400"></i> {{ $post->created_at->translatedFormat('d F Y') }}</span>
                                <span><i class="far fa-clock mr-1 text-cyan-400"></i> {{ $post->estimated_reading_time }} dk okuma</span>
                                <span><i class="far fa-eye mr-1 text-slate-400"></i> {{ $post->views_count }} görüntülenme</span>
                            </div>

                            <h1 class="text-2xl sm:text-4xl font-extrabold text-white leading-tight mb-4">
                                {{ $post->title }}
                            </h1>

                            @if($post->excerpt)
                                <p class="text-base sm:text-lg text-slate-300 leading-relaxed font-medium bg-slate-900/90 p-4 rounded-xl border-l-4 border-indigo-500 border border-slate-800">
                                    {{ $post->excerpt }}
                                </p>
                            @endif
                        </header>

                        <!-- Kapak Görseli -->
                        @if($post->image)
                            <div class="mb-8 rounded-2xl overflow-hidden shadow-xl aspect-[16/9] bg-slate-950 border border-slate-800">
                                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                            </div>
                        @endif

                        <!-- İçerik -->
                        <div class="prose prose-invert max-w-none text-slate-300 leading-relaxed space-y-4 font-normal">
                            {!! $post->content !!}
                        </div>

                        <!-- Sosyal Paylaşım & CTA -->
                        <div class="mt-12 pt-6 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4 bg-slate-900 p-6 rounded-2xl border border-slate-800">
                            <div>
                                <h4 class="font-bold text-white text-sm">Bu makaleyi paylaşın:</h4>
                                <p class="text-xs text-slate-400">Geliştirici ekibiniz ve iş ortaklarınızla teknik bilgiyi paylaşın.</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="https://api.whatsapp.com/send?text={{ urlencode($post->title . ' - ' . url()->current()) }}" target="_blank" class="w-10 h-10 rounded-full bg-emerald-600 hover:bg-emerald-500 text-white flex items-center justify-center transition-colors shadow-md" title="WhatsApp Paylaş">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" target="_blank" class="w-10 h-10 rounded-full bg-blue-700 hover:bg-blue-600 text-white flex items-center justify-center transition-colors shadow-md" title="LinkedIn Paylaş">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($post->title) }}" target="_blank" class="w-10 h-10 rounded-full bg-sky-500 hover:bg-sky-400 text-white flex items-center justify-center transition-colors shadow-md" title="Twitter Paylaş">
                                    <i class="fab fa-twitter"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Proje Başlatma CTA Kutusu -->
                        <div class="mt-8 bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 text-white p-6 sm:p-8 rounded-2xl shadow-xl flex flex-col sm:flex-row items-center justify-between gap-6 border border-slate-800">
                            <div>
                                <h3 class="text-xl font-bold mb-1 text-white">Mobil Oyun veya Uygulama Projeniz Mi Var?</h3>
                                <p class="text-slate-300 text-sm">Fikrinizi ölçeklenebilir, modern ve yayınlamaya hazır bir dijital ürüne dönüştürmek için hemen bizimle iletişime geçin.</p>
                            </div>
                            <div class="flex gap-3 whitespace-nowrap">
                                <a href="{{ route('service.create') }}" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-sm rounded-xl transition-colors shadow">
                                    Proje Teklifi Al
                                </a>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteSettings['whatsapp'] ?? '905321112233') }}?text={{ urlencode('Merhaba, yeni bir yazılım projesi için görüşmek istiyorum.') }}" target="_blank" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-sm rounded-xl transition-colors shadow flex items-center gap-1.5">
                                    <i class="fab fa-whatsapp"></i> WhatsApp
                                </a>
                            </div>
                        </div>
                    </article>
                </main>

                <!-- Sağ Kenar Çubuğu (Sidebar) -->
                <aside class="lg:col-span-4 space-y-8">
                    <!-- Blog Arama Kutusu -->
                    <div class="bg-slate-900 rounded-2xl p-5 border border-slate-800 shadow-xl text-white">
                        <h3 class="font-black text-white text-xs uppercase tracking-wider mb-3 flex items-center gap-2">
                            <i class="fas fa-search text-indigo-400"></i> Blogda Ara
                        </h3>
                        <form action="{{ route('blog.index') }}" method="GET" class="relative">
                            <input type="text" name="search" placeholder="Unity, iOS, SaaS, mimari ara..."
                                class="w-full text-xs py-2.5 pl-3.5 pr-10 border border-slate-700 rounded-xl bg-slate-950 text-white placeholder-slate-500 focus:ring-indigo-500 focus:border-indigo-500 font-medium">
                            <button type="submit" class="absolute right-1.5 top-1/2 -translate-y-1/2 w-7 h-7 bg-indigo-600 text-white rounded-lg flex items-center justify-center hover:bg-indigo-500 transition-colors cursor-pointer">
                                <i class="fas fa-search text-[10px]"></i>
                            </button>
                        </form>
                    </div>

                    <!-- Portföy & Projeler Kısayolu -->
                    <div class="bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 rounded-2xl p-6 text-white border border-slate-800 shadow-xl">
                        <div class="w-10 h-10 rounded-xl bg-indigo-600/30 text-indigo-400 flex items-center justify-center text-lg mb-3 border border-indigo-500/20">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <h3 class="font-extrabold text-white text-base mb-1">Geliştirdiğimiz Projeler</h3>
                        <p class="text-xs text-slate-300 mb-4">Uzar Digital tarafından geliştirilen oyun ve kurumsal yazılım portföyümüzü inceleyin.</p>
                        <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-indigo-400 hover:text-cyan-400 transition">
                            Portföyü İncele <i class="fas fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>

                    <!-- Diğer Yazılar -->
                    @if(isset($recentPosts) && $recentPosts->count() > 0)
                        <div class="bg-slate-900 rounded-2xl p-6 border border-slate-800 shadow-xl text-white">
                            <h3 class="font-extrabold text-white text-base mb-4 flex items-center gap-2">
                                <i class="fas fa-book-reader text-indigo-400"></i> Diğer Teknik Makaleler
                            </h3>
                            <ul class="divide-y divide-slate-800">
                                @foreach($recentPosts as $rPost)
                                    <li class="py-3 first:pt-0 last:pb-0">
                                        <a href="{{ route('blog.show', $rPost->slug) }}" class="group block">
                                            <h4 class="text-sm font-semibold text-slate-200 group-hover:text-indigo-400 transition-colors leading-snug">
                                                {{ $rPost->title }}
                                            </h4>
                                            <div class="text-[11px] text-slate-400 mt-1 flex items-center gap-2">
                                                <span>{{ $rPost->created_at->translatedFormat('d M Y') }}</span>
                                                <span>•</span>
                                                <span>{{ $rPost->estimated_reading_time }} dk</span>
                                            </div>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </aside>

            </div>
        </div>
    </div>
</x-frontend-layout>
