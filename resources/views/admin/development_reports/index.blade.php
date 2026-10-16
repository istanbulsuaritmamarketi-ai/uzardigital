<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center text-sm shadow-xs shrink-0">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-900 leading-tight">Geliştirme &amp; Masaüstü Gelişim Raporları</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Masaüstündeki canlı gelişim raporları (*_GELISIM_RAPORU.md) ve Git zaman çizelgesi</p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold bg-slate-900 text-white">
                    <i class="fas fa-desktop text-emerald-400"></i> {{ $totalReports }} Masaüstü Raporu • {{ $totalMilestones }} Kayıtlı Aşama
                </span>
                <a href="{{ route('admin.developmentReports.index', ['refresh' => 1]) }}" class="px-3 py-1.5 rounded-lg bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                    <i class="fas fa-sync-alt text-indigo-600 text-xs"></i>
                    <span>Tazele</span>
                </a>
            </div>
        </div>
    </x-slot>

    <script>
        window.desktopReportsMap = @json(collect($desktopReports)->keyBy('slug'));
    </script>

    <div class="space-y-6" x-data="{ 
        mainTab: 'desktop_reports',
        reports: window.desktopReportsMap || {},
        selectedReportSlug: '{{ $activeReport['slug'] ?? ($desktopReports[0]['slug'] ?? '') }}',
        activeDetailTab: 'timeline',
        copiedText: '',
        showMilestoneModal: false,
        modalFilename: '{{ $activeReport['filename'] ?? '' }}',
        modalProjectTitle: '{{ addslashes($activeReport['title'] ?? '') }}',
        modalVersion: '{{ $activeReport['version'] ?? '' }}',
        get currentReport() {
            return this.reports[this.selectedReportSlug] || Object.values(this.reports)[0] || null;
        },
        selectReport(slug) {
            this.selectedReportSlug = slug;
            const r = this.reports[slug];
            if (r) {
                this.modalFilename = r.filename;
                this.modalProjectTitle = r.title;
                this.modalVersion = r.version;
            }
            if (window.history && window.history.pushState) {
                const u = new URL(window.location);
                u.searchParams.set('project', slug);
                window.history.pushState({}, '', u);
            }
            this.$nextTick(() => {
                if (this.$refs.detailPanel) {
                    this.$refs.detailPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            });
        },
        openAddMilestone(r) {
            if (!r) return;
            this.modalFilename = r.filename;
            this.modalProjectTitle = r.title;
            this.modalVersion = r.version;
            this.showMilestoneModal = true;
        }
    }">

        <!-- Üst Bildirim / Flash Mesajı -->
        @if(session('success'))
            <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center justify-between shadow-2xs">
                <div class="flex items-center gap-2">
                    <i class="fas fa-check-circle text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" @click="$el.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800">
                    <i class="fas fa-times text-xs"></i>
                </button>
            </div>
        @endif

        <!-- ÜST NAVİGASYON SEKME DİZİLİMİ -->
        <div class="bg-white rounded-2xl p-2 border border-slate-200 shadow-2xs flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-1.5">
                <button type="button" 
                        @click="mainTab = 'desktop_reports'" 
                        :class="mainTab === 'desktop_reports' ? 'bg-indigo-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100'"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2">
                    <i class="fas fa-file-alt"></i>
                    <span>Masaüstü Gelişim Raporları ({{ $totalReports }})</span>
                </button>

                <button type="button" 
                        @click="mainTab = 'git_timeline'" 
                        :class="mainTab === 'git_timeline' ? 'bg-indigo-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100'"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2">
                    <i class="fas fa-code-commit"></i>
                    <span>Canlı Git Zaman Çizelgesi</span>
                </button>

                <button type="button" 
                        @click="mainTab = 'sync_guide'" 
                        :class="mainTab === 'sync_guide' ? 'bg-indigo-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100'"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2">
                    <i class="fas fa-robot"></i>
                    <span>AI Otomatik Kayıt Protokolü</span>
                </button>
            </div>

            <div class="text-[11px] font-mono text-slate-500 pr-2 hidden md:block">
                Dizin: <span class="bg-slate-100 px-2 py-0.5 rounded font-bold text-slate-700">C:\Users\yigit\Desktop</span>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- SEKME 1: 🖥️ MASAÜSTÜ GELİŞİM RAPORLARI (HUB & CANLI EDİTÖR)     -->
        <!-- ============================================================== -->
        <div x-show="mainTab === 'desktop_reports'" x-transition:enter="transition ease-out duration-150" class="space-y-6">
            
            <!-- PROJE KARTLARI IZGARASI -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                @foreach($desktopReports as $report)
                    <div @click="selectReport('{{ $report['slug'] }}')" 
                         :class="selectedReportSlug === '{{ $report['slug'] }}' ? 'ring-2 ring-indigo-600 border-indigo-600 bg-indigo-50/20 shadow-md' : 'border-slate-200 bg-white hover:border-indigo-300 hover:shadow-xs'"
                         class="rounded-2xl p-4 border shadow-2xs transition-all cursor-pointer flex flex-col justify-between group">
                        
                        <div>
                            <!-- Üst Başlık & İkon -->
                            <div class="flex items-start justify-between gap-2.5 mb-2.5">
                                <div class="w-10 h-10 rounded-xl bg-slate-900 text-white flex items-center justify-center text-base shrink-0 group-hover:bg-indigo-600 transition-colors shadow-2xs">
                                    <i class="{{ $report['icon'] }}"></i>
                                </div>

                                <div class="text-right space-y-1">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ $report['version'] }}
                                    </span>
                                    <div class="text-[10px] font-bold text-emerald-700 block">
                                        {{ $report['health_score'] }}
                                    </div>
                                </div>
                            </div>

                            <h3 class="font-bold text-slate-900 text-xs leading-snug line-clamp-2 mb-1 group-hover:text-indigo-600 transition-colors">
                                {{ $report['title'] }}
                            </h3>

                            <p class="text-[11px] font-mono text-slate-400 truncate mb-3" title="{{ $report['filename'] }}">
                                {{ $report['filename'] }}
                            </p>
                        </div>

                        <!-- Alt Bilgiler & Butonlar -->
                        <div class="pt-3 border-t border-slate-100 space-y-2">
                            <div class="flex items-center justify-between text-[10px] text-slate-500 font-medium">
                                <span><i class="fas fa-layer-group text-slate-400 mr-1"></i><strong>{{ $report['milestones_count'] }}</strong> Aşama</span>
                                <span><i class="far fa-clock text-slate-400 mr-1"></i>{{ $report['mtime_diff'] }}</span>
                            </div>

                            <div class="flex items-center gap-1.5 pt-1">
                                <button type="button" 
                                        @click.stop="selectReport('{{ $report['slug'] }}')"
                                        class="flex-1 px-2.5 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-[11px] transition text-center flex items-center justify-center gap-1 shadow-2xs" title="Raporu altta incele ve düzenle">
                                    <i class="fas fa-eye text-[9px]"></i>
                                    <span>İncele</span>
                                </button>

                                <button type="button" 
                                        @click.stop="openAddMilestone(reports['{{ $report['slug'] }}'])"
                                        class="px-2.5 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-[11px] transition text-center flex items-center justify-center gap-1" title="Yeni aşama ekle">
                                    <i class="fas fa-plus text-[9px]"></i>
                                    <span>Aşama Ekle</span>
                                </button>

                                @if($report['local_url'])
                                    <a href="{{ $report['local_url'] }}" target="_blank" @click.stop 
                                       class="px-2 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold transition" title="Yerel siteyi aç">
                                        <i class="fas fa-external-link-alt text-[9px]"></i>
                                    </a>
                                @endif
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>

            <!-- AKTİF RAPOR İNCELEME & CANLI DÜZENLEME PANELİ (DİNAMİK) -->
            <div x-ref="detailPanel" x-show="currentReport" class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                
                <!-- Başlık Çubuğu -->
                <div class="p-4 sm:p-5 bg-slate-900 text-white flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center text-lg shrink-0">
                            <i :class="currentReport ? currentReport.icon : 'fas fa-file-alt'"></i>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h2 class="text-sm sm:text-base font-bold text-white" x-text="currentReport ? currentReport.title : ''"></h2>
                                <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-white/10 text-indigo-300 border border-white/10" x-text="currentReport ? currentReport.version : ''">
                                </span>
                            </div>
                            <div class="text-[11px] font-mono text-slate-400 mt-0.5 flex flex-wrap items-center gap-3">
                                <span x-text="currentReport ? ('📁 C:\\Users\\yigit\\Desktop\\' + currentReport.filename) : ''"></span>
                                <span>•</span>
                                <span x-text="currentReport ? (currentReport.filesize_kb + ' KB') : ''"></span>
                                <span>•</span>
                                <span>Son Güncelleme: <strong class="text-slate-200" x-text="currentReport ? currentReport.last_updated : ''"></strong></span>
                            </div>
                        </div>
                    </div>

                    <!-- Panel Sekmeleri (Timeline / Markdown Editor) -->
                    <div class="flex items-center bg-slate-800 p-1 rounded-xl border border-slate-700 shrink-0">
                        <button type="button" 
                                @click="activeDetailTab = 'timeline'"
                                :class="activeDetailTab === 'timeline' ? 'bg-indigo-600 text-white shadow-xs' : 'text-slate-300 hover:text-white'"
                                class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5">
                            <i class="fas fa-stream text-[10px]"></i>
                            <span>Aşama Zaman Tüneli</span>
                        </button>

                        <button type="button" 
                                @click="activeDetailTab = 'editor'"
                                :class="activeDetailTab === 'editor' ? 'bg-indigo-600 text-white shadow-xs' : 'text-slate-300 hover:text-white'"
                                class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5">
                            <i class="fas fa-edit text-[10px]"></i>
                            <span>Canlı Markdown Editörü</span>
                        </button>
                    </div>
                </div>

                <!-- İÇERİK: ZAMAN TÜNELİ GÖRÜNÜMÜ -->
                <div x-show="activeDetailTab === 'timeline'" class="p-5 sm:p-6 space-y-6">
                    
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                        <div>
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Mühendislik &amp; Geliştirme Aşamaları</h3>
                            <p class="text-xs text-slate-400 mt-0.5" x-text="'Toplam ' + (currentReport && currentReport.stages ? currentReport.stages.length : 0) + ' adet tamamlanmış aşama kütüğü'"></p>
                        </div>

                        <button type="button" 
                                @click="openAddMilestone(currentReport)"
                                class="px-3 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-2xs self-start sm:self-auto">
                            <i class="fas fa-plus text-xs"></i>
                            <span>Yeni Aşama / Log Ekle</span>
                        </button>
                    </div>

                    <!-- Aşamalar Listesi (Dinamik) -->
                    <div class="space-y-4">
                        <template x-for="(stg, idx) in (currentReport && currentReport.stages ? currentReport.stages : [])" :key="idx">
                            <div class="p-4 rounded-xl border border-slate-200/80 bg-slate-50/50 hover:bg-slate-50 transition space-y-2">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-indigo-100 text-indigo-800" x-text="stg.stage"></span>
                                        <h4 class="text-xs font-bold text-slate-900" x-text="stg.title"></h4>
                                    </div>
                                    <span class="text-[10px] font-mono text-slate-400 bg-white px-2 py-0.5 rounded border border-slate-200" x-text="stg.date"></span>
                                </div>

                                <template x-if="stg.bullets && stg.bullets.length > 0">
                                    <ul class="space-y-1 pt-1 text-xs text-slate-600 list-disc list-inside">
                                        <template x-for="(bullet, bIdx) in stg.bullets" :key="bIdx">
                                            <li class="leading-relaxed" x-text="bullet"></li>
                                        </template>
                                    </ul>
                                </template>
                            </div>
                        </template>

                        <div x-show="!currentReport || !currentReport.stages || currentReport.stages.length === 0" class="p-6 text-center text-slate-400 text-xs">
                            Bu raporda ayrıştırılmış aşama formatı bulunamadı. Raporun tamamını görmek için 'Canlı Markdown Editörü' sekmesine geçebilirsiniz.
                        </div>
                    </div>

                </div>

                <!-- İÇERİK: CANLI MARKDOWN EDİTÖRÜ & KAYDETME -->
                <div x-show="activeDetailTab === 'editor'" class="p-5 sm:p-6 space-y-4">
                    <form method="POST" action="{{ route('admin.developmentReports.save') }}" class="space-y-4">
                        @csrf
                        <input type="hidden" name="filename" :value="currentReport ? currentReport.filename : ''">

                        <div class="flex items-center justify-between">
                            <div class="text-xs text-slate-500">
                                Doğrudan <strong class="font-mono text-slate-700" x-text="currentReport ? ('C:\\Users\\yigit\\Desktop\\' + currentReport.filename) : ''"></strong> dosyasını düzenliyorsunuz. Değişiklikler masaüstüne kalıcı olarak işlenir.
                            </div>

                            <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition flex items-center gap-1.5 shadow-2xs">
                                <i class="fas fa-save text-xs"></i>
                                <span>Masaüstüne Kaydet</span>
                            </button>
                        </div>

                        <textarea name="content" rows="22" 
                                  x-model="currentReport.raw_content"
                                  class="w-full font-mono text-xs p-4 rounded-xl border border-slate-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-slate-900 text-slate-100 leading-relaxed custom-scrollbar"></textarea>

                        <div class="flex items-center justify-end gap-2">
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition flex items-center gap-1.5 shadow-xs">
                                <i class="fas fa-save text-xs"></i>
                                <span>Değişiklikleri Masaüstü Dosyasına Yaz</span>
                            </button>
                        </div>
                    </form>
                </div>

            </div>

        </div>

        <!-- ============================================================== -->
        <!-- SEKME 2: ⚙️ CANLI GIT COMMIT VE AKTİVİTE ÇİZELGESİ             -->
        <!-- ============================================================== -->
        <div x-show="mainTab === 'git_timeline'" x-transition:enter="transition ease-out duration-150" class="space-y-4">
            
            <div class="bg-white rounded-2xl p-4 sm:p-6 border border-slate-200 shadow-2xs space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500">
                            Laragon Projelerinin Canlı Git Durumları
                        </h2>
                        <p class="text-xs text-slate-400 mt-0.5">Yerel depolardaki son commitler, yazar bilgileri ve bekleyen değişiklikler</p>
                    </div>
                </div>

                <div class="divide-y divide-slate-100">
                    @foreach($gitData['projects'] as $folder => $proj)
                        <div class="py-4 first:pt-0 last:pb-0 flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-xl {{ $proj['is_core'] ? 'bg-indigo-600' : 'bg-slate-900' }} text-white flex items-center justify-center text-sm font-bold shrink-0 mt-0.5">
                                    <i class="fas {{ $proj['is_core'] ? 'fa-microchip' : 'fa-code-commit' }}"></i>
                                </div>

                                <div class="space-y-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="text-sm font-bold text-slate-900">{{ $proj['name'] }}</h3>
                                        <span class="font-mono text-xs text-slate-400">({{ $folder }})</span>
                                        <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-slate-100 text-slate-700">
                                            {{ $proj['git']['branch'] }}
                                        </span>
                                        @if($proj['git']['pending_changes_count'] > 0)
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                                {{ $proj['git']['pending_changes_count'] }} dosya commit bekliyor
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                ✓ Temiz
                                            </span>
                                        @endif
                                    </div>

                                    <p class="text-xs text-slate-700 font-medium">
                                        {{ $proj['git']['last_commit_msg'] }}
                                    </p>

                                    <div class="text-[11px] text-slate-400 font-mono flex flex-wrap items-center gap-3">
                                        <span>Yazar: <strong class="text-slate-600">{{ $proj['git']['last_commit_author'] ?? 'Bilinmiyor' }}</strong></span>
                                        <span>•</span>
                                        <span>Zaman: <strong class="text-indigo-600">{{ $proj['git']['last_commit_time'] ?? '-' }}</strong></span>
                                        @if($proj['git']['last_commit_hash'])
                                            <span>•</span>
                                            <span>Hash: <code class="bg-slate-100 px-1.5 py-0.2 rounded text-slate-700">{{ $proj['git']['last_commit_hash'] }}</code></span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 shrink-0 md:self-center">
                                <a href="{{ $proj['local_url'] }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center gap-1">
                                    <i class="fas fa-external-link-alt text-[9px]"></i>
                                    <span>Aç</span>
                                </a>

                                <button type="button" @click="navigator.clipboard.writeText('{{ $proj['sync_cmd'] }}'); copiedText = '{{ $folder }}'; setTimeout(() => copiedText = '', 2000)" 
                                        class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition flex items-center gap-1">
                                    <i class="fas fa-sync text-[9px] text-amber-400"></i>
                                    <span x-text="copiedText === '{{ $folder }}' ? 'Kopyalandı' : 'Sync Kodu'"></span>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

        <!-- ============================================================== -->
        <!-- SEKME 3: 🤖 AI & ANTIGRAVITY GELİŞTİRME VE SENKRON PROTOKOLÜ   -->
        <!-- ============================================================== -->
        <div x-show="mainTab === 'sync_guide'" x-transition:enter="transition ease-out duration-150" class="space-y-6">
            
            <div class="bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 text-white rounded-3xl p-6 sm:p-8 border border-slate-800 space-y-4">
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-bold border border-emerald-500/30">
                        OTOMATİK SENKRONİZASYON PROTOKOLÜ
                    </span>
                    <span class="text-xs text-slate-400">• Çift Yönlü Canlı Kayıt Sistemi</span>
                </div>

                <h2 class="text-lg sm:text-xl font-bold text-white">
                    Projelerdeki Gelişmeler Masaüstüne Nasıl Otomatik Kaydedilir?
                </h2>

                <p class="text-xs text-slate-300 leading-relaxed max-w-3xl">
                    Herhangi bir kardeş projede (Su Arıtma, Yeniçiçek, Petek, Çiçek Evi) çalışırken Antigravity / Cursor ajanınıza aşağıdaki kuralı verdiğinizde; tamamlanan her işlem anında <code class="text-amber-300 bg-white/10 px-1.5 py-0.5 rounded">C:\Users\yigit\Desktop\&lt;PROJE&gt;_GELISIM_RAPORU.md</code> dosyasına yazılır. <strong>Yiğit Core Kokpiti ise bu dosyayı canlı olarak okur, tek ekranda tüm sitelerinizin durumunu gösterir!</strong>
                </p>

                <!-- 1-Tıkla Kopyalanabilir Prompt Kutusu -->
                <div class="space-y-2 pt-2">
                    <div class="flex items-center justify-between text-xs text-slate-400 font-bold">
                        <span>Antigravity / AI Agent Prompt Kuralı:</span>
                        <button type="button" 
                                @click="navigator.clipboard.writeText('GELİŞİM RAPORU SENKRONİZASYON KURALI:\nHer mühendislik aşamasını tamamladığında C:\\Users\\yigit\\Desktop\\ dizinindeki ilgili *_GELISIM_RAPORU.md dosyasının \'ZAMAN TÜNELİ\' bölümüne yeni aşamayı (Aşama No, tarih, yapılan işlemler) ekle ve dosyanın tepesindeki \'Son Güncelleme\' ile \'Aktif Sürüm\' bilgilerini güncelle.'); copiedText = 'prompt'; setTimeout(() => copiedText = '', 2500)"
                                class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs transition flex items-center gap-1.5">
                            <i class="fas fa-copy text-xs"></i>
                            <span x-text="copiedText === 'prompt' ? 'Kopyalandı!' : 'Protokolü Kopyala'"></span>
                        </button>
                    </div>

                    <pre class="bg-black/60 p-4 rounded-2xl border border-white/10 text-xs font-mono text-emerald-300 leading-relaxed overflow-x-auto select-all">GELİŞİM RAPORU SENKRONİZASYON KURALI:
