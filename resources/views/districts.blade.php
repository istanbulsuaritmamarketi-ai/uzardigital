@php
    $totalCount = count($districts);
    $anadoluDistricts = array_filter($districts, fn($d) => ($d['side'] ?? '') === 'Anadolu');
    $avrupaDistricts = array_filter($districts, fn($d) => ($d['side'] ?? '') === 'Avrupa');
    $appName = config('app.name', 'Master Engine');
@endphp
<x-frontend-layout :title="'Hizmet Bölgelerimiz (' . $totalCount . ' İlçe/Bölge) | ' . $appName" description="Bölgelerimiz genelinde aynı gün garantili montaj, teslimat, keşif, bakım ve profesyonel hizmet sunuyoruz.">
    <!-- Bütünleşik Hizmet Bölgeleri Alanı (Doğrudan Arka Plana Gömülü) -->
    <div class="relative bg-slate-950 text-white min-h-[75vh] py-12 sm:py-20 overflow-hidden">
        <!-- Arka Plan Ambient Işıkları -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-96 bg-gradient-to-b from-indigo-600/10 via-purple-600/5 to-transparent blur-3xl pointer-events-none -z-10"></div>
        <div class="absolute top-24 right-10 w-80 h-80 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-12">
            <!-- Breadcrumb Gezinme -->
            <nav class="flex items-center gap-2 text-xs sm:text-sm text-slate-400 font-medium">
                <a href="/" class="hover:text-indigo-400 transition-colors">Ana Sayfa</a>
                <span class="text-slate-600">/</span>
                <span class="text-slate-200 font-semibold truncate">Hizmet Bölgeleri</span>
            </nav>

            <!-- Başlık Alanı -->
            <div class="text-center max-w-3xl mx-auto">
                <h1 class="text-3xl sm:text-5xl font-black text-white tracking-tight leading-tight mb-3">
                    {{ $totalCount }} Seçili Bölgede Hizmetinizdeyiz
                </h1>
                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed max-w-2xl mx-auto">
                    Bulunduğunuz ilçeyi veya bölgeyi seçerek firmanıza özel hızlı teslimat, montaj, keşif ve servis avantajlarını inceleyin.
                </p>
            </div>
            
            <!-- Anadolu Yakası (Eğer seçili ilçe varsa gösterilir) -->
            @if(count($anadoluDistricts) > 0)
            <div>
                <div class="flex items-center gap-3 mb-5 border-b border-slate-800 pb-3">
                    <span class="w-8 h-8 rounded-xl bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 flex items-center justify-center text-sm font-black">
                        <i class="fas fa-compass"></i>
                    </span>
                    <h2 class="text-base sm:text-lg font-black text-white">
                        Anadolu Yakası ({{ count($anadoluDistricts) }} İlçe / Bölge)
                    </h2>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-7 gap-3">
                    @foreach($anadoluDistricts as $dSlug => $dData)
                        <a href="{{ route('district.show', $dSlug) }}" 
                           class="p-3.5 rounded-2xl bg-slate-900/90 border border-slate-800 hover:border-indigo-500 hover:bg-slate-850 transition-all text-center group shadow-md transform hover:-translate-y-0.5 active:scale-95 flex flex-col items-center justify-center">
                            <i class="fas fa-map-marker-alt text-indigo-400 group-hover:scale-110 transition-transform mb-1 text-base"></i>
                            <span class="text-xs font-black text-white group-hover:text-indigo-400">{{ $dData['name'] }}</span>
                            <span class="text-[10px] text-slate-400 mt-0.5">Aktif Bölge</span>
                        </a>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Avrupa Yakası (Eğer seçili ilçe varsa gösterilir) -->
            @if(count($avrupaDistricts) > 0)
            <div>
                <div class="flex items-center gap-3 mb-5 border-b border-slate-800 pb-3">
                    <span class="w-8 h-8 rounded-xl bg-cyan-500/10 text-cyan-400 border border-cyan-500/20 flex items-center justify-center text-sm font-black">
                        <i class="fas fa-compass"></i>
                    </span>
                    <h2 class="text-base sm:text-lg font-black text-white">
                        Avrupa Yakası ({{ count($avrupaDistricts) }} İlçe / Bölge)
                    </h2>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-7 gap-3">
                    @foreach($avrupaDistricts as $dSlug => $dData)
                        <a href="{{ route('district.show', $dSlug) }}" 
                           class="p-3.5 rounded-2xl bg-slate-900/90 border border-slate-800 hover:border-cyan-500 hover:bg-slate-850 transition-all text-center group shadow-md transform hover:-translate-y-0.5 active:scale-95 flex flex-col items-center justify-center">
                            <i class="fas fa-map-marker-alt text-cyan-400 group-hover:scale-110 transition-transform mb-1 text-base"></i>
                            <span class="text-xs font-black text-white group-hover:text-cyan-400">{{ $dData['name'] }}</span>
                            <span class="text-[10px] text-slate-400 mt-0.5">Aktif Bölge</span>
                        </a>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Alt Bilgi / Çağrı Bandı -->
            <div class="p-6 sm:p-8 rounded-3xl bg-slate-900/80 text-white flex flex-col sm:flex-row items-center justify-between gap-6 shadow-xl border border-slate-800 backdrop-blur-sm">
                <div>
                    <h3 class="text-base sm:text-lg font-black text-white">Listede Bulunduğunuz Bölgeyi Göremediniz mi?</h3>
                    <p class="text-xs text-slate-300 mt-1">Özel projeler ve çevre iller için de keşif ve servis randevusu alabilirsiniz.</p>
                </div>
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteSettings['whatsapp'] ?? '905013798236') }}?text={{ urlencode('Merhaba, bölgem için hizmet ve servis imkanı öğrenmek istiyorum.') }}" target="_blank" class="bg-emerald-500 hover:bg-emerald-600 text-white font-black text-xs sm:text-sm px-6 py-3.5 rounded-2xl shadow transition-all transform active:scale-95 flex items-center gap-2 shrink-0">
                    <i class="fab fa-whatsapp text-lg"></i>
                    <span>Canlı Destekten Sorun</span>
                </a>
            </div>

        </div>
    </div>
</x-frontend-layout>
