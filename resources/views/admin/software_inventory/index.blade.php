<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center text-sm shadow-xs shrink-0">
                    <i class="fas fa-cubes-stacked"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-900 leading-tight">Yazılım &amp; Modül Envanteri</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Tüm web siteleri, mobil uygulamalar, Python masaüstü yazılımları, modüller ve canlı karneler</p>
                </div>
            </div>

            <div class="flex items-center flex-wrap gap-2">
                <button type="button" @click="showAddModal = true"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs transition">
                    <i class="fas fa-plus-circle text-xs"></i> Yeni Yazılım Ekle
                </button>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold bg-slate-900 text-white shadow-2xs">
                    <i class="fas fa-layer-group text-emerald-400"></i> {{ $stats['total_software'] }} Yazılım
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold bg-indigo-50 border border-indigo-200 text-indigo-700 shadow-2xs">
                    <i class="fas fa-puzzle-piece text-indigo-500"></i> {{ $stats['total_modules'] }} Modül
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold bg-purple-50 border border-purple-200 text-purple-700 shadow-2xs">
                    <i class="fas fa-check-circle text-purple-500"></i> {{ $stats['total_milestones'] }} Kayıtlı Aşama
                </span>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6" x-data="{
        activeTab: 'software_cards',
        categoryFilter: 'all',
        searchQuery: '',
        copiedKey: null,
        showAddModal: false,
        copyPrompt(text, key) {
            navigator.clipboard.writeText(text);
            this.copiedKey = key;
            setTimeout(() => {
                if (this.copiedKey === key) this.copiedKey = null;
            }, 2000);
        }
    }">

        <!-- Sekme Barı -->
        <div class="bg-white rounded-xl border border-slate-200 p-1.5 flex flex-wrap gap-1 shadow-2xs">
            <button type="button" @click="activeTab = 'software_cards'"
                :class="activeTab === 'software_cards' ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100'"
                class="flex-1 min-w-[180px] py-2 px-3 rounded-lg text-xs font-bold transition flex items-center justify-center gap-2">
                <i class="fas fa-layer-group text-emerald-400"></i>
                <span>Yazılım Ekosistemi &amp; Karneler ({{ $stats['total_software'] }})</span>
            </button>

            <button type="button" @click="activeTab = 'module_atlas'"
                :class="activeTab === 'module_atlas' ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100'"
                class="flex-1 min-w-[180px] py-2 px-3 rounded-lg text-xs font-bold transition flex items-center justify-center gap-2">
                <i class="fas fa-puzzle-piece text-indigo-400"></i>
                <span>Modül Künyesi &amp; Çapraz Atlas ({{ $stats['total_modules'] }})</span>
            </button>

            <button type="button" @click="activeTab = 'timeline'"
                :class="activeTab === 'timeline' ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100'"
                class="flex-1 min-w-[180px] py-2 px-3 rounded-lg text-xs font-bold transition flex items-center justify-center gap-2">
                <i class="fas fa-chart-line text-purple-400"></i>
                <span>Birleşik Gelişim &amp; Zaman Tüneli</span>
            </button>
        </div>

        {{-- ======================================================== --}}
        {{-- SEKME 1: YAZILIM EKOSİSTEMİ & CANLI KARNELER             --}}
        {{-- ======================================================== --}}
        <div x-show="activeTab === 'software_cards'" class="space-y-4" x-cloak>
            <!-- Filtreleme & Arama Çubuğu -->
            <div class="bg-white rounded-xl border border-slate-200 p-3 shadow-2xs flex flex-col md:flex-row items-center justify-between gap-3">
                <div class="flex items-center flex-wrap gap-1.5 w-full md:w-auto">
                    <button type="button" @click="categoryFilter = 'all'"
                        :class="categoryFilter === 'all' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                        class="px-2.5 py-1 rounded-md text-xs font-bold transition">
                        Tümü ({{ count($inventory) }})
                    </button>
                    <button type="button" @click="categoryFilter = 'web'"
                        :class="categoryFilter === 'web' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                        class="px-2.5 py-1 rounded-md text-xs font-bold transition flex items-center gap-1.5">
                        <i class="fas fa-globe text-emerald-500 text-[10px]"></i> Web Siteleri ({{ $stats['web_count'] }})
                    </button>
                    <button type="button" @click="categoryFilter = 'mobile'"
                        :class="categoryFilter === 'mobile' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                        class="px-2.5 py-1 rounded-md text-xs font-bold transition flex items-center gap-1.5">
                        <i class="fas fa-mobile-alt text-sky-500 text-[10px]"></i> Mobil App ({{ $stats['mobile_count'] }})
                    </button>
                    <button type="button" @click="categoryFilter = 'desktop'"
                        :class="categoryFilter === 'desktop' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                        class="px-2.5 py-1 rounded-md text-xs font-bold transition flex items-center gap-1.5">
                        <i class="fas fa-laptop-code text-purple-500 text-[10px]"></i> Python Masaüstü ({{ $stats['desktop_count'] }})
                    </button>
                </div>

                <div class="w-full md:w-64 relative">
                    <i class="fas fa-search absolute left-3 top-2.5 text-slate-400 text-xs"></i>
                    <input type="text" x-model="searchQuery" placeholder="Yazılım veya modül ara..."
                        class="w-full pl-8 pr-3 py-1.5 rounded-lg border border-slate-200 text-xs focus:ring-1 focus:ring-slate-900 focus:border-slate-900">
                </div>
            </div>

            <!-- Yazılım Kartları Izgarası -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                @foreach($inventory as $code => $item)
                    @php
                        $catGroup = str_starts_with($item['category'], 'web') ? 'web' : ($item['category'] === 'app_platform' ? 'mobile' : 'desktop');
                    @endphp
                    <div class="bg-white rounded-xl border border-slate-200 p-4 hover:border-slate-300 hover:shadow-xs transition flex flex-col justify-between space-y-3"
                        x-show="(categoryFilter === 'all' || categoryFilter === '{{ $catGroup }}') && (searchQuery === '' || '{{ strtolower($item['name']) }}'.includes(searchQuery.toLowerCase()) || '{{ strtolower($item['sector']) }}'.includes(searchQuery.toLowerCase()))">
                        
                        <div class="space-y-3">
                            <!-- Kart Üst Bilgisi -->
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-9 h-9 rounded-xl bg-slate-900 text-white flex items-center justify-center text-sm shadow-2xs shrink-0">
                                        <i class="{{ $item['icon'] }}"></i>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <h3 class="text-xs font-bold text-slate-900 leading-tight">{{ $item['name'] }}</h3>
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700">
                                                {{ $item['version'] }}
                                            </span>
                                        </div>
                                        <p class="text-[11px] text-slate-500 mt-0.5">{{ $item['sector'] }}</p>
                                    </div>
                                </div>

                                <span class="px-2 py-0.5 rounded text-[10px] font-bold shrink-0
                                    {{ $catGroup === 'web' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($catGroup === 'mobile' ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-purple-50 text-purple-700 border border-purple-200') }}">
                                    {{ $item['category_label'] }}
                                </span>
                            </div>

                            <!-- Künye & Altyapı Rozetleri -->
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 p-2.5 rounded-lg bg-slate-50 border border-slate-100 text-[11px]">
                                <div>
                                    <div class="text-[10px] text-slate-400 font-bold uppercase">Sistem Durumu</div>
                                    <div class="font-bold text-emerald-700 flex items-center gap-1 mt-0.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                        {{ $item['status'] }}
                                    </div>
                                </div>
                                <div>
                                    <div class="text-[10px] text-slate-400 font-bold uppercase">Sağlık Skoru</div>
                                    <div class="font-bold text-slate-900 mt-0.5">%{{ $item['health_score'] }} Kusursuz</div>
                                </div>
                                <div>
                                    <div class="text-[10px] text-slate-400 font-bold uppercase">Modül Sayısı</div>
                                    <div class="font-bold text-indigo-700 mt-0.5">{{ $item['modules_count'] }} Aktif Modül</div>
                                </div>
                                <div>
                                    <div class="text-[10px] text-slate-400 font-bold uppercase">Gelişim Raporu</div>
                                    <div class="font-bold text-slate-700 mt-0.5">
                                        @if($item['report'])
                                            <span class="text-blue-700">{{ count($item['report']['milestones'] ?? []) }} Aşama</span>
                                        @else
                                            <span class="text-slate-400">Rapor Yok</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Teknoloji Yığını -->
                            <div class="flex items-center gap-2 text-[11px] text-slate-600">
                                <i class="fas fa-layer-group text-slate-400 text-xs"></i>
                                <span class="font-medium font-mono text-[10px]">{{ $item['tech_stack'] }}</span>
                            </div>

                            <!-- En Son Mühendislik Aşaması -->
                            @if($item['report'] && !empty($item['report']['milestones']))
                                @php $lastMilestone = $item['report']['milestones'][0]; @endphp
                                <div class="p-2.5 rounded-lg bg-indigo-50/70 border border-indigo-100 text-[11px] space-y-1">
                                    <div class="flex items-center justify-between text-indigo-900 font-bold">
                                        <span class="flex items-center gap-1.5">
                                            <i class="fas fa-flag-checkered text-indigo-600 text-[10px]"></i>
                                            <span>Son Tamamlanan Aşama</span>
                                        </span>
                                        <span class="text-[10px] text-indigo-600 font-mono">{{ $lastMilestone['date'] }}</span>
                                    </div>
                                    <div class="font-semibold text-slate-900 truncate">{{ $lastMilestone['title'] }}</div>
                                </div>
                            @endif

                            <!-- Aktif Modüller Rozet Listesi -->
                            @if(!empty($item['modules']))
                                <div>
                                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Kullanılan Çekirdek Modüller</div>
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($item['modules'] as $mod)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition">
                                                <i class="{{ $mod['icon'] }} text-slate-500 text-[9px]"></i>
                                                {{ $mod['title'] }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Alt Butonlar & Hızlı Aksiyonlar -->
                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5">
                                @if(!empty($item['local_url']) && str_starts_with($item['local_url'], 'http'))
                                    <a href="{{ $item['local_url'] }}" target="_blank"
                                        class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-900 hover:text-white text-slate-700 text-[11px] font-bold transition inline-flex items-center gap-1 shadow-2xs">
                                        <i class="fas fa-external-link-alt text-[10px]"></i> Aç
                                    </a>
                                @elseif(!empty($item['local_url']))
                                    <span class="px-2 py-1 rounded bg-slate-100 text-slate-700 text-[10px] font-mono font-bold inline-flex items-center gap-1 border border-slate-200" title="{{ $item['local_url'] }}">
                                        <i class="fas fa-folder text-amber-500 text-[10px]"></i> {{ basename($item['local_url']) }}
                                    </span>
                                @endif

                                @if($item['report'])
                                    <a href="{{ route('admin.developmentReports.index', ['project' => $item['report']['slug'] ?? \Illuminate\Support\Str::slug($item['name'])]) }}"
                                        class="px-2.5 py-1 rounded bg-blue-50 hover:bg-blue-600 hover:text-white text-blue-700 text-[11px] font-bold transition inline-flex items-center gap-1 border border-blue-200">
                                        <i class="fas fa-file-alt text-[10px]"></i> Raporu Aç ({{ count($item['report']['milestones'] ?? []) }})
                                    </a>
                                @endif
                            </div>

                            @php
                                $revivePrompt = "Projeye devam ediyoruz ({$item['name']}). En son aşamayı ve AGENTS.md / memory/ kayıtlarını incele, sıradaki adımı belirle ve başlayalım.";
                            @endphp
                            <button type="button"
                                @click="copyPrompt('{{ addslashes($revivePrompt) }}', 'prompt_{{ $code }}')"
                                class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-900 hover:text-white text-slate-700 text-[11px] font-bold transition inline-flex items-center gap-1">
                                <template x-if="copiedKey === 'prompt_{{ $code }}'">
                                    <span class="text-emerald-500 flex items-center gap-1">
                                        <i class="fas fa-check text-[10px]"></i> Kopyalandı
                                    </span>
                                </template>
                                <template x-if="copiedKey !== 'prompt_{{ $code }}'">
                                    <span class="flex items-center gap-1">
                                        <i class="fas fa-copy text-[10px]"></i> Devam Promptu
                                    </span>
                                </template>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ======================================================== --}}
        {{-- SEKME 2: MODÜL KÜNYESİ & ÇAPRAZ KULLANIM ATLASI          --}}
        {{-- ======================================================== --}}
        <div x-show="activeTab === 'module_atlas'" class="space-y-4" x-cloak>
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                <div>
                    <h3 class="text-xs font-bold text-slate-900 flex items-center gap-2">
                        <i class="fas fa-puzzle-piece text-indigo-600"></i>
                        Çekirdek Modüller &amp; Çapraz Proje Dağılımı ({{ count($moduleAtlas) }} Modül)
                    </h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Hangi modülün hangi projelerde çalıştığını görebilir, yeni projeleriniz için tek tıkla kopyalama promptu üretebilirsiniz.</p>
                </div>
                <span class="px-2.5 py-1 rounded-md text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                    Sıfır Kod Tekrarı Standardı
                </span>
            </div>

            <!-- Modüller Listesi -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($moduleAtlas as $mKey => $mod)
                    <div class="bg-white rounded-xl border border-slate-200 p-4 hover:border-slate-300 hover:shadow-xs transition flex flex-col justify-between space-y-3">
                        <div class="space-y-2.5">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-lg bg-slate-900 text-white flex items-center justify-center text-xs shrink-0">
                                        <i class="{{ $mod['icon'] ?? 'fas fa-cube' }} text-emerald-400"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-xs font-bold text-slate-900">{{ $mod['title'] }}</h4>
                                        <div class="text-[10px] font-mono text-slate-400">{{ $mKey }}</div>
                                    </div>
                                </div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700">
                                    {{ $mod['badge'] }}
                                </span>
                            </div>

                            <p class="text-xs text-slate-600 leading-relaxed">{{ $mod['desc'] }}</p>

                            <!-- Dosya & Rota Bilgisi -->
                            <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-100 text-[11px] space-y-1 font-mono">
                                <div class="text-slate-500 truncate"><span class="font-bold text-slate-700">Dosyalar:</span> {{ $mod['key_files'] }}</div>
                                <div class="text-slate-500 truncate"><span class="font-bold text-slate-700">Rotalar:</span> {{ $mod['routes'] }}</div>
                            </div>

                            <!-- Kullanıldığı Projeler -->
                            <div>
                                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">
                                    Kullanıldığı Projeler ({{ $mod['used_count'] }})
                                </div>
                                <div class="flex flex-wrap gap-1">
                                    @forelse($mod['used_in'] as $u)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold
                                            {{ $u['status'] === 'active' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $u['status'] === 'active' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                            {{ $u['name'] }}
                                        </span>
                                    @empty
                                        <span class="text-[10px] text-slate-400 italic">Henüz bir projeye bağlanmadı</span>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <!-- 1-Tıkla Yeni Projeye Aktar Promptu -->
                        <div class="pt-3 border-t border-slate-100">
                            <button type="button"
                                @click="copyPrompt('{{ addslashes($mod['clone_prompt']) }}', 'mod_{{ $mKey }}')"
                                class="w-full py-1.5 px-3 rounded-lg bg-slate-100 hover:bg-slate-900 hover:text-white text-slate-700 text-[11px] font-bold transition flex items-center justify-center gap-1.5">
                                <template x-if="copiedKey === 'mod_{{ $mKey }}'">
                                    <span class="text-emerald-500 flex items-center gap-1">
                                        <i class="fas fa-check text-xs"></i> Prompt Kopyalandı
                                    </span>
                                </template>
                                <template x-if="copiedKey !== 'mod_{{ $mKey }}'">
                                    <span class="flex items-center gap-1">
                                        <i class="fas fa-copy text-xs"></i> Yeni Projeye Aktarma Promptu
                                    </span>
                                </template>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ======================================================== --}}
        {{-- SEKME 3: BİRLEŞİK GELİŞİM & ZAMAN TÜNELİ                 --}}
        {{-- ======================================================== --}}
        <div x-show="activeTab === 'timeline'" class="space-y-4" x-cloak>
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                <div>
                    <h3 class="text-xs font-bold text-slate-900 flex items-center gap-2">
                        <i class="fas fa-chart-line text-purple-600"></i>
                        Tüm Yazılımların Canlı Gelişim Zaman Tüneli
                    </h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Masaüstündeki tüm gelişim raporlarındaki tamamlanan mühendislik aşamaları kronolojik olarak sıralanmıştır.</p>
                </div>
                <span class="px-2.5 py-1 rounded-md text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-200">
                    Toplam {{ $stats['total_milestones'] }} Aşama
                </span>
            </div>

            <!-- Zaman Çizelgesi Akışı -->
            <div class="space-y-3">
                @foreach($desktopReports as $report)
                    @if(!empty($report['milestones']))
                        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-2xs">
                            <div class="p-3.5 bg-slate-50 border-b border-slate-200 flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                                    <h4 class="text-xs font-bold text-slate-900">{{ $report['title'] }}</h4>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-200 text-slate-800">
                                        {{ $report['version'] }}
                                    </span>
                                </div>
                                <a href="{{ route('admin.developmentReports.show', $report['filename']) }}"
                                    class="text-xs font-bold text-indigo-600 hover:text-indigo-800 flex items-center gap-1">
                                    <span>Raporu Aç</span>
                                    <i class="fas fa-chevron-right text-[10px]"></i>
                                </a>
                            </div>

                            <div class="p-4 space-y-3">
                                @foreach(array_slice($report['milestones'], 0, 3) as $m)
                                    <div class="border-l-2 border-indigo-500 pl-3 space-y-1">
                                        <div class="flex items-center gap-2 text-xs">
                                            <span class="font-bold text-slate-900">{{ $m['title'] }}</span>
                                            <span class="text-[10px] text-slate-400 font-mono">{{ $m['date'] }}</span>
                                        </div>
                                        @if(!empty($m['items']))
                                            <ul class="text-[11px] text-slate-600 space-y-0.5 list-disc list-inside">
                                                @foreach(array_slice($m['items'], 0, 2) as $item)
                                                    <li class="truncate">{{ $item }}</li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        <!-- YENİ YAZILIM EKLEME MODALI -->
        <div x-show="showAddModal" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="showAddModal = false"></div>
            <div class="flex min-h-full items-center justify-center p-4">
                <div class="relative bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-sm">
                                <i class="fas fa-plus"></i>
                            </div>
                            <h3 class="text-sm font-bold text-slate-900">Envantere Yeni Yazılım Ekle</h3>
                        </div>
                        <button type="button" @click="showAddModal = false" class="text-slate-400 hover:text-slate-700 text-sm">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <form method="POST" action="{{ route('admin.softwareInventory.store') }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Yazılım / Proje Adı *</label>
                            <input type="text" name="name" required placeholder="Örn: Onur İnşaat Mobil veya Yiğit Finans Botu"
                                class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-1 focus:ring-slate-900 font-medium">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Klasör / Yol *</label>
                                <input type="text" name="folder" required placeholder="Örn: onur-insaat veya C:\finans-bot"
                                    class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-1 focus:ring-slate-900 font-mono">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori *</label>
                                <select name="category" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-1 focus:ring-slate-900 font-medium">
                                    <option value="app_platform">Mobil App (React Native / Expo)</option>
                                    <option value="web_ecommerce">Web / E-Ticaret</option>
                                    <option value="web_corporate">Web / Kurumsal</option>
                                    <option value="desktop_python">Python Masaüstü</option>
                                    <option value="independent">Bağımsız Servis / Bot</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Teknoloji Yığını</label>
                                <input type="text" name="tech_stack" placeholder="Örn: React Native / Expo 57 / TS"
                                    class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-1 focus:ring-slate-900">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Yerel URL / Port</label>
                                <input type="text" name="local_url" placeholder="Örn: http://localhost:8081"
                                    class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-1 focus:ring-slate-900 font-mono">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Masaüstü Gelişim Raporu (.md)</label>
                            <input type="text" name="desktop_report" placeholder="Örn: REFORM_MUHENDISLIK_GELISIM_RAPORU.md"
                                class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-1 focus:ring-slate-900 font-mono">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Sektör / Açıklama</label>
                            <input type="text" name="sector" placeholder="Örn: İnşaat & Mimarlık Portföyü veya Finans Botu"
                                class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-1 focus:ring-slate-900">
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                            <button type="button" @click="showAddModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                                Vazgeç
                            </button>
                            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-md">
                                <i class="fas fa-check"></i>
                                <span>Envantere Kaydet</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
