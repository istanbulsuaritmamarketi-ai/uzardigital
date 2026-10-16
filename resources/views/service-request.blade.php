<x-frontend-layout 
    title="Proje & Teklif Talebi | Uzar Digital" 
    description="Mobil oyun, iOS/Android mobil uygulama ve kurumsal web yazılım projeleriniz için Uzar Digital mühendislik ekibinden profesyonel teklif ve yol haritası alın.">
    
    <!-- Bütünleşik Teklif & Proje Başvuru Alanı (Doğrudan Arka Plana Gömülü) -->
    <div class="relative bg-slate-950 text-slate-100 py-12 sm:py-20 min-h-[75vh] overflow-hidden">
        <!-- Arka Plan Ambient Işıkları -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-96 bg-gradient-to-b from-indigo-600/10 via-purple-600/5 to-transparent blur-3xl pointer-events-none -z-10"></div>
        <div class="absolute top-24 right-10 w-80 h-80 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Breadcrumb Gezinme -->
            <nav class="flex items-center gap-2 text-xs sm:text-sm text-slate-400 font-medium mb-6">
                <a href="/" class="hover:text-indigo-400 transition-colors">Ana Sayfa</a>
                <span class="text-slate-600">/</span>
                <span class="text-slate-200 font-semibold truncate">Proje &amp; Teklif Talebi</span>
            </nav>

            <div class="text-center mb-10">
                <h1 class="text-3xl sm:text-5xl font-black text-white tracking-tight leading-tight">
                    Aklınızdaki Projeyi Hayata Geçirelim
                </h1>
                <p class="mt-4 text-sm sm:text-base text-slate-300 max-w-2xl mx-auto leading-relaxed">
                    Mobil oyun, mobil uygulama veya ölçeklenebilir web yazılımı gereksinimlerinizi bize iletin. Mühendislik ekibimiz gereksinim analizini tamamlayıp en geç 24 saat içinde detaylı teklif ve mimari planla dönüş yapsın.
                </p>
            </div>
            
            @if(session('success'))
                <div class="bg-emerald-950/80 border border-emerald-500/40 text-emerald-300 px-6 py-5 rounded-2xl mb-8 text-center text-sm sm:text-base font-semibold shadow-lg">
                    <div class="flex items-center justify-center gap-2 mb-1">
                        <i class="fas fa-check-circle text-emerald-400 text-lg"></i>
                        <span class="font-bold text-white">Talebiniz Başarıyla Kaydedildi</span>
                    </div>
                    <p class="text-xs sm:text-sm text-emerald-200/80">{{ session('success') }}</p>
                </div>
                <script>
                    window.dataLayer = window.dataLayer || [];
                    window.dataLayer.push({
                        'event': 'generate_lead',
                        'lead_type': 'Proje ve Teklif Talebi'
                    });
                </script>
            @endif

            <div class="bg-slate-900/60 border border-slate-800/80 rounded-3xl p-6 sm:p-10 shadow-2xl backdrop-blur-sm">
                <form action="{{ route('service.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    
                    <!-- 1. Temel İletişim Bilgileri -->
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-white mb-4 pb-2 border-b border-slate-800 flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-lg bg-indigo-600 text-white flex items-center justify-center text-xs font-bold">1</span>
                            İletişim &amp; Yetkili Bilgileri
                        </h2>
                        
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label for="customer_name" class="block text-xs font-semibold text-slate-300 mb-1.5">Ad Soyad / Şirket Yetkilisi *</label>
                                <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name') }}" required 
                                       placeholder="Örn: Yiğit Uzar"
                                       class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                                @error('customer_name')
                                    <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="customer_phone" class="block text-xs font-semibold text-slate-300 mb-1.5">Telefon Numarası *</label>
                                <input type="text" name="customer_phone" id="customer_phone" value="{{ old('customer_phone') }}" required 
                                       placeholder="Örn: 0532 000 00 00"
                                       class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                                @error('customer_phone')
                                    <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-xs font-semibold text-slate-300 mb-1.5">Kurumsal E-Posta</label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" 
                                       placeholder="Örn: contact@sirketiniz.com"
                                       class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                            </div>

                            <div>
                                <label for="address" class="block text-xs font-semibold text-slate-300 mb-1.5">Şirket Adı &amp; Şehir</label>
                                <input type="text" name="address" id="address" value="{{ old('address') }}" 
                                       placeholder="Örn: Uzar Yazılım Ltd. / İstanbul"
                                       class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                            </div>
                        </div>
                    </div>

                    <!-- 2. Proje Kapsamı & Tercihleri -->
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-white mb-4 pb-2 border-b border-slate-800 flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-lg bg-indigo-600 text-white flex items-center justify-center text-xs font-bold">2</span>
                            Proje Kapsamı &amp; Teknik Alan
                        </h2>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label for="service_type" class="block text-xs font-semibold text-slate-300 mb-1.5">Hizmet Türü *</label>
                                <select name="service_type" id="service_type" required 
                                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                                    <option value="Mobil Oyun Geliştirme (Unity)">Mobil Oyun Geliştirme (Unity 2D/3D &amp; C#)</option>
                                    <option value="Mobil Uygulama Geliştirme (iOS & Android)">Mobil Uygulama Geliştirme (iOS &amp; Android)</option>
                                    <option value="Web Sitesi & Kurumsal Yazılım">Web Sitesi &amp; Kurumsal Yazılım</option>
                                    <option value="SaaS & Bulut Platform Geliştirme">SaaS &amp; Bulut Platform Geliştirme</option>
                                    <option value="Sosyal Medya Yönetimi & İçerik Stratejisi">Sosyal Medya Yönetimi &amp; İçerik Stratejisi</option>
                                    <option value="Meta (Instagram/FB) & Google Ads Reklamcılığı">Meta (Instagram/FB) &amp; Google Ads Reklamcılığı</option>
                                    <option value="Uçtan Uca Büyüme (Yazılım + Sosyal Medya + Ads)">Uçtan Uca Büyüme (Yazılım + Sosyal Medya + Ads)</option>
                                    <option value="UI/UX & Oyun Tasarımı">UI/UX &amp; Oyun / Arayüz Tasarımı</option>
                                    <option value="Mevcut Proje Bakım & Optimizasyon">Mevcut Proje Bakım &amp; Performans Optimizasyonu</option>
                                </select>
                            </div>

                            <div>
                                <label for="device_info" class="block text-xs font-semibold text-slate-300 mb-1.5">Hedef Platform &amp; Ortam</label>
                                <input type="text" name="device_info" id="device_info" value="{{ old('device_info') }}" 
                                       placeholder="Örn: iOS + Android, Web, Instagram / Meta Ads"
                                       class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                            </div>

                            <div class="sm:col-span-2">
                                <label for="issue_description" class="block text-xs font-semibold text-slate-300 mb-1.5">Proje Özeti &amp; Temel İhtiyaçlar</label>
                                <textarea name="issue_description" id="issue_description" rows="4" 
                                          placeholder="Projenizin temel amacı, hedef kitle, ana fonksiyonlar ve varsa referans aldığınız benzer yapılar hakkında bilgi veriniz..."
                                          class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">{{ old('issue_description') }}</textarea>
                            </div>

                            <div>
                                <label for="preferred_date" class="block text-xs font-semibold text-slate-300 mb-1.5">Hedef Başlangıç / Teslim Zamanı</label>
                                <input type="date" name="preferred_date" id="preferred_date" value="{{ old('preferred_date', now()->addDays(7)->toDateString()) }}" 
                                       class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                            </div>

                            <div>
                                <label for="preferred_time" class="block text-xs font-semibold text-slate-300 mb-1.5">İletişim Tercihi</label>
                                <select name="preferred_time" id="preferred_time" 
                                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                                    <option value="Telefon Görüşmesi (Mesai İçi)">Telefon Görüşmesi (09:00 - 18:00)</option>
                                    <option value="WhatsApp Üzerinden Hızlı İletişim">WhatsApp Üzerinden Hızlı İletişim</option>
                                    <option value="E-Posta İle Teklif Sunumu">E-Posta İle Teklif Sunumu</option>
                                    <option value="Online Toplantı (Google Meet / Zoom)">Online Toplantı (Google Meet / Zoom)</option>
                                </select>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="image" class="block text-xs font-semibold text-slate-300 mb-1.5">Varsa Brief / Teknik Doküman (PDF, DOCX, ZIP, PNG - Max: 10MB)</label>
                                <input type="file" name="image" id="image" 
                                       class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-xs text-slate-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-500 cursor-pointer">
                            </div>
                        </div>
                    </div>

                    <!-- KVKK Onayı & Gönderim -->
                    <div class="pt-4 border-t border-slate-800 space-y-5">
                        <div class="flex items-start gap-3">
                            <input type="checkbox" id="kvkk_consent" required checked class="mt-1 rounded bg-slate-950 border-slate-700 text-indigo-600 focus:ring-indigo-500">
                            <label for="kvkk_consent" class="text-xs text-slate-400 leading-relaxed">
                                Paylaştığım iletişim ve proje verilerimin <a href="{{ route('page.show', 'kvkk-aydinlatma-metni') }}" target="_blank" class="text-indigo-400 underline hover:text-indigo-300">6698 Sayılı KVKK Aydınlatma Metni</a> kapsamında değerlendirilmesini ve teklif sürecinde benimle iletişime geçilmesini onaylıyorum.
                            </label>
                        </div>

                        <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                            <button type="submit" class="w-full sm:w-auto px-8 py-4 bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-sm rounded-xl shadow-lg shadow-indigo-600/30 transition-all flex items-center justify-center gap-2 cursor-pointer">
                                <span>Teklif Talebini Gönder</span>
                                <i class="fas fa-arrow-right text-xs"></i>
                            </button>

                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteSettings['whatsapp'] ?? '905321112233') }}?text={{ urlencode('Merhaba, Uzar Digital yazılım ve mobil oyun çözümleriniz hakkında doğrudan bilgi ve teklif almak istiyorum.') }}" target="_blank" 
                               class="w-full sm:w-auto px-6 py-3.5 bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 text-xs font-semibold rounded-xl transition-all flex items-center justify-center gap-2">
                                <i class="fab fa-whatsapp text-emerald-400 text-sm"></i>
                                <span>WhatsApp'tan Doğrudan İletişime Geç</span>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-frontend-layout>
