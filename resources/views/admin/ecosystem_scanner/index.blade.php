<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <i class="fas fa-radar text-indigo-600 text-sm"></i>
            <span class="text-sm font-bold text-slate-800">Ekosistem Tarayıcı &amp; Modül Keşfi</span>
            <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">Radar v2.4</span>
        </div>
    </x-slot>

    <div class="space-y-4" x-data="{ 
        copiedCmd: '',
        search: ''
    }">
        
        <!-- ÜST KONTROL ŞERİDİ -->
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="space-y-0.5">
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800">
                        Otonom Tarayıcı Devrede
                    </span>
                    <span class="text-[11px] text-slate-400 font-mono">Son Tarama: {{ $data['scanned_at'] }}</span>
                </div>
                <h1 class="text-base font-bold text-slate-900">
                    Laragon Proje &amp; Modül Keşif Radarı
                </h1>
                <p class="text-xs text-slate-500">
                    <span class="font-mono">C:\laragon\www\</span> altındaki tüm siteler taranır, Git hareketleri ve diğer projelerde yazdığınız yeni modüller otomatik keşfedilir.
                </p>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <form method="POST" action="{{ route('admin.ecosystemScanner.scan') }}">
                    @csrf
                    <button type="submit" class="px-3 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs transition flex items-center gap-1.5 shadow-xs">
                        <i class="fas fa-sync-alt text-xs"></i>
                        <span>Şimdi Canlı Yeniden Tara</span>
                    </button>
                </form>

                <a href="{{ route('admin.projectForge.index') }}" class="px-3 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition flex items-center gap-1.5 shadow-xs">
                    <i class="fas fa-magic text-amber-400 text-xs"></i>
                    <span>Yeni Proje Başlat</span>
                </a>
            </div>
        </div>

        <!-- 4 ÖZET KPI KARTI -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <div class="bg-white p-3.5 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Taranan Projeler</span>
                <div class="text-2xl font-black text-slate-900 font-mono mt-1">{{ $data['summary']['total_projects'] }}</div>
                <span class="text-[11px] text-slate-500 mt-0.5 block">Laragon dizininde</span>
            </div>

            <div class="bg-white p-3.5 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Çevrimiçi Siteler</span>
                <div class="text-2xl font-black text-emerald-600 font-mono mt-1">{{ $data['summary']['online_projects'] }}</div>
                <span class="text-[11px] text-emerald-700 mt-0.5 block">200 OK yanıt veriyor</span>
            </div>

            <div class="bg-white p-3.5 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Git Değişiklikleri</span>
                <div class="text-2xl font-black text-amber-600 font-mono mt-1">{{ $data['summary']['pending_git_projects'] }}</div>
                <span class="text-[11px] text-slate-500 mt-0.5 block">Commit bekleyen proje</span>
            </div>

            <div class="bg-white p-3.5 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Keşfedilen Modüller</span>
                <div class="text-2xl font-black text-indigo-600 font-mono mt-1">{{ $data['summary']['discovered_modules_count'] }}</div>
                <span class="text-[11px] text-indigo-700 mt-0.5 block">Çekirdeğe eklenebilir</span>
            </div>
        </div>

        <!-- 💎 BÖLÜM 1: DİĞER PROJELERDEN KEŞFEDİLEN YENİ MODÜLLER (RADAR) -->
        @if(!empty($data['discovered_modules']))
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-indigo-200 shadow-xs space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-indigo-600 animate-pulse"></span>
                            <span>💎 Keşfedilen Yeni Modül &amp; Yetenekler (Auto-Discovery)</span>
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Diğer projelerinizde geliştirilen ve Yiğit Core çekirdeğinde henüz bulunmayan yeni modeller ve controllerlar tespit edildi:
                        </p>
                    </div>
                    <span class="px-2.5 py-1 rounded-xl text-xs font-mono font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                        {{ count($data['discovered_modules']) }} Yeni Yetenek
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2.5 max-h-80 overflow-y-auto custom-scrollbar p-1">
                    @foreach($data['discovered_modules'] as $item)
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 hover:border-indigo-400 transition flex items-center justify-between gap-2">
                            <div class="overflow-hidden">
                                <div class="flex items-center gap-1.5 mb-0.5">
                                    <span class="px-1.5 py-0.2 rounded text-[9px] font-bold uppercase {{ $item['type'] === 'Model' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ $item['type'] }}
                                    </span>
                                    <span class="text-xs font-bold text-slate-900 truncate">{{ $item['name'] }}</span>
                                </div>
                                <div class="text-[10px] text-slate-500 font-mono truncate">
                                    Proje: <span class="font-bold text-slate-700">{{ $item['project'] }}</span> • {{ $item['path'] }}
                                </div>
                            </div>

                            <div class="flex items-center gap-1.5 shrink-0">
                                <button type="button" @click="navigator.clipboard.writeText('C:\\laragon\\www\\{{ $item['project'] }}\\{{ $item['path'] }}'); copiedCmd = '{{ $item['name'] }}'; setTimeout(() => copiedCmd = '', 2000)" 
                                        class="p-1.5 rounded-lg bg-white hover:bg-indigo-50 text-slate-600 hover:text-indigo-600 transition shrink-0 border border-slate-200/60" title="Dosya yolunu kopyala">
                                    <i class="fas" :class="copiedCmd === '{{ $item['name'] }}' ? 'fa-check text-emerald-600 text-xs' : 'fa-copy text-xs'"></i>
                                </button>
                                <form method="POST" action="{{ route('admin.ecosystemScanner.importModule') }}">
                                    @csrf
                                    <input type="hidden" name="project" value="{{ $item['project'] }}">
                                    <input type="hidden" name="type" value="{{ $item['type'] }}">
                                    <input type="hidden" name="name" value="{{ $item['name'] }}">
                                    <input type="hidden" name="path" value="{{ $item['path'] }}">
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-[10px] transition flex items-center gap-1 shadow-2xs" title="Bu modülü doğrudan Yiğit Core çekirdeğine aktar">
                                        <i class="fas fa-plus text-[9px]"></i>
                                        <span>Çekirdeğe Ekle</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- 🖥️ BÖLÜM 2: LARAGON PROJELERİ CANLI DURUM KARTLARI -->
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900 flex items-center gap-1.5">
                    <i class="fas fa-cubes text-slate-600"></i>
                    <span>Tüm Laragon Projeleri &amp; Canlı Durumları</span>
                </h2>
                <div class="relative w-48 sm:w-64">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" x-model="search" placeholder="Proje ara..." 
                           class="w-full pl-8 pr-3 py-1.5 rounded-xl bg-white border border-slate-200 text-xs focus:ring-1 focus:ring-indigo-500 font-medium">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3.5">
                @foreach($data['projects'] as $folder => $proj)
                    <div x-show="!search || '{{ strtolower($proj['name'] . ' ' . $proj['folder'] . ' ' . $proj['type']) }}'.includes(search.toLowerCase())"
                         class="bg-white rounded-2xl p-4 border {{ $proj['is_core'] ? 'border-indigo-400 ring-1 ring-indigo-400/20' : 'border-slate-200' }} shadow-xs flex flex-col justify-between space-y-3 hover:shadow-sm transition">
                        
                        <div class="space-y-2.5">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <div class="flex items-center gap-1.5 mb-0.5">
                                        @if($proj['is_core'])
                                            <span class="px-1.5 py-0.2 rounded text-[10px] font-bold uppercase bg-indigo-900 text-amber-300">
                                                Master Core
                                            </span>
                                        @endif
                                        <span class="px-1.5 py-0.2 rounded text-[10px] font-mono font-bold bg-slate-100 text-slate-700">
                                            {{ $proj['type'] }}
                                        </span>
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-900 leading-tight">{{ $proj['name'] }}</h3>
                                    <span class="text-[11px] font-mono text-slate-500">{{ $proj['folder'] }}</span>
                                </div>

                                <!-- CANLI PING ROZETİ -->
                                <div>
                                    @if($proj['ping']['is_online'])
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                            {{ $proj['ping']['status_code'] }} OK ({{ $proj['ping']['latency_ms'] }}ms)
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200 flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                            Kapalı / Dev
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- GIT BİLGİ KUTUSU -->
                            <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100 space-y-1 text-xs">
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500 flex items-center gap-1 text-[11px]">
                                        <i class="fas fa-code-branch text-[10px] text-indigo-500"></i> Branch:
                                    </span>
                                    <span class="font-mono font-bold text-slate-800 text-[11px]">{{ $proj['git']['branch'] }}</span>
                                </div>

                                @if($proj['git']['has_git'])
                                    <div class="text-[11px] text-slate-600 line-clamp-1 mt-1 font-sans">
                                        <span class="font-bold text-slate-700">Son Commit:</span> {{ $proj['git']['last_commit_msg'] }}
                                    </div>
                                    <div class="flex items-center justify-between text-[10px] text-slate-400 font-mono pt-1 border-t border-slate-200/50">
                                        <span>{{ $proj['git']['last_commit_author'] }} • {{ $proj['git']['last_commit_time'] }}</span>
                                        @if($proj['git']['pending_changes_count'] > 0)
                                            <span class="text-amber-600 font-bold">{{ $proj['git']['pending_changes_count'] }} bekleyen dosya</span>
                                        @else
                                            <span class="text-emerald-600 font-bold">✓ Temiz</span>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            <!-- KEŞFEDİLEN MODÜL SAYACI -->
                            @if(!empty($proj['discovered_modules']))
                                <div class="text-[11px] text-indigo-700 font-bold bg-indigo-50/80 px-2 py-1 rounded-lg flex items-center gap-1">
                                    <i class="fas fa-sparkles text-[10px]"></i>
                                    <span>Bu projede {{ count($proj['discovered_modules']) }} yeni modül/model keşfedildi</span>
                                </div>
                            @endif
                        </div>

                        <!-- ALT AKSİYONLAR -->
                        <div class="pt-2.5 border-t border-slate-100 flex items-center justify-between gap-1.5 flex-wrap">
                            <div class="flex items-center gap-1.5">
                                <a href="{{ $proj['local_url'] }}" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition flex items-center gap-1">
                                    <i class="fas fa-external-link-alt text-[9px] text-slate-500"></i>
                                    <span>Aç</span>
                                </a>

                                @if(!$proj['is_core'])
                                    <form method="POST" action="{{ route('admin.ecosystemScanner.addSoftware') }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="name" value="{{ $proj['name'] }}">
                                        <input type="hidden" name="folder" value="{{ $proj['folder'] }}">
                                        <input type="hidden" name="category" value="{{ str_contains(strtolower($proj['type']), 'mobil') ? 'app_platform' : (str_contains(strtolower($proj['type']), 'e-ticaret') ? 'web_ecommerce' : 'web_corporate') }}">
                                        <input type="hidden" name="type" value="{{ $proj['type'] }}">
                                        <input type="hidden" name="local_url" value="{{ $proj['local_url'] }}">
                                        <input type="hidden" name="sector" value="{{ $proj['name'] }} Ekosistem Modülü">
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-600 hover:text-white text-emerald-700 text-xs font-bold transition flex items-center gap-1 border border-emerald-200 shadow-2xs" title="Bu projeyi Yazılım Envanterine Ekle">
                                            <i class="fas fa-plus-circle text-[10px]"></i>
                                            <span>Envantere Ekle</span>
                                        </button>
                                    </form>
                                @endif
                            </div>

                            <button type="button" @click="navigator.clipboard.writeText('{{ $proj['sync_cmd'] }}'); copiedCmd = '{{ $folder }}'; setTimeout(() => copiedCmd = '', 2000)" 
                                    class="px-2.5 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition flex items-center gap-1">
                                <i class="fas fa-sync text-[9px] text-amber-400"></i>
                                <span x-text="copiedCmd === '{{ $folder }}' ? 'Kopyalandı' : 'Sync Kodu'"></span>
                            </button>
                        </div>

                    </div>
                @endforeach
            </div>
        </div>

    </div>
</x-app-layout>
