@php
    $mainBanner = \App\Models\Banner::where('is_active', true)->where('position', 'hero_main')->first();
    $sideTopBanner = \App\Models\Banner::where('is_active', true)->where('position', 'hero_side_top')->first();
    $sideBottomBanner = \App\Models\Banner::where('is_active', true)->where('position', 'hero_side_bottom')->first();

    $turkishMonths = [
        1 => 'OCAK', 2 => 'ŞUBAT', 3 => 'MART', 4 => 'NİSAN', 5 => 'MAYIS', 6 => 'HAZİRAN',
        7 => 'TEMMUZ', 8 => 'AĞUSTOS', 9 => 'EYLÜL', 10 => 'EKİM', 11 => 'KASIM', 12 => 'ARALIK'
    ];
    $currentMonth = $turkishMonths[(int)date('n')];

    $resolveBannerImg = function($banner, $fallback = null) {
        if (!$banner || !$banner->image_path) {
            return $fallback ? asset($fallback) : null;
        }
        $path = $banner->image_path;
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        if (file_exists(public_path('storage/' . $path))) {
            return asset('storage/' . $path);
        }
        if (file_exists(public_path('images/' . $path))) {
            return asset('images/' . $path);
        }
        if (file_exists(public_path($path))) {
            return asset($path);
        }
        return $fallback ? asset($fallback) : null;
    };

    $mainBannerImg = $resolveBannerImg($mainBanner, null);
@endphp

