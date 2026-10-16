@if($siteMode === 'core')
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Yiğit Core — Master Altyapı &amp; Modüler Web Mimarisi</title>
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 antialiased min-h-screen flex flex-col selection:bg-indigo-500 selection:text-white" x-data="{ copiedCmd: '' }">
    <!-- Master Core Navbar -->
    <nav class="border-b border-slate-800/80 bg-slate-900/80 backdrop-blur-md sticky top-0 z-50 px-4 sm:px-8 py-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-indigo-600 text-white flex items-center justify-center text-xl shadow-lg shadow-indigo-600/30">
                    <i class="fas fa-microchip"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2.5">
                        <span class="text-xl font-black tracking-tight text-white">Yiğit Core</span>
                        <span class="px-2.5 py-1 rounded-md text-xs font-black uppercase bg-indigo-950 text-indigo-300 border border-indigo-700/80">Master Engine v3.0</span>
                    </div>
                    <span class="text-xs sm:text-sm text-slate-300 block font-semibold mt-0.5">Nötr Çoklu Site &amp; Modüler Altyapı Konsolu</span>
                </div>
            </div>

            <div class="flex items-center gap-3.5">
                <a href="{{ route('admin.siteMatrix.index') }}" class="hidden md:inline-flex items-center gap-2 text-sm sm:text-base font-bold text-slate-300 hover:text-white px-3.5 py-2.5 rounded-xl hover:bg-slate-800 transition">
                    <i class="fas fa-cubes text-indigo-400"></i> Modül Matrisi
                </a>
                <a href="{{ route('admin.siteAudit.index') }}" class="hidden md:inline-flex items-center gap-2 text-sm sm:text-base font-bold text-slate-300 hover:text-white px-3.5 py-2.5 rounded-xl hover:bg-slate-800 transition">
                    <i class="fas fa-stethoscope text-emerald-400"></i> Bug Denetçisi
                </a>
                <a href="{{ route('dashboard') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black text-sm sm:text-base px-5 py-3 rounded-xl shadow-lg shadow-indigo-600/30 transition flex items-center gap-2">
                    <i class="fas fa-terminal text-amber-400"></i>
                    <span>Geliştirici Konsolunu Aç</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1 py-12 px-4 sm:px-8 max-w-7xl mx-auto w-full space-y-12">
        <!-- Hero Section -->
        <div class="relative rounded-3xl bg-gradient-to-br from-slate-900 via-slate-900 to-indigo-950 border border-slate-800 p-8 sm:p-14 overflow-hidden shadow-2xl">
            <div class="absolute -right-24 -top-24 w-96 h-96 bg-indigo-600/10 rounded-full blur-3xl pointer-events-none"></div>
            
            <div class="relative z-10 max-w-3xl space-y-6">
                <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-indigo-500/10 text-indigo-300 text-sm font-black border border-indigo-500/20">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Merkezi Altyapı Motoru • Çift cPanel Dağıtım Modeli</span>
                </div>

                <h1 class="text-4xl sm:text-6xl font-black text-white tracking-tight leading-tight">
                    Tek Çekirdek, Sınırsız Web Sitesi &amp; Otonom Güvenlik
                </h1>

                <p class="text-slate-200 text-lg sm:text-xl leading-relaxed font-normal">
                    Yiğit Core; e-ticaret, kurumsal vitrin, yerel servis, mobil backend ve danışmanlık projelerinizin tamamını tek bir modüler kod tabanından üreten, Cenuta sunucularına Git ile dağıtılan ve otonom kalite denetçisi ile korunan master kütüphanedir.
                </p>

                <div class="flex flex-wrap gap-3.5 pt-3">
                    <a href="{{ route('dashboard') }}" class="bg-indigo-600 hover:bg-indigo-500 text-white font-black text-base sm:text-lg px-8 py-4 rounded-2xl shadow-xl transition flex items-center gap-2.5">
                        <i class="fas fa-terminal text-amber-400"></i>
                        <span>Master Geliştirici Konsolunu Aç</span>
                    </a>

                    <a href="{{ route('admin.siteMatrix.index') }}" class="bg-slate-800 hover:bg-slate-700 text-white font-black text-base sm:text-lg px-7 py-4 rounded-2xl border border-slate-700 transition flex items-center gap-2.5">
                        <i class="fas fa-cubes text-amber-400"></i>
                        <span>Çoklu Site Matrisi</span>
                    </a>

                    <a href="{{ route('admin.siteAudit.index') }}" class="bg-slate-800 hover:bg-slate-700 text-white font-black text-base sm:text-lg px-7 py-4 rounded-2xl border border-slate-700 transition flex items-center gap-2.5">
                        <i class="fas fa-stethoscope text-emerald-400"></i>
                        <span>Otonom Kalite Botu</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- 4 Key Architecture Metrics -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-7">
                <div class="flex items-center justify-between text-slate-300 mb-3">
                    <span class="text-sm font-black uppercase tracking-wider text-slate-300">Ekosistem</span>
                    <i class="fas fa-globe text-indigo-400 text-lg"></i>
                </div>
                <div class="text-3xl sm:text-4xl font-black text-white">7 Web Projesi</div>
                <p class="text-sm sm:text-base text-slate-300 mt-1 font-medium">E-Ticaret, Kurumsal, Danışmanlık, Mobil</p>
            </div>

            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-7">
                <div class="flex items-center justify-between text-slate-300 mb-3">
                    <span class="text-sm font-black uppercase tracking-wider text-slate-300">Modül Havuzu</span>
                    <i class="fas fa-cubes text-emerald-400 text-lg"></i>
                </div>
                <div class="text-3xl sm:text-4xl font-black text-white">14 Master Modül</div>
                <p class="text-sm sm:text-base text-slate-300 mt-1 font-medium">Tek config anahtarı ile aktif/pasif</p>
            </div>

            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-7">
                <div class="flex items-center justify-between text-slate-300 mb-3">
                    <span class="text-sm font-black uppercase tracking-wider text-slate-300">Sistem Sağlığı</span>
                    <i class="fas fa-shield-alt text-emerald-400 text-lg"></i>
                </div>
                <div class="text-3xl sm:text-4xl font-black text-emerald-400">%100 Stabil</div>
                <p class="text-sm sm:text-base text-slate-300 mt-1 font-medium">0 Kritik Hata • Otonom Crawler Denetimli</p>
            </div>

            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-7">
                <div class="flex items-center justify-between text-slate-300 mb-3">
                    <span class="text-sm font-black uppercase tracking-wider text-slate-300">Dağıtım Modeli</span>
                    <i class="fas fa-server text-purple-400 text-lg"></i>
                </div>
                <div class="text-3xl sm:text-4xl font-black text-white">Çift cPanel</div>
                <p class="text-sm sm:text-base text-purple-300 font-mono mt-1 font-semibold">Cenuta 1 + Cenuta 2</p>
            </div>
        </div>

        <!-- Ekosistem Projeleri Grid -->
        <div class="space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-black text-white flex items-center gap-2.5">
                        <i class="fas fa-sitemap text-indigo-400"></i> Bağlı Projeler &amp; Canlı Durumları
                    </h2>
                    <p class="text-sm sm:text-base text-slate-300 mt-1">Her site bağımsız bir repodan Cenuta cPanel'e çekilir, çekirdek modülleri Yiğit Core'dan miras alır.</p>
                </div>
                <a href="{{ route('admin.siteMatrix.index') }}" class="text-sm sm:text-base font-black text-indigo-400 hover:text-indigo-300 flex items-center gap-1.5 shrink-0">
                    <span>Tüm Matrisi Gör</span>
                    <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($siteMatrix as $site)
                    <div class="bg-slate-900/90 rounded-3xl p-6 border border-slate-800 hover:border-indigo-500/50 transition group flex flex-col justify-between">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="px-3 py-1 rounded-md text-xs font-black uppercase tracking-wider bg-slate-800 text-slate-200 border border-slate-700">
                                    {{ $site['type'] }}
                                </span>
                                <span class="text-xs font-mono text-slate-400 font-bold">
                                    {{ $site['server'] }}
                                </span>
                            </div>

                            <div>
                                <h3 class="font-black text-white text-lg sm:text-xl group-hover:text-indigo-400 transition">{{ $site['name'] }}</h3>
                                <p class="text-sm sm:text-base font-mono text-indigo-300 mt-1 font-semibold">{{ $site['domain'] }}</p>
                            </div>
                        </div>

                        <div class="mt-5 pt-4 border-t border-slate-800/80 flex items-center justify-between text-sm">
                            <span class="text-xs sm:text-sm font-bold text-slate-300 flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full {{ str_contains($site['status'], 'Aktif') ? 'bg-emerald-500' : 'bg-amber-400' }}"></span>
                                {{ $site['status'] }}
                            </span>

                            @php
                                $folder = $site['folder'] ?? '';
                                $localExists = $folder && \Illuminate\Support\Facades\File::isDirectory("C:\\laragon\\www\\" . $folder);
                            @endphp
                            @if($localExists && !empty($site['local_url']))
                                <a href="{{ $site['local_url'] }}" target="_blank" class="px-3.5 py-1.5 rounded-xl bg-emerald-500/20 text-emerald-300 hover:bg-emerald-500/30 text-xs sm:text-sm font-black border border-emerald-500/30 flex items-center gap-2 transition" title="Yerel projeyi aç">
                                    <span>Yerel Aç</span>
                                    <i class="fas fa-external-link-alt text-[10px]"></i>
                                </a>
                            @else
                                <a href="https://{{ $site['domain'] }}" target="_blank" class="text-slate-400 hover:text-white text-sm" title="Canlı siteye git">
                                    <i class="fas fa-external-link-alt text-xs"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- 14 Master Modül Mimarisi -->
        <div class="space-y-5">
            <div>
                <h2 class="text-2xl sm:text-3xl font-black text-white flex items-center gap-2.5">
                    <i class="fas fa-cubes text-emerald-400"></i> 14 Master Modül Kütüphanesi
                </h2>
                <p class="text-sm sm:text-base text-slate-300 mt-1">Her site için modüller kod tabanı değiştirilmeden tek bir anahtarla devreye alınır.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="bg-slate-900/60 p-5 rounded-3xl border border-slate-800">
                    <div class="text-xs sm:text-sm font-black text-indigo-400 mb-1.5 uppercase">E-TİCARET</div>
                    <div class="text-base sm:text-lg font-black text-white">Sepet, Sipariş &amp; Kupon</div>
                    <p class="text-sm text-slate-300 mt-1.5 leading-relaxed">Kayıtsız hızlı sipariş, kupon indirim motoru ve PayTR sanal POS entegrasyonu.</p>
                </div>

                <div class="bg-slate-900/60 p-5 rounded-3xl border border-slate-800">
                    <div class="text-xs sm:text-sm font-black text-amber-400 mb-1.5 uppercase">KURUMSAL</div>
                    <div class="text-base sm:text-lg font-black text-white">Projeler &amp; Portföy</div>
                    <p class="text-sm text-slate-300 mt-1.5 leading-relaxed">İnşaat, mimarlık ve ajans referans galerisi, filtreleme ve detay sayfaları.</p>
                </div>

                <div class="bg-slate-900/60 p-5 rounded-3xl border border-slate-800">
                    <div class="text-xs sm:text-sm font-black text-emerald-400 mb-1.5 uppercase">HİZMET</div>
                    <div class="text-base sm:text-lg font-black text-white">Keşif, Servis &amp; Teklif</div>
                    <p class="text-sm text-slate-300 mt-1.5 leading-relaxed">Müşteri randevu takvimi, periyodik bakım hatırlatıcı ve yazdırma fişleri.</p>
                </div>

                <div class="bg-slate-900/60 p-5 rounded-3xl border border-slate-800">
                    <div class="text-xs sm:text-sm font-black text-purple-400 mb-1.5 uppercase">KALİTE</div>
                    <div class="text-base sm:text-lg font-black text-white">Otonom Bug Denetçisi</div>
                    <p class="text-sm text-slate-300 mt-1.5 leading-relaxed">Tüm URL ve butonları otomatik tarayan, 404 ve 500 hatalarını yakalayan bot.</p>
                </div>

                <div class="bg-slate-900/60 p-5 rounded-3xl border border-slate-800">
                    <div class="text-xs sm:text-sm font-black text-cyan-400 mb-1.5 uppercase">İÇERİK</div>
                    <div class="text-base sm:text-lg font-black text-white">Blog &amp; Rehber (CMS)</div>
                    <p class="text-sm text-slate-300 mt-1.5 leading-relaxed">SEO uyumlu makale yayınlama, kategori etiketleme ve okuma süreleri.</p>
                </div>

                <div class="bg-slate-900/60 p-5 rounded-3xl border border-slate-800">
                    <div class="text-xs sm:text-sm font-black text-pink-400 mb-1.5 uppercase">HUKUK</div>
                    <div class="text-base sm:text-lg font-black text-white">KVKK Çerez Rıza Kaydı</div>
                    <p class="text-sm text-slate-300 mt-1.5 leading-relaxed">IP, cihaz ve tarih damgalı yasal çerez rıza kayıt ve denetim modülü.</p>
                </div>

                <div class="bg-slate-900/60 p-5 rounded-3xl border border-slate-800">
                    <div class="text-xs sm:text-sm font-black text-teal-400 mb-1.5 uppercase">SEO</div>
                    <div class="text-base sm:text-lg font-black text-white">Sitemap &amp; Merchant XML</div>
                    <p class="text-sm text-slate-300 mt-1.5 leading-relaxed">Otomatik sitemap.xml, robots.txt ve Google Merchant Center beslemeleri.</p>
                </div>

                <div class="bg-slate-900/60 p-5 rounded-3xl border border-slate-800">
                    <div class="text-xs sm:text-sm font-black text-blue-400 mb-1.5 uppercase">GELİŞTİRİCİ</div>
                    <div class="text-base sm:text-lg font-black text-white">1-Tıkla Kod Kasası</div>
                    <p class="text-sm text-slate-300 mt-1.5 leading-relaxed">Cenuta SSH, Git, cPanel ve Laravel artisan komutları yapışkan not konsolu.</p>
                </div>
            </div>
        </div>

        <!-- Hızlı Komutlar (1-Tıkla Kopyala) -->
        <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-9 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="text-lg sm:text-xl font-black text-white flex items-center gap-2.5">
                        <i class="fas fa-terminal text-amber-400"></i> Hızlı Cenuta &amp; Git Dağıtım Komutları
                    </h3>
                    <p class="text-sm sm:text-base text-slate-300 mt-1">Terminalde ezberlemeden tek tıkla kopyalayabileceğiniz anahtar komutlar</p>
                </div>
                <a href="{{ route('admin.siteAudit.index') }}?tab=snippets" class="text-sm sm:text-base font-bold text-amber-300 hover:underline shrink-0">
                    Tüm Kod Kasasını Aç →
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-slate-950 p-4 rounded-2xl border border-slate-800 flex items-center justify-between gap-3">
                    <div class="overflow-hidden">
                        <div class="text-xs text-slate-300 font-black uppercase">Cenuta Canlı Dağıtım</div>
                        <div class="font-mono text-sm text-amber-300 truncate mt-1">git pull origin main && php artisan optimize:clear</div>
                    </div>
                    <button type="button" @click="navigator.clipboard.writeText('git pull origin main && php artisan optimize:clear'); copiedCmd = 'pull'; setTimeout(() => copiedCmd = '', 2000)" 
                            class="px-4 py-2 rounded-xl bg-white/10 hover:bg-amber-500 hover:text-slate-950 text-sm font-black transition shrink-0">
                        <span x-text="copiedCmd === 'pull' ? '✓' : 'Kopyala'"></span>
                    </button>
                </div>

                <div class="bg-slate-950 p-4 rounded-2xl border border-slate-800 flex items-center justify-between gap-3">
                    <div class="overflow-hidden">
                        <div class="text-xs text-slate-300 font-black uppercase">Otonom Kalite Taraması</div>
                        <div class="font-mono text-sm text-emerald-400 truncate mt-1">php artisan site:audit</div>
                    </div>
                    <button type="button" @click="navigator.clipboard.writeText('php artisan site:audit'); copiedCmd = 'audit'; setTimeout(() => copiedCmd = '', 2000)" 
                            class="px-4 py-2 rounded-xl bg-white/10 hover:bg-emerald-500 hover:text-slate-950 text-sm font-black transition shrink-0">
                        <span x-text="copiedCmd === 'audit' ? '✓' : 'Kopyala'"></span>
                    </button>
                </div>

                <div class="bg-slate-950 p-4 rounded-2xl border border-slate-800 flex items-center justify-between gap-3">
                    <div class="overflow-hidden">
                        <div class="text-xs text-slate-300 font-black uppercase">Veritabanı Senkronu</div>
                        <div class="font-mono text-sm text-purple-300 truncate mt-1">php artisan migrate --force</div>
                    </div>
                    <button type="button" @click="navigator.clipboard.writeText('php artisan migrate --force'); copiedCmd = 'mig'; setTimeout(() => copiedCmd = '', 2000)" 
                            class="px-4 py-2 rounded-xl bg-white/10 hover:bg-purple-500 hover:text-slate-950 text-sm font-black transition shrink-0">
                        <span x-text="copiedCmd === 'mig' ? '✓' : 'Kopyala'"></span>
                    </button>
                </div>
            </div>
        </div>
    </main>

    <!-- Master Core Footer -->
    <footer class="border-t border-slate-900 bg-slate-950 py-7 px-4 sm:px-8 text-center text-sm text-slate-400">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-3">
            <span>&copy; {{ date('Y') }} Yiğit Core — Nötr Çoklu Site Mimarisi &amp; Dağıtım Motoru</span>
            <div class="flex items-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                <span class="text-slate-300 font-bold">Tüm Çekirdek Servisler Operasyonel</span>
            </div>
        </div>
    </footer>
