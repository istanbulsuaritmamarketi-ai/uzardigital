<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <i class="fas {{ $siteMode === 'service' ? 'fa-gamepad text-indigo-600' : 'fa-microchip text-indigo-600' }} text-sm"></i>
            <span class="text-sm font-bold text-slate-800">
                {{ $siteMode === 'service' ? 'Uzar Digital — Stüdyo & Site Komuta Merkezi' : ($siteMode === 'corporate' ? 'Kurumsal Yönetim Kokpiti' : 'Yazılım & Sistem Kokpiti') }}
            </span>
            <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">v3.0 Executive</span>
        </div>
    </x-slot>

    <div class="space-y-4" x-data="{ 
        activeTab: '{{ $siteMode === 'service' || $siteMode === 'corporate' ? 'studio' : 'projects' }}', 
        dbSearch: '', 
        moduleFilter: 'all', 
        copiedKey: '',
        copyText(text, key) {
            navigator.clipboard.writeText(text);
            this.copiedKey = key;
            setTimeout(() => this.copiedKey = '', 2000);
        }
    }">
        
        <!-- 🌟 STÜDYO VE SİTE YÖNETİM STRİP -->
        @if($siteMode === 'service' || $siteMode === 'corporate')
            <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 text-white rounded-2xl p-4 sm:p-5 border border-indigo-900 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="space-y-1.5">
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-pulse"></span>
                            Uzar Digital Studio Management
                        </span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                            %{{ $stats['health_score'] ?? 100 }} Sağlık Skoru
                        </span>
                    </div>
                    <h1 class="text-lg sm:text-xl font-black text-white tracking-tight flex items-center gap-2">
                        <span>🎮 Stüdyo &amp; Site Komuta Merkezi</span>
                    </h1>
                    <p class="text-xs text-slate-300 max-w-2xl leading-normal">
                        Sitedeki tüm portföy projelerini, gelen brief &amp; fiyat tekliflerini, iletişim mesajlarını, blog makalelerini ve site ayarlarını buradan yönetebilirsiniz.
                    </p>
                </div>

                <!-- HIZLI BUTONLAR -->
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <a href="{{ url('/') }}" target="_blank" class="bg-white/10 hover:bg-white/20 text-white font-bold text-xs py-2 px-3 rounded-xl flex items-center gap-1.5 transition border border-white/10">
                        <i class="fas fa-external-link-alt text-cyan-300 text-xs"></i>
                        <span>Siteyi Canlı Gör</span>
                    </a>

                    <a href="{{ route('admin.projects.create') }}" class="bg-theme-primary hover:bg-theme-primary-hover text-white font-bold text-xs py-2 px-3 rounded-xl flex items-center gap-1.5 shadow-xs transition">
                        <i class="fas fa-plus-circle text-xs"></i>
                        <span>Yeni Proje Ekle</span>
                    </a>

                    <a href="{{ route('admin.posts.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs py-2 px-3 rounded-xl flex items-center gap-1.5 shadow-xs transition">
                        <i class="fas fa-pen-nib text-xs"></i>
                        <span>Yeni Makale</span>
                    </a>

                    <a href="{{ route('admin.siteAudit.index') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs py-2 px-3 rounded-xl flex items-center gap-1.5 shadow-xs transition">
                        <i class="fas fa-stethoscope text-xs"></i>
                        <span>QA Denetle</span>
                    </a>
                </div>
            </div>
        @else
            <!-- 🌟 KOMPAKT GELİŞTİRİCİ STRİP & HIZLI KONTROL -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-indigo-100 text-indigo-700 border border-indigo-200">
                            Yiğit Core Master Engine
                        </span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-emerald-100 text-emerald-700 border border-emerald-200 flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            Otomatik Ekosistem Taraması Aktif
                        </span>
                    </div>
                    <h1 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">
                        Yazılım &amp; Ekosistem Komuta Merkezi
                    </h1>
                    <p class="text-xs text-slate-500 max-w-2xl leading-normal">
                        Laragon üzerindeki tüm projelerinizin canlı çalışma durumu, Git commit hareketleri ve diğer projelerden keşfedilen yeni modüller.
                    </p>
                </div>

                <!-- HIZLI BUTONLAR VE METRİKLER -->
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <div class="flex items-center gap-2 bg-slate-50 border border-slate-200 rounded-xl px-3 py-1.5 text-xs font-semibold text-slate-700">
                        <span class="font-bold text-indigo-600 font-mono">{{ count($ecosystemData['projects'] ?? []) }}</span> Proje
                        <span class="text-slate-300">|</span>
                        <span class="font-bold text-emerald-600 font-mono">{{ $ecosystemData['summary']['discovered_modules_count'] ?? 0 }}</span> Yeni Modül
                        <span class="text-slate-300">|</span>
                        <span class="font-bold text-blue-600 font-mono">{{ count($modulesCatalog) }}</span> Çekirdek Modülü
                        <span class="text-slate-300">|</span>
                        <span class="font-bold text-emerald-700 font-mono">%{{ $stats['health_score'] ?? 100 }}</span> Skor
                    </div>

                    <a href="{{ route('admin.projectForge.index') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs py-2 px-3 rounded-xl flex items-center gap-1.5 shadow-xs transition">
                        <i class="fas fa-magic text-amber-300 text-xs"></i>
                        <span>Yeni Proje Başlat</span>
                    </a>

                    <a href="{{ route('admin.ecosystemScanner.index') }}" class="bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs py-2 px-3 rounded-xl flex items-center gap-1.5 shadow-xs transition">
                        <i class="fas fa-radar text-emerald-400 text-xs"></i>
                        <span>Keşif Radarı</span>
                    </a>
                </div>
            </div>
        @endif

        <!-- 💎 KEŞFEDİLEN YENİ MODÜLLER BİLDİRİMİ -->
        @if(($ecosystemData['summary']['discovered_modules_count'] ?? 0) > 0)
            <div class="bg-gradient-to-r from-indigo-900 via-indigo-950 to-slate-900 text-white rounded-2xl p-3.5 px-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xs border border-indigo-800">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-amber-400 text-slate-950 flex items-center justify-center text-sm font-black shrink-0">
                        <i class="fas fa-sparkles"></i>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-amber-300 flex items-center gap-1.5">
                            <span>Diğer Projelerinizden {{ $ecosystemData['summary']['discovered_modules_count'] }} Adet Yeni Modül / Model Keşfedildi!</span>
                        </div>
                        <p class="text-[11px] text-slate-300 mt-0.5">
                            Petek, Yenicicek ve Çiçek Evi projelerinizde yazdığınız modeller otomatik tespit edildi. Çekirdeğe dahil edebilirsiniz.
                        </p>
                    </div>
                </div>

                <a href="{{ route('admin.ecosystemScanner.index') }}" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold transition flex items-center gap-1.5 shrink-0 border border-white/10">
                    <span>Keşif Radarında İncele</span>
                    <i class="fas fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        @endif

        <!-- 🌟 TAB MENÜSÜ -->
        <div class="flex flex-wrap items-center gap-2 border-b border-slate-200 pb-3">
            <button type="button" @click="activeTab = 'studio'" 
                    :class="activeTab === 'studio' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200'"
                    class="px-3.5 py-2 rounded-xl font-bold text-xs transition flex items-center gap-1.5 cursor-pointer">
                <i class="fas fa-crown text-xs" :class="activeTab === 'studio' ? 'text-amber-300' : 'text-indigo-600'"></i>
                <span>Stüdyo &amp; Site Yönetimi</span>
                <span class="px-1.5 py-0.2 rounded text-[10px] font-mono font-bold" :class="activeTab === 'studio' ? 'bg-indigo-800 text-white' : 'bg-slate-100 text-slate-600'">
                    {{ $stats['total_projects'] }} Proje
                </span>
            </button>

            <button type="button" @click="activeTab = 'projects'" 
                    :class="activeTab === 'projects' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200'"
                    class="px-3.5 py-2 rounded-xl font-bold text-xs transition flex items-center gap-1.5 cursor-pointer">
                <i class="fas fa-laptop-code text-xs" :class="activeTab === 'projects' ? 'text-amber-300' : 'text-indigo-600'"></i>
                <span>Laragon &amp; Ekosistem</span>
                <span class="px-1.5 py-0.2 rounded text-[10px] font-mono font-bold" :class="activeTab === 'projects' ? 'bg-indigo-800 text-white' : 'bg-slate-100 text-slate-600'">
                    {{ count($ecosystemData['projects'] ?? []) }}
                </span>
            </button>

            <button type="button" @click="activeTab = 'modules'" 
                    :class="activeTab === 'modules' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200'"
                    class="px-3.5 py-2 rounded-xl font-bold text-xs transition flex items-center gap-1.5 cursor-pointer">
                <i class="fas fa-cubes text-xs" :class="activeTab === 'modules' ? 'text-amber-300' : 'text-emerald-600'"></i>
                <span>Master Modüller</span>
                <span class="px-1.5 py-0.2 rounded text-[10px] font-mono font-bold" :class="activeTab === 'modules' ? 'bg-indigo-800 text-white' : 'bg-slate-100 text-slate-600'">
                    {{ count($modulesCatalog) }}
                </span>
            </button>

            <button type="button" @click="activeTab = 'database'" 
                    :class="activeTab === 'database' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200'"
                    class="px-3.5 py-2 rounded-xl font-bold text-xs transition flex items-center gap-1.5 cursor-pointer">
                <i class="fas fa-database text-xs" :class="activeTab === 'database' ? 'text-amber-300' : 'text-yellow-600'"></i>
                <span>Veritabanı Atlası</span>
                <span class="px-1.5 py-0.2 rounded text-[10px] font-mono font-bold" :class="activeTab === 'database' ? 'bg-indigo-800 text-white' : 'bg-slate-100 text-slate-600'">
                    {{ count($databaseAtlas) }}
                </span>
            </button>

            <button type="button" @click="activeTab = 'terminal'" 
                    :class="activeTab === 'terminal' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200'"
                    class="px-3.5 py-2 rounded-xl font-bold text-xs transition flex items-center gap-1.5 cursor-pointer">
                <i class="fas fa-terminal text-xs" :class="activeTab === 'terminal' ? 'text-amber-300' : 'text-purple-600'"></i>
                <span>Terminal Kasası</span>
            </button>
        </div>

        <!-- ======================================================== -->
        <!-- 👑 SEKME 0: STÜDYO & SİTE YÖNETİM MERKEZİ                 -->
        <!-- ======================================================== -->
        <div x-show="activeTab === 'studio'" class="space-y-5">
            
            <!-- 📊 CANLI METRİKLER (KPI STRIP) -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
                <!-- Projeler -->
                <a href="{{ route('admin.projects.index') }}" class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs hover:border-indigo-400 hover:shadow-sm transition group">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-slate-500">Projeler</span>
                        <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xs group-hover:scale-110 transition">
                            <i class="fas fa-gamepad"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-black text-slate-900 font-mono">{{ $stats['total_projects'] }}</div>
                    <p class="text-[11px] text-slate-500 mt-0.5 truncate">Oyun, SaaS &amp; Web</p>
                </a>

                <!-- Teklif Talepleri -->
                <a href="{{ route('admin.services.index') }}" class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs hover:border-emerald-400 hover:shadow-sm transition group">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-slate-500">Teklif Talepleri</span>
                        <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs group-hover:scale-110 transition">
                            <i class="fas fa-file-contract"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-black text-slate-900 font-mono">{{ $stats['total_services'] }}</div>
                    <p class="text-[11px] text-emerald-600 font-bold mt-0.5 truncate">
                        {{ $stats['pending_services'] }} Bekleyen Talep
                    </p>
                </a>

                <!-- İletişim Mesajları -->
                <a href="{{ route('admin.contact-messages.index') }}" class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs hover:border-blue-400 hover:shadow-sm transition group">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-slate-500">Mesajlar</span>
                        <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xs group-hover:scale-110 transition">
                            <i class="fas fa-envelope"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-black text-slate-900 font-mono">{{ $stats['total_messages'] }}</div>
                    <p class="text-[11px] text-blue-600 font-bold mt-0.5 truncate">
                        {{ $stats['unread_messages'] }} Okunmamış
                    </p>
                </a>

                <!-- Aday Müşteriler (Leads) -->
                <a href="{{ route('admin.leads.index') }}" class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs hover:border-rose-400 hover:shadow-sm transition group">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-slate-500">Leads</span>
                        <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-xs group-hover:scale-110 transition">
                            <i class="fas fa-bullseye"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-black text-slate-900 font-mono">{{ $stats['total_leads'] }}</div>
                    <p class="text-[11px] text-slate-500 mt-0.5 truncate">Müşteri Adayı</p>
                </a>

                <!-- Blog Makaleleri -->
                <a href="{{ route('admin.posts.index') }}" class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs hover:border-cyan-400 hover:shadow-sm transition group">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-slate-500">Blog &amp; Makale</span>
                        <div class="w-8 h-8 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center text-xs group-hover:scale-110 transition">
                            <i class="fas fa-newspaper"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-black text-slate-900 font-mono">{{ $stats['total_posts'] }}</div>
                    <p class="text-[11px] text-slate-500 mt-0.5 truncate">SEO &amp; Devlog</p>
                </a>

                <!-- Yorum & Referanslar -->
                <a href="{{ route('admin.reviews.index') }}" class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs hover:border-amber-400 hover:shadow-sm transition group">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-slate-500">Yorum &amp; Ref.</span>
                        <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xs group-hover:scale-110 transition">
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-black text-slate-900 font-mono">{{ $stats['total_testimonials'] + $stats['total_reviews'] }}</div>
                    <p class="text-[11px] text-slate-500 mt-0.5 truncate">{{ $stats['total_testimonials'] }} Ref, {{ $stats['total_reviews'] }} Yorum</p>
                </a>
            </div>

            <!-- 🎮 SİTEDEKİ HER ŞEYİ KONTROL ET — YÖNETİM MERKEZİ -->
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-black text-slate-900 tracking-tight flex items-center gap-2">
                            <i class="fas fa-sliders-h text-indigo-600"></i>
                            <span>Stüdyo Yönetim &amp; Kontrol Paneli</span>
                        </h2>
                        <p class="text-xs text-slate-500">Sitedeki tüm modülleri ve içerikleri tek tıkla açıp yönetebilirsiniz.</p>
                    </div>
                    <span class="text-[11px] font-bold text-slate-400 bg-slate-100 px-2.5 py-1 rounded-lg">10 Aktif Yönetim Modülü</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3.5">
                    <!-- 1. Projeler & Portföy -->
                    <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs flex flex-col justify-between hover:border-indigo-400 hover:shadow-sm transition group">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-base">
                                    <i class="fas fa-gamepad"></i>
                                </div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-100 text-indigo-700">
                                    {{ $stats['total_projects'] }} Proje
                                </span>
                            </div>
                            <h3 class="text-xs font-bold text-slate-900">Projeler &amp; Portföy CMS</h3>
                            <p class="text-[11px] text-slate-500 leading-relaxed">
                                Mobil oyunlar, SaaS yazılımları ve web projelerini yönetin. Ekran görüntüleri, açıklamalar ve künye ekleyin.
                            </p>
                        </div>
                        <div class="flex items-center gap-1.5 pt-3 mt-3 border-t border-slate-100">
                            <a href="{{ route('admin.projects.index') }}" class="flex-1 text-center py-1.5 px-2 bg-slate-900 hover:bg-slate-800 text-white rounded-lg text-xs font-bold transition">
                                Tüm Projeler
                            </a>
                            <a href="{{ route('admin.projects.create') }}" class="py-1.5 px-2.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-lg text-xs font-bold transition" title="Yeni Proje Ekle">
                                <i class="fas fa-plus"></i>
                            </a>
                        </div>
                    </div>

                    <!-- 2. Teklif & Keşif Talepleri CRM -->
                    <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs flex flex-col justify-between hover:border-emerald-400 hover:shadow-sm transition group">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-base">
                                    <i class="fas fa-file-contract"></i>
                                </div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-700">
                                    {{ $stats['pending_services'] }} Bekleyen
                                </span>
                            </div>
                            <h3 class="text-xs font-bold text-slate-900">Teklif &amp; Keşif CRM</h3>
                            <p class="text-[11px] text-slate-500 leading-relaxed">
                                Sitedeki 'Teklif Al' ve proje keşif formundan gelen müşteri brief talepleri, bütçeler ve iletişim numaraları.
                            </p>
                        </div>
                        <div class="flex items-center gap-1.5 pt-3 mt-3 border-t border-slate-100">
                            <a href="{{ route('admin.services.index') }}" class="flex-1 text-center py-1.5 px-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold transition">
                                Talepleri Yönet
                            </a>
                            <a href="{{ route('admin.services.calendar') }}" class="py-1.5 px-2.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-lg text-xs font-bold transition" title="Randevu Takvimi">
                                <i class="fas fa-calendar-alt"></i>
                            </a>
                        </div>
                    </div>

                    <!-- 3. İletişim Mesajları Gelen Kutusu -->
                    <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs flex flex-col justify-between hover:border-blue-400 hover:shadow-sm transition group">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-base">
                                    <i class="fas fa-envelope-open-text"></i>
                                </div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-blue-700">
                                    {{ $stats['unread_messages'] }} Yeni
                                </span>
                            </div>
                            <h3 class="text-xs font-bold text-slate-900">İletişim Mesajları</h3>
                            <p class="text-[11px] text-slate-500 leading-relaxed">
                                /iletisim sayfasındaki formdan gelen mesajlar. Müşterilere doğrudan e-posta veya WhatsApp ile yanıt verin.
                            </p>
                        </div>
                        <div class="pt-3 mt-3 border-t border-slate-100">
                            <a href="{{ route('admin.contact-messages.index') }}" class="block text-center py-1.5 px-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-bold transition">
                                Gelen Kutusunu Aç
                            </a>
                        </div>
                    </div>

                    <!-- 4. Aday Müşteriler (Leads) -->
                    <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs flex flex-col justify-between hover:border-rose-400 hover:shadow-sm transition group">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-base">
                                    <i class="fas fa-bullseye"></i>
                                </div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-700">
                                    {{ $stats['total_leads'] }} Lead
                                </span>
                            </div>
                            <h3 class="text-xs font-bold text-slate-900">Aday Müşteriler (Leads)</h3>
                            <p class="text-[11px] text-slate-500 leading-relaxed">
                                Teklif formlarından ve WhatsApp çağrılarından toplanan müşteri adayları. Tek tıkla Excel formatında indirin.
                            </p>
                        </div>
                        <div class="flex items-center gap-1.5 pt-3 mt-3 border-t border-slate-100">
                            <a href="{{ route('admin.leads.index') }}" class="flex-1 text-center py-1.5 px-2 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-xs font-bold transition">
                                Lead Havuzu
                            </a>
                            <a href="{{ route('admin.leads.export') }}" class="py-1.5 px-2.5 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg text-xs font-bold transition" title="Excel İndir">
                                <i class="fas fa-file-excel"></i>
                            </a>
                        </div>
                    </div>

                    <!-- 5. Blog & Makale CMS -->
                    <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs flex flex-col justify-between hover:border-cyan-400 hover:shadow-sm transition group">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="w-10 h-10 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center text-base">
                                    <i class="fas fa-newspaper"></i>
                                </div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-100 text-cyan-700">
                                    {{ $stats['total_posts'] }} Yazı
                                </span>
                            </div>
                            <h3 class="text-xs font-bold text-slate-900">Blog &amp; Teknoloji CMS</h3>
                            <p class="text-[11px] text-slate-500 leading-relaxed">
                                Teknoloji ve oyun geliştirme makaleleri yayınlayın. Google arama sonuçları canlı SERP önizlemesi ve SEO başlıkları.
                            </p>
                        </div>
                        <div class="flex items-center gap-1.5 pt-3 mt-3 border-t border-slate-100">
                            <a href="{{ route('admin.posts.index') }}" class="flex-1 text-center py-1.5 px-2 bg-slate-900 hover:bg-slate-800 text-white rounded-lg text-xs font-bold transition">
                                Makaleler
                            </a>
                            <a href="{{ route('admin.posts.create') }}" class="py-1.5 px-2.5 bg-cyan-50 hover:bg-cyan-100 text-cyan-700 rounded-lg text-xs font-bold transition" title="Yeni Makale Yaz">
                                <i class="fas fa-plus"></i>
                            </a>
                        </div>
                    </div>

                    <!-- 6. Yorumlar & Referanslar -->
                    <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs flex flex-col justify-between hover:border-amber-400 hover:shadow-sm transition group">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-base">
                                    <i class="fas fa-star"></i>
                                </div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-700">
                                    {{ $stats['total_testimonials'] + $stats['total_reviews'] }} Kayıt
                                </span>
                            </div>
                            <h3 class="text-xs font-bold text-slate-900">Yorumlar &amp; Referanslar</h3>
                            <p class="text-[11px] text-slate-500 leading-relaxed">
                                Müşteri yorumlarını onaylayın, puanları yönetin ve vitrinde sergilenen referans şirket logolarını güncelleyin.
                            </p>
                        </div>
                        <div class="flex items-center gap-1.5 pt-3 mt-3 border-t border-slate-100">
                            <a href="{{ route('admin.reviews.index') }}" class="flex-1 text-center py-1.5 px-2 bg-amber-500 hover:bg-amber-600 text-slate-950 rounded-lg text-xs font-bold transition">
                                Yorumlar
                            </a>
                            <a href="{{ route('admin.testimonials.index') }}" class="flex-1 text-center py-1.5 px-2 bg-slate-100 hover:bg-slate-200 text-slate-800 rounded-lg text-xs font-bold transition">
                                Referanslar
                            </a>
                        </div>
                    </div>

                    <!-- 7. Sıkça Sorulan Sorular (SSS) -->
                    <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs flex flex-col justify-between hover:border-teal-400 hover:shadow-sm transition group">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center text-base">
                                    <i class="fas fa-question-circle"></i>
                                </div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-teal-100 text-teal-700">
                                    {{ $stats['total_faqs'] }} Soru
                                </span>
                            </div>
                            <h3 class="text-xs font-bold text-slate-900">Sıkça Sorulan Sorular (SSS)</h3>
                            <p class="text-[11px] text-slate-500 leading-relaxed">
                                Sitedeki SSS bölümünün sorularını ve detaylı cevaplarını yönetin. Müşterilerin en çok sorduğu soruları sıralayın.
                            </p>
                        </div>
                        <div class="flex items-center gap-1.5 pt-3 mt-3 border-t border-slate-100">
                            <a href="{{ route('admin.faqs.index') }}" class="flex-1 text-center py-1.5 px-2 bg-slate-900 hover:bg-slate-800 text-white rounded-lg text-xs font-bold transition">
                                Soruları Listele
                            </a>
                            <a href="{{ route('admin.faqs.create') }}" class="py-1.5 px-2.5 bg-teal-50 hover:bg-teal-100 text-teal-700 rounded-lg text-xs font-bold transition" title="Yeni Soru Ekle">
                                <i class="fas fa-plus"></i>
                            </a>
                        </div>
                    </div>

                    <!-- 8. Sayfalar & KVKK Hukuki Metinler -->
                    <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs flex flex-col justify-between hover:border-purple-400 hover:shadow-sm transition group">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-base">
                                    <i class="fas fa-balance-scale"></i>
                                </div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-purple-100 text-purple-700">
                                    {{ $stats['total_pages'] }} Sayfa
                                </span>
                            </div>
                            <h3 class="text-xs font-bold text-slate-900">Sayfalar &amp; KVKK Metinleri</h3>
                            <p class="text-[11px] text-slate-500 leading-relaxed">
                                6698 KVKK Aydınlatma Metni, Gizlilik Politikası, Çerez Politikası ve Hakkımızda sayfalarının metinlerini düzenleyin.
                            </p>
                        </div>
                        <div class="pt-3 mt-3 border-t border-slate-100">
                            <a href="{{ route('admin.pages.index') }}" class="block text-center py-1.5 px-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg text-xs font-bold transition">
                                Sayfaları Düzenle
                            </a>
                        </div>
                    </div>

                    <!-- 9. Site Ayarları & Künye -->
                    <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs flex flex-col justify-between hover:border-slate-400 hover:shadow-sm transition group">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center text-base">
                                    <i class="fas fa-cog"></i>
                                </div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700">
                                    Genel Künye
                                </span>
                            </div>
                            <h3 class="text-xs font-bold text-slate-900">Site Ayarları &amp; Künye</h3>
                            <p class="text-[11px] text-slate-500 leading-relaxed">
                                Stüdyo logosu, WhatsApp hattı, doğrudan arama telefonu, e-posta, fiziksel adres, sosyal medya linkleri ve Google Ads ID.
                            </p>
                        </div>
                        <div class="pt-3 mt-3 border-t border-slate-100">
                            <a href="{{ route('admin.settings.index') }}" class="block text-center py-1.5 px-2 bg-slate-900 hover:bg-slate-800 text-white rounded-lg text-xs font-bold transition">
                                Ayarları Aç
                            </a>
                        </div>
                    </div>

                    <!-- 10. Otonom Kalite & Bug Denetçisi -->
                    <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs flex flex-col justify-between hover:border-emerald-400 hover:shadow-sm transition group">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-base">
                                    <i class="fas fa-stethoscope"></i>
                                </div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-700">
                                    %{{ $stats['health_score'] ?? 100 }} Sağlık
                                </span>
                            </div>
                            <h3 class="text-xs font-bold text-slate-900">Otonom QA &amp; Link Botu</h3>
                            <p class="text-[11px] text-slate-500 leading-relaxed">
                                Sitedeki 750+ butonu ve sayfayı arka planda tarayan bot. Kırık link (404/500) ve sahte (#) butonları anında tespit eder.
                            </p>
                        </div>
                        <div class="pt-3 mt-3 border-t border-slate-100">
                            <a href="{{ route('admin.siteAudit.index') }}" class="block text-center py-1.5 px-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold transition">
                                Kalite Paneline Git
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ⚡ CANLI AKIŞ: SON TALEPLER & İLETİŞİM MESAJLARI -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <!-- Son Gelen Teklif & Keşif Talepleri -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs">
                                    <i class="fas fa-file-contract"></i>
                                </div>
                                <div>
                                    <h3 class="text-xs font-black text-slate-900">Son Gelen Teklif &amp; Brief Talepleri</h3>
                                    <p class="text-[11px] text-slate-500">Müşterilerin formdan gönderdiği proje talepleri</p>
                                </div>
                            </div>
                            <a href="{{ route('admin.services.index') }}" class="text-xs font-bold text-emerald-600 hover:underline">
                                Tümünü Gör ({{ $stats['total_services'] }}) &rarr;
                            </a>
                        </div>

                        <div class="divide-y divide-slate-100">
                            @forelse($recentServices as $srv)
                                <div class="p-3.5 hover:bg-slate-50 transition flex items-center justify-between gap-3">
                                    <div class="space-y-1 min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-bold text-slate-900 truncate">{{ $srv->customer_name ?? 'İsimsiz Müşteri' }}</span>
                                            <span class="px-1.5 py-0.2 rounded text-[10px] font-bold 
                                                {{ $srv->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : ($srv->status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-blue-100 text-blue-700') }}">
                                                {{ $srv->status === 'completed' ? 'Tamamlandı' : ($srv->status === 'pending' ? 'Bekliyor' : ucfirst($srv->status)) }}
                                            </span>
                                        </div>
                                        <div class="flex items-center gap-2 text-[11px] text-slate-500">
                                            <span><i class="fas fa-tag text-[10px] text-slate-400"></i> {{ $srv->service_type ?? 'Proje Talebi' }}</span>
                                            <span>&bull;</span>
                                            <span><i class="fas fa-phone text-[10px] text-slate-400"></i> {{ $srv->customer_phone ?? '-' }}</span>
                                            <span>&bull;</span>
                                            <span class="text-slate-400">{{ $srv->created_at ? $srv->created_at->diffForHumans() : '' }}</span>
                                        </div>
                                    </div>

                                    <a href="{{ route('admin.services.show', $srv) }}" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition shrink-0">
                                        İncele
                                    </a>
                                </div>
                            @empty
                                <div class="p-6 text-center text-slate-400 text-xs">
                                    <i class="fas fa-inbox text-2xl mb-1 text-slate-300 block"></i>
                                    Henüz bekleyen teklif talebi bulunmuyor.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="p-3 bg-slate-50/70 border-t border-slate-100 text-right">
                        <a href="{{ route('admin.services.index') }}" class="text-xs font-bold text-slate-700 hover:text-slate-900">
                            Talepleri Yönetim Masasında Aç &rarr;
                        </a>
                    </div>
                </div>

                <!-- Son Gelen İletişim Mesajları -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center text-xs">
                                    <i class="fas fa-envelope-open-text"></i>
                                </div>
                                <div>
                                    <h3 class="text-xs font-black text-slate-900">Son İletişim Formu Mesajları</h3>
                                    <p class="text-[11px] text-slate-500">/iletisim sayfasından gelen mesajlar</p>
                                </div>
                            </div>
                            <a href="{{ route('admin.contact-messages.index') }}" class="text-xs font-bold text-blue-600 hover:underline">
                                Tümünü Gör ({{ $stats['total_messages'] }}) &rarr;
                            </a>
                        </div>

                        <div class="divide-y divide-slate-100">
                            @forelse($recentMessages as $msg)
                                <div class="p-3.5 hover:bg-slate-50 transition flex items-center justify-between gap-3">
                                    <div class="space-y-1 min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-bold text-slate-900 truncate">{{ $msg->name ?? 'Ziyaretçi' }}</span>
                                            @if(!$msg->is_read)
                                                <span class="px-1.5 py-0.2 rounded text-[10px] font-bold bg-blue-100 text-blue-700">
                                                    Yeni
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-[11px] text-slate-600 line-clamp-1">
                                            {{ $msg->message }}
                                        </p>
                                        <div class="flex items-center gap-2 text-[10px] text-slate-400">
                                            <span>{{ $msg->email }}</span>
                                            @if($msg->phone)
                                                <span>&bull;</span>
                                                <span>{{ $msg->phone }}</span>
                                            @endif
                                            <span>&bull;</span>
                                            <span>{{ $msg->created_at ? $msg->created_at->diffForHumans() : '' }}</span>
                                        </div>
                                    </div>

                                    <a href="{{ route('admin.contact-messages.show', $msg) }}" class="px-2.5 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-bold transition shrink-0">
                                        Oku
                                    </a>
                                </div>
                            @empty
                                <div class="p-6 text-center text-slate-400 text-xs">
                                    <i class="fas fa-envelope-open text-2xl mb-1 text-slate-300 block"></i>
                                    Henüz yeni iletişim mesajı bulunmuyor.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="p-3 bg-slate-50/70 border-t border-slate-100 text-right">
                        <a href="{{ route('admin.contact-messages.index') }}" class="text-xs font-bold text-slate-700 hover:text-slate-900">
                            Mesaj Gelen Kutusunu Aç &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <!-- 🎮 VİTRİNDEKİ PROJELER & OYUNLAR -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-xs space-y-3.5">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xs font-black text-slate-900 tracking-tight flex items-center gap-1.5">
                            <i class="fas fa-gamepad text-indigo-600"></i>
                            <span>Vitrindeki Projeler &amp; Portföy</span>
                        </h3>
                        <p class="text-[11px] text-slate-500">Sitede aktif olarak sergilenen oyunlar ve yazılımlar</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.projects.create') }}" class="px-2.5 py-1.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold transition flex items-center gap-1">
                            <i class="fas fa-plus text-[10px]"></i>
                            <span>Yeni Proje</span>
                        </a>
                        <a href="{{ route('admin.projects.index') }}" class="text-xs font-bold text-slate-600 hover:underline">
                            Tümünü Gör ({{ $stats['total_projects'] }}) &rarr;
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                    @forelse($recentProjects as $proj)
                        <div class="bg-slate-50/80 rounded-xl p-3 border border-slate-200/80 hover:border-indigo-300 transition flex flex-col justify-between space-y-2 group">
                            <div class="space-y-1.5">
                                <div class="w-full h-24 rounded-lg bg-slate-900 p-3 pt-5 overflow-hidden relative flex items-center justify-center">
                                    @if($proj->featured_image_url)
                                        <img src="{{ $proj->featured_image_url }}" alt="{{ $proj->title }}" class="max-w-full max-h-full w-auto h-auto object-contain rounded-lg group-hover:scale-105 transition duration-300">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-indigo-900/10 text-indigo-400">
                                            <i class="fas fa-gamepad text-2xl"></i>
                                        </div>
                                    @endif
                                    <span class="absolute top-1.5 right-1.5 px-1.5 py-0.2 rounded text-[9px] font-bold bg-black/70 text-white backdrop-blur-xs">
                                        {{ $proj->category ?? 'Oyun' }}
                                    </span>
                                </div>
                                <h4 class="text-xs font-bold text-slate-900 truncate" title="{{ $proj->title }}">{{ $proj->title }}</h4>
                                <p class="text-[10px] text-slate-500 line-clamp-1">{{ $proj->summary ?? $proj->client }}</p>
                            </div>
                            <div class="flex items-center justify-between pt-2 border-t border-slate-200/60 text-[10px]">
                                <span class="px-1.5 py-0.2 rounded font-bold {{ $proj->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $proj->is_active ? 'Yayında' : 'Pasif' }}
                                </span>
                                <a href="{{ route('admin.projects.edit', $proj) }}" class="font-bold text-indigo-600 hover:underline">
                                    Düzenle &rarr;
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full p-6 text-center text-slate-400 text-xs">
                            Henüz proje eklenmemiş. <a href="{{ route('admin.projects.create') }}" class="text-indigo-600 font-bold hover:underline">+ İlk Projenizi Ekleyin</a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- ======================================================== -->
        <!-- 🖥️ SEKME 1: LARAGON PROJELERİ & CANLI DURUM              -->
        <!-- ======================================================== -->
        <div x-show="activeTab === 'projects'" class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white p-3.5 rounded-2xl border border-slate-200 shadow-xs">
                <div class="text-xs text-slate-600 font-medium">
                    <span class="font-bold text-slate-900">Otomatik Taranan Laragon Projeleri</span>
                    <span class="hidden sm:inline text-slate-400"> — HTTP ping durumları, son commitler ve Git hareketleri.</span>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.developmentReports.index') }}" class="text-xs font-bold text-indigo-600 hover:underline flex items-center gap-1">
                        <span>Detaylı Git Raporu</span>
                        <i class="fas fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3.5">
                @foreach(($ecosystemData['projects'] ?? []) as $folder => $proj)
                    <div class="bg-white rounded-2xl p-4 border {{ $proj['is_core'] ? 'border-indigo-400 ring-1 ring-indigo-400/20' : 'border-slate-200' }} shadow-xs flex flex-col justify-between space-y-3 hover:shadow-sm transition">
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

                                <!-- CANLI PING -->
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

                            <!-- GIT DURUM KUTUSU -->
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
                                            <span class="text-amber-600 font-bold">{{ $proj['git']['pending_changes_count'] }} dosya bekliyor</span>
                                        @else
                                            <span class="text-emerald-600 font-bold">✓ Temiz</span>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            <!-- KEŞFEDİLEN MODÜL UYARISI -->
                            @if(!empty($proj['discovered_modules']))
                                <div class="text-[11px] text-indigo-700 font-bold bg-indigo-50/80 px-2 py-1 rounded-lg flex items-center gap-1">
                                    <i class="fas fa-sparkles text-[10px]"></i>
                                    <span>{{ count($proj['discovered_modules']) }} yeni modül keşfedildi</span>
                                </div>
                            @endif
                        </div>

                        <!-- ALT AKSİYONLAR -->
                        <div class="pt-2.5 border-t border-slate-100 flex items-center justify-between gap-2">
                            <a href="{{ $proj['local_url'] }}" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition flex items-center gap-1">
                                <i class="fas fa-external-link-alt text-[9px] text-slate-500"></i>
                                <span>Aç</span>
                            </a>

                            <button type="button" @click="navigator.clipboard.writeText('{{ $proj['sync_cmd'] }}'); copiedKey = '{{ $folder }}'; setTimeout(() => copiedKey = '', 2000)" 
                                    class="px-2.5 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition flex items-center gap-1">
                                <i class="fas fa-sync text-[9px] text-amber-400"></i>
                                <span x-text="copiedKey === '{{ $folder }}' ? 'Kopyalandı' : 'Sync Kodu'"></span>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- ======================================================== -->
        <!-- 🧩 SEKME 2: MASTER CORE MODÜLLERİ                         -->
        <!-- ======================================================== -->
        <div x-show="activeTab === 'modules'" class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white p-3.5 rounded-2xl border border-slate-200 shadow-xs">
                <div class="text-xs text-slate-600 font-medium">
                    <span class="font-bold text-slate-900">15 Master Çekirdek Modülü</span>
                    <span class="hidden sm:inline text-slate-400"> — Hazır controller, service ve backend yetenekleri.</span>
                </div>

                <div class="flex flex-wrap gap-1.5">
                    <button type="button" @click="moduleFilter = 'all'" :class="moduleFilter === 'all' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'" class="px-2.5 py-1 rounded-lg text-xs font-bold transition">Hepsi</button>
                    <button type="button" @click="moduleFilter = 'E-Ticaret'" :class="moduleFilter === 'E-Ticaret' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'" class="px-2.5 py-1 rounded-lg text-xs font-bold transition">E-Ticaret</button>
                    <button type="button" @click="moduleFilter = 'Kurumsal / İnşaat'" :class="moduleFilter === 'Kurumsal / İnşaat' ? 'bg-amber-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'" class="px-2.5 py-1 rounded-lg text-xs font-bold transition">Kurumsal</button>
                    <button type="button" @click="moduleFilter = 'Hizmet / Servis'" :class="moduleFilter === 'Hizmet / Servis' ? 'bg-orange-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'" class="px-2.5 py-1 rounded-lg text-xs font-bold transition">CRM</button>
                    <button type="button" @click="moduleFilter = 'Hukuki Uyum'" :class="moduleFilter === 'Hukuki Uyum' ? 'bg-pink-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'" class="px-2.5 py-1 rounded-lg text-xs font-bold transition">Hukuk</button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3.5">
                @foreach($modulesCatalog as $idx => $mod)
                    <div x-show="moduleFilter === 'all' || moduleFilter === '{{ $mod['category'] }}'"
                         class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-xs hover:border-emerald-400 hover:shadow-sm transition flex flex-col justify-between space-y-3.5">
                        
                        <div class="space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $mod['badge'] }}">
                                    {{ $mod['category'] }}
                                </span>
                                <span class="px-1.5 py-0.5 rounded font-mono text-[10px] font-bold bg-slate-100 text-slate-600">
                                    {{ $mod['id'] }}
                                </span>
                            </div>

                            <h3 class="text-sm font-bold text-slate-900">{{ $mod['name'] }}</h3>

                            <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100 space-y-1.5 text-[11px] font-mono">
                                <div class="flex items-center justify-between gap-1.5">
                                    <span class="text-slate-400 font-sans font-bold">Controller:</span>
                                    <span class="text-slate-800 font-semibold truncate">{{ $mod['controller'] }}</span>
                                    <button type="button" @click="copyText('{{ $mod['controller'] }}', 'c_{{ $idx }}')" class="text-slate-400 hover:text-indigo-600 shrink-0">
                                        <i class="fas" :class="copiedKey === 'c_{{ $idx }}' ? 'fa-check text-emerald-600' : 'fa-copy'"></i>
                                    </button>
                                </div>
                                <div class="flex items-center justify-between gap-1.5">
                                    <span class="text-slate-400 font-sans font-bold">Model/Svc:</span>
                                    <span class="text-slate-800 font-semibold truncate">{{ $mod['model'] }}</span>
                                    <button type="button" @click="copyText('{{ $mod['model'] }}', 'ms_{{ $idx }}')" class="text-slate-400 hover:text-indigo-600 shrink-0">
                                        <i class="fas" :class="copiedKey === 'ms_{{ $idx }}' ? 'fa-check text-emerald-600' : 'fa-copy'"></i>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Backend Yetenekleri:</span>
                                <ul class="space-y-1">
                                    @foreach($mod['features'] as $feature)
                                        <li class="flex items-start gap-1.5 text-xs text-slate-600">
                                            <i class="fas fa-check-circle text-emerald-500 mt-0.5 text-[11px] shrink-0"></i>
                                            <span>{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <div class="pt-2.5 border-t border-slate-100 flex items-center justify-between gap-2">
                            @if(!empty($mod['preview_url']))
                                <a href="{{ $mod['preview_url'] }}" target="_blank" class="flex-1 text-center py-1.5 px-3 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition flex items-center justify-center gap-1.5">
                                    <i class="fas fa-external-link-alt text-amber-400 text-[9px]"></i>
                                    <span>Canlı Önizle</span>
                                </a>
                            @endif

                            @if(!empty($mod['admin_url']))
                                <a href="{{ $mod['admin_url'] }}" class="py-1.5 px-3 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-xs transition flex items-center justify-center gap-1">
                                    <i class="fas fa-cog text-[10px]"></i>
                                    <span>Yönetim</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- ======================================================== -->
        <!-- 🗄️ SEKME 3: VERİTABANI & ŞEMA ATLASI                      -->
        <!-- ======================================================== -->
        <div x-show="activeTab === 'database'" class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white p-3.5 rounded-2xl border border-slate-200 shadow-xs">
                <div class="text-xs text-slate-600 font-medium">
                    <span class="font-bold text-slate-900">Çekirdek Veritabanı Tabloları</span>
                    <span class="hidden sm:inline text-slate-400"> — Tüm modeller ve kolon şemaları.</span>
                </div>

                <div class="relative w-full sm:w-64">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" x-model="dbSearch" placeholder="Tablo veya kolon ara..." 
                           class="w-full pl-8 pr-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:ring-1 focus:ring-indigo-500 font-medium transition">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3.5">
                @foreach($databaseAtlas as $idx => $item)
                    <div x-show="!dbSearch || '{{ strtolower($item['table'] . ' ' . $item['name'] . ' ' . implode(' ', $item['columns'])) }}'.includes(dbSearch.toLowerCase())"
                         class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs hover:border-indigo-400 hover:shadow-sm transition flex flex-col justify-between space-y-3">
                        
                        <div class="space-y-2.5">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-xl bg-slate-900 text-white flex items-center justify-center text-sm shrink-0">
                                        <i class="{{ $item['icon'] }}"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-xs font-bold text-slate-900 leading-tight">{{ $item['name'] }}</h3>
                                        <span class="font-mono text-[11px] text-indigo-600 font-bold block">{{ $item['table'] }}</span>
                                    </div>
                                </div>
                                <span class="px-2 py-0.5 rounded-md font-mono text-[11px] font-bold bg-slate-100 text-slate-700 shrink-0 border border-slate-200/60">
                                    {{ $item['count'] }} Kayıt
                                </span>
                            </div>

                            <p class="text-[11px] text-slate-500 leading-normal line-clamp-2">
                                {{ $item['description'] }}
                            </p>

                            <div class="p-2 rounded-lg bg-slate-50 border border-slate-100 flex items-center justify-between text-[11px]">
                                <span class="font-mono text-slate-700 font-semibold truncate">{{ $item['model'] }}</span>
                                <button type="button" @click="copyText('{{ $item['model'] }}', 'm_{{ $idx }}')" 
                                        class="p-1 rounded text-slate-400 hover:text-indigo-600 shrink-0 ml-1.5" title="Model yolunu kopyala">
                                    <i class="fas" :class="copiedKey === 'm_{{ $idx }}' ? 'fa-check text-emerald-600' : 'fa-copy'"></i>
                                </button>
                            </div>

                            <div>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Kolonlar:</span>
                                <div class="flex flex-wrap gap-1 max-h-16 overflow-y-auto custom-scrollbar">
                                    @foreach($item['columns'] as $col)
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-mono bg-slate-100 text-slate-600 font-medium border border-slate-200/60">
                                            {{ $col }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="pt-2.5 border-t border-slate-100 flex items-center justify-between gap-2">
                            @if(!empty($item['admin_route']) && Route::has($item['admin_route']))
                                <a href="{{ route($item['admin_route']) }}" class="flex-1 text-center py-1.5 px-3 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-xs transition flex items-center justify-center gap-1">
                                    <i class="fas fa-edit text-[10px]"></i>
                                    <span>Yönet</span>
                                </a>
                            @endif

                            @if(!empty($item['public_route']) && Route::has($item['public_route']))
                                <a href="{{ route($item['public_route']) }}" target="_blank" class="py-1.5 px-2.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition flex items-center justify-center gap-1">
                                    <i class="fas fa-external-link-alt text-[9px] text-amber-400"></i>
                                    <span>Vitrin</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- ======================================================== -->
        <!-- ⚡ SEKME 4: GELİŞTİRİCİ TERMİNAL KASASI                   -->
        <!-- ======================================================== -->
        <div x-show="activeTab === 'terminal'" class="space-y-4">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 sm:p-6 text-white space-y-4">
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-white flex items-center gap-2">
                        <i class="fas fa-terminal text-amber-400 text-sm"></i>
                        <span>Geliştirici Terminal Kasası</span>
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">
                        Tek tıkla kopyalayıp konsola yapıştırabilirsiniz.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
                    <div class="bg-slate-950 p-3.5 rounded-xl border border-slate-800 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold text-emerald-400 uppercase tracking-wider">Otonom QA Botu</span>
                            <button type="button" @click="copyText('php artisan site:audit', 'cmd_audit')"
                                    class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 hover:bg-emerald-500 hover:text-slate-950 text-xs font-bold transition">
                                <span x-text="copiedKey === 'cmd_audit' ? '✓' : 'Kopyala'"></span>
                            </button>
                        </div>
                        <div class="font-mono text-xs text-emerald-300 bg-slate-900/80 p-2 rounded-lg truncate">
                            php artisan site:audit
                        </div>
                        <p class="text-[11px] text-slate-400">900+ butonu ve rotaları test eder.</p>
                    </div>

                    <div class="bg-slate-950 p-3.5 rounded-xl border border-slate-800 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold text-amber-400 uppercase tracking-wider">Siteleri Senkronize Et</span>
                            <button type="button" @click="copyText('php artisan site:sync', 'cmd_sync')"
                                    class="px-2 py-0.5 rounded bg-amber-500/20 text-amber-300 hover:bg-amber-500 hover:text-slate-950 text-xs font-bold transition">
                                <span x-text="copiedKey === 'cmd_sync' ? '✓' : 'Kopyala'"></span>
                            </button>
                        </div>
                        <div class="font-mono text-xs text-amber-300 bg-slate-900/80 p-2 rounded-lg truncate">
                            php artisan site:sync
                        </div>
                        <p class="text-[11px] text-slate-400">Çekirdekteki güncellemeleri aktarır.</p>
                    </div>

                    <div class="bg-slate-950 p-3.5 rounded-xl border border-slate-800 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold text-indigo-400 uppercase tracking-wider">CSS / JS Derle (Vite)</span>
                            <button type="button" @click="copyText('npm run build', 'cmd_build')"
                                    class="px-2 py-0.5 rounded bg-indigo-500/20 text-indigo-300 hover:bg-indigo-500 hover:text-white text-xs font-bold transition">
                                <span x-text="copiedKey === 'cmd_build' ? '✓' : 'Kopyala'"></span>
                            </button>
                        </div>
                        <div class="font-mono text-xs text-indigo-300 bg-slate-900/80 p-2 rounded-lg truncate">
                            npm run build
                        </div>
                        <p class="text-[11px] text-slate-400">Tailwind ve JS varlıklarını derler.</p>
                    </div>

                    <div class="bg-slate-950 p-3.5 rounded-xl border border-slate-800 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold text-pink-400 uppercase tracking-wider">Kod Formatla (Pint)</span>
                            <button type="button" @click="copyText('vendor/bin/pint --format agent', 'cmd_pint')"
                                    class="px-2 py-0.5 rounded bg-pink-500/20 text-pink-300 hover:bg-pink-500 hover:text-white text-xs font-bold transition">
                                <span x-text="copiedKey === 'cmd_pint' ? '✓' : 'Kopyala'"></span>
                            </button>
                        </div>
                        <div class="font-mono text-xs text-pink-300 bg-slate-900/80 p-2 rounded-lg truncate">
                            vendor/bin/pint --format agent
                        </div>
                        <p class="text-[11px] text-slate-400">PHP kod standartlarını hizalar.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