<div class="max-w-[1536px] mx-auto px-4 sm:px-6 lg:px-8 xl:px-12 py-5 sm:py-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-stretch">

        <!-- 🌟 SOL: BÜYÜK ANA KAMPANYA BANNERI -->
        <div class="lg:col-span-7 xl:col-span-8 relative rounded-3xl sm:rounded-[2.5rem] overflow-hidden bg-gradient-to-b from-[#eaf2fd] via-[#f1f6ff] to-[#edf4fe] border border-blue-100 shadow-sm flex flex-col justify-between p-6 sm:p-10 min-h-[460px] sm:min-h-[520px] group transition-all duration-300">
            
            <!-- Arka Plan Zarafet Efektleri -->
            <div class="absolute -right-20 -top-20 w-80 h-80 bg-blue-300/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -left-20 -bottom-20 w-80 h-80 bg-indigo-300/20 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Üst Metin & Rozet Grubu (Ortalanmış) -->
            <div class="relative z-10 text-center max-w-xl mx-auto">
                <span class="block text-[#1d4ed8] font-black text-xs sm:text-sm tracking-[0.25em] uppercase mb-1.5">
                    {{ $mainBanner->subtitle ?? ($currentMonth . ' AYININ') }}
                </span>
                
                <h2 class="text-3xl sm:text-5xl lg:text-6xl font-black text-[#0f2356] tracking-tight leading-none uppercase mb-3">
                    {{ $mainBanner->title ?? 'ÖNE ÇIKANLARI' }}
                </h2>

                <!-- Kategori / Bilgi Kapsülü -->
                <div class="inline-block bg-[#1d4ed8] text-white text-xs sm:text-sm font-extrabold px-5 py-2 rounded-full shadow-xs mb-2.5">
                    {{ $mainBanner->category_tag ?? 'Teraryum, Papatya ve Gül kategorilerinde' }}
                </div>
                
                <br>

                <!-- Sarı Rozet -->
                <div class="inline-block bg-[#f59e0b] text-[#0f172a] font-black text-xs sm:text-sm px-4 py-1.5 rounded-xl shadow-xs tracking-wide uppercase">
                    {{ $mainBanner->badge ?? 'Sürpriz İndirimler' }}
                </div>
            </div>

            <!-- Orta Çiçek Vitrin Görseli & Kompozisyon -->
            <div class="relative z-10 my-4 flex items-end justify-center gap-3 sm:gap-6 min-h-[200px] sm:min-h-[260px]">
                @if($mainBannerImg)
                    <img src="{{ $mainBannerImg }}" 
                         alt="{{ $mainBanner->title ?? 'ÖNE ÇIKANLARI' }}" 
                         class="max-h-64 sm:max-h-80 object-contain mx-auto filter drop-shadow-xl mix-blend-multiply group-hover:scale-102 transition-transform duration-500">
                @else
                    <!-- Çiçek & Aranjman Kaidesi Kompozisyonu -->
                    <div class="flex items-end justify-center gap-2 sm:gap-4 w-full">
                        <!-- Sol Kaide & Çiçek -->
                        <div class="text-center group/item transform hover:-translate-y-1 transition-transform">
                            <div class="w-24 sm:w-36 h-28 sm:h-44 mx-auto flex items-end justify-center">
                                <img src="{{ asset('images/products/12.png') }}" alt="Kutuda Aranjman" class="max-h-full object-contain filter drop-shadow-md mix-blend-multiply">
                            </div>
                            <div class="w-20 sm:w-28 h-5 sm:h-7 mx-auto bg-[#e2eaf5] rounded-t-lg shadow-inner border-t border-white"></div>
                        </div>

                        <!-- Orta Ana Lüks Çiçek Buketi -->
                        <div class="text-center transform -translate-y-2 group/item hover:-translate-y-3 transition-transform">
                            <div class="w-32 sm:w-48 h-36 sm:h-52 mx-auto flex items-end justify-center">
                                <img src="{{ asset('images/products/6.png') }}" alt="Gül Buketi" class="max-h-full object-contain filter drop-shadow-xl mix-blend-multiply">
                            </div>
                            <div class="w-24 sm:w-36 h-7 sm:h-10 mx-auto bg-[#d6e3f3] rounded-t-xl shadow-inner border-t border-white"></div>
                        </div>

                        <!-- Sağ Kaide & Saksı / Teraryum -->
                        <div class="text-center group/item transform hover:-translate-y-1 transition-transform">
                            <div class="w-24 sm:w-36 h-28 sm:h-44 mx-auto flex items-end justify-center">
                                <img src="{{ asset('images/products/10.png') }}" alt="Papatya Aranjmanı" class="max-h-full object-contain filter drop-shadow-md mix-blend-multiply">
                            </div>
                            <div class="w-20 sm:w-28 h-5 sm:h-7 mx-auto bg-[#e2eaf5] rounded-t-lg shadow-inner border-t border-white"></div>
                        </div>
                    </div>
                @endif

                <!-- Çiçek Formunda '60-90 Dakikada Kapında' İkonik Rozet -->
                <div class="absolute right-0 sm:right-6 bottom-2 z-20">
                    <div class="relative w-24 h-24 sm:w-28 sm:h-28 flex items-center justify-center text-center p-2 rounded-full bg-[#0a2366] text-white shadow-xl border-4 border-dashed border-[#f59e0b] transform hover:rotate-6 transition-transform">
                        <div class="flex flex-col items-center justify-center leading-tight">
                            <span class="text-[9px] sm:text-[10px] text-[#f59e0b] font-black uppercase tracking-wider">EN GEÇ</span>
                            <span class="text-lg sm:text-xl font-black text-white leading-none my-0.5 font-mono">60-90</span>
                            <span class="text-[8px] sm:text-[9px] text-blue-200 uppercase tracking-widest font-bold">DAKİKADA</span>
                            <span class="text-[10px] sm:text-[11px] text-[#f59e0b] font-black uppercase">KAPINDA</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alt Aksiyon Butonu -->
            <div class="relative z-10 text-center pt-2">
                <a href="{{ $mainBanner->link_url ?? route('products.index') }}" 
                   class="px-8 sm:px-10 py-3.5 bg-[#1d4ed8] hover:bg-[#1e40af] text-white font-black text-sm sm:text-base rounded-2xl shadow-lg shadow-blue-700/30 transition-all transform hover:-translate-y-0.5 active:scale-95 inline-flex items-center gap-2.5">
                    <span>{{ $mainBanner->button_text ?? 'Alışverişe Başla' }}</span>
                    <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>

        </div>

        <!-- 🌟 SAĞ: 2 ADET ÜST ÜSTE SIRALANMIŞ KAMPANYA KARTLARI -->
        <div class="lg:col-span-5 xl:col-span-4 flex flex-col gap-5 sm:gap-6 justify-between">
            
            <!-- 1. Sağ Üst Kart: Çok Satanlar -->
            <div class="relative rounded-3xl overflow-hidden bg-gradient-to-r from-[#eaf2fd] via-[#f3f7fe] to-[#edf4fe] border border-blue-100 shadow-xs p-6 sm:p-7 flex items-center justify-between min-h-[220px] sm:min-h-[245px] group transition-all duration-300 hover:shadow-md">
                
                <!-- Sol Bilgi Alanı -->
                <div class="relative z-10 max-w-[55%] flex flex-col justify-between h-full">
                    <div>
                        <!-- Sarı Rozet -->
                        <span class="inline-block bg-[#f59e0b] text-[#0f172a] text-[10px] sm:text-[11px] font-black px-3 py-1 rounded-lg uppercase tracking-wide shadow-2xs">
                            {{ $sideTopBanner->badge ?? '90 Dakikada Kapında' }}
                        </span>
                        
                        <!-- İtalik Alt Başlık -->
                        <span class="text-xs sm:text-sm text-slate-500 italic font-semibold block mt-3 leading-snug">
                            {{ $sideTopBanner->subtitle ?? 'Çiçekler Taze, Fırsatlar Büyük' }}
                        </span>

                        <!-- Ana Başlık -->
                        <h3 class="text-2xl sm:text-3xl font-black text-[#0f2356] tracking-tight leading-tight mt-1">
                            {{ $sideTopBanner->title ?? 'Çok Satanlar' }}
                        </h3>
                    </div>

                    <!-- İncele Butonu -->
                    <div class="mt-4">
                        <a href="{{ $sideTopBanner->link_url ?? route('products.index', ['sort' => 'popular']) }}" 
                           class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#1d4ed8] hover:bg-[#1e40af] text-white text-xs font-black rounded-xl shadow-md transition-all active:scale-95">
                            <span>{{ $sideTopBanner->button_text ?? 'Hemen İncele' }}</span>
                            <i class="fas fa-chevron-right text-[10px]"></i>
                        </a>
                    </div>
                </div>

                <!-- Sağ Görsel Alanı (mix-blend-multiply ile kusursuz arka plan kaynaşması) -->
                <div class="relative z-10 w-[42%] h-44 sm:h-52 flex items-center justify-end overflow-hidden">
                    <img src="{{ $resolveBannerImg($sideTopBanner, 'images/products/6.png') }}" 
                         alt="{{ $sideTopBanner->title ?? 'Çok Satan Çiçekler' }}" 
                         class="h-full w-full object-contain filter drop-shadow-lg mix-blend-multiply group-hover:scale-108 transition-transform duration-500">
                </div>

            </div>

            <!-- 2. Sağ Alt Kart: Orkideler -->
            <div class="relative rounded-3xl overflow-hidden bg-gradient-to-r from-[#eaf2fd] via-[#f3f7fe] to-[#edf4fe] border border-blue-100 shadow-xs p-6 sm:p-7 flex items-center justify-between min-h-[220px] sm:min-h-[245px] group transition-all duration-300 hover:shadow-md">
                
                <!-- Sol Bilgi Alanı -->
                <div class="relative z-10 max-w-[55%] flex flex-col justify-between h-full">
                    <div>
                        <!-- Sarı Rozet -->
                        <span class="inline-block bg-[#f59e0b] text-[#0f172a] text-[10px] sm:text-[11px] font-black px-3 py-1 rounded-lg uppercase tracking-wide shadow-2xs">
                            {{ $sideBottomBanner->badge ?? 'En Çok Tercih Edilenler' }}
                        </span>
                        
                        <!-- İtalik Alt Başlık -->
                        <span class="text-xs sm:text-sm text-slate-500 italic font-semibold block mt-3 leading-snug">
                            {{ $sideBottomBanner->subtitle ?? 'Dalından Taptaze' }}
                        </span>

                        <!-- Ana Başlık -->
                        <h3 class="text-2xl sm:text-3xl font-black text-[#0f2356] tracking-tight leading-tight mt-1">
                            {{ $sideBottomBanner->title ?? 'Orkideler' }}
                        </h3>
                    </div>

                    <!-- İncele Butonu -->
                    <div class="mt-4">
                        <a href="{{ $sideBottomBanner->link_url ?? route('category.show', 'orkide-ve-saksi-cicekleri') }}" 
                           class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#1d4ed8] hover:bg-[#1e40af] text-white text-xs font-black rounded-xl shadow-md transition-all active:scale-95">
                            <span>{{ $sideBottomBanner->button_text ?? 'Hemen İncele' }}</span>
                            <i class="fas fa-chevron-right text-[10px]"></i>
                        </a>
                    </div>
                </div>

                <!-- Sağ Görsel Alanı (mix-blend-multiply ile kusursuz arka plan kaynaşması) -->
                <div class="relative z-10 w-[42%] h-44 sm:h-52 flex items-center justify-end overflow-hidden">
                    <img src="{{ $resolveBannerImg($sideBottomBanner, 'images/products/7.png') }}" 
                         alt="{{ $sideBottomBanner->title ?? 'Asil Orkideler' }}" 
                         class="h-full w-full object-contain filter drop-shadow-lg mix-blend-multiply group-hover:scale-108 transition-transform duration-500">
                </div>

            </div>

        </div>

    </div>
</div>