</body>
</html>
@else
<x-frontend-layout>
    @if($siteMode === 'service' || $siteMode === 'corporate')
        {{-- ============================================================== --}}
        {{-- 🚀 UZAR DIGITAL — OYUN, UYGULAMA & YAZILIM STÜDYOSU VİTRİNİ    --}}
        {{-- ============================================================== --}}

        <!-- 1. Hero Section (Ultra Modern, Ferah ve Derinlemesine Tasarım) -->
        <style>
            /* 🎮 Uzar Digital Hero Cyber Banner & Kayan Işık Şeritleri */
            @keyframes cyberStreamSlide1 {
                0% { transform: translate3d(-100%, 0, 0); opacity: 0; }
                15% { opacity: 0.85; }
                85% { opacity: 0.85; }
                100% { transform: translate3d(220%, 0, 0); opacity: 0; }
            }
            @keyframes cyberStreamSlide2 {
                0% { transform: translate3d(180%, 0, 0); opacity: 0; }
                20% { opacity: 0.75; }
                80% { opacity: 0.75; }
                100% { transform: translate3d(-180%, 0, 0); opacity: 0; }
            }
            @keyframes cyberStreamDiag {
                0% { transform: translate3d(-40%, -60%, 0) rotate(-22deg); opacity: 0; }
                25% { opacity: 0.7; }
                75% { opacity: 0.7; }
                100% { transform: translate3d(140%, 140%, 0) rotate(-22deg); opacity: 0; }
            }
            @keyframes pixelBlink {
                0%, 100% { opacity: 0.25; transform: scale(0.95); }
                50% { opacity: 0.95; transform: scale(1.1); filter: drop-shadow(0 0 6px rgba(6, 182, 212, 0.9)); }
            }
            @keyframes coreAuraPulse {
                0%, 100% { transform: translate(-50%, -45%) scale(1); opacity: 0.35; }
                50% { transform: translate(-50%, -45%) scale(1.1); opacity: 0.55; }
            }
            .pixelite-grid-bg {
                background-image: 
                    radial-gradient(rgba(99, 102, 241, 0.25) 1.2px, transparent 1.2px),
                    linear-gradient(to right, rgba(30, 41, 59, 0.3) 1px, transparent 1px),
                    linear-gradient(to bottom, rgba(30, 41, 59, 0.3) 1px, transparent 1px);
                background-size: 24px 24px, 72px 72px, 72px 72px;
                mask-image: radial-gradient(ellipse 90% 75% at 50% 40%, black 45%, transparent 95%);
                -webkit-mask-image: radial-gradient(ellipse 90% 75% at 50% 40%, black 45%, transparent 95%);
            }
            .cyber-stream-line {
                position: absolute;
                height: 2px;
                border-radius: 9999px;
                pointer-events: none;
                will-change: transform, opacity;
            }
            .hud-crosshair {
                font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
                font-size: 11px;
                font-weight: 700;
                letter-spacing: 1px;
                user-select: none;
                pointer-events: none;
            }

            /* 🎪 Cin Ali & Google Ads Salınım & Fizik Animasyonları */
            @keyframes adsEmblemFloat {
                0%, 100% {
                    transform: translateY(0px) rotate(0deg);
                }
                50% {
                    transform: translateY(-9px) rotate(2.5deg);
                }
            }
            @keyframes cinAliSwing {
                0% {
                    transform: rotate(-14deg);
                }
                50% {
                    transform: rotate(16deg);
                }
                100% {
                    transform: rotate(-14deg);
                }
            }
            @keyframes cinAliLegsKick {
                0%, 100% {
                    transform: rotate(-12deg);
                }
                50% {
                    transform: rotate(20deg);
                }
            }
            @keyframes bubbleFloat {
                0%, 100% {
                    transform: translateY(0px) scale(1);
                }
                50% {
                    transform: translateY(-4px) scale(1.04);
                }
            }
            .cin-ali-float-group {
                animation: adsEmblemFloat 4.2s ease-in-out infinite;
                transform-origin: center center;
            }
            .cin-ali-body-swing {
                transform-origin: 72px 25px;
                animation: cinAliSwing 2.6s cubic-bezier(0.445, 0.05, 0.55, 0.95) infinite;
                will-change: transform;
            }
            .cin-ali-legs-kick {
                transform-origin: 74px 88px;
                animation: cinAliLegsKick 1.3s ease-in-out infinite alternate;
                will-change: transform;
            }
            .cin-ali-bubble-anim {
                animation: bubbleFloat 3.2s ease-in-out infinite;
            }

            /* 📱 Düşen Sosyal Medya Amblemleri Yığını (Instagram, TikTok, Facebook) */
            @keyframes socialDropFall {
                0% {
                    transform: translateY(-800px) rotate(220deg) scale(0.85);
                    opacity: 0;
                }
                15% {
                    opacity: 1;
                }
                60% {
                    transform: translateY(0px) rotate(var(--target-rot)) scale(1.06, 0.92);
                }
                72% {
                    transform: translateY(-24px) rotate(calc(var(--target-rot) + 5deg)) scale(0.96, 1.04);
                }
                84% {
                    transform: translateY(0px) rotate(calc(var(--target-rot) - 2deg)) scale(1.02, 0.98);
                }
                92% {
                    transform: translateY(-6px) rotate(var(--target-rot)) scale(0.99, 1.01);
                }
                100% {
                    transform: translateY(0px) rotate(var(--target-rot)) scale(1);
                    opacity: 1;
                }
            }

            .social-token {
                position: absolute;
                width: 44px;
                height: 44px;
                border-radius: 14px;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.55), inset 0 1px 1px rgba(255, 255, 255, 0.35);
                border: 1px solid rgba(255, 255, 255, 0.22);
                animation: socialDropFall 0.95s cubic-bezier(0.22, 1, 0.36, 1) forwards;
                animation-fill-mode: forwards;
                opacity: 0;
                transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), filter 0.25s ease;
                will-change: transform, opacity;
                cursor: pointer;
            }

            .social-token:hover {
                transform: translateY(-8px) scale(1.15) rotate(0deg) !important;
                filter: brightness(1.25) drop-shadow(0 0 14px rgba(255, 255, 255, 0.65));
                z-index: 60 !important;
            }

            .token-insta {
                background: radial-gradient(circle at 30% 107%, #fdf497 0%, #fdf497 5%, #fd5949 45%, #d6249f 60%, #285AEB 90%);
                box-shadow: 0 8px 20px rgba(214, 36, 159, 0.35), inset 0 1px 1px rgba(255, 255, 255, 0.4);
            }

            .token-tiktok {
                background: #010101;
                border-color: rgba(37, 244, 238, 0.45);
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.75), 0 0 12px rgba(37, 244, 238, 0.3);
            }

            .token-fb {
                background: linear-gradient(135deg, #1877F2 0%, #0d65d9 100%);
                box-shadow: 0 8px 20px rgba(24, 119, 242, 0.4), inset 0 1px 1px rgba(255, 255, 255, 0.4);
            }
        </style>
        <section class="relative bg-slate-950 text-white pt-16 pb-20 sm:pt-32 sm:pb-36 px-4 sm:px-6 lg:px-8 overflow-hidden border-b border-slate-900">
            <!-- 🌐 Pikselite & Kayan Işık Şeritleri Banner Katmanı -->
            <div class="absolute inset-0 pointer-events-none overflow-hidden select-none z-0">
                <!-- 1. Çift Katmanlı Pikselite Nokta & Izgara Matrisi -->
                <div class="absolute inset-0 pixelite-grid-bg opacity-75"></div>

                <!-- 2. Volumetrik Aura Çekirdeği (Merkez Işık Alanı) -->
                <div class="absolute top-1/3 left-1/2 w-[650px] sm:w-[900px] h-[400px] sm:h-[500px] bg-gradient-to-tr from-indigo-600/35 via-purple-600/20 to-cyan-500/30 rounded-full blur-[100px] pointer-events-none"
                     style="animation: coreAuraPulse 7s ease-in-out infinite;"></div>
                <div class="absolute -top-32 -right-32 w-[450px] h-[450px] bg-indigo-600/25 rounded-full blur-[110px]"></div>
                <div class="absolute -bottom-32 -left-32 w-[450px] h-[450px] bg-cyan-600/20 rounded-full blur-[110px]"></div>

                <!-- 3. Kayan Işık Şeritleri (Cyber Stream Rays) -->
                <!-- Şerit 1 (Üst Hızlı İndigo-Cyan Işık Akımı) -->
                <div class="cyber-stream-line top-[18%] left-0 w-[420px] bg-gradient-to-r from-transparent via-cyan-400 to-indigo-500 shadow-[0_0_12px_rgba(34,211,238,0.8)]"
                     style="animation: cyberStreamSlide1 8s cubic-bezier(0.4, 0, 0.2, 1) infinite;"></div>

                <!-- Şerit 2 (Orta Çapraz Lazer Hüzmesi) -->
                <div class="cyber-stream-line top-[40%] left-[10%] w-[580px] bg-gradient-to-r from-transparent via-indigo-400 to-purple-400 shadow-[0_0_14px_rgba(99,102,241,0.8)] opacity-70"
                     style="animation: cyberStreamDiag 12s cubic-bezier(0.4, 0, 0.2, 1) infinite; animation-delay: 2.5s;"></div>

                <!-- Şerit 3 (Alt Ters Yönlü Turkuaz Akım) -->
                <div class="cyber-stream-line top-[72%] right-0 w-[500px] bg-gradient-to-r from-transparent via-emerald-400 to-cyan-400 shadow-[0_0_12px_rgba(52,211,153,0.8)]"
                     style="animation: cyberStreamSlide2 10s cubic-bezier(0.4, 0, 0.2, 1) infinite; animation-delay: 1.2s;"></div>

                <!-- Şerit 4 (İnce Hızlı Lazer) -->
                <div class="cyber-stream-line top-[28%] left-0 w-[300px] bg-gradient-to-r from-transparent via-cyan-300 to-transparent shadow-[0_0_10px_rgba(103,232,249,0.9)] opacity-60"
                     style="animation: cyberStreamSlide1 6.5s linear infinite; animation-delay: 4.8s;"></div>

                <!-- 4. Pikselite HUD Noktaları & İşaretçileri (Oyun Motoru / Stüdyo Estetiği) -->
                <div class="hidden md:block absolute top-20 left-[8%] hud-crosshair text-cyan-400/50" style="animation: pixelBlink 4s ease-in-out infinite;">
                    <span>+</span><span class="text-[9px] text-slate-500 font-mono ml-1.5 tracking-wider">SEC_01 // ENGINE</span>
                </div>
                <div class="hidden md:block absolute top-36 right-[10%] hud-crosshair text-indigo-400/50" style="animation: pixelBlink 4s ease-in-out infinite; animation-delay: 1.8s;">
                    <span>+</span><span class="text-[9px] text-slate-500 font-mono ml-1.5 tracking-wider">PIXEL_MATRIX // OK</span>
                </div>
                <div class="hidden md:block absolute bottom-24 left-[12%] hud-crosshair text-emerald-400/40" style="animation: pixelBlink 4s ease-in-out infinite; animation-delay: 2.7s;">
                    <span>[ 60 FPS_SYNC ]</span>
                </div>
                <div class="hidden md:block absolute top-48 right-[12%] hud-crosshair text-purple-400/40" style="animation: pixelBlink 4s ease-in-out infinite; animation-delay: 3.2s;">
                    <span>+</span><span class="text-[9px] text-slate-500 font-mono ml-1.5 tracking-wider">LATENCY // 0ms</span>
                </div>
            </div>

            <div class="max-w-7xl mx-auto relative z-10 text-center">
                <!-- Ana Başlık & Cin Ali Google Ads Easter Egg Konteynırı -->
                <div class="relative inline-block text-center max-w-4xl mx-auto">
                    <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-black tracking-tight leading-tight sm:leading-[1.18] text-white">
                        Mobil Oyun, Uygulama ve İleri Düzey <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 via-purple-300 to-cyan-300">Yazılım Çözümleri</span>
                    </h1>

                    <!-- 🎪 Google Ads Amblemine Zıplayıp Tutunan Cin Ali (Easter Egg - Sol Taraf & Şeffaf Siber Tasarım) -->
                    <div x-data="{ clicked: false, cheerText: 'Dönüşüm Yakalandı', count: 0 }"
                         @click="clicked = true; count++; cheerText = count === 1 ? 'Hedef Kitle Yakalandı' : (count === 2 ? 'ROAS %950+ Uçuyoruz' : 'Cin Ali Rekor Kırdı (x' + count + ')'); setTimeout(() => clicked = false, 1000)"
                         class="hidden md:block cin-ali-easter-egg group absolute top-1/2 -translate-y-[45%] md:-left-40 lg:-left-56 xl:-left-64 z-20 cursor-pointer select-none origin-center md:scale-105 lg:scale-115 opacity-90 hover:opacity-100 transition-all duration-300 hover:scale-120 active:scale-95"
                         title="Google Ads & SEO Büyücüsü Cin Ali">
                        
                        <!-- 💬 Komik Konuşma Balonu (Speech Bubble - Emojisiz & Şeffaf Cam Efekti) -->
                        <div class="absolute -top-9 left-1/2 -translate-x-1/2 px-2.5 sm:px-3 py-1 rounded-xl bg-slate-950/65 border border-cyan-400/35 shadow-[0_0_15px_rgba(6,182,212,0.2)] backdrop-blur-md whitespace-nowrap cin-ali-bubble-anim transition-all duration-300 group-hover:scale-110 group-hover:border-yellow-400/60 group-hover:shadow-[0_0_20px_rgba(251,188,4,0.4)] z-40">
                            <div class="flex items-center gap-1.5 font-mono text-[10px] sm:text-[11px]">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                                <span class="font-extrabold text-cyan-200 group-hover:text-yellow-200 tracking-wide" x-text="cheerText">
                                    Dönüşüm Yakalandı
                                </span>
                            </div>
                            <!-- Balon Kuyruğu (Cin Ali'nin Kafasına Doğru İşaret Eden Ok) -->
                            <div class="absolute -bottom-1 left-1/2 -translate-x-1/2 w-2 h-2 bg-slate-950/80 border-r border-b border-cyan-400/35 transform rotate-45 group-hover:border-yellow-400/60"></div>
                        </div>

                        <!-- 🌟 Tıklama Kutlama Efekti (Burst Badge - Emojisiz & Şeffaf) -->
                        <div x-show="clicked" 
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 scale-50 -translate-y-2"
                             x-transition:enter-end="opacity-100 scale-110 -translate-y-6"
                             x-transition:leave="transition ease-in duration-200"
                             x-transition:leave-start="opacity-100 scale-110"
                             x-transition:leave-end="opacity-0 scale-75"
                             class="absolute -top-12 left-1/2 -translate-x-1/2 px-2.5 py-0.5 rounded-full bg-gradient-to-r from-amber-400/85 to-yellow-300/85 text-slate-950 font-black text-[10px] shadow-lg shadow-yellow-500/40 whitespace-nowrap z-30 pointer-events-none backdrop-blur-xs">
                            +100 ROAS
                        </div>

                        <!-- 🎨 İnteraktif SVG: Büyütülmüş & Gerçek Vektör Google Ads + Cin Ali -->
                        <div class="cin-ali-float-group" :class="clicked ? 'scale-115 rotate-6 transition-all duration-200' : ''">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 170 170" width="160" height="160" class="overflow-visible filter drop-shadow-[0_10px_20px_rgba(0,0,0,0.6)]">
                                <defs>
                                    <filter id="heroAdsGlow" x="-30%" y="-30%" width="160%" height="160%">
                                        <feDropShadow dx="0" dy="4" stdDeviation="6" flood-color="#4285F4" flood-opacity="0.5" />
                                        <feDropShadow dx="0" dy="2" stdDeviation="4" flood-color="#34A853" flood-opacity="0.4" />
                                    </filter>
                                    <filter id="heroCinGlow" x="-20%" y="-20%" width="140%" height="140%">
                                        <feDropShadow dx="0" dy="2" stdDeviation="3" flood-color="#ffffff" flood-opacity="0.4" />
                                    </filter>
                                </defs>

                                <!-- 🌐 Orijinal Resmi Google Ads Amblem Vektörü (Ölçeklenmiş) -->
                                <g class="ads-emblem" filter="url(#heroAdsGlow)" transform="translate(10, 14) scale(0.38)">
                                    <!-- Sarı Eğimli Gövde (Google Yellow) -->
                                    <path d="M5.888,166.405103 L90.88,20.9 C101.676138,27.2558621 156.115862,57.3844138 164.908138,63.1135172 L79.9161379,208.627448 C70.6206897,220.906621 -5.888,185.040138 5.888,166.396276 L5.888,166.405103 Z" fill="#FBBC04" />
                                    
                                    <!-- Mavi Eğimli Kapsül (Google Blue) -->
                                    <path d="M250.084224,166.401789 L165.092224,20.9055131 C153.210293,1.13172 127.619121,-6.05393517 106.600638,5.62496138 C85.582155,17.3038579 79.182155,42.4624786 91.0640861,63.1190303 L176.056086,208.632961 C187.938017,228.397927 213.52919,235.583582 234.547672,223.904686 C254.648086,212.225789 261.966155,186.175582 250.084224,166.419444 L250.084224,166.401789 Z" fill="#4285F4" />
                                    
                                    <!-- Yeşil Daire (Google Green) -->
                                    <ellipse fill="#34A853" cx="42.6637241" cy="187.924414" rx="42.6637241" ry="41.6044138" />
                                </g>

                                <!-- 🤸‍♂️ Zıplayıp Tutunan Cin Ali (Kollardan Salınım Yapan Gövde) -->
                                <g class="cin-ali-body-swing" filter="url(#heroCinGlow)">
                                    <!-- Sol El (Mavi kapsülün tepesine tutunmuş yumruk) -->
                                    <circle cx="62" cy="22" r="4.5" fill="#ffffff" stroke="#0f172a" stroke-width="1.3" />
                                    <!-- Sağ El (Mavi kapsülün sırtına tutunmuş yumruk) -->
                                    <circle cx="82" cy="30" r="4.5" fill="#ffffff" stroke="#0f172a" stroke-width="1.3" />

                                    <!-- Sol Kol (Omuzdan sol ele gergin uzanan kol) -->
                                    <path d="M 74 50 Q 64 36 63 26" fill="none" stroke="#ffffff" stroke-width="3.5" stroke-linecap="round" />
                                    <!-- Sağ Kol (Omuzdan sağ ele gergin uzanan kol) -->
                                    <path d="M 74 50 Q 82 41 82 34" fill="none" stroke="#ffffff" stroke-width="3.5" stroke-linecap="round" />

                                    <!-- Cin Ali'nin 3 Tel Komik Saçı -->
                                    <path d="M 71 31 L 67 22 M 74 31 L 74 21 M 77 31 L 82 23" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" />

                                    <!-- Cin Ali Kafası -->
                                    <circle cx="74" cy="41" r="10.5" fill="#ffffff" stroke="#0f172a" stroke-width="2" />
                                    <!-- Gözler -->
                                    <circle cx="71" cy="40" r="1.4" fill="#0f172a" />
                                    <circle cx="77" cy="40" r="1.4" fill="#0f172a" />
                                    <!-- Neşeli Büyük Gülümseme -->
                                    <path d="M 70 44 Q 74 48 78 44" fill="none" stroke="#0f172a" stroke-width="1.5" stroke-linecap="round" />

                                    <!-- Kırmızı Papyon (Cin Ali İmzası) -->
                                    <polygon points="68,52 80,52 74,56" fill="#ef4444" />
                                    <polygon points="68,60 80,60 74,56" fill="#ef4444" />
                                    <circle cx="74" cy="56" r="1.6" fill="#ffffff" />

                                    <!-- Çöp Gövde (Omurga) -->
                                    <line x1="74" y1="57" x2="74" y2="88" stroke="#ffffff" stroke-width="3.5" stroke-linecap="round" />

                                    <!-- Bacaklar (Havada Neşeyle Sallanan ve Tekme Atan Bacak Grubu) -->
                                    <g class="cin-ali-legs-kick">
                                        <!-- Sol Bacak (Öne doğru kıvrık) -->
                                        <path d="M 74 88 L 60 106 L 50 120" fill="none" stroke="#ffffff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" />
                                        <!-- Sol Kırmızı Spor Ayakkabı -->
                                        <ellipse cx="48" cy="122" rx="5.5" ry="3.5" fill="#ef4444" transform="rotate(-15 48 122)" />
                                        <path d="M 45 123 L 51 123" stroke="#ffffff" stroke-width="1.2" stroke-linecap="round" />

                                        <!-- Sağ Bacak (Geriye doğru savrulmuş) -->
                                        <path d="M 74 88 L 86 104 L 98 118" fill="none" stroke="#ffffff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" />
                                        <!-- Sağ Kırmızı Spor Ayakkabı -->
                                        <ellipse cx="100" cy="120" rx="5.5" ry="3.5" fill="#ef4444" transform="rotate(20 100 120)" />
                                        <path d="M 97 121 L 103 121" stroke="#ffffff" stroke-width="1.2" stroke-linecap="round" />
                                    </g>
                                </g>
                            </svg>
                        </div>
                    </div>

            <!-- 📱 Düşen Sosyal Medya Amblemleri Yığını (Instagram, TikTok, Facebook - Başlığın Sağ Tarafı) -->
            <div x-data="{
                    dropKey: 0,
                    reDrop() {
                        this.dropKey++;
                    }
                 }"
                 class="hidden md:block absolute top-1/2 -translate-y-[45%] -right-4 sm:-right-16 md:-right-40 lg:-right-56 xl:-right-64 z-20 select-none scale-85 sm:scale-95 md:scale-105 lg:scale-115 origin-center"
                 title="Sosyal Medya Trafik Yığını (Yeniden düşürmek için tıkla!)">

                <div :key="dropKey" @click="reDrop()" class="relative w-[205px] h-[165px] cursor-pointer group">
                    <!-- Hover Konuşma Balonu & Bilgilendirme -->
                    <div class="absolute -top-11 left-1/2 -translate-x-1/2 px-3 py-1.5 rounded-xl bg-slate-950/65 border border-cyan-400/30 shadow-[0_0_15px_rgba(6,182,212,0.2)] backdrop-blur-lg whitespace-nowrap transition-all duration-300 pointer-events-none opacity-0 group-hover:opacity-100 transform translate-y-2 group-hover:translate-y-0 z-50">
                        <div class="flex items-center gap-2 font-mono text-[10px]">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                            <span class="font-extrabold text-cyan-200">Sosyal Medya Trafik Yığını</span>
                            <span class="text-slate-400 text-[9px] bg-slate-800/50 px-1.5 py-0.5 rounded border border-slate-700/60">Tıkla: Düşür</span>
                        </div>
                        <div class="absolute -bottom-1 left-1/2 -translate-x-1/2 w-2 h-2 bg-slate-950/80 border-r border-b border-cyan-400/30 transform rotate-45"></div>
                    </div>

                    <!-- Zemin Tabanı / Cyber Shelf Işığı -->
                    <div class="absolute -bottom-1 left-1/2 -translate-x-1/2 w-48 h-1 rounded-full bg-gradient-to-r from-transparent via-cyan-400/40 to-transparent shadow-[0_0_12px_rgba(34,211,238,0.6)]"></div>
                    <div class="absolute -bottom-5 left-1/2 -translate-x-1/2 whitespace-nowrap text-[8.5px] font-mono font-bold tracking-widest text-slate-500 group-hover:text-cyan-400 transition-colors flex items-center gap-1 opacity-70">
                        <span class="text-cyan-400">+</span>
                        <span>SOCIAL_ADS // TRAFFIC_STACK</span>
                    </div>

                    <!-- 1. Katman: Taban / Zemin Parçaları -->
                    <!-- Instagram (Sol Taban) -->
                    <div class="social-token token-insta" style="left: 6px; bottom: 0px; --target-rot: -14deg; animation-delay: 0.15s; z-index: 10;">
                        <svg viewBox="0 0 24 24" class="w-5 h-5 text-white fill-current">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </div>

                    <!-- TikTok (Orta-Sol Taban) -->
                    <div class="social-token token-tiktok" style="left: 52px; bottom: 2px; --target-rot: 8deg; animation-delay: 0.35s; z-index: 11;">
                        <svg viewBox="0 0 24 24" class="w-5 h-5">
                            <path fill="#25F4EE" d="M16.6 5.82A4.278 4.278 0 0 1 15.54 3h-3.09v12.4a2.592 2.592 0 0 1-2.59 2.5 2.592 2.592 0 0 1-2.59-2.5 2.592 2.592 0 0 1 2.59-2.5c.34 0 .67.06.97.17V9.89a5.77 5.77 0 0 0-.97-.08 5.79 5.79 0 0 0-5.79 5.79 5.79 5.79 0 0 0 5.79 5.79 5.79 5.79 0 0 0 5.79-5.79V8.78c1.37.98 3.03 1.56 4.84 1.56V7.24a4.34 4.34 0 0 1-3.89-1.42z"/>
                            <path fill="#FE2C55" d="M17.4 5.82A4.278 4.278 0 0 1 16.34 3h-3.09v12.4a2.592 2.592 0 0 1-2.59 2.5 2.592 2.592 0 0 1-2.59-2.5c.34 0 .67.06.97.17V9.89a5.77 5.77 0 0 0-.97-.08 5.79 5.79 0 0 0-5.79 5.79 5.79 5.79 0 0 0 5.79 5.79 5.79 5.79 0 0 0 5.79-5.79V8.78c1.37.98 3.03 1.56 4.84 1.56V7.24a4.34 4.34 0 0 1-3.89-1.42z" style="mix-blend-mode: screen;"/>
                            <path fill="#FFFFFF" d="M17 5.82A4.278 4.278 0 0 1 15.94 3h-3.09v12.4a2.592 2.592 0 0 1-2.59 2.5 2.592 2.592 0 0 1-2.59-2.5 2.592 2.592 0 0 1 2.59-2.5c.34 0 .67.06.97.17V9.89a5.77 5.77 0 0 0-.97-.08 5.79 5.79 0 0 0-5.79 5.79 5.79 5.79 0 0 0 5.79 5.79 5.79 5.79 0 0 0 5.79-5.79V8.78c1.37.98 3.03 1.56 4.84 1.56V7.24a4.34 4.34 0 0 1-3.89-1.42z"/>
                        </svg>
                    </div>

                    <!-- Facebook (Orta-Sağ Taban) -->
                    <div class="social-token token-fb" style="left: 98px; bottom: 0px; --target-rot: -10deg; animation-delay: 0.55s; z-index: 10;">
                        <svg viewBox="0 0 24 24" class="w-5 h-5 text-white fill-current">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </div>

                    <!-- Instagram (Sağ Taban) -->
                    <div class="social-token token-insta" style="left: 144px; bottom: 3px; --target-rot: 18deg; animation-delay: 0.75s; z-index: 12;">
                        <svg viewBox="0 0 24 24" class="w-5 h-5 text-white fill-current">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </div>

                    <!-- 2. Katman: Orta Seviye (Tabanların Arasına Oturanlar) -->
                    <!-- Facebook (Sol Orta) -->
                    <div class="social-token token-fb" style="left: 26px; bottom: 34px; --target-rot: 14deg; animation-delay: 0.95s; z-index: 15;">
                        <svg viewBox="0 0 24 24" class="w-5 h-5 text-white fill-current">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </div>

                    <!-- TikTok (Merkez Orta) -->
                    <div class="social-token token-tiktok" style="left: 74px; bottom: 37px; --target-rot: -18deg; animation-delay: 1.15s; z-index: 16;">
                        <svg viewBox="0 0 24 24" class="w-5 h-5">
                            <path fill="#25F4EE" d="M16.6 5.82A4.278 4.278 0 0 1 15.54 3h-3.09v12.4a2.592 2.592 0 0 1-2.59 2.5 2.592 2.592 0 0 1-2.59-2.5 2.592 2.592 0 0 1 2.59-2.5c.34 0 .67.06.97.17V9.89a5.77 5.77 0 0 0-.97-.08 5.79 5.79 0 0 0-5.79 5.79 5.79 5.79 0 0 0 5.79 5.79 5.79 5.79 0 0 0 5.79-5.79V8.78c1.37.98 3.03 1.56 4.84 1.56V7.24a4.34 4.34 0 0 1-3.89-1.42z"/>
                            <path fill="#FE2C55" d="M17.4 5.82A4.278 4.278 0 0 1 16.34 3h-3.09v12.4a2.592 2.592 0 0 1-2.59 2.5 2.592 2.592 0 0 1-2.59-2.5 2.592 2.592 0 0 1 2.59-2.5c.34 0 .67.06.97.17V9.89a5.77 5.77 0 0 0-.97-.08 5.79 5.79 0 0 0-5.79 5.79 5.79 5.79 0 0 0 5.79 5.79 5.79 5.79 0 0 0 5.79-5.79V8.78c1.37.98 3.03 1.56 4.84 1.56V7.24a4.34 4.34 0 0 1-3.89-1.42z" style="mix-blend-mode: screen;"/>
                            <path fill="#FFFFFF" d="M17 5.82A4.278 4.278 0 0 1 15.94 3h-3.09v12.4a2.592 2.592 0 0 1-2.59 2.5 2.592 2.592 0 0 1-2.59-2.5 2.592 2.592 0 0 1 2.59-2.5c.34 0 .67.06.97.17V9.89a5.77 5.77 0 0 0-.97-.08 5.79 5.79 0 0 0-5.79 5.79 5.79 5.79 0 0 0 5.79 5.79 5.79 5.79 0 0 0 5.79-5.79V8.78c1.37.98 3.03 1.56 4.84 1.56V7.24a4.34 4.34 0 0 1-3.89-1.42z"/>
                        </svg>
                    </div>

                    <!-- Instagram (Sağ Orta) -->
                    <div class="social-token token-insta" style="left: 122px; bottom: 31px; --target-rot: 6deg; animation-delay: 1.35s; z-index: 15;">
                        <svg viewBox="0 0 24 24" class="w-5 h-5 text-white fill-current">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </div>

                    <!-- 3. Katman: Üst Seviye -->
                    <!-- Facebook (Üst Sol) -->
                    <div class="social-token token-fb" style="left: 46px; bottom: 67px; --target-rot: -8deg; animation-delay: 1.55s; z-index: 20;">
                        <svg viewBox="0 0 24 24" class="w-5 h-5 text-white fill-current">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </div>

                    <!-- TikTok (Üst Sağ) -->
                    <div class="social-token token-tiktok" style="left: 98px; bottom: 69px; --target-rot: 22deg; animation-delay: 1.75s; z-index: 21;">
                        <svg viewBox="0 0 24 24" class="w-5 h-5">
                            <path fill="#25F4EE" d="M16.6 5.82A4.278 4.278 0 0 1 15.54 3h-3.09v12.4a2.592 2.592 0 0 1-2.59 2.5 2.592 2.592 0 0 1-2.59-2.5 2.592 2.592 0 0 1 2.59-2.5c.34 0 .67.06.97.17V9.89a5.77 5.77 0 0 0-.97-.08 5.79 5.79 0 0 0-5.79 5.79 5.79 5.79 0 0 0 5.79 5.79 5.79 5.79 0 0 0 5.79-5.79V8.78c1.37.98 3.03 1.56 4.84 1.56V7.24a4.34 4.34 0 0 1-3.89-1.42z"/>
                            <path fill="#FE2C55" d="M17.4 5.82A4.278 4.278 0 0 1 16.34 3h-3.09v12.4a2.592 2.592 0 0 1-2.59 2.5 2.592 2.592 0 0 1-2.59-2.5 2.592 2.592 0 0 1 2.59-2.5c.34 0 .67.06.97.17V9.89a5.77 5.77 0 0 0-.97-.08 5.79 5.79 0 0 0-5.79 5.79 5.79 5.79 0 0 0 5.79 5.79 5.79 5.79 0 0 0 5.79-5.79V8.78c1.37.98 3.03 1.56 4.84 1.56V7.24a4.34 4.34 0 0 1-3.89-1.42z" style="mix-blend-mode: screen;"/>
                            <path fill="#FFFFFF" d="M17 5.82A4.278 4.278 0 0 1 15.94 3h-3.09v12.4a2.592 2.592 0 0 1-2.59 2.5 2.592 2.592 0 0 1-2.59-2.5 2.592 2.592 0 0 1 2.59-2.5c.34 0 .67.06.97.17V9.89a5.77 5.77 0 0 0-.97-.08 5.79 5.79 0 0 0-5.79 5.79 5.79 5.79 0 0 0 5.79 5.79 5.79 5.79 0 0 0 5.79-5.79V8.78c1.37.98 3.03 1.56 4.84 1.56V7.24a4.34 4.34 0 0 1-3.89-1.42z"/>
                        </svg>
                    </div>

                    <!-- 4. Katman: Zirve / Tepe Tacı -->
                    <!-- Instagram (Zirve Parçası) -->
                    <div class="social-token token-insta" style="left: 72px; bottom: 102px; --target-rot: -4deg; animation-delay: 1.95s; z-index: 25;">
                        <svg viewBox="0 0 24 24" class="w-5 h-5 text-white fill-current">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </div>
                </div>
            </div>
                </div>

                <!-- Alt Başlık / Açıklama -->
                <p class="mt-4 sm:mt-6 text-xs sm:text-base md:text-xl text-slate-300 max-w-2xl mx-auto leading-relaxed font-normal">
                    {{ $siteSettings['hero_subtitle'] ?? 'Mobil oyun, mobil uygulama ve kurumsal yazılım geliştirme; profesyonel sosyal medya yönetimi ve yüksek ROAS odaklı Meta & Google Ads reklam stratejileri.' }}
                </p>

                <!-- Eylem Butonları (Mobilde Sade Tek Buton, Masaüstünde 3 Buton) -->
                <div class="mt-8 sm:mt-10 flex flex-wrap items-center justify-center gap-3.5 sm:gap-4">
                    <!-- 1. Ana Eylem Butonu (Mobilde TEK BUTON, Masaüstünde Öne Çıkan CTA) -->
                    <a href="{{ route('projects.index') }}" class="w-full sm:w-auto px-8 py-3.5 sm:py-4 bg-gradient-to-r from-indigo-600 via-indigo-500 to-cyan-500 hover:from-indigo-500 hover:to-cyan-400 text-white text-xs sm:text-sm font-extrabold rounded-2xl shadow-xl shadow-indigo-600/35 border border-indigo-400/30 transition-all duration-300 transform hover:-translate-y-0.5 active:scale-95 flex items-center justify-center gap-2.5">
                        <i class="fas fa-layer-group text-xs text-indigo-200"></i>
                        <span>Projelerimizi İnceleyin</span>
                        <i class="fas fa-arrow-right text-[11px] opacity-90"></i>
                    </a>
                    
                    <!-- 2. Teklif Butonu (Mobilde Gizli, Masaüstünde Görünür) -->
                    <a href="{{ route('service.create') }}" class="hidden sm:inline-flex w-full sm:w-auto px-7 py-3.5 sm:py-4 bg-slate-900/90 hover:bg-slate-800 text-slate-200 hover:text-white border border-slate-700/80 hover:border-indigo-500/50 text-xs sm:text-sm font-bold rounded-2xl transition-all duration-300 transform hover:-translate-y-0.5 active:scale-95 items-center justify-center gap-2 shadow-xs">
                        <i class="fas fa-file-invoice text-indigo-400 text-xs"></i>
                        <span>Proje Teklifi Alın</span>
                    </a>
                </div>

                <div class="mt-8 sm:mt-20 max-w-5xl mx-auto">
                    <p class="text-[10px] sm:text-xs font-mono font-medium text-slate-400 uppercase tracking-[0.2em] mb-4 sm:mb-6">Kullanılan Yazılımlar &amp; Platformlar</p>
                    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-2 sm:gap-3">
                        <div class="p-2 sm:p-3 rounded-xl sm:rounded-2xl bg-slate-900/60 border border-slate-800 hover:border-indigo-500/50 flex items-center justify-center gap-1.5 sm:gap-2 text-[11px] sm:text-xs font-mono text-slate-200 hover:text-white transition-all shadow-xs">
                            <i class="fas fa-gamepad text-indigo-400 text-xs"></i> Unity (C#)
                        </div>
                        <div class="p-2 sm:p-3 rounded-xl sm:rounded-2xl bg-slate-900/60 border border-slate-800 hover:border-indigo-500/50 flex items-center justify-center gap-1.5 sm:gap-2 text-[11px] sm:text-xs font-mono text-slate-200 hover:text-white transition-all shadow-xs">
                            <i class="fab fa-apple text-slate-200 text-xs"></i> iOS (Swift)
                        </div>
                        <div class="p-2 sm:p-3 rounded-xl sm:rounded-2xl bg-slate-900/60 border border-slate-800 hover:border-indigo-500/50 flex items-center justify-center gap-1.5 sm:gap-2 text-[11px] sm:text-xs font-mono text-slate-200 hover:text-white transition-all shadow-xs">
                            <i class="fab fa-android text-emerald-400 text-xs"></i> Android
                        </div>
                        <div class="p-2 sm:p-3 rounded-xl sm:rounded-2xl bg-slate-900/60 border border-slate-800 hover:border-indigo-500/50 flex items-center justify-center gap-1.5 sm:gap-2 text-[11px] sm:text-xs font-mono text-slate-200 hover:text-white transition-all shadow-xs">
                            <i class="fas fa-mobile-alt text-sky-400 text-xs"></i> Flutter
                        </div>
                        <div class="p-2 sm:p-3 rounded-xl sm:rounded-2xl bg-slate-900/60 border border-slate-800 hover:border-indigo-500/50 flex items-center justify-center gap-1.5 sm:gap-2 text-[11px] sm:text-xs font-mono text-slate-200 hover:text-white transition-all shadow-xs">
                            <i class="fab fa-laravel text-red-400 text-xs"></i> Laravel
                        </div>
                        <div class="p-2 sm:p-3 rounded-xl sm:rounded-2xl bg-slate-900/60 border border-slate-800 hover:border-indigo-500/50 flex items-center justify-center gap-1.5 sm:gap-2 text-[11px] sm:text-xs font-mono text-slate-200 hover:text-white transition-all shadow-xs">
                            <i class="fab fa-react text-cyan-400 text-xs"></i> React / Next
                        </div>
                        <div class="p-2 sm:p-3 rounded-xl sm:rounded-2xl bg-slate-900/60 border border-slate-800 hover:border-blue-500/50 flex items-center justify-center gap-1.5 sm:gap-2 text-[11px] sm:text-xs font-mono text-slate-200 hover:text-white transition-all shadow-xs">
                            <i class="fab fa-meta text-blue-400 text-xs"></i> Meta Ads
                        </div>
                        <div class="p-2 sm:p-3 rounded-xl sm:rounded-2xl bg-slate-900/60 border border-slate-800 hover:border-amber-500/50 flex items-center justify-center gap-1.5 sm:gap-2 text-[11px] sm:text-xs font-mono text-slate-200 hover:text-white transition-all shadow-xs">
                            <i class="fab fa-google text-amber-400 text-xs"></i> Google Ads
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. Core Expertise Areas (4 Ana Uzmanlık Alanı) -->
        <section id="hizmetler" class="py-24 sm:py-32 bg-slate-900 text-white border-b border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-3xl mb-16">
                    <h2 class="text-3xl sm:text-5xl font-black text-white tracking-tight">
                        Fikirlerinizi Dijital Dünyada Güçlü Ürünlere Dönüştürüyoruz
                    </h2>
                    <p class="text-slate-300 text-sm sm:text-base mt-4 leading-relaxed font-normal">
                        Oyun mekaniği tasarımından bulut mikroservis mimarisine, profesyonel sosyal medya yönetiminden yüksek ROAS odaklı Meta ve Google Ads reklam kampanyalarına kadar uçtan uca dijital büyüme sağlıyoruz.
                    </p>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
                    <!-- Mobil Oyun Geliştirme -->
                    <div class="bg-slate-950 rounded-2xl sm:rounded-3xl p-3 sm:p-6 border border-slate-800 hover:border-indigo-500/50 transition-all duration-300 flex flex-col justify-between group shadow-xl">
                        <div>
                            <!-- Görsel Banner -->
                            <div class="relative overflow-hidden rounded-xl sm:rounded-2xl mb-2.5 sm:mb-5 aspect-[16/10] border border-slate-800/90 group-hover:border-indigo-500/40 transition-colors">
                                <img src="{{ asset('images/services/service-game-dev.jpg') }}" alt="Mobil Oyun Geliştirme" class="w-full h-full object-cover object-center group-hover:scale-108 transition-transform duration-500" loading="lazy">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/95 via-slate-950/20 to-transparent"></div>
                                <div class="absolute bottom-1.5 left-1.5 sm:bottom-3 sm:left-3 px-1.5 sm:px-2.5 py-0.5 sm:py-1 rounded-lg sm:rounded-xl bg-slate-900/85 backdrop-blur-md border border-indigo-500/30 text-indigo-300 text-[8px] sm:text-xs font-black flex items-center gap-1 sm:gap-1.5 shadow-md">
                                    <i class="fas fa-gamepad text-indigo-400 text-[8px] sm:text-xs"></i>
                                    <span class="tracking-wider uppercase text-[7.5px] sm:text-[10px]">Oyun Stüdyosu</span>
                                </div>
                            </div>

                            <h3 class="text-xs sm:text-xl font-black text-white mt-1 group-hover:text-indigo-300 transition-colors line-clamp-1 sm:line-clamp-none">
                                Mobil Oyun Geliştirme
                            </h3>
                            <p class="text-slate-300 text-[10px] sm:text-sm mt-1 sm:mt-2.5 leading-snug sm:leading-relaxed line-clamp-2 sm:line-clamp-none font-normal">
                                Unity motorunda C# ile 2D/3D mekanikler, fizik simülasyonları, akıcı oyun döngüsü ve App Store &amp; Google Play yayınlama.
                            </p>

                            <!-- Mobilde Kompakt Haplar -->
                            <div class="flex flex-wrap gap-1 mt-2 sm:hidden">
                                <span class="px-1.5 py-0.5 rounded bg-indigo-950/70 text-indigo-300 text-[8px] font-mono border border-indigo-800/40">2D/3D</span>
                                <span class="px-1.5 py-0.5 rounded bg-indigo-950/70 text-indigo-300 text-[8px] font-mono border border-indigo-800/40">60 FPS</span>
                            </div>

                            <ul class="hidden sm:block mt-5 space-y-2.5 text-xs text-slate-300 border-t border-slate-800/80 pt-4">
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check text-indigo-400 text-[10px] shrink-0"></i> 2D &amp; 3D Hyper / Mid-Core
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check text-indigo-400 text-[10px] shrink-0"></i> Cihaz Optimizasyonu &amp; 60 FPS
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check text-indigo-400 text-[10px] shrink-0"></i> In-App Satın Alma &amp; Reklam
                                </li>
                            </ul>
                        </div>

                        <div class="mt-2.5 sm:mt-6 pt-2 sm:pt-4 border-t border-slate-800/80">
                            <a href="{{ route('service.create') }}" class="inline-flex items-center gap-1 text-[10px] sm:text-xs font-bold text-indigo-400 hover:text-white transition">
                                <span>Oyun Teklifi Alın</span>
                                <i class="fas fa-arrow-right text-[8px] sm:text-[10px]"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Mobil Uygulama Geliştirme -->
                    <div class="bg-slate-950 rounded-2xl sm:rounded-3xl p-3 sm:p-6 border border-slate-800 hover:border-indigo-500/50 transition-all duration-300 flex flex-col justify-between group shadow-xl">
                        <div>
                            <!-- Görsel Banner -->
                            <div class="relative overflow-hidden rounded-xl sm:rounded-2xl mb-2.5 sm:mb-5 aspect-[16/10] border border-slate-800/90 group-hover:border-indigo-500/40 transition-colors">
                                <img src="{{ asset('images/services/service-mobile-app.jpg') }}" alt="Mobil Uygulama" class="w-full h-full object-cover object-center group-hover:scale-108 transition-transform duration-500" loading="lazy">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/95 via-slate-950/20 to-transparent"></div>
                                <div class="absolute bottom-1.5 left-1.5 sm:bottom-3 sm:left-3 px-1.5 sm:px-2.5 py-0.5 sm:py-1 rounded-lg sm:rounded-xl bg-slate-900/85 backdrop-blur-md border border-indigo-500/30 text-indigo-300 text-[8px] sm:text-xs font-black flex items-center gap-1 sm:gap-1.5 shadow-md">
                                    <i class="fas fa-mobile-screen-button text-indigo-400 text-[8px] sm:text-xs"></i>
                                    <span class="tracking-wider uppercase text-[7.5px] sm:text-[10px]">iOS &amp; Android</span>
                                </div>
                            </div>

                            <h3 class="text-xs sm:text-xl font-black text-white mt-1 group-hover:text-indigo-300 transition-colors line-clamp-1 sm:line-clamp-none">
                                Mobil Uygulama
                            </h3>
                            <p class="text-slate-300 text-[10px] sm:text-sm mt-1 sm:mt-2.5 leading-snug sm:leading-relaxed line-clamp-2 sm:line-clamp-none font-normal">
                                iOS (Swift) ve Android (Kotlin) native mimariler veya Flutter ile yüksek performanslı cross-platform kurumsal uygulamalar.
                            </p>

                            <!-- Mobilde Kompakt Haplar -->
                            <div class="flex flex-wrap gap-1 mt-2 sm:hidden">
                                <span class="px-1.5 py-0.5 rounded bg-indigo-950/70 text-indigo-300 text-[8px] font-mono border border-indigo-800/40">iOS & Android</span>
                                <span class="px-1.5 py-0.5 rounded bg-indigo-950/70 text-indigo-300 text-[8px] font-mono border border-indigo-800/40">Flutter</span>
                            </div>

                            <ul class="hidden sm:block mt-5 space-y-2.5 text-xs text-slate-300 border-t border-slate-800/80 pt-4">
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check text-indigo-400 text-[10px] shrink-0"></i> Swift, Kotlin &amp; Flutter
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check text-indigo-400 text-[10px] shrink-0"></i> Güvenli Kimlik &amp; API Entegrasyonu
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check text-indigo-400 text-[10px] shrink-0"></i> Push Bildirim &amp; Analitik
                                </li>
                            </ul>
                        </div>

                        <div class="mt-2.5 sm:mt-6 pt-2 sm:pt-4 border-t border-slate-800/80">
                            <a href="{{ route('service.create') }}" class="inline-flex items-center gap-1 text-[10px] sm:text-xs font-bold text-indigo-400 hover:text-white transition">
                                <span>Uygulama Teklifi</span>
                                <i class="fas fa-arrow-right text-[8px] sm:text-[10px]"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Web & Kurumsal Yazılım -->
                    <div class="bg-slate-950 rounded-2xl sm:rounded-3xl p-3 sm:p-6 border border-slate-800 hover:border-indigo-500/50 transition-all duration-300 flex flex-col justify-between group shadow-xl">
                        <div>
                            <!-- Görsel Banner -->
                            <div class="relative overflow-hidden rounded-xl sm:rounded-2xl mb-2.5 sm:mb-5 aspect-[16/10] border border-slate-800/90 group-hover:border-indigo-500/40 transition-colors">
                                <img src="{{ asset('images/services/service-web-saas.jpg') }}" alt="Web & Kurumsal Yazılım" class="w-full h-full object-cover object-center group-hover:scale-108 transition-transform duration-500" loading="lazy">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/95 via-slate-950/20 to-transparent"></div>
                                <div class="absolute bottom-1.5 left-1.5 sm:bottom-3 sm:left-3 px-1.5 sm:px-2.5 py-0.5 sm:py-1 rounded-lg sm:rounded-xl bg-slate-900/85 backdrop-blur-md border border-indigo-500/30 text-indigo-300 text-[8px] sm:text-xs font-black flex items-center gap-1 sm:gap-1.5 shadow-md">
                                    <i class="fas fa-code text-indigo-400 text-[8px] sm:text-xs"></i>
                                    <span class="tracking-wider uppercase text-[7.5px] sm:text-[10px]">SaaS &amp; Web</span>
                                </div>
                            </div>

                            <h3 class="text-xs sm:text-xl font-black text-white mt-1 group-hover:text-indigo-300 transition-colors line-clamp-1 sm:line-clamp-none">
                                Web &amp; Kurumsal Yazılım
                            </h3>
                            <p class="text-slate-300 text-[10px] sm:text-sm mt-1 sm:mt-2.5 leading-snug sm:leading-relaxed line-clamp-2 sm:line-clamp-none font-normal">
                                Yüksek trafikli SaaS platformları, özel yönetim panelleri, mikroservis mimarileri ve güvenli RESTful / GraphQL API altyapıları.
                            </p>

                            <!-- Mobilde Kompakt Haplar -->
                            <div class="flex flex-wrap gap-1 mt-2 sm:hidden">
                                <span class="px-1.5 py-0.5 rounded bg-indigo-950/70 text-indigo-300 text-[8px] font-mono border border-indigo-800/40">SaaS / B2B</span>
                                <span class="px-1.5 py-0.5 rounded bg-indigo-950/70 text-indigo-300 text-[8px] font-mono border border-indigo-800/40">Laravel</span>
                            </div>

                            <ul class="hidden sm:block mt-5 space-y-2.5 text-xs text-slate-300 border-t border-slate-800/80 pt-4">
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check text-indigo-400 text-[10px] shrink-0"></i> Ölçeklenebilir SaaS &amp; B2B Portallar
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check text-indigo-400 text-[10px] shrink-0"></i> Laravel &amp; Modern JS
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check text-indigo-400 text-[10px] shrink-0"></i> Ödeme Sistemleri &amp; Entegrasyon
                                </li>
                            </ul>
                        </div>

                        <div class="mt-2.5 sm:mt-6 pt-2 sm:pt-4 border-t border-slate-800/80">
                            <a href="{{ route('service.create') }}" class="inline-flex items-center gap-1 text-[10px] sm:text-xs font-bold text-indigo-400 hover:text-white transition">
                                <span>Yazılım Teklifi</span>
                                <i class="fas fa-arrow-right text-[8px] sm:text-[10px]"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Sosyal Medya Yönetimi & Meta / Ads Reklamcılığı -->
                    <div class="bg-slate-950 rounded-2xl sm:rounded-3xl p-3 sm:p-6 border border-slate-800 hover:border-indigo-500/50 transition-all duration-300 flex flex-col justify-between group shadow-xl">
                        <div>
                            <!-- Görsel Banner -->
                            <div class="relative overflow-hidden rounded-xl sm:rounded-2xl mb-2.5 sm:mb-5 aspect-[16/10] border border-slate-800/90 group-hover:border-indigo-500/40 transition-colors">
                                <img src="{{ asset('images/services/service-social-ads.jpg') }}" alt="Sosyal Medya & Ads" class="w-full h-full object-cover object-center group-hover:scale-108 transition-transform duration-500" loading="lazy">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/95 via-slate-950/20 to-transparent"></div>
                                <div class="absolute bottom-1.5 left-1.5 sm:bottom-3 sm:left-3 px-1.5 sm:px-2.5 py-0.5 sm:py-1 rounded-lg sm:rounded-xl bg-slate-900/85 backdrop-blur-md border border-indigo-500/30 text-indigo-300 text-[8px] sm:text-xs font-black flex items-center gap-1 sm:gap-1.5 shadow-md">
                                    <i class="fas fa-bullhorn text-indigo-400 text-[8px] sm:text-xs"></i>
                                    <span class="tracking-wider uppercase text-[7.5px] sm:text-[10px]">Sosyal &amp; Reklam</span>
                                </div>
                            </div>

                            <h3 class="text-xs sm:text-xl font-black text-white mt-1 group-hover:text-indigo-300 transition-colors line-clamp-1 sm:line-clamp-none">
                                Sosyal Medya &amp; Ads
                            </h3>
                            <p class="text-slate-300 text-[10px] sm:text-sm mt-1 sm:mt-2.5 leading-snug sm:leading-relaxed line-clamp-2 sm:line-clamp-none font-normal">
                                Meta (Instagram &amp; Facebook) Ads, Google Ads ve TikTok reklamları. Hedef kitle analizi, ROAS optimizasyonu ve profesyonel hesap yönetimi.
                            </p>

                            <!-- Mobilde Kompakt Haplar -->
                            <div class="flex flex-wrap gap-1 mt-2 sm:hidden">
                                <span class="px-1.5 py-0.5 rounded bg-indigo-950/70 text-indigo-300 text-[8px] font-mono border border-indigo-800/40">Meta Ads</span>
                                <span class="px-1.5 py-0.5 rounded bg-indigo-950/70 text-indigo-300 text-[8px] font-mono border border-indigo-800/40">Google Ads</span>
                            </div>

                            <ul class="hidden sm:block mt-5 space-y-2.5 text-xs text-slate-300 border-t border-slate-800/80 pt-4">
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check text-indigo-400 text-[10px] shrink-0"></i> Instagram, Facebook &amp; TikTok
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check text-indigo-400 text-[10px] shrink-0"></i> Meta Pixel, CAPI &amp; Google Ads
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check text-indigo-400 text-[10px] shrink-0"></i> Yüksek ROAS Hedefli Performans
                                </li>
                            </ul>
                        </div>

                        <div class="mt-2.5 sm:mt-6 pt-2 sm:pt-4 border-t border-slate-800/80">
                            <a href="{{ route('service.create') }}" class="inline-flex items-center gap-1 text-[10px] sm:text-xs font-bold text-indigo-400 hover:text-white transition">
                                <span>Reklam Teklifi</span>
                                <i class="fas fa-arrow-right text-[8px] sm:text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. Featured Projects Vitrini -->
        <section class="py-24 sm:py-32 bg-slate-950 text-white border-b border-slate-900">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 mb-16">
                    <div>
                        <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">Öne Çıkan Projelerimiz</h2>
                        <p class="text-slate-300 text-sm mt-2 max-w-xl font-normal">
                            Mobil oyun, mobil sağlık ve lojistik/finans sektörleri için hayata geçirdiğimiz yazılım sistemleri.
                        </p>
                    </div>
                    <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-2 text-sm font-extrabold text-indigo-400 hover:text-cyan-400 transition">
                        <span>Tüm Projeleri Görüntüle</span>
                        <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>

                @if(isset($featuredProjects) && $featuredProjects->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($featuredProjects as $project)
                            <div class="bg-slate-900/90 rounded-3xl overflow-hidden border border-slate-800 hover:border-indigo-500/50 shadow-xl transition-all duration-300 flex flex-col group hover:-translate-y-1">
                                <div class="relative h-60 overflow-hidden bg-slate-950 flex items-center justify-center">
                                    @if($project->featured_image)
                                        <img src="{{ asset('storage/' . $project->featured_image) }}" alt="{{ $project->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 text-indigo-400">
                                            <i class="fas fa-terminal text-5xl opacity-40"></i>
                                        </div>
                                    @endif
                                    
                                    <div class="absolute top-4 left-4">
                                        <span class="px-3 py-1 bg-slate-900/80 backdrop-blur-md text-[11px] font-black rounded-full text-indigo-300 border border-white/10">
                                            {{ $project->status }}
                                        </span>
                                    </div>
                                    @if($project->category)
                                        <div class="absolute bottom-4 left-4">
                                            <span class="px-3 py-1 bg-black/60 backdrop-blur-md text-[11px] font-semibold rounded-full text-white">
                                                {{ $project->category }}
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                <div class="p-7 flex-1 flex flex-col justify-between">
                                    <div>
                                        <h3 class="text-xl font-extrabold text-white group-hover:text-indigo-400 transition-colors">
                                            <a href="{{ route('projects.show', $project->slug) }}">{{ $project->title }}</a>
                                        </h3>
                                        <p class="text-slate-300 text-xs sm:text-sm mt-3 line-clamp-3 leading-relaxed font-normal">
                                            {{ $project->summary }}
                                        </p>
                                    </div>

                                    <div class="mt-6 pt-4 border-t border-slate-800 flex items-center justify-between">
                                        <a href="{{ route('projects.show', $project->slug) }}" class="text-xs font-extrabold text-indigo-400 hover:text-cyan-400 flex items-center gap-1.5 transition">
                                            <span>Detayları İncele</span>
                                            <i class="fas fa-arrow-right text-[10px]"></i>
                                        </a>
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteSettings['whatsapp'] ?? '905321112233') }}?text={{ urlencode('Merhaba, ' . $project->title . ' projeniz hakkında detay almak istiyorum.') }}" target="_blank" class="p-2.5 bg-emerald-950/60 text-emerald-400 hover:bg-emerald-600 hover:text-white border border-emerald-800/40 rounded-xl text-xs font-bold transition-all" title="Proje Hakkında Bilgi Al">
                                            <i class="fab fa-whatsapp"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-16 bg-slate-900/80 rounded-3xl border border-slate-800 p-8 max-w-lg mx-auto">
                        <div class="w-16 h-16 bg-indigo-950 text-indigo-400 rounded-2xl flex items-center justify-center mx-auto mb-4 text-2xl border border-indigo-800/50">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <h3 class="text-base font-extrabold text-white">Projeler Hazırlanıyor</h3>
                        <p class="text-xs text-slate-400 mt-1">Geliştirme aşamasındaki çalışmalarımız kısa süre içinde burada sergilenecektir.</p>
                    </div>
                @endif
            </div>
        </section>

        <!-- 4. Interactive Project Scope & Estimator Wizard (Hızlı Fikir & Bütçe Sihirbazı) -->
        <section class="py-24 sm:py-32 bg-slate-950 text-white border-b border-slate-900" x-data="{
            platform: 'game',
            tier: 'mvp',
            get estimate() {
                if (this.platform === 'game') {
                    return this.tier === 'mvp' ? '4 - 6 Hafta' : (this.tier === 'growth' ? '8 - 12 Hafta' : '14+ Hafta');
                } else if (this.platform === 'app') {
                    return this.tier === 'mvp' ? '3 - 5 Hafta' : (this.tier === 'growth' ? '6 - 10 Hafta' : '12+ Hafta');
                } else if (this.platform === 'saas') {
                    return this.tier === 'mvp' ? '2 - 4 Hafta' : (this.tier === 'growth' ? '5 - 8 Hafta' : '10+ Hafta');
                } else {
                    return this.tier === 'mvp' ? '1 - 2 Hafta (Kurulum)' : (this.tier === 'growth' ? 'Aylık Yönetim' : '360° Sürekli Büyüme');
                }
            },
            get platformName() {
                if (this.platform === 'game') return 'Mobil Oyun (Unity 2D/3D)';
                if (this.platform === 'app') return 'Mobil Uygulama (iOS/Android)';
                if (this.platform === 'saas') return 'Web & Kurumsal SaaS';
                return 'Sosyal Medya Yönetimi & Meta/Ads Reklamcılığı';
            }
        }">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-14">
                    <h2 class="text-3xl sm:text-5xl font-black text-white tracking-tight">
                        Projenizin Süre &amp; Yol Haritasını Simüle Edin
                    </h2>
                    <p class="text-slate-300 text-sm sm:text-base mt-4 font-normal">
                        Hedeflediğiniz platformu ve ölçeği seçin; tahmini sprint takvimini anında görün ve tek tıkla resmi teklife dönüştürün.
                    </p>
                </div>

                <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-10 shadow-2xl space-y-8">
                    <!-- Adım 1: Platform Seçimi -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">1. Projenizin Ana Platformu</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                            <button type="button" @click="platform = 'game'" :class="platform === 'game' ? 'bg-indigo-600 text-white border-indigo-500 shadow-lg shadow-indigo-600/30' : 'bg-slate-950 text-slate-300 border-slate-800 hover:border-slate-700'" class="p-4 rounded-2xl border text-left transition-all cursor-pointer">
                                <div class="text-lg mb-1"><i class="fas fa-gamepad"></i></div>
                                <div class="font-extrabold text-sm">Mobil Oyun</div>
                                <div class="text-[11px] opacity-75 mt-0.5">Unity 2D/3D &amp; C#</div>
                            </button>
                            <button type="button" @click="platform = 'app'" :class="platform === 'app' ? 'bg-indigo-600 text-white border-indigo-500 shadow-lg shadow-indigo-600/30' : 'bg-slate-950 text-slate-300 border-slate-800 hover:border-slate-700'" class="p-4 rounded-2xl border text-left transition-all cursor-pointer">
                                <div class="text-lg mb-1"><i class="fas fa-mobile-screen-button"></i></div>
                                <div class="font-extrabold text-sm">Mobil Uygulama</div>
                                <div class="text-[11px] opacity-75 mt-0.5">iOS Swift &amp; Flutter</div>
                            </button>
                            <button type="button" @click="platform = 'saas'" :class="platform === 'saas' ? 'bg-indigo-600 text-white border-indigo-500 shadow-lg shadow-indigo-600/30' : 'bg-slate-950 text-slate-300 border-slate-800 hover:border-slate-700'" class="p-4 rounded-2xl border text-left transition-all cursor-pointer">
                                <div class="text-lg mb-1"><i class="fas fa-code"></i></div>
                                <div class="font-extrabold text-sm">Web &amp; SaaS</div>
                                <div class="text-[11px] opacity-75 mt-0.5">Bulut &amp; B2B Portallar</div>
                            </button>
                            <button type="button" @click="platform = 'ads'" :class="platform === 'ads' ? 'bg-indigo-600 text-white border-indigo-500 shadow-lg shadow-indigo-600/30' : 'bg-slate-950 text-slate-300 border-slate-800 hover:border-slate-700'" class="p-4 rounded-2xl border text-left transition-all cursor-pointer">
                                <div class="text-lg mb-1"><i class="fas fa-bullhorn text-pink-400"></i></div>
                                <div class="font-extrabold text-sm">Sosyal &amp; Ads</div>
                                <div class="text-[11px] opacity-75 mt-0.5">Meta, TikTok &amp; Google</div>
                            </button>
                        </div>
                    </div>

                    <!-- Adım 2: Ölçek / Aşama -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">2. Hedeflenen Kapsam &amp; Geliştirme Seviyesi</label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <button type="button" @click="tier = 'mvp'" :class="tier === 'mvp' ? 'bg-indigo-600 text-white border-indigo-500 shadow-lg shadow-indigo-600/30' : 'bg-slate-950 text-slate-300 border-slate-800 hover:border-slate-700'" class="p-4 rounded-2xl border text-left transition-all cursor-pointer">
                                <div class="font-extrabold text-sm">MVP / İlk Sürüm</div>
                                <div class="text-[11px] opacity-75 mt-0.5">Pazar testi &amp; çekirdek fonksiyonlar</div>
                            </button>
                            <button type="button" @click="tier = 'growth'" :class="tier === 'growth' ? 'bg-indigo-600 text-white border-indigo-500 shadow-lg shadow-indigo-600/30' : 'bg-slate-950 text-slate-300 border-slate-800 hover:border-slate-700'" class="p-4 rounded-2xl border text-left transition-all cursor-pointer">
                                <div class="font-extrabold text-sm">Büyüme &amp; Lansman</div>
                                <div class="text-[11px] opacity-75 mt-0.5">Gelişmiş analitik &amp; monetizasyon</div>
                            </button>
                            <button type="button" @click="tier = 'enterprise'" :class="tier === 'enterprise' ? 'bg-indigo-600 text-white border-indigo-500 shadow-lg shadow-indigo-600/30' : 'bg-slate-950 text-slate-300 border-slate-800 hover:border-slate-700'" class="p-4 rounded-2xl border text-left transition-all cursor-pointer">
                                <div class="font-extrabold text-sm">Kurumsal Mimari</div>
                                <div class="text-[11px] opacity-75 mt-0.5">Yüksek trafik, SLA &amp; özel mikroservis</div>
                            </button>
                        </div>
                    </div>

                    <!-- Sonuç & Hızlı Eylem -->
                    <div class="p-6 rounded-2xl bg-slate-950 border border-slate-800/80 flex flex-col sm:flex-row items-center justify-between gap-6">
                        <div>
                            <span class="text-xs text-indigo-400 font-bold uppercase tracking-wider block">Tahmini Geliştirme Süresi</span>
                            <div class="text-2xl sm:text-3xl font-black text-white font-mono mt-1" x-text="estimate">4 - 6 Hafta</div>
                            <p class="text-xs text-slate-400 mt-1" x-text="'Seçilen: ' + platformName"></p>
                        </div>
                        <div class="flex flex-wrap gap-3 w-full sm:w-auto">
                            <a :href="'https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteSettings['whatsapp'] ?? '905321112233') }}?text=' + encodeURIComponent('Merhaba, ' + platformName + ' için ' + estimate + ' süreli proje teklifi almak istiyorum.')" target="_blank" class="flex-1 sm:flex-initial px-6 py-3.5 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-2">
                                <i class="fab fa-whatsapp"></i>
                                <span>WhatsApp'tan Teklif İste</span>
                            </a>
                            <a href="{{ route('service.create') }}" class="flex-1 sm:flex-initial px-6 py-3.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-2 shadow-md shadow-indigo-600/25">
                                <span>Detaylı Brief Formu</span>
                                <i class="fas fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. Agile Mühendislik Sürecimiz (4 Adım) -->
        <section class="py-24 sm:py-32 bg-slate-900 text-white border-b border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-3xl sm:text-5xl font-black text-white tracking-tight">
                        Fikirden Yayına Adım Adım Kalite Odaklı Yaklaşım
                    </h2>
                    <p class="text-slate-300 text-sm sm:text-base mt-4 font-normal">
                        Şeffaf raporlama, haftalık sprintler ve sürüm kontrollü temiz mimari ile projenizi zamanında teslim ediyoruz.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-slate-950 p-7 rounded-3xl border border-slate-800 space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-indigo-600/20 text-indigo-400 flex items-center justify-center font-mono font-black text-lg border border-indigo-500/20">
                            01
                        </div>
                        <h4 class="text-lg font-black text-white">Mimari &amp; Analiz</h4>
                        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed font-normal">
                            Proje gereksinimlerinin detaylandırılması, teknoloji seçimi, veritabanı şeması ve sistem mimarisinin tasarlanması.
                        </p>
                    </div>

                    <div class="bg-slate-950 p-7 rounded-3xl border border-slate-800 space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-indigo-600/20 text-indigo-400 flex items-center justify-center font-mono font-black text-lg border border-indigo-500/20">
                            02
                        </div>
                        <h4 class="text-lg font-black text-white">UI/UX &amp; Prototip</h4>
                        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed font-normal">
                            Kullanıcı deneyimi akışları, modern tasarım şablonları ve geliştirme öncesi tıklanabilir arayüz prototipleri.
                        </p>
                    </div>

                    <div class="bg-slate-950 p-7 rounded-3xl border border-slate-800 space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-indigo-600/20 text-indigo-400 flex items-center justify-center font-mono font-black text-lg border border-indigo-500/20">
                            03
                        </div>
                        <h4 class="text-lg font-black text-white">Sprintler &amp; Test</h4>
                        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed font-normal">
                            Çevik geliştirme döngüsü, birim ve performans testleri, sabit 60 FPS kontrolleri ve güvenlik denetimleri.
                        </p>
                    </div>

                    <div class="bg-slate-950 p-7 rounded-3xl border border-slate-800 space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-indigo-600/20 text-indigo-400 flex items-center justify-center font-mono font-black text-lg border border-indigo-500/20">
                            04
                        </div>
                        <h4 class="text-lg font-black text-white">Store Yayını &amp; Destek</h4>
                        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed font-normal">
                            App Store, Google Play ve bulut sunucu dağıtımı; kaynak kodların teslimi ve sürekli teknik destek.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. Müşteri Referansları & Değerlendirmeler -->
        @if(isset($testimonials) && $testimonials->count() > 0)
        <section class="py-24 sm:py-32 bg-slate-900/60 text-white border-b border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-16">
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">İş Ortaklarımızın Değerlendirmeleri</h2>
                    <p class="text-slate-300 text-sm mt-2 font-normal">Birlikte çalıştığımız oyun stüdyoları ve teknoloji şirketlerinin geri bildirimleri.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($testimonials as $item)
                        <div class="bg-slate-950 p-8 sm:p-9 rounded-3xl border border-slate-800 flex flex-col justify-between shadow-xl">
                            <div>
                                <div class="flex items-center gap-1 text-amber-400 text-xs mb-4">
                                    @for($i = 0; $i < ($item->rating ?? 5); $i++)
                                        <i class="fas fa-star"></i>
                                    @endfor
                                </div>
                                <p class="text-slate-300 text-xs sm:text-sm leading-relaxed italic font-normal">
                                    "{{ $item->comment }}"
                                </p>
                            </div>
                            <div class="mt-6 pt-5 border-t border-slate-800 flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-600 to-cyan-600 text-white flex items-center justify-center font-bold text-sm shrink-0">
                                    {{ substr($item->customer_name, 0, 1) }}
                                </div>
                                <div>
                                    <h4 class="text-xs sm:text-sm font-extrabold text-white">{{ $item->customer_name }}</h4>
                                    <p class="text-[11px] text-slate-400 font-medium">{{ $item->company ?? 'Kurumsal Müşteri' }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        <!-- 7. Teknik Blog & İçerikler -->
        @if(isset($latestPosts) && $latestPosts->count() > 0)
        <section class="py-24 sm:py-32 bg-slate-950 text-white border-b border-slate-900">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 mb-16">
                    <div>
                        <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">Yazılım &amp; Oyun Mühendisliği Blogu</h2>
                        <p class="text-slate-300 text-sm mt-2 font-normal">Optimizasyon teknikleri, mimari seçimler ve sektör trendleri.</p>
                    </div>
                    <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 text-sm font-extrabold text-indigo-400 hover:text-cyan-400 transition">
                        <span>Tüm Yazıları Oku</span>
                        <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($latestPosts as $post)
                        <article class="bg-slate-900/90 rounded-3xl overflow-hidden border border-slate-800 hover:border-indigo-500/50 shadow-xl transition-all duration-300 flex flex-col group">
                            <a href="{{ route('blog.show', $post->slug) }}" class="block relative aspect-[16/9] overflow-hidden bg-slate-950">
                                @if($post->image)
                                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-slate-900 to-indigo-950 flex items-center justify-center text-indigo-400">
                                        <i class="fas fa-terminal text-4xl opacity-50"></i>
                                    </div>
                                @endif
                                <div class="absolute top-3 right-3 bg-slate-900/90 backdrop-blur-sm text-slate-200 text-xs font-semibold px-2.5 py-1 rounded-full shadow-sm flex items-center gap-1 border border-slate-700">
                                    <i class="far fa-clock text-indigo-400"></i> {{ $post->estimated_reading_time }} dk
                                </div>
                            </a>

                            <div class="p-7 flex-1 flex flex-col justify-between">
                                <div>
                                    <div class="text-[11px] text-slate-400 mb-2">
                                        {{ $post->created_at->translatedFormat('d F Y') }}
                                    </div>
                                    <h3 class="text-base font-extrabold text-white group-hover:text-indigo-400 transition-colors line-clamp-2">
                                        <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                                    </h3>
                                    <p class="text-slate-300 text-xs sm:text-sm mt-3 line-clamp-2 leading-relaxed font-normal">
                                        {{ $post->excerpt }}
                                    </p>
                                </div>

                                <div class="mt-6 pt-4 border-t border-slate-800 flex items-center justify-between">
                                    <a href="{{ route('blog.show', $post->slug) }}" class="text-xs font-bold text-indigo-400 hover:text-cyan-400 inline-flex items-center gap-1 transition">
                                        <span>Makaleyi İncele</span>
                                        <i class="fas fa-arrow-right text-[10px]"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        <!-- 8. Sıkça Sorulan Sorular (Accordion) -->
        @if(isset($faqs) && $faqs->count() > 0)
        <section class="py-24 sm:py-32 bg-slate-900/60 text-white border-b border-slate-800">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">Sıkça Sorulan Sorular</h2>
                    <p class="text-slate-300 text-sm mt-2 font-normal">Geliştirme süreci, kod sahipliği ve store yayınlama hakkında merak edilenler.</p>
                </div>

                <div class="space-y-4" x-data="{ activeAccordion: null }">
                    @foreach($faqs as $faq)
                        <div class="bg-slate-950 rounded-2xl border border-slate-800 overflow-hidden shadow-lg">
                            <button type="button" @click="activeAccordion = (activeAccordion === {{ $faq->id }} ? null : {{ $faq->id }})" class="w-full p-5 text-left font-extrabold text-white hover:text-indigo-300 text-xs sm:text-sm flex items-center justify-between gap-4 cursor-pointer transition-colors">
                                <span>{{ $faq->question }}</span>
                                <i class="fas fa-chevron-down text-slate-400 text-xs transition-transform duration-200" :class="{ 'rotate-180': activeAccordion === {{ $faq->id }} }"></i>
                            </button>
                            <div x-show="activeAccordion === {{ $faq->id }}" x-cloak class="px-5 pb-5 text-slate-300 text-xs sm:text-sm leading-relaxed border-t border-slate-800/80 pt-3 font-normal">
                                {!! nl2br(e($faq->answer)) !!}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        <!-- 9. Proje Başlatma & Teklif CTA Banner -->
        <section class="py-24 sm:py-32 bg-slate-950 text-white relative overflow-hidden">
            <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-indigo-600/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
                <h2 class="text-3xl sm:text-5xl font-black text-white tracking-tight max-w-2xl mx-auto">
                    Fikrinizi Yayına Hazır Bir Ürüne Dönüştürelim
                </h2>
                <p class="text-slate-300 text-sm sm:text-base mt-4 max-w-2xl mx-auto leading-relaxed font-normal">
                    Mobil oyun, kurumsal uygulama veya SaaS yazılım projeniz için teknik ekibimizle görüşün. İhtiyaç analizi ve detaylı maliyet planlaması hazırlayalım.
                </p>

                <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="{{ route('service.create') }}" class="w-full sm:w-auto px-8 py-4 bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-500 hover:to-indigo-400 text-white text-sm font-extrabold rounded-2xl shadow-xl shadow-indigo-600/25 transition-all transform hover:-translate-y-0.5">
                        Hemen Teklif Formunu Doldurun
                    </a>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteSettings['whatsapp'] ?? '905321112233') }}?text={{ urlencode('Merhaba, yeni bir proje geliştirmek istiyoruz.') }}" target="_blank" class="w-full sm:w-auto px-8 py-4 bg-slate-900 hover:bg-slate-800 text-slate-200 hover:text-white border border-slate-700 text-sm font-bold rounded-2xl transition-all flex items-center justify-center gap-2">
                        <i class="fab fa-whatsapp text-emerald-400 text-base"></i>
                        <span>WhatsApp Görüşmesi Başlatın</span>
                    </a>
                </div>
            </div>
        </section>

    @else
        {{-- ============================================================== --}}
        {{-- 🛍️ E-TİCARET / ÜRÜN MODU FALLBACK VİTRİNİ                      --}}
        {{-- ============================================================== --}}
        <div class="py-16 bg-slate-950 text-white border-t border-slate-900">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-3xl font-black text-white">{{ config('app.name') }}</h1>
                <p class="text-slate-400 mt-2">E-ticaret kataloğu görüntüleniyor.</p>
                <div class="mt-6">
                    <a href="{{ route('products.index') }}" class="px-6 py-3 bg-indigo-600 text-white rounded-xl font-bold">Ürünleri İncele</a>
                </div>
            </div>
        </div>
    @endif
</x-frontend-layout>
@endif
