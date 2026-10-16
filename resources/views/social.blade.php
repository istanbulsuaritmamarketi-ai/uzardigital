<x-frontend-layout title="Sosyal Medya & Topluluk - Uzar Digital">
    <!-- Bütünleşik Sosyal Medya Alanı (Doğrudan Arka Plana Gömülü) -->
    <div class="relative bg-slate-950 py-12 sm:py-20 min-h-[75vh] text-white overflow-hidden">
        <!-- Arka Plan Ambient Işıkları -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-96 bg-gradient-to-b from-indigo-600/10 via-purple-600/5 to-transparent blur-3xl pointer-events-none -z-10"></div>
        <div class="absolute top-24 right-10 w-80 h-80 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Breadcrumb Gezinme -->
            <nav class="flex items-center gap-2 text-xs sm:text-sm text-slate-400 font-medium mb-6">
                <a href="/" class="hover:text-indigo-400 transition-colors">Ana Sayfa</a>
                <span class="text-slate-600">/</span>
                <span class="text-slate-200 font-semibold truncate">Sosyal Medya</span>
            </nav>

            <div class="text-center mb-12">
                <h1 class="text-3xl sm:text-5xl font-black text-white tracking-tight mb-4">
                    Sosyal Medyada Bizi Takip Edin
                </h1>
                <p class="text-sm sm:text-base text-slate-300 max-w-xl mx-auto leading-relaxed">
                    Geliştirdiğimiz mobil oyunlar, yazılım mimarileri ve dijital büyüme vaka analizlerinden anında haberdar olun.
                </p>
            </div>

            <div class="space-y-4">

                <!-- Instagram -->
                <a href="{{ $siteSettings['instagram'] ?? 'https://instagram.com/uzardigital' }}" target="_blank"
                   class="flex items-center gap-5 sm:gap-6 bg-slate-900/90 hover:bg-slate-800/90 rounded-3xl p-6 border border-slate-800 hover:border-pink-500/50 shadow-xl transition-all duration-300 group">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-br from-purple-500 via-pink-500 to-orange-400 flex items-center justify-center shrink-0 shadow-lg group-hover:scale-105 transition-transform">
                        <i class="fab fa-instagram text-white text-2xl sm:text-3xl"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-lg sm:text-xl font-black text-white group-hover:text-pink-400 transition-colors flex items-center gap-2">
                            <span>Instagram</span>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-pink-500/10 text-pink-400 border border-pink-500/20 font-bold">@uzardigital</span>
                        </div>
                        <div class="text-slate-400 text-xs sm:text-sm mt-1 line-clamp-2">Mobil oyun sahne arkası görüntüleri, stüdyo içi güncellemeler ve görsel tasarımlarımız.</div>
                    </div>
                    <i class="fas fa-arrow-right text-slate-600 group-hover:text-pink-400 group-hover:translate-x-1 transition-all text-sm shrink-0"></i>
                </a>

                <!-- LinkedIn -->
                <a href="{{ $siteSettings['linkedin'] ?? 'https://linkedin.com/company/uzardigital' }}" target="_blank"
                   class="flex items-center gap-5 sm:gap-6 bg-slate-900/90 hover:bg-slate-800/90 rounded-3xl p-6 border border-slate-800 hover:border-blue-500/50 shadow-xl transition-all duration-300 group">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-blue-600 flex items-center justify-center shrink-0 shadow-lg group-hover:scale-105 transition-transform">
                        <i class="fab fa-linkedin-in text-white text-2xl sm:text-3xl"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-lg sm:text-xl font-black text-white group-hover:text-blue-400 transition-colors flex items-center gap-2">
                            <span>LinkedIn</span>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-blue-500/10 text-blue-400 border border-blue-500/20 font-bold">Uzar Digital</span>
                        </div>
                        <div class="text-slate-400 text-xs sm:text-sm mt-1 line-clamp-2">Kurumsal duyurular, teknik makaleler, sektör analizleri ve açık pozisyonlar.</div>
                    </div>
                    <i class="fas fa-arrow-right text-slate-600 group-hover:text-blue-400 group-hover:translate-x-1 transition-all text-sm shrink-0"></i>
                </a>

                <!-- WhatsApp Doğrudan Hat -->
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteSettings['whatsapp'] ?? '905321112233') }}?text={{ urlencode('Merhaba, Uzar Digital sosyal medya sayfanızdan ulaşıyorum.') }}" target="_blank"
                   class="flex items-center gap-5 sm:gap-6 bg-slate-900/90 hover:bg-slate-800/90 rounded-3xl p-6 border border-slate-800 hover:border-emerald-500/50 shadow-xl transition-all duration-300 group">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-emerald-600 flex items-center justify-center shrink-0 shadow-lg group-hover:scale-105 transition-transform">
                        <i class="fab fa-whatsapp text-white text-2xl sm:text-3xl"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-lg sm:text-xl font-black text-white group-hover:text-emerald-400 transition-colors flex items-center gap-2">
                            <span>WhatsApp Hızlı Hat</span>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 font-bold">7/24 Aktif</span>
                        </div>
                        <div class="text-slate-400 text-xs sm:text-sm mt-1 line-clamp-2">Teknik danışmanlık, anlık proje fikirleri ve ön görüşme randevuları için doğrudan yazın.</div>
                    </div>
                    <i class="fas fa-arrow-right text-slate-600 group-hover:text-emerald-400 group-hover:translate-x-1 transition-all text-sm shrink-0"></i>
                </a>

            </div>

            <!-- Alt CTA -->
            <div class="text-center mt-12 p-8 sm:p-10 bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 rounded-3xl border border-slate-800 shadow-2xl text-white">
                <h3 class="text-xl sm:text-2xl font-black mb-2 text-white">Hayalinizdeki Projeyi Birlikte Başlatalım</h3>
                <p class="text-slate-300 text-xs sm:text-sm mb-6 max-w-md mx-auto">Mobil oyun veya kurumsal yazılım vizyonunuzu hayata geçirmek için ekibimiz hazır.</p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                    <a href="{{ route('service.create') }}" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs sm:text-sm transition shadow-lg shadow-indigo-600/30">
                        Teklif Formu Doldurun
                    </a>
                    <a href="{{ route('contact') }}" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold text-xs sm:text-sm border border-slate-700 transition">
                        İletişime Geçin
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-frontend-layout>
