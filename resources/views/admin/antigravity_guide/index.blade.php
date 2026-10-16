<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-cyan-600 text-white flex items-center justify-center text-sm shadow-xs shrink-0">
                    <i class="fas fa-terminal"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-900 leading-tight">Antigravity &amp; Canlı Hafıza Sistemi — Komuta Kılavuzu</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Sıfır hafıza kaybı, 3 ayaklı mimari, tek tıkla kopyalanabilir promptlar ve slash komutları</p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold bg-slate-900 text-white shadow-2xs">
                    <i class="fas fa-shield-alt text-cyan-400"></i> Çift Katmanlı Hafıza Aktif
                </span>
                <a href="{{ route('admin.developmentReports.index') }}" class="px-3 py-1.5 rounded-lg bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                    <i class="fas fa-desktop text-indigo-600 text-xs"></i>
                    <span>Masaüstü Raporları</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6" x-data="{
        activeTab: 'magic_prompts',
        copiedPromptId: null,
        searchQuery: '',
        copyToClipboard(text, id) {
            navigator.clipboard.writeText(text);
            this.copiedPromptId = id;
            setTimeout(() => {
                if (this.copiedPromptId === id) this.copiedPromptId = null;
            }, 2000);
        }
    }">

        <!-- Sekme Barı (Tab Navigation) -->
        <div class="bg-white rounded-xl border border-slate-200 p-1.5 flex flex-wrap gap-1 shadow-2xs">
            <button type="button" @click="activeTab = 'magic_prompts'"
                :class="activeTab === 'magic_prompts' ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100'"
                class="flex-1 min-w-[160px] py-2 px-3 rounded-lg text-xs font-bold transition flex items-center justify-center gap-2">
                <i class="fas fa-magic text-cyan-400"></i>
                <span>Sihirli Chat Kalıpları (8)</span>
            </button>

            <button type="button" @click="activeTab = 'slash_commands'"
                :class="activeTab === 'slash_commands' ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100'"
                class="flex-1 min-w-[160px] py-2 px-3 rounded-lg text-xs font-bold transition flex items-center justify-center gap-2">
                <i class="fas fa-slash text-purple-400"></i>
                <span>Slash (/) Komutları Sözlüğü (8)</span>
            </button>

            <button type="button" @click="activeTab = 'architecture_matrix'"
                :class="activeTab === 'architecture_matrix' ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100'"
                class="flex-1 min-w-[160px] py-2 px-3 rounded-lg text-xs font-bold transition flex items-center justify-center gap-2">
                <i class="fas fa-layer-group text-emerald-400"></i>
                <span>3 Ayaklı Mimari &amp; Canlı Durum</span>
            </button>

            <button type="button" @click="activeTab = 'pro_tactics'"
                :class="activeTab === 'pro_tactics' ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100'"
                class="flex-1 min-w-[160px] py-2 px-3 rounded-lg text-xs font-bold transition flex items-center justify-center gap-2">
                <i class="fas fa-lightbulb text-amber-400"></i>
                <span>Pro Taktikler &amp; Senaryolar</span>
            </button>
        </div>

        {{-- ======================================================== --}}
        {{-- SEKME 1: SİHİRLİ CHAT BAŞLATICI CÜMLELERİ                --}}
        {{-- ======================================================== --}}
        <div x-show="activeTab === 'magic_prompts'" class="space-y-4" x-cloak>
            <!-- Bilgilendirme Kartı -->
            <div class="bg-gradient-to-r from-slate-900 to-slate-800 rounded-xl p-4 text-white shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
                        <h3 class="text-sm font-bold text-white">Yeni Chat Açtığında Projeyi Baştan Anlatmaya Son</h3>
                    </div>
                    <p class="text-xs text-slate-300">Aşağıdaki kalıplardan ihtiyacınıza uygun olanı kopyalayıp Antigravity penceresine yapıştırmanız yeterlidir. Ajan projeyi hafızadan okuyarak otomatik başlar.</p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <div class="text-right hidden sm:block">
                        <div class="text-xs font-bold text-cyan-300">8 Standart Kalıp</div>
                        <div class="text-[10px] text-slate-400">Tüm Projeler İçin Geçerli</div>
                    </div>
                </div>
            </div>

            <!-- Kartlar Izgarası -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($magicPrompts as $prompt)
                    <div class="bg-white rounded-xl border border-slate-200 p-4 hover:border-slate-300 hover:shadow-xs transition flex flex-col justify-between space-y-3">
                        <div class="space-y-2">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center text-xs shrink-0">
                                        <i class="{{ $prompt['icon'] }}"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-xs font-bold text-slate-900 leading-tight">{{ $prompt['title'] }}</h4>
                                        <p class="text-[11px] text-slate-500 mt-0.5">{{ $prompt['desc'] }}</p>
                                    </div>
                                </div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700 shrink-0">
                                    {{ $prompt['badge'] }}
                                </span>
                            </div>

                            <!-- Kopyalanabilir Prompt Kutusu -->
                            <div class="relative group">
                                <pre class="bg-slate-900 text-slate-100 p-3 rounded-lg text-[11px] font-mono whitespace-pre-wrap leading-relaxed border border-slate-800 select-all pr-12">{{ $prompt['command'] }}</pre>
                                <button type="button"
                                    @click="copyToClipboard('{{ addslashes($prompt['command']) }}', '{{ $prompt['id'] }}')"
                                    class="absolute top-2 right-2 px-2.5 py-1 rounded bg-slate-800 hover:bg-cyan-600 text-white text-[11px] font-bold transition flex items-center gap-1 shadow-xs">
                                    <template x-if="copiedPromptId === '{{ $prompt['id'] }}'">
                                        <span class="flex items-center gap-1 text-emerald-400">
                                            <i class="fas fa-check text-xs"></i> Kopyalandı
                                        </span>
                                    </template>
                                    <template x-if="copiedPromptId !== '{{ $prompt['id'] }}'">
                                        <span class="flex items-center gap-1">
                                            <i class="fas fa-copy text-xs"></i> Kopyala
                                        </span>
                                    </template>
                                </button>
                            </div>
                        </div>

                        <!-- Ajanın Yapacağı İşlem -->
                        <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200/80 text-[11px] text-slate-600 flex items-start gap-2">
                            <i class="fas fa-robot text-slate-400 mt-0.5 shrink-0"></i>
                            <div>
                                <strong class="text-slate-800">Ajanın Arkadaki Eylemi:</strong> {{ $prompt['agent_action'] }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ======================================================== --}}
        {{-- SEKME 2: ANTIGRAVITY SLASH (/) KOMUTLARI SÖZLÜĞÜ         --}}
        {{-- ======================================================== --}}
        <div x-show="activeTab === 'slash_commands'" class="space-y-4" x-cloak>
            <!-- Bilgilendirme -->
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                    <div>
                        <h3 class="text-xs font-bold text-slate-900 flex items-center gap-2">
                            <i class="fas fa-slash text-purple-600"></i>
                            Antigravity Yerel Slash (/) Komutları
                        </h3>
                        <p class="text-[11px] text-slate-500 mt-0.5">Sohbet penceresinde <code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-800 font-mono text-[10px]">/</code> tuşuna bastığınızda devreye giren özel otonom motorlar.</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-md text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-200">
                        8 Sistem Komutu
                    </span>
                </div>
            </div>

            <!-- Komut Kartları Izgarası -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($slashCommands as $idx => $cmd)
                    <div class="bg-white rounded-xl border border-slate-200 p-4 hover:border-slate-300 hover:shadow-xs transition flex flex-col justify-between space-y-3">
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-lg bg-slate-900 text-white flex items-center justify-center text-xs shrink-0 font-mono">
                                        <i class="{{ $cmd['icon'] }} text-cyan-400"></i>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-mono font-bold text-slate-900">{{ $cmd['command'] }}</span>
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700">
                                                {{ $cmd['badge'] }}
                                            </span>
                                        </div>
                                        <h4 class="text-xs font-bold text-slate-700 mt-0.5">{{ $cmd['title'] }}</h4>
                                    </div>
                                </div>
                            </div>

                            <p class="text-xs text-slate-600 leading-relaxed">{{ $cmd['desc'] }}</p>

                            <!-- Ne Zaman Kullanmalı -->
                            <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200 text-[11px] text-slate-700 flex items-start gap-2">
                                <i class="fas fa-question-circle text-slate-400 mt-0.5 shrink-0"></i>
                                <div>
                                    <span class="font-bold text-slate-900">Ne Zaman Kullanmalı:</span> {{ $cmd['when_to_use'] }}
                                </div>
                            </div>
                        </div>

                        <!-- Örnek Kullanım & Kopyalama -->
                        <div class="pt-2 border-t border-slate-100">
                            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Örnek Kullanım</div>
                            <div class="relative group">
                                <code class="block bg-slate-900 text-slate-100 p-2.5 rounded-lg text-[11px] font-mono truncate pr-12">{{ $cmd['example'] }}</code>
                                <button type="button"
                                    @click="copyToClipboard('{{ addslashes($cmd['example']) }}', 'cmd_{{ $idx }}')"
                                    class="absolute top-1.5 right-1.5 px-2 py-0.5 rounded bg-slate-800 hover:bg-cyan-600 text-white text-[10px] font-bold transition flex items-center gap-1 shadow-xs">
                                    <template x-if="copiedPromptId === 'cmd_{{ $idx }}'">
                                        <span class="text-emerald-400"><i class="fas fa-check"></i></span>
                                    </template>
                                    <template x-if="copiedPromptId !== 'cmd_{{ $idx }}'">
                                        <span><i class="fas fa-copy"></i></span>
                                    </template>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ======================================================== --}}
        {{-- SEKME 3: 3 AYAKLI MİMARİ & CANLI PROJE DURUMU            --}}
        {{-- ======================================================== --}}
        <div x-show="activeTab === 'architecture_matrix'" class="space-y-5" x-cloak>
            <!-- 3 Ayaklı Mimari Şeması -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Ayak 1 -->
                <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs space-y-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-xs font-bold">1</div>
                        <h4 class="text-xs font-bold text-slate-900">AGENTS.md (Hızlı Kokpit)</h4>
                    </div>
                    <p class="text-xs text-slate-600">Her projenin kök dizininde yer alan ~2 KB'lık hızlı hafıza dosyası. Antigravity her mesajda bunu otomatik okur.</p>
                    <div class="p-2 rounded bg-slate-50 border border-slate-100 text-[11px] text-slate-500 font-mono">
                        Kapsam: Kurallar, canlı metrik tablosu, aktif sprint hedefi.
                    </div>
                </div>

                <!-- Ayak 2 -->
                <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs space-y-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-cyan-50 text-cyan-600 flex items-center justify-center text-xs font-bold">2</div>
                        <h4 class="text-xs font-bold text-slate-900">memory/ (Derin Arşiv)</h4>
                    </div>
                    <p class="text-xs text-slate-600">Sohbet bağlamını şişirmeyen, gerektiğinde ajanın içine girip incelediği yapılandırılmış proje arşivi.</p>
                    <div class="p-2 rounded bg-slate-50 border border-slate-100 text-[11px] text-slate-500 font-mono">
                        journal.md, decisions.md, ideas_backlog.md, gotchas.md
                    </div>
                </div>

                <!-- Ayak 3 -->
                <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs space-y-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs font-bold">3</div>
                        <h4 class="text-xs font-bold text-slate-900">Masaüstü Raporu (.md)</h4>
                    </div>
                    <p class="text-xs text-slate-600">C:\Users\yigit\Desktop\ dizininde yer alan, tek tıkla açılıp okunabilen canlı zaman tüneli özeti.</p>
                    <div class="p-2 rounded bg-slate-50 border border-slate-100 text-[11px] text-slate-500 font-mono">
                        [PROJE]_GELISIM_RAPORU.md (Sağlık tablosu + Aşamalar)
                    </div>
                </div>
            </div>

            <!-- Projelerin Canlı Hafıza Denetim Tablosu -->
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-2xs">
                <div class="p-3.5 bg-slate-50 border-b border-slate-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
                    <div>
                        <h4 class="text-xs font-bold text-slate-900 flex items-center gap-2">
                            <i class="fas fa-stethoscope text-indigo-600"></i>
                            Tüm Yerel & Ekosistem Projelerinin Canlı Hafıza Hazırlık Tablosu (Web, Mobil & Masaüstü)
                        </h4>
                        <p class="text-[11px] text-slate-500 mt-0.5">Web, Mobil ve Masaüstü projelerindeki AGENTS.md, memory/ derin hafıza bankası ve Masaüstü gelişim raporu varlığı taranmıştır.</p>
                    </div>
                    <span class="px-2.5 py-1 rounded bg-white border border-slate-200 text-[11px] font-bold text-slate-700">
                        Toplam {{ count($projectsStatus) }} Proje
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-100/70 text-slate-600 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="py-2.5 px-4">Proje / Dizin Adı</th>
                                <th class="py-2.5 px-3 text-center">Ayak 1: AGENTS.md</th>
                                <th class="py-2.5 px-3 text-center">Ayak 2: memory/</th>
                                <th class="py-2.5 px-3 text-center">Ayak 3: Masaüstü Raporu</th>
                                <th class="py-2.5 px-3 text-center">Hafıza Hazırlık Skoru</th>
                                <th class="py-2.5 px-4 text-right">İşlem / Komut</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @forelse($projectsStatus as $p)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="py-2.5 px-4">
                                        <div class="font-bold text-slate-900">{{ $p['name'] }}</div>
                                        <div class="text-[10px] font-mono text-slate-400">{{ $p['path'] ?? ('C:\\laragon\\www\\' . $p['folder']) }}</div>
                                    </td>

                                    <!-- AGENTS.md -->
                                    <td class="py-2.5 px-3 text-center">
                                        @if($p['has_agents'])
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <i class="fas fa-check text-[9px]"></i> Mevcut
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                                <i class="fas fa-times text-[9px]"></i> Eksik
                                            </span>
                                        @endif
                                    </td>

                                    <!-- memory/ -->
                                    <td class="py-2.5 px-3 text-center">
                                        @if($p['has_memory'])
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <i class="fas fa-check text-[9px]"></i> Mevcut
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                                <i class="fas fa-times text-[9px]"></i> Eksik
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Masaüstü Raporu -->
                                    <td class="py-2.5 px-3 text-center">
                                        @if($p['has_desktop_report'])
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <i class="fas fa-check text-[9px]"></i> Bağlı
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                                <i class="fas fa-exclamation-triangle text-[9px]"></i> Rapor Yok
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Hafıza Skoru -->
                                    <td class="py-2.5 px-3 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <div class="w-16 bg-slate-200 rounded-full h-1.5 overflow-hidden">
                                                <div class="h-1.5 rounded-full {{ $p['memory_score'] === 100 ? 'bg-emerald-500' : ($p['memory_score'] >= 50 ? 'bg-amber-500' : 'bg-rose-500') }}"
                                                    style="width: {{ $p['memory_score'] }}%"></div>
                                            </div>
                                            <span class="text-[11px] font-bold {{ $p['memory_score'] === 100 ? 'text-emerald-700' : ($p['memory_score'] >= 50 ? 'text-amber-700' : 'text-rose-700') }}">
                                                %{{ $p['memory_score'] }}
                                            </span>
                                        </div>
                                    </td>

                                    <!-- Hızlı Prompt Kopyala -->
                                    <td class="py-2.5 px-4 text-right">
                                        @php
                                            $projPath = $p['path'] ?? ('C:\\laragon\\www\\' . $p['folder']);
                                            $bootstrapPrompt = "Bu projeyi ({$p['name']} - {$projPath}) canlandırıyoruz. 3 ayaklı hafıza mimarisini (AGENTS.md, memory/ derin hafıza bankası ve Masaüstü Gelişim Raporu) inceleyerek aktif durumu ve sıradaki adımları özetle.";
                                        @endphp
                                        <button type="button"
                                            @click="copyToClipboard('{{ addslashes($bootstrapPrompt) }}', 'proj_{{ $p['folder'] }}')"
                                            class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-900 hover:text-white text-slate-700 text-[11px] font-bold transition inline-flex items-center gap-1">
                                            <template x-if="copiedPromptId === 'proj_{{ $p['folder'] }}'">
                                                <span class="text-emerald-500 flex items-center gap-1">
                                                    <i class="fas fa-check text-[10px]"></i> Hazır
                                                </span>
                                            </template>
                                            <template x-if="copiedPromptId !== 'proj_{{ $p['folder'] }}'">
                                                <span class="flex items-center gap-1">
                                                    <i class="fas fa-copy text-[10px]"></i> Başlatma Promptu
                                                </span>
                                            </template>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-6 text-center text-slate-400">Dizinde proje bulunamadı.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ======================================================== --}}
        {{-- SEKME 4: PRO TAKTİKLER & GERÇEK SENARYOLAR               --}}
        {{-- ======================================================== --}}
        <div x-show="activeTab === 'pro_tactics'" class="space-y-4" x-cloak>
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs">
                <h3 class="text-xs font-bold text-slate-900 flex items-center gap-2">
                    <i class="fas fa-lightbulb text-amber-500"></i>
                    Komutlar ile Çift Katmanlı Hafızanın Birlikte Kullanımı (Pro Taktikler)
                </h3>
                <p class="text-[11px] text-slate-500 mt-0.5">Antigravity'yi sıradan bir chat botu olmaktan çıkarıp otonom bir yazılım ekibine dönüştüren 3 pratik senaryo.</p>
            </div>

            <!-- Senaryolar -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Senaryo 1 -->
                <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs space-y-3 flex flex-col justify-between">
                    <div class="space-y-2">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-md bg-blue-50 text-blue-600 flex items-center justify-center text-xs font-bold">1</span>
                            <h4 class="text-xs font-bold text-slate-900 leading-tight">Yeni Özelliği Sıfır Hata ile Çıkarmak</h4>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed">Plansız kod yazılmasını önler, mimariyi doğrular, test eder ve raporlar.</p>
                        
                        <div class="space-y-1.5 pt-2 text-[11px]">
                            <div class="flex items-start gap-1.5 text-slate-700">
                                <i class="fas fa-check-circle text-blue-500 mt-0.5 shrink-0 text-xs"></i>
                                <span><strong>Adım 1:</strong> <code>/plan [Özellik Adı] tasarlayalım</code> komutu ile mimariyi çıkartın.</span>
                            </div>
                            <div class="flex items-start gap-1.5 text-slate-700">
                                <i class="fas fa-check-circle text-blue-500 mt-0.5 shrink-0 text-xs"></i>
                                <span><strong>Adım 2:</strong> Planı gözden geçirin, riskleri onaylayın.</span>
                            </div>
                            <div class="flex items-start gap-1.5 text-slate-700">
                                <i class="fas fa-check-circle text-blue-500 mt-0.5 shrink-0 text-xs"></i>
                                <span><strong>Adım 3:</strong> Ajan kodu yazar ve linter/audit testlerini çalıştırır.</span>
                            </div>
                            <div class="flex items-start gap-1.5 text-slate-700">
                                <i class="fas fa-check-circle text-blue-500 mt-0.5 shrink-0 text-xs"></i>
                                <span><strong>Adım 4:</strong> Adımı Masaüstü raporuna yeni aşama olarak işler.</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-slate-100">
                        <button type="button"
                            @click="copyToClipboard('/plan [Özellik Adı] modülünü tasarlayalım. Değişecek dosyaları, mimariyi ve riskleri adım adım dök, onayımı almadan kod yazma.', 'scen_1')"
                            class="w-full py-1.5 px-2 rounded-lg bg-slate-100 hover:bg-slate-900 hover:text-white text-slate-700 text-[11px] font-bold transition flex items-center justify-center gap-1.5">
                            <i class="fas fa-copy text-xs"></i> Senaryo 1 Promptunu Kopyala
                        </button>
                    </div>
                </div>

                <!-- Senaryo 2 -->
                <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs space-y-3 flex flex-col justify-between">
                    <div class="space-y-2">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-md bg-purple-50 text-purple-600 flex items-center justify-center text-xs font-bold">2</span>
                            <h4 class="text-xs font-bold text-slate-900 leading-tight">Gece Projeyi Otonom Çalıştırmak</h4>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed">Siz bilgisayar başında değilken otonom loop modunda çalışır ve sabah raporu bırakır.</p>

                        <div class="space-y-1.5 pt-2 text-[11px]">
                            <div class="flex items-start gap-1.5 text-slate-700">
                                <i class="fas fa-check-circle text-purple-500 mt-0.5 shrink-0 text-xs"></i>
                                <span><strong>Adım 1:</strong> <code>/goal [Hedef Detayı]</code> komutunu verin.</span>
                            </div>
                            <div class="flex items-start gap-1.5 text-slate-700">
                                <i class="fas fa-check-circle text-purple-500 mt-0.5 shrink-0 text-xs"></i>
                                <span><strong>Adım 2:</strong> Ajan her adımda soru sormadan döngüsel olarak kod yazar.</span>
                            </div>
                            <div class="flex items-start gap-1.5 text-slate-700">
                                <i class="fas fa-check-circle text-purple-500 mt-0.5 shrink-0 text-xs"></i>
                                <span><strong>Adım 3:</strong> Hataları kendisi çözer, test eder ve bitirir.</span>
                            </div>
                            <div class="flex items-start gap-1.5 text-slate-700">
                                <i class="fas fa-check-circle text-purple-500 mt-0.5 shrink-0 text-xs"></i>
                                <span><strong>Adım 4:</strong> Sonucu Masaüstü gelişim raporuna kaydeder.</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-slate-100">
                        <button type="button"
                            @click="copyToClipboard('/goal [Hedef Detayı] görevini tamamla, tüm derleme ve linter hatalarını sıfırla, sonucu Masaüstü raporuna yeni aşama olarak işle.', 'scen_2')"
                            class="w-full py-1.5 px-2 rounded-lg bg-slate-100 hover:bg-slate-900 hover:text-white text-slate-700 text-[11px] font-bold transition flex items-center justify-center gap-1.5">
                            <i class="fas fa-copy text-xs"></i> Senaryo 2 Promptunu Kopyala
                        </button>
                    </div>
                </div>

                <!-- Senaryo 3 -->
                <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs space-y-3 flex flex-col justify-between">
                    <div class="space-y-2">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-md bg-amber-50 text-amber-600 flex items-center justify-center text-xs font-bold">3</span>
                            <h4 class="text-xs font-bold text-slate-900 leading-tight">Yeni Fikir Çıktığında Odak Koruma</h4>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed">Geliştirme yaparken aklınıza gelen parlak fikirlerin sohbeti dağıtmasını engeller.</p>

                        <div class="space-y-1.5 pt-2 text-[11px]">
                            <div class="flex items-start gap-1.5 text-slate-700">
                                <i class="fas fa-check-circle text-amber-500 mt-0.5 shrink-0 text-xs"></i>
                                <span><strong>Adım 1:</strong> <em>"Bu fikri ideas_backlog'a ekle, işimize devam edelim"</em> deyin.</span>
                            </div>
                            <div class="flex items-start gap-1.5 text-slate-700">
                                <i class="fas fa-check-circle text-amber-500 mt-0.5 shrink-0 text-xs"></i>
                                <span><strong>Adım 2:</strong> Fikir kumbaraya girer ve Masaüstü raporuna işlenir.</span>
                            </div>
                            <div class="flex items-start gap-1.5 text-slate-700">
                                <i class="fas fa-check-circle text-amber-500 mt-0.5 shrink-0 text-xs"></i>
                                <span><strong>Adım 3:</strong> Sohbet bağlamı (context) bozulmaz.</span>
                            </div>
                            <div class="flex items-start gap-1.5 text-slate-700">
                                <i class="fas fa-check-circle text-amber-500 mt-0.5 shrink-0 text-xs"></i>
                                <span><strong>Adım 4:</strong> Sıradaki sprintte fikir kumbarasından seçilip planlanır.</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-slate-100">
                        <button type="button"
                            @click="copyToClipboard('Şu fikri kumbaraya (memory/ideas_backlog.md) at ve Masaüstü raporuna ekle, biz mevcut işimize odaklanalım: [Fikir Detayı]', 'scen_3')"
                            class="w-full py-1.5 px-2 rounded-lg bg-slate-100 hover:bg-slate-900 hover:text-white text-slate-700 text-[11px] font-bold transition flex items-center justify-center gap-1.5">
                            <i class="fas fa-copy text-xs"></i> Senaryo 3 Promptunu Kopyala
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
