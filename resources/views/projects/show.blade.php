<x-frontend-layout :title="$project->title . ' | Proje Detayı'">
    <!-- Bütünleşik Proje Detay Alanı (Doğrudan Arka Plana Gömülü) -->
    <div class="relative bg-slate-950 py-10 sm:py-16 text-white min-h-[75vh] overflow-hidden">
        <!-- Arka Plan Ambient Işıkları -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-96 bg-gradient-to-b from-indigo-600/10 via-purple-600/5 to-transparent blur-3xl pointer-events-none -z-10"></div>
        <div class="absolute top-24 right-10 w-80 h-80 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Breadcrumb Gezinme -->
            <nav class="flex items-center gap-2 text-xs text-slate-400 mb-6">
                <a href="/" class="hover:text-indigo-400 transition-colors">Ana Sayfa</a>
                <span class="text-slate-600">/</span>
                <a href="{{ route('projects.index') }}" class="hover:text-indigo-400 transition-colors">Projelerimiz</a>
                <span class="text-slate-600">/</span>
                <span class="text-slate-200 font-bold truncate">{{ $project->title }}</span>
            </nav>

            <!-- Başlık ve Aksiyon Alanı -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 pb-8 mb-10 border-b border-slate-800/80">
                <div>
                    <span class="inline-block px-3 py-1 bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 text-xs font-black rounded-full mb-2 uppercase">
                        {{ $project->category ?? 'Proje' }} • {{ $project->status }}
                    </span>
                    <h1 class="text-3xl sm:text-5xl font-black text-white tracking-tight leading-tight">{{ $project->title }}</h1>
                    @if($project->location)
                        <p class="text-xs sm:text-sm text-slate-300 mt-2 flex items-center gap-1.5">
                            <i class="fas fa-globe text-indigo-400"></i> {{ $project->location }}
                        </p>
                    @endif
                </div>
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    @if($project->live_url)
                        <a href="{{ $project->live_url }}" target="_blank" rel="noopener noreferrer"
                            class="px-5 py-3 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl font-black text-xs sm:text-sm flex items-center gap-2 shadow-lg shadow-indigo-600/25 transition-all">
                            <i class="fas fa-arrow-up-right-from-square text-sm"></i>
                            <span>Canlı Siteyi Ziyaret Et</span>
                        </a>
                    @endif
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteSettings['whatsapp'] ?? '905321112233') }}?text={{ urlencode('Merhaba, ' . $project->title . ' projesi hakkında bilgi ve teklif almak istiyorum.') }}" target="_blank"
                        class="px-5 py-3 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl font-black text-xs sm:text-sm flex items-center gap-2 shadow-lg shadow-emerald-600/25 transition-all">
                        <i class="fab fa-whatsapp text-lg"></i>
                        <span>WhatsApp'tan Teklif İste</span>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                <!-- Sol / Ana Alan (Görsel, Açıklama, Galeri) -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Ana Görsel / Marka Logosu -->
                    <div class="rounded-3xl overflow-hidden bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 shadow-xl border border-slate-800 h-64 sm:h-80 p-8 sm:p-12 flex items-center justify-center">
                        @if($project->featured_image_url)
                            <img src="{{ $project->featured_image_url }}" alt="{{ $project->title }}" class="max-h-full max-w-full w-auto h-auto object-contain rounded-2xl mx-auto">
                        @else
                            <div class="w-full h-96 flex items-center justify-center bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 text-indigo-400/40">
                                <i class="fas fa-layer-group text-6xl"></i>
                            </div>
                        @endif
                    </div>

                    <!-- Proje Açıklaması -->
                    <div class="bg-slate-900/60 p-8 rounded-3xl border border-slate-800/80 shadow-xl backdrop-blur-sm">
                        <h2 class="text-xl font-black text-white mb-4 pb-2 border-b border-slate-800">Proje Hakkında</h2>
                        <div class="prose prose-invert max-w-none text-slate-300 text-sm sm:text-base leading-relaxed">
                            {!! nl2br(e($project->description ?? $project->summary)) !!}
                        </div>
                    </div>

                    <!-- Galeri Varsa -->
                    @if(!empty($project->gallery) && is_array($project->gallery))
                        <div class="bg-slate-900/60 p-8 rounded-3xl border border-slate-800/80 shadow-xl backdrop-blur-sm">
                            <h2 class="text-xl font-black text-white mb-4 pb-2 border-b border-slate-800">Proje Görselleri</h2>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                                @foreach($project->gallery as $img)
                                    @php $galleryUrl = $project->resolveImageUrl($img); @endphp
                                    @if($galleryUrl)
                                        <a href="{{ $galleryUrl }}" target="_blank" class="rounded-2xl overflow-hidden h-36 bg-slate-950 border border-slate-800 group block">
                                            <img src="{{ $galleryUrl }}" alt="Galeri" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Sağ Alan: Proje Özellikleri & Hızlı Teklif Formu -->
                <div class="space-y-6">
                    <!-- Özellik Kartı -->
                    <div class="bg-slate-900/60 p-6 rounded-3xl border border-slate-800/80 shadow-xl backdrop-blur-sm">
                        <h3 class="text-base font-black text-white mb-4 pb-2 border-b border-slate-800">Proje Künyesi</h3>
                        <dl class="space-y-3 text-xs sm:text-sm">
                            <div class="flex justify-between py-1.5 border-b border-slate-800/80">
                                <dt class="text-slate-400 font-semibold">Durum:</dt>
                                <dd class="font-black text-white">{{ $project->status }}</dd>
                            </div>
                            @if($project->category)
                                <div class="flex justify-between py-1.5 border-b border-slate-800/80">
                                    <dt class="text-slate-400 font-semibold">Kategori:</dt>
                                    <dd class="font-bold text-white">{{ $project->category }}</dd>
                                </div>
                            @endif
                            @if($project->location)
                                <div class="flex justify-between py-1.5 border-b border-slate-800/80">
                                    <dt class="text-slate-400 font-semibold">Lokasyon:</dt>
                                    <dd class="font-bold text-white">{{ $project->location }}</dd>
                                </div>
                            @endif
                            @if($project->client)
                                <div class="flex justify-between py-1.5 border-b border-slate-800/80">
                                    <dt class="text-slate-400 font-semibold">İşveren / Müşteri:</dt>
                                    <dd class="font-bold text-white">{{ $project->client }}</dd>
                                </div>
                            @endif
                            @if(!empty($project->specifications) && is_array($project->specifications))
                                @foreach($project->specifications as $key => $val)
                                    <div class="flex justify-between py-1.5 border-b border-slate-800/80">
                                        <dt class="text-slate-400 font-semibold capitalize">{{ str_replace('_', ' ', $key) }}:</dt>
                                        <dd class="font-bold text-white">{{ $val }}</dd>
                                    </div>
                                @endforeach
                            @endif
                        </dl>
                    </div>

                    <!-- Hızlı Teklif / Keşif İste Formu -->
                    <div class="bg-slate-900/80 text-white p-6 rounded-3xl shadow-xl border border-slate-800">
                        <h3 class="text-lg font-black tracking-tight text-white">Teklif &amp; Bilgi Alın</h3>
                        <p class="text-xs text-slate-300 mt-1">Bu proje veya benzer bir çalışma için bize hemen ulaşın.</p>
                        <form action="{{ route('contact.store') }}" method="POST" class="mt-4 space-y-3">
                            @csrf
                            <input type="hidden" name="subject" value="{{ $project->title }} Teklif Talebi">
                            <div>
                                <input type="text" name="name" required placeholder="Adınız Soyadınız" class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-400 focus:ring-1 focus:ring-indigo-400">
                            </div>
                            <div>
                                <input type="tel" name="phone" required placeholder="Telefon Numaranız" class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-400 focus:ring-1 focus:ring-indigo-400">
                            </div>
                            <div>
                                <textarea name="message" rows="3" placeholder="Notunuz veya talebiniz..." class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-400 focus:ring-1 focus:ring-indigo-400"></textarea>
                            </div>
                            <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-black rounded-xl shadow-lg shadow-indigo-600/25 transition-all cursor-pointer">
                                Teklif Talebini Gönder
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-frontend-layout>
