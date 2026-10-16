<x-frontend-layout>
    <x-slot name="title">İletişim &amp; Proje Başvurusu - {{ config('app.name', 'Uzar Digital') }}</x-slot>

    <!-- Bütünleşik İletişim Tuvali (Doğrudan Arka Plana Gömülü) -->
    <div class="relative bg-slate-950 text-white py-12 sm:py-20 min-h-[75vh] overflow-hidden">
        <!-- Arka Plan Ambient Işıkları -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-96 bg-gradient-to-b from-indigo-600/10 via-purple-600/5 to-transparent blur-3xl pointer-events-none -z-10"></div>
        <div class="absolute top-24 right-10 w-80 h-80 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Breadcrumb Gezinme -->
            <nav class="flex items-center gap-2 text-xs sm:text-sm text-slate-400 font-medium mb-6">
                <a href="/" class="hover:text-indigo-400 transition-colors">Ana Sayfa</a>
                <span class="text-slate-600">/</span>
                <span class="text-slate-200 font-semibold truncate">İletişim</span>
            </nav>

            <!-- Başlık Alanı -->
            <div class="max-w-3xl mb-10">
                <h1 class="text-3xl sm:text-5xl font-black text-white tracking-tight leading-tight">Bizimle İletişime Geçin</h1>
                <p class="mt-3 text-sm sm:text-base text-slate-300 leading-relaxed">
                    Yeni bir mobil oyun, kurumsal uygulama veya yazılım projesi için teknik ekibimizle görüşün. 24 saat içinde dönüş yapalım.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 border border-slate-800/80 rounded-3xl overflow-hidden bg-slate-900/60 backdrop-blur-sm shadow-2xl">
                <!-- Sol: İletişim Bilgileri -->
                <div class="lg:col-span-5 p-8 sm:p-12 bg-gradient-to-br from-slate-900 via-indigo-950/60 to-slate-900 text-white flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-slate-800">
                    <div>
                        <h2 class="text-2xl font-black text-white mb-2">İletişim Kanallarımız</h2>
                        <p class="text-slate-300 text-xs sm:text-sm mb-8 leading-relaxed">
                            Proje gereksinimlerinizi doğrudan görüşmek, NDA imzalamak veya toplantı planlamak için bize dilediğiniz zaman ulaşabilirsiniz.
                        </p>

                        <ul class="space-y-6 text-sm">
                            <li class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-indigo-600/30 text-indigo-400 flex items-center justify-center shrink-0 border border-indigo-500/30">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <strong class="block text-slate-200 text-xs uppercase font-bold tracking-wider">Ofis &amp; Stüdyo</strong>
                                    <span class="text-slate-300 text-sm mt-0.5 block">{{ $siteSettings['address'] ?? 'Levent, Büyükdere Cad. No: 173, Şişli / İstanbul' }}</span>
                                </div>
                            </li>

                            <li class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-indigo-600/30 text-indigo-400 flex items-center justify-center shrink-0 border border-indigo-500/30">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div>
                                    <strong class="block text-slate-200 text-xs uppercase font-bold tracking-wider">Telefon</strong>
                                    <a href="tel:{{ preg_replace('/[^0-9]/', '', $siteSettings['phone'] ?? '02129094210') }}" class="text-white hover:text-indigo-300 font-mono font-bold text-sm mt-0.5 block transition">
                                        {{ $siteSettings['phone'] ?? '0212 909 42 10' }}
                                    </a>
                                </div>
                            </li>

                            <li class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-emerald-600/30 text-emerald-400 flex items-center justify-center shrink-0 border border-emerald-500/30">
                                    <i class="fab fa-whatsapp"></i>
                                </div>
                                <div>
                                    <strong class="block text-slate-200 text-xs uppercase font-bold tracking-wider">WhatsApp Doğrudan Hat</strong>
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteSettings['whatsapp'] ?? '905321112233') }}?text={{ urlencode('Merhaba, projemiz için bilgi almak istiyoruz.') }}" target="_blank" class="text-emerald-400 hover:text-emerald-300 font-mono font-bold text-sm mt-0.5 block transition">
                                        {{ $siteSettings['whatsapp'] ?? '0532 111 22 33' }}
                                    </a>
                                </div>
                            </li>

                            <li class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-indigo-600/30 text-indigo-400 flex items-center justify-center shrink-0 border border-indigo-500/30">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <strong class="block text-slate-200 text-xs uppercase font-bold tracking-wider">E-Posta</strong>
                                    <a href="mailto:{{ $siteSettings['email'] ?? 'iletisim@uzardigital.com' }}" class="text-indigo-300 hover:text-white font-mono text-sm mt-0.5 block transition">
                                        {{ $siteSettings['email'] ?? 'iletisim@uzardigital.com' }}
                                    </a>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-8 pt-6 border-t border-slate-800">
                        <span class="text-xs text-slate-400 font-mono">Çalışma Saatleri: Hafta içi 09:00 - 19:00</span>
                    </div>
                </div>

                <!-- Sağ: Mesaj Formu -->
                <div class="lg:col-span-7 p-8 sm:p-12 bg-slate-900/80 text-white">
                    <h2 class="text-2xl font-black text-white mb-2">Proje Mesajı Gönderin</h2>
                    <p class="text-slate-400 text-xs sm:text-sm mb-6">Fikrinizin kapsamı ve hedeflediğiniz platformlar hakkında bize yazın, 24 saat içinde dönüş yapalım.</p>
                    
                    @if(session('success'))
                        <div class="bg-emerald-950/80 border border-emerald-500/40 text-emerald-300 px-4 py-3 rounded-2xl text-xs sm:text-sm font-bold mb-6 flex items-center gap-2">
                            <i class="fas fa-check-circle text-emerald-400"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-slate-300 text-xs font-bold uppercase tracking-wider mb-2">Adınız Soyadınız / Firma *</label>
                            <input type="text" name="name" required class="w-full text-xs sm:text-sm py-3 px-4 border border-slate-700 rounded-xl bg-slate-950 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-medium text-white placeholder-slate-500" placeholder="Örn: Burak Kaya" value="{{ old('name') }}">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-slate-300 text-xs font-bold uppercase tracking-wider mb-2">Telefon Numaranız *</label>
                                <input type="tel" name="phone" required class="w-full text-xs sm:text-sm py-3 px-4 border border-slate-700 rounded-xl bg-slate-950 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-medium text-white placeholder-slate-500" placeholder="05XX XXX XX XX" value="{{ old('phone') }}">
                            </div>
                            <div>
                                <label class="block text-slate-300 text-xs font-bold uppercase tracking-wider mb-2">E-Posta Adresiniz</label>
                                <input type="email" name="email" class="w-full text-xs sm:text-sm py-3 px-4 border border-slate-700 rounded-xl bg-slate-950 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-medium text-white placeholder-slate-500" placeholder="ad@sirketiniz.com" value="{{ old('email') }}">
                            </div>
                        </div>

                        <div>
                            <label class="block text-slate-300 text-xs font-bold uppercase tracking-wider mb-2">Proje Kapsamı &amp; Mesajınız *</label>
                            <textarea name="message" rows="5" required class="w-full text-xs sm:text-sm py-3 px-4 border border-slate-700 rounded-xl bg-slate-950 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-medium text-white placeholder-slate-500 leading-relaxed" placeholder="Geliştirilmesini istediğiniz oyun veya uygulama projesinin temel özellikleri, bütçe ve takvim beklentiniz...">{{ old('message') }}</textarea>
                        </div>

                        <div class="pt-2 flex items-center justify-between">
                            <span class="text-xs text-slate-400">Gizlilik ve KVKK güvencesindedir.</span>
                            <button type="submit" class="px-7 py-3.5 bg-indigo-600 hover:bg-indigo-500 text-white font-extrabold text-xs sm:text-sm rounded-xl shadow-lg shadow-indigo-600/30 transition-all flex items-center gap-2 cursor-pointer">
                                <span>Mesajı Gönder</span>
                                <i class="fas fa-paper-plane text-xs"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-frontend-layout>
