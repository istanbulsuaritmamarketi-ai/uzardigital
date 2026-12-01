@if($siteMode === 'service' || $siteMode === 'corporate')
<x-frontend-layout 
    :title="$districtName . ' Mobil Oyun, Uygulama, Yazılım & Meta Ads Ajansı | Uzar Digital'"
    :description="$districtName . ' bölgesindeki işletmeler ve girişimler için mobil oyun geliştirme, iOS & Android mobil uygulama, kurumsal web yazılımı ve Meta & Google Ads yönetimi.'"
    :keywords="$districtName . ' yazılım firması, ' . $districtName . ' mobil uygulama geliştirme, ' . $districtName . ' mobil oyun stüdyosu, ' . $districtName . ' meta ads ajansı, ' . $districtName . ' sosyal medya yönetimi'">

    @php
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'ProfessionalService',
            'name' => 'Uzar Digital - ' . $districtName . ' Yazılım & Oyun Stüdyosu',
            'image' => !empty($siteSettings['logo']) ? asset('storage/' . $siteSettings['logo']) : asset('images/logo.svg'),
            'telephone' => $siteSettings['phone'] ?? '0212 909 42 10',
            'email' => $siteSettings['email'] ?? 'info@uzardigital.com',
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => $districtName,
                'addressRegion' => 'İstanbul',
                'addressCountry' => 'TR',
            ],
            'areaServed' => $districtName . ', İstanbul',
            'url' => url()->current(),
        ];
    @endphp
    <script type="application/ld+json">
    {!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>

    <div class="relative bg-slate-950 text-white py-14 sm:py-24 overflow-hidden">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-6xl h-96 bg-gradient-to-b from-indigo-600/15 via-purple-600/5 to-transparent blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-14">
            <nav class="flex items-center gap-2 text-xs text-slate-400">
                <a href="{{ route('home') }}" class="hover:text-indigo-400 transition-colors">Ana Sayfa</a>
                <span>/</span>
                <a href="{{ route('districts.index') }}" class="hover:text-indigo-400 transition-colors">Hizmet Bölgeleri</a>
                <span>/</span>
                <span class="text-indigo-300 font-bold">{{ $districtName }}</span>
            </nav>

            <div class="max-w-3xl space-y-5">
                <h1 class="text-3xl sm:text-5xl font-black tracking-tight leading-tight text-white">
                    {{ $districtName }} Mobil Oyun, Mobil Uygulama &amp; Yazılım Çözümleri
                </h1>
                <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                    {{ $districtName }} ({{ $districtSide }} Yakası) ve çevresindeki markalar için Unity (C#) ile mobil oyunlar, iOS &amp; Android uygulamalar, kurumsal SaaS yazılımları ve yüksek ROAS odaklı Meta &amp; Google Ads kampanyaları geliştiriyoruz.
                </p>

                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="{{ route('service.create') }}" class="bg-indigo-600 hover:bg-indigo-500 text-white font-black px-6 py-3.5 rounded-2xl shadow-lg shadow-indigo-600/25 transition-all text-xs sm:text-sm flex items-center gap-2">
                        <i class="fas fa-file-invoice"></i>
                        <span>{{ $districtName }} İçin Teklif Al</span>
                    </a>
                    <a href="{{ route('projects.index') }}" class="bg-slate-900 hover:bg-slate-800 text-slate-200 border border-slate-700 font-bold px-6 py-3.5 rounded-2xl transition-all text-xs sm:text-sm flex items-center gap-2">
                        <i class="fas fa-layer-group text-indigo-400"></i>
                        <span>Projelerimizi İnceleyin</span>
                    </a>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteSettings['whatsapp'] ?? '905321112233') }}?text={{ urlencode('Merhaba, ' . $districtName . ' bölgesinden yazılım / reklam projemiz için görüşmek istiyorum.') }}" target="_blank" class="bg-emerald-600 hover:bg-emerald-500 text-white font-black px-6 py-3.5 rounded-2xl shadow-lg transition-all text-xs sm:text-sm flex items-center gap-2">
                        <i class="fab fa-whatsapp text-base"></i>
                        <span>WhatsApp İletişim</span>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 space-y-2">
                    <i class="fas fa-gamepad text-indigo-400 text-xl"></i>
                    <h2 class="text-sm font-black text-white">Mobil Oyun Geliştirme</h2>
                    <p class="text-xs text-slate-400">Unity 2D/3D, 60 FPS optimizasyonu ve App Store / Google Play yayını.</p>
                </div>
                <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 space-y-2">
                    <i class="fas fa-mobile-screen-button text-cyan-400 text-xl"></i>
                    <h2 class="text-sm font-black text-white">iOS &amp; Android Uygulama</h2>
                    <p class="text-xs text-slate-400">Swift, Kotlin ve Flutter ile yüksek hızlı mobil ürünler.</p>
                </div>
                <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 space-y-2">
                    <i class="fas fa-code text-purple-400 text-xl"></i>
                    <h2 class="text-sm font-black text-white">Web &amp; SaaS Yazılım</h2>
                    <p class="text-xs text-slate-400">Laravel, API mimarisi ve özel kurumsal yönetim panelleri.</p>
                </div>
                <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 space-y-2">
                    <i class="fas fa-bullhorn text-emerald-400 text-xl"></i>
                    <h2 class="text-sm font-black text-white">Meta &amp; Google Ads</h2>
                    <p class="text-xs text-slate-400">{{ $districtName }} ve genelinde performans odaklı dijital büyüme.</p>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-900">
                <h3 class="text-sm font-black text-slate-300 mb-4">Diğer Hizmet Bölgelerimiz</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($allDistricts as $dSlug => $dData)
                        <a href="{{ route('district.show', $dSlug) }}"
                           class="text-xs px-3 py-1.5 rounded-xl border transition-all {{ $dSlug === $slug ? 'bg-indigo-600 text-white font-bold border-indigo-500' : 'bg-slate-900 text-slate-300 hover:bg-slate-800 hover:text-white border-slate-800' }}">
                            {{ $dData['name'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-frontend-layout>
@else
<x-frontend-layout 
    :title="$districtName . ' Su Arıtma Cihazı Satış, Filtre Değişimi & Servis | İstanbul Su Arıtma Marketi'"
    :description="$districtName . ' ilçesinde en kaliteli su arıtma cihazları, orijinal filtre değişim setleri, randevulu ücretsiz montaj ve kapıda ödeme garantisi.'"
    :keywords="$districtName . ' su arıtma, ' . $districtName . ' su arıtma servisi, ' . $districtName . ' filtre değişimi, ' . $districtName . ' su arıtma cihazı fiyatları, tezgah altı arıtma ' . $districtName">

    <!-- Schema.org LocalBusiness Rich Snippet -->
    @php
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => 'İstanbul Su Arıtma Marketi - ' . $districtName . ' Şubesi / Servisi',
            'image' => !empty($siteSettings['logo']) ? asset('storage/' . $siteSettings['logo']) : asset('images/logo.png'),
            'telephone' => $siteSettings['phone'] ?? '0850 555 55 55',
            'email' => $siteSettings['email'] ?? 'info@istanbulsuaritmamarketi.com',
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => $districtName,
                'addressRegion' => 'İstanbul',
                'addressCountry' => 'TR'
            ],
            'areaServed' => $districtName . ', İstanbul',
            'priceRange' => '₺₺',
            'url' => url()->current()
        ];
    @endphp
    <script type="application/ld+json">
    {!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>

    <!-- Hero / Başlık Alanı -->
    <div class="bg-gradient-to-br from-blue-900 via-indigo-900 to-blue-950 text-white py-14 sm:py-20 relative overflow-hidden">
        <div class="absolute -right-20 -top-20 w-80 h-80 bg-blue-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            <!-- Breadcrumbs -->
            <nav class="flex items-center gap-2 text-xs text-blue-200/80 mb-6">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">Ana Sayfa</a>
                <i class="fas fa-chevron-right text-[10px] text-blue-400"></i>
                <span>Hizmet Bölgelerimiz</span>
                <i class="fas fa-chevron-right text-[10px] text-blue-400"></i>
                <span class="text-cyan-300 font-bold">{{ $districtName }}</span>
            </nav>

            <div class="max-w-3xl">
                <span class="inline-flex items-center gap-2 bg-blue-500/30 text-cyan-300 text-xs font-black px-4 py-1.5 rounded-full border border-blue-400/30 mb-4 shadow-inner">
                    📍 {{ $districtName }} ({{ $districtSide }} Yakası) Bölge Teknik Servisi
                </span>
                <h1 class="text-3xl sm:text-5xl font-black tracking-tight leading-tight mb-4">
                    {{ $districtName }} Su Arıtma Cihazı Satış &amp; Yetkili Filtre Değişim Servisi
                </h1>
                <p class="text-sm sm:text-base text-blue-100/90 leading-relaxed mb-8">
                    {{ $districtName }} ilçesindeki tüm mahallelere gezici teknik servis ekiplerimizle <strong>randevulu teslimat</strong>, <strong>istediğiniz tarihte ücretsiz montaj</strong> ve <strong>kapıda ödeme</strong> imkanı sunuyoruz.
                </p>

                <div class="flex flex-wrap gap-3">
                    <a href="#urunler" class="bg-cyan-400 hover:bg-cyan-300 text-gray-950 font-black px-6 py-3.5 rounded-2xl shadow-lg transition-all text-xs sm:text-sm flex items-center gap-2">
                        <i class="fas fa-box-open"></i> Cihaz ve Filtreleri İncele
                    </a>
                    <a href="https://wa.me/{{ $siteSettings['whatsapp'] ?? '905555555555' }}?text={{ urlencode('Merhaba, ' . $districtName . ' ilçesi için su arıtma cihazı / filtre değişimi randevusu almak istiyorum.') }}" target="_blank" class="bg-emerald-600 hover:bg-emerald-500 text-white font-black px-6 py-3.5 rounded-2xl shadow-lg transition-all text-xs sm:text-sm flex items-center gap-2">
                        <i class="fab fa-whatsapp text-base"></i> {{ $districtName }} WhatsApp Servis Hattı
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Güven Unsurları (Modern 4'lü Kart Bandı - Yan Yana 4'lü) -->
    <div class="bg-white border-b border-gray-100 py-6 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4">
                <div class="flex items-center gap-2.5 sm:gap-3.5 p-3 sm:p-4 rounded-2xl bg-blue-50/60 border border-blue-100/80 hover:shadow-md transition-shadow">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-600 text-white rounded-xl sm:rounded-2xl flex items-center justify-center flex-shrink-0 shadow-md shadow-blue-500/20">
                        <i class="fas fa-calendar-check text-base sm:text-xl"></i>
                    </div>
                    <div>
                        <div class="text-[11px] sm:text-xs font-black text-gray-900 leading-tight">İstediğiniz Tarihte Montaj</div>
                        <div class="text-[9px] sm:text-[11px] text-gray-500 mt-0.5 leading-tight">{{ $districtName }} Gezici Ekip</div>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 sm:gap-3.5 p-3 sm:p-4 rounded-2xl bg-emerald-50/60 border border-emerald-100/80 hover:shadow-md transition-shadow">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-emerald-600 text-white rounded-xl sm:rounded-2xl flex items-center justify-center flex-shrink-0 shadow-md shadow-emerald-500/20">
                        <i class="fas fa-hand-holding-usd text-base sm:text-xl"></i>
                    </div>
                    <div>
                        <div class="text-[11px] sm:text-xs font-black text-gray-900 leading-tight">Kapıda Güvenli Ödeme</div>
                        <div class="text-[9px] sm:text-[11px] text-gray-500 mt-0.5 leading-tight">Nakit veya Kredi Kartı POS</div>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 sm:gap-3.5 p-3 sm:p-4 rounded-2xl bg-indigo-50/60 border border-indigo-100/80 hover:shadow-md transition-shadow">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-indigo-600 text-white rounded-xl sm:rounded-2xl flex items-center justify-center flex-shrink-0 shadow-md shadow-indigo-500/20">
                        <i class="fas fa-shield-alt text-base sm:text-xl"></i>
                    </div>
                    <div>
                        <div class="text-[11px] sm:text-xs font-black text-gray-900 leading-tight">2 Yıl Resmî Garanti</div>
                        <div class="text-[9px] sm:text-[11px] text-gray-500 mt-0.5 leading-tight">Orijinal NSF Onaylı</div>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 sm:gap-3.5 p-3 sm:p-4 rounded-2xl bg-cyan-50/60 border border-cyan-100/80 hover:shadow-md transition-shadow">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-cyan-600 text-white rounded-xl sm:rounded-2xl flex items-center justify-center flex-shrink-0 shadow-md shadow-cyan-500/20">
                        <i class="fas fa-tint text-base sm:text-xl"></i>
                    </div>
                    <div>
                        <div class="text-[11px] sm:text-xs font-black text-gray-900 leading-tight">Ücretsiz TDS Testi</div>
                        <div class="text-[9px] sm:text-[11px] text-gray-500 mt-0.5 leading-tight">Montajda Kalite Ölçümü</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Öne Çıkan Ürünler (Mobilde İkili 2-Col Grid) -->
    <div id="urunler" class="bg-gray-50 py-12 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8">
                <span class="text-xs font-extrabold text-blue-600 uppercase tracking-widest block mb-1">{{ $districtName }} Kampanyalı Ürünler</span>
                <h2 class="text-xl sm:text-3xl font-black text-gray-900">{{ $districtName }} İçin En Çok Satan Su Arıtma Cihazları</h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">Kapıda ödeme ve {{ $districtName }} içi istediğiniz tarihte ücretsiz montaj dahil ürünlerimiz</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-6">
                @foreach($products as $product)
                <div class="group relative border border-gray-200/80 rounded-2xl sm:rounded-3xl overflow-hidden bg-white shadow-2xs hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between">
                    
                    <!-- Rozetler -->
                    <div class="absolute top-2 left-2 sm:top-3 sm:left-3 flex flex-col gap-1 z-10">
                        @if($product->discount_percent)
                            <div class="bg-gradient-to-r from-rose-600 to-red-600 text-white text-[9px] sm:text-[10px] font-black px-2 py-0.5 rounded-full shadow">
                                %{{ $product->discount_percent }} İNDİRİM
                            </div>
                        @elseif($product->custom_badge)
                            <div class="bg-gradient-to-r from-amber-500 to-orange-500 text-white text-[9px] sm:text-[10px] font-black px-2 py-0.5 rounded-full shadow">
                                {{ $product->custom_badge }}
                            </div>
                        @endif

                        @if($product->has_gift && (($siteSettings['gift_promo_active'] ?? '1') == '1'))
                            <div class="bg-gradient-to-r from-purple-600 to-pink-600 text-white text-[8px] sm:text-[9px] font-black px-1.5 sm:px-2 py-0.5 rounded-full shadow flex items-center gap-1">
                                <i class="fas fa-gift"></i> + Hediye
                            </div>
                        @endif
                    </div>

                    <a href="{{ route('product.show', $product->slug) }}" class="block h-36 sm:h-52 bg-white p-3 sm:p-5 overflow-hidden relative flex items-center justify-center">
                        @if($product->image_path)
                            <img src="{{ asset('storage/'.$product->image_path) }}" 
                                 alt="{{ $product->name }} {{ $districtName }}" 
                                 loading="lazy" 
                                 decoding="async"
                                 width="220"
                                 height="220"
                                 class="object-contain h-full w-full mix-blend-multiply group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="flex items-center justify-center h-full w-full text-gray-300"><i class="fas fa-tint text-3xl sm:text-4xl"></i></div>
                        @endif
                    </a>

                    <div class="p-3 sm:p-4 flex-grow flex flex-col border-t border-gray-100 bg-gray-50/40 justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-[9px] sm:text-[10px] text-blue-700 font-black uppercase tracking-wider truncate">{{ $product->category->name ?? '' }}</span>
                                <div class="flex text-amber-400 text-[8px] sm:text-[10px]">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>

                            <a href="{{ route('product.show', $product->slug) }}">
                                <h3 class="text-xs sm:text-sm font-black text-gray-900 mb-1 group-hover:text-blue-600 transition-colors line-clamp-2 leading-snug">{{ $product->name }}</h3>
                            </a>
                        </div>

                        <div class="flex items-center justify-between mt-2 pt-2 sm:pt-3 border-t border-gray-200/60">
                            <div>
                                @if($product->campaign_price && $product->campaign_price < $product->price)
                                    <div class="flex flex-col sm:flex-row sm:items-baseline sm:gap-1.5">
                                        <span class="text-base sm:text-xl font-black text-rose-600 font-mono">{{ number_format($product->campaign_price, 0, ',', '.') }} TL</span>
                                        <span class="text-[10px] sm:text-xs font-bold text-gray-400 line-through">{{ number_format($product->price, 0, ',', '.') }} TL</span>
                                    </div>
                                @else
                                    <span class="text-base sm:text-xl font-black text-blue-700 font-mono">{{ number_format($product->price, 0, ',', '.') }} TL</span>
                                @endif
                            </div>
                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white p-2 sm:p-2.5 px-2.5 sm:px-3 rounded-xl font-bold transition-all shadow-md hover:shadow-lg flex items-center gap-1 text-[11px] sm:text-xs active:scale-95 cursor-pointer" title="Sepete Ekle">
                                    <i class="fas fa-cart-plus"></i> <span class="hidden sm:inline">Ekle</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- 💧 İNTERAKTİF CİHAZ BULUCU SİHİRBAZI (QUIZ WIZARD) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-quiz-wizard />
    </div>

    <!-- 💰 DAMACANA VS SU ARITMA TASARRUF HESAPLAYICI -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-savings-calculator />
    </div>

    <!-- SEO Zengin Bilgilendirme Makalesi (İlçe Bazlı) -->
    <div class="bg-white py-16 border-t border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gray-50/80 rounded-3xl p-8 sm:p-12 border border-gray-200/80 shadow-sm">
                <div class="max-w-3xl mb-8">
                    <span class="text-xs font-extrabold text-blue-600 uppercase tracking-widest block mb-2">{{ $districtName }} Teknik Servis &amp; Rehber</span>
                    <h2 class="text-2xl sm:text-3xl font-black text-gray-900 leading-tight">
                        {{ $districtName }} Bölgesinde Su Arıtma Cihazı Satın Alırken ve Filtre Değişiminde Nelere Dikkat Edilmelidir?
                    </h2>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 text-xs sm:text-sm text-gray-700 leading-relaxed">
                    <div class="space-y-4">
                        <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                            <i class="fas fa-check-circle text-blue-600"></i> {{ $districtName }} Şebeke Suyu ve Doğru Cihaz Seçimi
                        </h3>
                        <p>
                            İstanbul'un en yoğun yerleşim yerlerinden biri olan <strong>{{ $districtName }}</strong> ilçesinde, şebeke borularındaki klor, kireç ve tortu yoğunluğu dönemsel olarak değişkenlik gösterebilmektedir. Özellikle {{ $districtName }} genelindeki yüksek katlı binalarda su basıncının dengelenmesi için <strong>pompalı kapalı kasa su arıtma cihazları</strong> tercih edilmelidir.
                        </p>
                        <p>
                            Ters ozmoz (Reverse Osmosis) teknolojimiz ile şebeke suyunuzdaki ağır metaller, arsenik, pas ve kireç %99.9 oranında filtrelenir. Eklenen alkali ve mineral filtreler sayesinde suyun pH değeri 8.5 seviyesine taşınarak {{ $districtName }} sakinlerine en lezzetli ve sağlıklı içme suyu sunulur.
                        </p>
                    </div>

                    <div class="space-y-4">
                        <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                            <i class="fas fa-tools text-emerald-600"></i> {{ $districtName }} Yerinde Filtre Değişimi ve Bakım
                        </h3>
                        <p>
                            Su arıtma cihazlarının sağlıklı su üretmeye devam etmesi için sediment, granül aktif karbon ve blok karbon filtrelerinin her <strong>6 ayda bir</strong> yenilenmesi gerekir. Ana LG membran filtrenin ömrü ise kullanım yoğunluğuna göre ortalama 1.5 - 2 yıldır.
                        </p>
                        <p>
                            <strong>{{ $districtName }}</strong> bölgesindeki teknik ekibimiz randevulu olarak adresinize gelir; suyunuzun TDS değerini dijital olarak ölçer, orijinal NSF onaylı filtre takımlarını monte eder ve cihazınızın su kaçak testi ile basınç ayarlarını eksiksiz tamamlar.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Diğer İstanbul İlçeleri (Internal Linking & SEO Cloud) -->
    <div class="bg-gray-50 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h3 class="text-base font-black text-gray-900 mb-6 text-center">
                İstanbul'un Diğer Tüm İlçelerinde de Randevulu Hizmetinizdeyiz:
            </h3>
            <div class="flex flex-wrap justify-center gap-2 max-w-5xl mx-auto">
                @foreach($allDistricts as $dSlug => $dData)
                    <a href="{{ route('district.show', $dSlug) }}" 
                       class="text-xs px-3 py-1.5 rounded-xl border transition-all {{ $dSlug === $slug ? 'bg-blue-600 text-white font-bold border-blue-600 shadow' : 'bg-white text-gray-700 hover:bg-blue-50 hover:text-blue-600 border-gray-200' }}">
                        {{ $dData['name'] }} Su Arıtma
                    </a>
                @endforeach
            </div>
        </div>
    </div>

</x-frontend-layout>
@endif
