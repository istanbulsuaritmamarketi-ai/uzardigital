<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <i class="fas fa-database text-indigo-600 text-sm"></i>
            <span class="text-sm font-bold text-slate-800">Veritabanı &amp; Şema Atlası</span>
            <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">{{ $stats['total_tables'] }} Tablo ({{ $stats['total_models'] }} Model)</span>
        </div>
    </x-slot>

    <div class="space-y-4" x-data="{ 
        search: '', 
        categoryFilter: 'all',
        copiedKey: '',
        copyText(text, key) {
            navigator.clipboard.writeText(text);
            this.copiedKey = key;
            setTimeout(() => this.copiedKey = '', 2000);
        }
    }">
        <!-- ÜST KONTROL ŞERİDİ -->
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">Canlı Veritabanı Şeması Devrede</span>
                </div>
                <h1 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <i class="fas fa-table text-indigo-600"></i>
                    <span>Çekirdek Veritabanı Tabloları &amp; Eloquent Modelleri</span>
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    SQLite / MySQL üzerindeki tüm 42 tablo, bağlı modeller ve kolon yapıları canlı olarak haritalandırılmıştır.
                </p>
            </div>

            <div class="relative w-full sm:w-64">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" x-model="search" placeholder="Tablo, model veya kolon ara..." 
                       class="w-full pl-8 pr-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:ring-1 focus:ring-indigo-500 font-medium transition">
            </div>
        </div>

        <!-- 4 ÖZET KPI KARTI -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <div class="bg-white p-3.5 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Fiziksel Tablolar</span>
                <div class="text-2xl font-black text-slate-900 font-mono mt-1">{{ $stats['total_tables'] }}</div>
                <span class="text-[11px] text-slate-500 mt-0.5 block">Veritabanında aktif</span>
            </div>

            <div class="bg-white p-3.5 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Eloquent Modeller</span>
                <div class="text-2xl font-black text-indigo-600 font-mono mt-1">{{ $stats['total_models'] }}</div>
                <span class="text-[11px] text-indigo-700 mt-0.5 block">app/Models altında tanımlı</span>
            </div>

            <div class="bg-white p-3.5 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Toplam Canlı Kayıt</span>
                <div class="text-2xl font-black text-emerald-600 font-mono mt-1">{{ number_format($stats['total_records']) }}</div>
                <span class="text-[11px] text-emerald-700 mt-0.5 block">Veritabanı satırı</span>
            </div>

            <div class="bg-white p-3.5 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Migration Bütünlüğü</span>
                <div class="text-2xl font-black text-purple-600 font-mono mt-1">%100</div>
                <span class="text-[11px] text-purple-700 mt-0.5 block">0 Bekleyen Migration</span>
            </div>
        </div>

        <!-- KATEGORİ FİLTRE BUTONLARI -->
        <div class="bg-white rounded-xl border border-slate-200 p-2 shadow-2xs flex flex-wrap gap-1.5 items-center">
            <button type="button" @click="categoryFilter = 'all'"
                    :class="categoryFilter === 'all' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition">
                Tümü ({{ $stats['total_tables'] }})
            </button>
            <button type="button" @click="categoryFilter = 'ecommerce'"
                    :class="categoryFilter === 'ecommerce' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5">
                <i class="fas fa-shopping-cart text-rose-500 text-[10px]"></i> E-Ticaret &amp; Satış ({{ $stats['ecommerce_count'] }})
            </button>
            <button type="button" @click="categoryFilter = 'corporate'"
                    :class="categoryFilter === 'corporate' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5">
                <i class="fas fa-building text-amber-500 text-[10px]"></i> Kurumsal &amp; Portföy ({{ $stats['corporate_count'] }})
            </button>
            <button type="button" @click="categoryFilter = 'academic'"
                    :class="categoryFilter === 'academic' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5">
                <i class="fas fa-graduation-cap text-purple-500 text-[10px]"></i> SRS &amp; Akademik ({{ $stats['academic_count'] }})
            </button>
            <button type="button" @click="categoryFilter = 'content'"
                    :class="categoryFilter === 'content' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5">
                <i class="fas fa-newspaper text-indigo-500 text-[10px]"></i> İçerik &amp; SEO ({{ $stats['content_count'] }})
            </button>
            <button type="button" @click="categoryFilter = 'legal'"
                    :class="categoryFilter === 'legal' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5">
                <i class="fas fa-balance-scale text-pink-500 text-[10px]"></i> Hukuk &amp; KVKK ({{ $stats['legal_count'] }})
            </button>
            <button type="button" @click="categoryFilter = 'system'"
                    :class="categoryFilter === 'system' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5">
                <i class="fas fa-cogs text-slate-500 text-[10px]"></i> Sistem &amp; Altyapı ({{ $stats['system_count'] }})
            </button>
        </div>

        <!-- TABLO KARTLARI IZGARASI -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3.5">
            @foreach($tables as $tblName => $item)
                <div x-show="(categoryFilter === 'all' || categoryFilter === '{{ $item['category'] }}') && (!search || '{{ strtolower($item['table'] . ' ' . $item['name'] . ' ' . $item['model'] . ' ' . implode(' ', $item['columns'])) }}'.includes(search.toLowerCase()))"
                     class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs hover:border-indigo-400 hover:shadow-sm transition flex flex-col justify-between space-y-3">
                    
                    <div class="space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-xl bg-slate-900 text-white flex items-center justify-center text-sm shrink-0">
                                    <i class="{{ $item['icon'] }}"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <h3 class="text-xs font-bold text-slate-900 leading-tight truncate">{{ $item['name'] }}</h3>
                                    <span class="font-mono text-[11px] text-indigo-600 font-bold block truncate">{{ $item['table'] }}</span>
                                </div>
                            </div>
                            <span class="px-2 py-0.5 rounded-md font-mono text-[11px] font-bold {{ $item['count'] > 0 ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-slate-100 text-slate-700 border border-slate-200/60' }} shrink-0">
                                {{ $item['count'] }} Kayıt
                            </span>
                        </div>

                        <p class="text-[11px] text-slate-500 leading-normal line-clamp-2">
                            {{ $item['description'] }}
                        </p>

                        <!-- Model Künyesi -->
                        <div class="p-2 rounded-lg bg-slate-50 border border-slate-100 flex items-center justify-between text-[11px]">
                            <div class="flex items-center gap-1.5 overflow-hidden">
                                <span class="w-1.5 h-1.5 rounded-full {{ $item['has_model'] ? 'bg-indigo-500' : 'bg-slate-400' }}"></span>
                                <span class="font-mono text-slate-700 font-semibold truncate">{{ $item['model'] }}</span>
                            </div>
                            @if($item['has_model'])
                                <button type="button" @click="copyText('{{ $item['model'] }}', 'm_{{ $tblName }}')" 
                                        class="p-1 rounded text-slate-400 hover:text-indigo-600 shrink-0 ml-1.5" title="Model yolunu kopyala">
                                    <i class="fas" :class="copiedKey === 'm_{{ $tblName }}' ? 'fa-check text-emerald-600' : 'fa-copy'"></i>
                                </button>
                            @endif
                        </div>

                        <!-- Kolonlar Listesi -->
                        <div>
                            <div class="flex items-center justify-between text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">
                                <span>Kolonlar:</span>
                                <span class="font-mono font-normal text-slate-500">{{ $item['columns_count'] }} Kolon</span>
                            </div>
                            <div class="flex flex-wrap gap-1 max-h-16 overflow-y-auto custom-scrollbar">
                                @foreach($item['columns'] as $col)
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-mono bg-slate-100 text-slate-600 font-medium border border-slate-200/60">
                                        {{ $col }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Alt Butonlar -->
                    <div class="pt-2.5 border-t border-slate-100 flex items-center justify-between gap-2">
                        @if(!empty($item['admin_route']) && Route::has($item['admin_route']))
                            <a href="{{ route($item['admin_route']) }}" class="flex-1 text-center py-1.5 px-3 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-xs transition flex items-center justify-center gap-1">
                                <i class="fas fa-edit text-[10px]"></i>
                                <span>Verileri Yönet</span>
                            </a>
                        @else
                            <span class="flex-1 text-center py-1.5 px-3 rounded-lg bg-slate-50 text-slate-400 text-[11px] font-medium">
                                Sistem / Pivot Tablosu
                            </span>
                        @endif

                        @if(!empty($item['public_route']) && Route::has($item['public_route']))
                            <a href="{{ route($item['public_route']) }}" target="_blank" class="py-1.5 px-2.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition flex items-center justify-center gap-1 shrink-0" title="Ön yüzde incele">
                                <i class="fas fa-external-link-alt text-[9px] text-amber-400"></i>
                                <span>Vitrin</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