Her mühendislik aşamasını tamamladığında C:\Users\yigit\Desktop\ dizinindeki ilgili *_GELISIM_RAPORU.md dosyasının 'ZAMAN TÜNELİ' bölümüne yeni aşamayı (Aşama No, tarih, yapılan işlemler) ekle ve dosyanın tepesindeki 'Son Güncelleme' ile 'Aktif Sürüm' bilgilerini güncelle.</pre>
                </div>
            </div>

            <!-- 3 Adımlı Mimari Şeması -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs space-y-2">
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-sm">1</div>
                    <h3 class="font-bold text-slate-900 text-xs">Ajan Kodlar &amp; Günceller</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Hangi projede çalışırsanız çalışın, AI agent işi bitirdiğinde doğrudan Masaüstündeki <strong>.md</strong> dosyasına aşamayı işler.
                    </p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs space-y-2">
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-sm">2</div>
                    <h3 class="font-bold text-slate-900 text-xs">Core Canlı Olarak Ayrıştırır</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Yiğit Core'un <code>DesktopReportsService</code> motoru masaüstünü tarar; başlıkları, sağlık puanlarını ve aşamaları anında parse eder.
                    </p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs space-y-2">
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-sm">3</div>
                    <h3 class="font-bold text-slate-900 text-xs">Tek Tıkla Panelden Düzenleme</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Core panelinden dilediğiniz rapora yeni aşama ekleyebilir veya canlı editörden düzenleyip doğrudan masaüstü dosyasına kaydedebilirsiniz.
                    </p>
                </div>
            </div>

        </div>

        <!-- ============================================================== -->
        <!-- MODAL: HIZLI AŞAMA (MILESTONE) EKLEME MODALI                   -->
        <!-- ============================================================== -->
        <div x-show="showMilestoneModal" 
             x-transition:enter="transition ease-out duration-150" 
             x-transition:enter-start="opacity-0" 
             x-transition:enter-end="opacity-100" 
             x-transition:leave="transition ease-in duration-100" 
             x-transition:leave-start="opacity-100" 
             x-transition:leave-end="opacity-0" 
             class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4">
            
            <div @click.away="showMilestoneModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-xl border border-slate-200 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                            <i class="fas fa-plus-circle text-indigo-600"></i>
                            <span x-text="modalProjectTitle + ' — Yeni Aşama Ekle'"></span>
                        </h3>
                        <p class="text-[11px] font-mono text-slate-400 mt-0.5" x-text="'Dosya: ' + modalFilename"></p>
                    </div>

                    <button type="button" @click="showMilestoneModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                        <i class="fas fa-times text-sm"></i>
                    </button>
                </div>

                <form method="POST" action="{{ route('admin.developmentReports.appendMilestone') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="filename" :value="modalFilename">

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Aşama Başlığı / Ne Yapıldı? *</label>
                        <input type="text" name="stage_title" required placeholder="Örn: Sepet Akışı İyileştirmesi ve İlçe Kurye Motoru"
                               class="w-full text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 p-2.5">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Aşama Detayları / Maddeler (Her satır bir madde)</label>
                        <textarea name="details" rows="4" placeholder="* Sepet tutarına göre dinamik kargo hesaplandı&#10;* Hata bildirimleri modernize edildi&#10;* Buton testleri tamamlandı"
                                  class="w-full text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 p-2.5 font-mono"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Yeni Sürüm (Opsiyonel)</label>
                        <input type="text" name="new_version" :value="modalVersion" placeholder="Örn: v3.8"
                               class="w-full text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 p-2.5 font-mono">
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2">
                        <button type="button" @click="showMilestoneModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition">
                            İptal
                        </button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs transition flex items-center gap-1.5 shadow-2xs">
                            <i class="fas fa-check text-xs"></i>
                            <span>Aşamayı Masaüstüne İşle</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
