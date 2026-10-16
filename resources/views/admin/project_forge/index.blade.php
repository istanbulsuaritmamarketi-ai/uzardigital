<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <i class="fas fa-magic text-indigo-600 text-sm"></i>
            <span class="text-sm font-bold text-slate-800">Yeni Proje &amp; AI Prompt Sihirbazı</span>
            <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">Software Forge v1.0</span>
        </div>
    </x-slot>

    <div class="space-y-4" x-data="projectForgeComponent()">

        <!-- ÜST BİLGİ KARTI -->
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <i class="fas fa-magic text-indigo-600"></i>
                    <span>Yeni Proje &amp; AI Prompt Sihirbazı</span>
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Yeni bir projeye başlarken modülleri seçin, künyeyi yazın; sistem size 1-tıkla terminal klonlama kodunu ve kusursuz AI Promptunu üretsin.
                </p>
            </div>
            
            <a href="{{ route('admin.siteMatrix.index') }}" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center gap-1.5 shrink-0">
                <i class="fas fa-sitemap text-xs"></i>
                <span>Tüm Siteleri Gör</span>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
            
            <!-- SOL KOLON: FORM GİRDİLERİ (7 KOLON) -->
            <div class="lg:col-span-7 space-y-4">
                
                <!-- 1. TEMEL PROJE KÜNYESİ -->
                <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-xs space-y-3">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1.5">
                        <i class="fas fa-id-card text-indigo-600"></i>
                        <span>1. Proje Künyesi &amp; Amacı</span>
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Proje Adı *</label>
                            <input type="text" x-model="projectName" @input="updateSlug()" 
                                   class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 font-semibold focus:ring-1 focus:ring-indigo-500 focus:bg-white transition"
                                   placeholder="Örn: Marmara Prefabrik">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Yerel Klasör Adı (Laragon) *</label>
                            <div class="flex items-center">
                                <span class="px-2.5 py-2 bg-slate-100 border border-r-0 border-slate-200 rounded-l-xl text-[11px] font-mono text-slate-500">www/</span>
                                <input type="text" x-model="folderName" 
                                       class="w-full px-3 py-2 text-xs rounded-r-xl bg-slate-50 border border-slate-200 font-mono font-semibold focus:ring-1 focus:ring-indigo-500 focus:bg-white transition"
                                       placeholder="marmara-prefabrik">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Hedef Domain</label>
                        <input type="text" x-model="domain" 
                               class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 font-mono focus:ring-1 focus:ring-indigo-500 focus:bg-white transition"
                               placeholder="marmaraprefabrik.com">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Projenin Amacı &amp; Kapsamı (Serbest Metin) *</label>
                        <textarea x-model="purpose" rows="3" 
                                  class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 font-medium focus:ring-1 focus:ring-indigo-500 focus:bg-white transition"
                                  placeholder="Projenin ne yapacağını, hangi özellikleri içereceğini yazın..."></textarea>
                    </div>
                </div>

                <!-- 2. HOSTİNG, PHP & ÇALIŞMA MODU -->
                <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-xs space-y-3">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1.5">
                        <i class="fas fa-server text-indigo-600"></i>
                        <span>2. Sunucu, Host &amp; Çalışma Modu</span>
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Hosting / Sunucu Paneli</label>
                            <select x-model="hosting" class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 font-medium focus:ring-1 focus:ring-indigo-500 transition">
                                @foreach($hostingOptions as $opt)
                                    <option value="{{ $opt }}">{{ $opt }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">PHP Sürümü</label>
                            <select x-model="phpVersion" class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 font-medium focus:ring-1 focus:ring-indigo-500 transition">
                                @foreach($phpVersions as $p)
                                    <option value="{{ $p }}">{{ $p }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Veritabanı Sistemi</label>
                            <select x-model="dbSystem" class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 font-medium focus:ring-1 focus:ring-indigo-500 transition">
                                @foreach($dbSystems as $db)
                                    <option value="{{ $db }}">{{ $db }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Site Çalışma Modu</label>
                            <select x-model="siteMode" class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 font-medium focus:ring-1 focus:ring-indigo-500 transition">
                                <option value="corporate">Kurumsal &amp; Portföy (corporate)</option>
                                <option value="ecommerce">E-Ticaret &amp; Online Satış (ecommerce)</option>
                                <option value="service">Hizmet / Servis &amp; Keşif (service)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Renk Teması</label>
                            <select x-model="theme" class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 font-medium focus:ring-1 focus:ring-indigo-500 transition">
                                <option value="amber">Amber (İnşaat / Lüks Antrasit &amp; Altın)</option>
                                <option value="rose">Rose (Çiçekçi / Gül Kurusu &amp; Zümrüt)</option>
                                <option value="indigo">İndigo (Ajans &amp; Teknoloji / Mor &amp; Lacivert)</option>
                                <option value="sky">Sky (Su Arıtma / Gök Mavisi &amp; Nane)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- 3. İHTİYAÇ DUYULAN MODÜLLER -->
                <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-xs space-y-3">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1.5">
                            <i class="fas fa-cubes text-emerald-600"></i>
                            <span>3. Çekirdekten Aktarılacak Modüller (<span x-text="selectedModules.length"></span>/{{ count($modules) }})</span>
                        </h2>
                        <div class="flex items-center gap-2 text-[11px]">
                            <button type="button" @click="toggleAllModules(true)" class="text-indigo-600 font-bold hover:underline">Tümünü Seç</button>
                            <span class="text-slate-300">|</span>
                            <button type="button" @click="toggleAllModules(false)" class="text-slate-500 font-bold hover:underline">Temizle</button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        @foreach($modules as $mod)
                            <label class="p-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 transition cursor-pointer flex items-start gap-2.5">
                                <input type="checkbox" value="{{ $mod['id'] }}" x-model="selectedModules" class="rounded text-indigo-600 focus:ring-indigo-500 mt-0.5">
                                <div class="overflow-hidden">
                                    <div class="text-xs font-bold text-slate-900 leading-tight">{{ $mod['name'] }}</div>
                                    <div class="text-[10px] text-slate-500 truncate mt-0.5">{{ $mod['desc'] }}</div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- 4. KULLANILACAK TABLOLAR -->
                <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-xs space-y-3">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1.5">
                            <i class="fas fa-database text-amber-500"></i>
                            <span>4. İhtiyaç Duyulan Veritabanı Tabloları (<span x-text="selectedTables.length"></span>/{{ count($tables) }})</span>
                        </h2>
                        <div class="flex items-center gap-2 text-[11px]">
                            <button type="button" @click="toggleAllTables(true)" class="text-indigo-600 font-bold hover:underline">Tümünü Seç</button>
                            <span class="text-slate-300">|</span>
                            <button type="button" @click="toggleAllTables(false)" class="text-slate-500 font-bold hover:underline">Temizle</button>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                        @foreach($tables as $tbl)
                            <label class="p-2 rounded-xl border border-slate-200 hover:bg-slate-50 transition cursor-pointer flex items-center gap-2 text-xs">
                                <input type="checkbox" value="{{ $tbl['name'] }}" x-model="selectedTables" class="rounded text-indigo-600 focus:ring-indigo-500">
                                <span class="font-mono font-bold text-slate-800">{{ $tbl['name'] }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- 5. ÖZEL NOTLAR -->
                <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-xs space-y-2">
                    <label class="block text-xs font-bold text-slate-700">Özel Geliştirici İstekleri &amp; Notlar</label>
                    <textarea x-model="extraNotes" rows="2" 
                              class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 font-medium focus:ring-1 focus:ring-indigo-500 focus:bg-white transition"
                              placeholder="AI asistana vermek istediğiniz ekstra direktifleri buraya yazın..."></textarea>
                </div>

            </div>

            <!-- SAĞ KOLON: ÜRETİLEN CANLI ÇIKTILAR (5 KOLON) -->
            <div class="lg:col-span-5 space-y-4 lg:sticky lg:top-16">
                
                <!-- 1. HAZIR AI AGENT / ANTIGRAVITY PROMPTU -->
                <div class="bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950 text-white rounded-2xl p-4 sm:p-5 border border-slate-800 shadow-xl space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            <h3 class="text-xs font-bold uppercase tracking-wider text-emerald-300">
                                🚀 Hazır AI Agent (Antigravity) Promptu
                            </h3>
                        </div>
                        <button type="button" @click="navigator.clipboard.writeText(getAiPrompt()); copiedPrompt = true; setTimeout(() => copiedPrompt = false, 2500)"
                                class="px-3 py-1.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-xs transition flex items-center gap-1.5 shadow-md">
                            <i class="fas" :class="copiedPrompt ? 'fa-check' : 'fa-copy'"></i>
                            <span x-text="copiedPrompt ? '✓ Kopyalandı!' : 'Promptu Kopyala'"></span>
                        </button>
                    </div>

                    <p class="text-[11px] text-slate-300 leading-normal">
                        Bu promptu kopyalayıp yeni projede Antigravity'ye yapıştırın. AI, Yiğit Core'daki hazır modülleri tanıyıp projeyi dakikalar içinde ayağa kaldıracaktır.
                    </p>

                    <div class="p-3 bg-slate-950 rounded-xl border border-slate-800 font-mono text-[11px] text-slate-300 max-h-72 overflow-y-auto whitespace-pre-wrap select-all leading-relaxed custom-scrollbar" x-text="getAiPrompt()"></div>
                </div>

                <!-- 2. TEK TIKLA TERMİNAL KLONLAMA SCRİPTİ -->
                <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-xs space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-1.5">
                            <i class="fas fa-terminal text-amber-500 text-xs"></i>
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">
                                ⚡ Terminal Klonlama Scripti
                            </h3>
                        </div>
                        <button type="button" @click="navigator.clipboard.writeText(getTerminalScript()); copiedCmd = true; setTimeout(() => copiedCmd = false, 2500)"
                                class="px-3 py-1 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition flex items-center gap-1.5">
                            <i class="fas" :class="copiedCmd ? 'fa-check text-emerald-400' : 'fa-copy text-amber-400'"></i>
                            <span x-text="copiedCmd ? '✓ Kopyalandı!' : 'Kopyala'"></span>
                        </button>
                    </div>

                    <p class="text-[11px] text-slate-500">
                        PowerShell ekranına yapıştırarak yeni projeyi Core'dan klonlayabilirsiniz.
                    </p>

                    <div class="p-2.5 bg-slate-900 text-amber-300 rounded-xl font-mono text-[11px] max-h-48 overflow-y-auto whitespace-pre-wrap select-all custom-scrollbar leading-relaxed" x-text="getTerminalScript()"></div>
                </div>

            </div>

        </div>

    </div>

    <script>
        function projectForgeComponent() {
            return {
                projectName: 'Marmara Prefabrik',
                folderName: 'marmara-prefabrik',
                domain: 'marmaraprefabrik.com',
                purpose: 'Prefabrik hazır villa, konteyner ve çelik konstrüksiyon yapı satışı yapılacak. Projeler, kat planları, m² künyesi ve WhatsApp mimari keşif teklif formu ön planda olacak. 39 ilçe yerel SEO sayfaları ve blog devrede olacak.',
                hosting: 'Cenuta cPanel 2 (Kurumsal / Ajans)',
                phpVersion: 'PHP 8.5 (Önerilen)',
                dbSystem: 'MySQL 8.0 / MariaDB',
                siteMode: 'corporate',
                theme: 'amber',
                extraNotes: 'Ana sayfada 3D kat planı galerisi ve WhatsApp hızlı keşif butonu ön planda olsun.',
                selectedModules: ['projects_portfolio', 'service_quote', 'ai_assistant', 'kvkk_compliance', 'blog_seo', 'google_ads_conversion', 'district_landing', 'site_audit'],
                selectedTables: ['projects', 'service_requests', 'leads', 'categories', 'posts', 'pages', 'settings'],
                copiedPrompt: false,
                copiedCmd: false,

                updateSlug() {
                    this.folderName = this.projectName.toLowerCase()
                        .replace(/ğ/g, 'g').replace(/ü/g, 'u').replace(/ş/g, 's').replace(/ı/g, 'i').replace(/ö/g, 'o').replace(/ç/g, 'c')
                        .replace(/[^a-z0-9]/g, '-')
                        .replace(/-+/g, '-')
                        .replace(/^-|-$/g, '');
                    if (!this.domain || this.domain.includes('marmara')) {
                        this.domain = this.folderName.replace(/-/g, '') + '.com';
                    }
                },

                toggleAllModules(select) {
                    if (select) {
                        this.selectedModules = {!! json_encode(array_column($modules, 'id')) !!};
                    } else {
                        this.selectedModules = [];
                    }
                },

                toggleAllTables(select) {
                    if (select) {
                        this.selectedTables = {!! json_encode(array_column($tables, 'name')) !!};
                    } else {
                        this.selectedTables = [];
                    }
                },

                getTerminalScript() {
                    return `# 1. Yiğit Core Master Çekirdeğinden Yeni Projeyi Klonla\nrobocopy "C:\\laragon\\www\\yigit-core" "C:\\laragon\\www\\${this.folderName}" /E /XD vendor node_modules storage\\logs .git\n\n# 2. Yeni Proje Klasörüne Geç\ncd "C:\\laragon\\www\\${this.folderName}"\n\n# 3. Çevre Değişkenlerini Tanımla\n(Get-Content .env) -replace '^APP_NAME=.*', 'APP_NAME="${this.projectName}"' | Set-Content .env\n(Get-Content .env) -replace '^APP_URL=.*', 'APP_URL=http://${this.folderName}.test' | Set-Content .env\n(Get-Content .env) -replace '^SITE_MODE=.*', 'SITE_MODE=${this.siteMode}' | Set-Content .env\n(Get-Content .env) -replace '^THEME=.*', 'THEME=${this.theme}' | Set-Content .env\n\n# 4. Bağımlılıkları ve Veritabanını Kur\ncomposer install\nphp artisan key:generate\nphp artisan migrate --force\nnpm install\nnpm run build\nphp artisan site:audit`;
                },

                getAiPrompt() {
                    const modulesList = this.selectedModules.length > 0 
                        ? this.selectedModules.map(m => '- [x] `' + m + '`').join('\n')
                        : 'Seçili modül bulunmuyor.';
                    const tablesList = this.selectedTables.length > 0
                        ? this.selectedTables.map(t => '- [x] `' + t + '` tablosu ve modeli').join('\n')
                        : 'Seçili tablo bulunmuyor.';
                    const notes = this.extraNotes ? this.extraNotes : 'Özel bir istek belirtilmedi.';

                    return `### 🚀 YENİ PROJE MİMARİ BAŞLATMA TALİMATI (YİĞİT CORE BLUEPRINT)

Merhaba Antigravity! Bu proje, merkezi **Yiğit Core (v2.4 Master Engine)** çekirdeğinden türetilmiş yeni bir müşteri/ekosistem projesidir.

---

#### 📌 1. PROJE KÜNYESİ
- **Proje Adı:** ${this.projectName}
- **Hedef Domain:** ${this.domain}
- **Yerel Çalışma URL:** http://${this.folderName}.test
- **Yerel Dizin:** C:\\laragon\\www\\${this.folderName}
- **Projenin Amacı & Kapsamı:** ${this.purpose}

---

#### ⚙️ 2. SUNUCU & ALTYAPI ORTAMI
- **Hosting / Panel:** ${this.hosting}
- **PHP Sürümü:** ${this.phpVersion}
- **Veritabanı Motoru:** ${this.dbSystem}
- **Site Çalışma Modu:** SITE_MODE=${this.siteMode} (Configured in .env)
- **Renk Paleti & Teması:** THEME=${this.theme} (amber/rose/indigo/sky)

---

#### 🧩 3. AKTİF EDİLECEK MASTER MODÜLLER (Yiğit Core'dan Miras Alınanlar)
Aşağıdaki modüller Yiğit Core çekirdeğinde halihazırda kodlanmış ve test edilmiştir. Sıfırdan kod yazmak yerine çekirdekteki bu hazır controller ve servisleri bu projenin amacına göre aktif et ve özelleştir:
${modulesList}

---

#### 🗄️ 4. KULLANILACAK VERİTABANI TABLOLARI & MODELLERİ
${tablesList}

---

#### 📝 5. ÖZEL GELİŞTİRİCİ İSTEKLERİ & EKSTRALAR
${notes}

---

#### 🎯 6. HEMEN UYGULANACAK İŞ ADIMLARI
1. \`.env\` dosyasını doğrula: \`APP_NAME="${this.projectName}"\`, \`APP_URL=http://${this.folderName}.test\`, \`SITE_MODE=${this.siteMode}\`, \`THEME=${this.theme}\`.
2. Seçilen modüllerin rotalarını (\`routes/web.php\`) ve blade arayüzlerini projenin amacına göre vitrine bağla.
3. \`php artisan migrate\` çalıştır ve gerekli başlangıç verilerini hazırla.
4. \`php artisan site:audit\` komutunu çalıştırarak tüm rotaların ve butonların %100 sağlıklı (200 OK) çalıştığını doğrula!
5. Gelişim Raporu Otomasyonu: Tamamlanan her aşamada C:\\Users\\yigit\\Desktop\\ dizinindeki ilgili *_GELISIM_RAPORU.md dosyasının 'ZAMAN TÜNELİ' bölümüne aşama kaydını işle ve 'Son Güncelleme' tarihini yenile (Yiğit Core Kokpiti bu dosyayı anlık okur).`;
                }
            };
        }

        window.projectForgeComponent = projectForgeComponent;
        document.addEventListener('alpine:init', () => {
            Alpine.data('projectForgeComponent', projectForgeComponent);
        });
        if (window.Alpine) {
            Alpine.data('projectForgeComponent', projectForgeComponent);
        }
    </script>
</x-app-layout>
