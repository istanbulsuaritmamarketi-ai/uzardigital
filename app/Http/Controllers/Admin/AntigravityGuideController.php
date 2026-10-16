<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;

class AntigravityGuideController extends Controller
{
    /**
     * Antigravity & Canlı Hafıza Sistemi — Tam Yönetim ve Komuta Kılavuzu
     */
    public function index()
    {
        // 1. Sihirli Sohbet Başlatıcı Cümleler
        $magicPrompts = [
            [
                'id' => 'resume',
                'title' => 'Kaldığın Yerden Devam Etmek',
                'icon' => 'fas fa-play-circle',
                'color' => 'indigo',
                'badge' => 'Günlük Rutin',
                'desc' => 'Yeni chat açtığında projeyi uzun uzun anlatmak yerine doğrudan bu kalıbı yapıştırın.',
                'command' => 'Projeye devam ediyoruz. AGENTS.md ve en son memory/ kayıtlarına bakarak nerede kaldığımızı söyle ve sıradaki adıma başlayalım.',
                'agent_action' => 'AGENTS.md ve memory/journal.md dosyalarını okur, en son tamamlanan adımı ve sıradaki hedefi özetleyip başlar.',
            ],
            [
                'id' => 'revive',
                'title' => 'Eski / Unutulmuş Projeyi Uyandırmak',
                'icon' => 'fas fa-bolt',
                'color' => 'amber',
                'badge' => 'Canlandırma',
                'desc' => 'Aylardır dokunulmamış veya dağınık bir projeye girildiğinde hafıza zırhını kurdurur.',
                'command' => "Bu projeyi canlandırıyoruz. Git geçmişini, son değiştirilen dosyaları ve TODO'ları tara. AGENTS.md kokpitini, memory/ klasörünü ve Masaüstü Gelişim Raporu'nu oluşturup karşılama özeti çıkar.",
                'agent_action' => 'Git loglarını, son değiştirilen dosyaları tarar; eksikse 3 ayaklı hafıza mimarisini sıfırdan kurar.',
            ],
            [
                'id' => 'start',
                'title' => 'Yeni Bir Projeye Başlamak',
                'icon' => 'fas fa-rocket',
                'color' => 'emerald',
                'badge' => 'Sıfırdan Başlatma',
                'desc' => 'Yeni bir web sitesi veya app başlatırken hafıza standartlarını ilk günden bağlar.',
                'command' => "Yeni bir projeye başlıyoruz. Çift katmanlı hafıza sistemini (AGENTS.md + memory/ klasörü) ve Masaüstü Gelişim Raporu'nu hemen başlat.",
                'agent_action' => "Proje yapısını kurar, kuralları AGENTS.md'ye yazar ve Masaüstü gelişim raporunu ilk günden bağlar.",
            ],
            [
                'id' => 'idea',
                'title' => 'Aklına Gelen Fikri Not Etmek',
                'icon' => 'fas fa-lightbulb',
                'color' => 'yellow',
                'badge' => 'Fikir Kumbarası',
                'desc' => 'Geliştirme yaparken aklınıza gelen parlak fikirlerin sohbeti saptırmadan kumbaraya atılmasını sağlar.',
                'command' => 'Şu fikri unutmamak için memory/ideas_backlog.md kumbarasına at ve Masaüstü raporuna ekle, biz mevcut işimize odaklanalım: [Fikrin Detayını Buraya Yazın]',
                'agent_action' => 'Sohbet bağlamını şişirmeden fikri arşive işler, masaüstü raporuna ekler ve mevcut işe kesintisiz devam eder.',
            ],
            [
                'id' => 'plan',
                'title' => 'Büyük Bir Özellik Ekletmek (/plan)',
                'icon' => 'fas fa-sitemap',
                'color' => 'blue',
                'badge' => 'Mimari Tasarım',
                'desc' => 'Hatasız, risk analizi yapılmış ve adım adım kontrol edilebilir kodlama öncesi planlama.',
                'command' => '/plan [Özellik Adı] modülünü tasarlayalım. Değişecek dosyaları, alternatifleri ve riskleri dök, onayımı almadan kod yazma.',
                'agent_action' => 'Körlemesine kod yazmaz; alternatif mimarileri, değişecek dosyaları ve potansiyel riskleri listeleyen plan çıkarır.',
            ],
            [
                'id' => 'goal',
                'title' => 'Gece Boyunca Otonom Çalıştırmak (/goal)',
                'icon' => 'fas fa-moon',
                'color' => 'purple',
                'badge' => 'Gece Otonom',
                'desc' => 'Siz uyurken veya başından ayrıldığınızda hedefe ulaşana kadar test edip durmadan çalışan mod.',
                'command' => '/goal [Hedef Detayı] işini tamamla, tüm linter ve test hatalarını sıfırla, sonucu Masaüstü raporuna aşama olarak kaydet.',
                'agent_action' => 'Her adımda kullanıcı onayı beklemez; döngüsel olarak kodlar, test eder, hataları çözer ve işi bitirince durur.',
            ],
            [
                'id' => 'audit',
                'title' => 'Kod Sağlığını & Metrikleri Denetle',
                'icon' => 'fas fa-stethoscope',
                'color' => 'rose',
                'badge' => 'QA & Sağlık',
                'desc' => 'Tüm rotaların, derleme hatalarının ve butonların sağlığını ölçüp AGENTS.md tablosunu günceller.',
                'command' => 'Projedeki tüm derleme, tip, API ve buton rotalarını denetle. Kod standartlarına göre metrik tablosunu güncelle.',
                'agent_action' => 'Site audit ve test komutlarını çalıştırır; kırık linkleri, 0 TL ürünleri veya hataları bulup raporlar.',
            ],
            [
                'id' => 'sync_report',
                'title' => 'Masaüstü Raporuna Aşama İşletmek',
                'icon' => 'fas fa-desktop',
                'color' => 'cyan',
                'badge' => 'Rapor Senkronu',
                'desc' => 'Tamamlanan adımların Yiğit Core Kokpiti ve Masaüstü raporuna yazılmasını garanti eder.',
                'command' => 'Tamamladığımız bu adımı C:\\Users\\yigit\\Desktop\\ dizinindeki ilgili *_GELISIM_RAPORU.md dosyasına yeni aşama olarak işle ve Son Güncelleme zaman damgasını yenile.',
                'agent_action' => 'Masaüstündeki .md rapor dosyasını açar, zaman tünelinin en tepesine yeni aşamayı ekler ve sürümü günceller.',
            ],
        ];

        // 2. Antigravity Slash (/) Komutları Sözlüğü
        $slashCommands = [
            [
                'command' => '/plan',
                'title' => 'Mimari Planlama & Risk Analizi',
                'icon' => 'fas fa-map',
                'badge' => 'Tasarım & Plan',
                'color' => 'blue',
                'desc' => 'Karmaşık bir işe girişmeden önce körü körüne kod yazmayı engeller. Değişecek dosyaları, alternatif çözümleri ve riskleri adım adım döker.',
                'when_to_use' => 'Yeni bir veritabanı tablosu, ödeme sistemi, bildirim motoru veya büyük bir refactor yaparken.',
                'example' => '/plan Kütüphane canlı doluluk ve priz radarı modülü yapalım',
            ],
            [
                'command' => '/teamwork-preview',
                'title' => 'Çoklu Ajan Takımı (Multi-Agent Squad)',
                'icon' => 'fas fa-users-cog',
                'badge' => 'Paralel Takım',
                'color' => 'purple',
                'desc' => 'Tek bir ajan yerine arkada uzmanlaşmış bir yazılım ekibini (Araştırmacı, Mimar, Geliştirici, Testçi, Noter) paralel devreye sokar.',
                'when_to_use' => 'Geniş kapsamlı, hem araştırma hem backend hem frontend hem de test gerektiren büyük işlerde.',
                'example' => '/teamwork-preview Google Play Store release hazırlığı ve DNS yapılandırmasını takımla bölüşün',
            ],
            [
                'command' => '/boost',
                'title' => 'Derin Akıl & Stratejik Düşünme Modu',
                'icon' => 'fas fa-brain',
                'badge' => 'Maksimum Reasoning',
                'color' => 'amber',
                'desc' => 'Ajanın akıl yürütme (reasoning) kapasitesini en üst seviyeye çıkarır. Çok boyutlu düşünür, alternatif senaryoları simüle eder.',
                'when_to_use' => 'Çözülemeyen karmaşık bir bug olduğunda, algoritma tasarımında veya iş modeli/büyüme stratejisi tartışırken.',
                'example' => '/boost Öğrenci 2. el pazarında dolandırıcılığı sıfıra indirecek en güvenli mimariyi tasarla',
            ],
            [
                'command' => '/goal',
                'title' => 'Kesintisiz Otonom Görev (Uzun Soluklu)',
                'icon' => 'fas fa-bullseye',
                'badge' => 'Otonom Loop',
                'color' => 'emerald',
                'desc' => 'Ajan her adımda kullanıcıya soru sormaz. Belirlenen nihai hedefe ulaşana kadar test eder, hata varsa düzeltir ve işi bitirene kadar durmaz.',
                'when_to_use' => 'Uzun sürecek test yazımlarında, büyük kütüphane yükseltmelerinde veya gece iş bırakırken.',
                'example' => '/goal Frontenddeki tüm ESLint uyarılarını sıfırla ve build al',
            ],
            [
                'command' => '/grill-me',
                'title' => 'İnteraktif Tasarım Mülakatı (Ters Soru Modu)',
                'icon' => 'fas fa-comments',
                'badge' => 'Soru & Mülakat',
                'color' => 'rose',
                'desc' => 'Ajan hemen kodlamaya geçmez; tasarımınızdaki açıkları ve belirsizlikleri bulmak için sizi bir CTO gibi soru yağmuruna tutar.',
                'when_to_use' => 'Kafanızda bir fikir var ama teknik detayları tam netleştiremediğinizde.',
                'example' => '/grill-me Kampüs içi ring otobüsü takip sistemi kurmak istiyorum, beni mülakata al',
            ],
            [
                'command' => '/learn',
                'title' => 'Kalıcı Davranış & Kural Öğrenme',
                'icon' => 'fas fa-graduation-cap',
                'badge' => 'Kalıcı Hafıza',
                'color' => 'indigo',
                'desc' => 'Çözülen zor bir hatayı ya da özel kodlama tercihlerinizi ajanın kalıcı olarak öğrenmesini ve bir daha unutmamasını sağlar.',
                'when_to_use' => '"Bundan sonra her zaman şu fonksiyonu veya stili kullanacaksın" dendiğinde.',
                'example' => '/learn İTÜ menülerinde et ayrımı yaparken dürüm ve kebap türevlerini de her zaman et say',
            ],
            [
                'command' => '/browser',
                'title' => 'Canlı Web Gezintisi & Görsel Test',
                'icon' => 'fas fa-globe',
                'badge' => 'Web Tarama',
                'color' => 'sky',
                'desc' => 'İnternette canlı arama yapar, kütüphane dokümanı okur, web sitelerini kullanıcı gözünden açıp inceler.',
                'when_to_use' => 'Canlı bir sitenin API endpointini incelerken veya deploy edilen web sayfasını test ederken.',
                'example' => '/browser SKS İTÜ yemekhane resmi sayfasını açıp güncel haftalık tabloyu oku',
            ],
            [
                'command' => '/schedule',
                'title' => 'Zamanlayıcı & Arka Plan Cron Görevi',
                'icon' => 'fas fa-clock',
                'badge' => 'Otomasyon & Cron',
                'color' => 'slate',
                'desc' => 'Belirli aralıklarla (örneğin her 30 dakikada bir) bir görevi kontrol etmesini veya belirli bir süre sonra hatırlatmasını sağlar.',
                'when_to_use' => 'Periyodik sunucu sağlık kontrollerinde veya uzun derleme süreçlerinin takibinde.',
                'example' => '/schedule Her 10 dakikada bir kuyruk çalışanlarını denetle',
            ],
        ];

        // 3. Projelerdeki Canlı Hafıza Durumu (AGENTS.md, memory/, Desktop Report)
        $desktopPath = 'C:\\Users\\yigit\\Desktop';
        $desktopFiles = File::isDirectory($desktopPath) ? File::files($desktopPath) : [];

        $definedProjects = [
            [
                'id' => 'yigit_core',
                'folder' => 'yigit-core',
                'name' => 'Yiğit Core (Master Omurga)',
                'path' => 'C:\\laragon\\www\\yigit-core',
                'alt_paths' => ['C:\\yigit-core'],
                'desktop_report' => 'YIGIT_CORE_GELISIM_RAPORU.md',
            ],
            [
                'id' => 'cicek_evi',
                'folder' => 'istanbul-cicek-evi',
                'name' => 'İstanbul Çiçek Evi',
                'path' => 'C:\\laragon\\www\\istanbul-cicek-evi',
                'alt_paths' => ['C:\\laragon\\www\\Yenicicek', 'C:\\Users\\yigit\\Desktop\\Projelerim\\Çİçek sitesi'],
                'desktop_report' => 'ISTANBUL_CICEK_EVI_GELISIM_RAPORU.md',
            ],
            [
                'id' => 'petek',
                'folder' => 'petek',
                'name' => 'İTÜ Petek (Mobil Platform)',
                'path' => 'C:\\laragon\\www\\petek',
                'alt_paths' => ['C:\\PETEK', 'C:\\Users\\yigit\\Desktop\\Projelerim\\PETEK - uygulama'],
                'desktop_report' => 'PETEK_GELISIM_RAPORU.md',
            ],
            [
                'id' => 'su_aritma',
                'folder' => 'su-aritma-market',
                'name' => 'İstanbul Su Arıtma Marketi',
                'path' => 'C:\\laragon\\www\\su-aritma-market',
                'alt_paths' => ['C:\\su', 'C:\\Users\\yigit\\Desktop\\Projelerim\\Arıtma dosyaları'],
                'desktop_report' => 'ISTANBUL_SU_ARITMA_MARKETI_GELISIM_RAPORU.md',
            ],
            [
                'id' => 'academic_mobile',
                'folder' => 'academic-mobile',
                'name' => 'Yiğit Sınav & Ders Tekrar (Mobil & Masaüstü)',
                'path' => 'C:\\academic-mobile',
                'alt_paths' => ['C:\\Users\\yigit\\Desktop\\Projelerim\\Yiğit Ders Uygulaması'],
                'desktop_report' => 'YIGIT_DERS_UYGULAMASI_GELISIM_RAPORU.md',
            ],
            [
                'id' => 'reform_insaat',
                'folder' => 'reform-insaat',
                'name' => 'Reform Mühendislik & İnşaat',
                'path' => 'C:\\laragon\\www\\reform-insaat',
                'alt_paths' => ['C:\\Users\\yigit\\Desktop\\Projelerim\\İnşaat sitesi (Reform Mühendislik)'],
                'desktop_report' => 'REFORM_MUHENDISLIK_GELISIM_RAPORU.md',
            ],
            [
                'id' => 'yenicicek',
                'folder' => 'Yenicicek',
                'name' => 'Yeniçiçek (Hediye E-Ticaret)',
                'path' => 'C:\\laragon\\www\\Yenicicek',
                'alt_paths' => ['C:\\laragon\\www\\istanbul-cicek-evi'],
                'desktop_report' => 'YENICICEK_GELISIM_RAPORU.md',
            ],
        ];

        // Ayrıca C:\laragon\www içinde olup yukarıda olmayanları da dinamik ekle
        $laragonPath = 'C:\\laragon\\www';
        $processedFolders = collect($definedProjects)->pluck('folder')->map(fn ($f) => strtolower($f))->toArray();
        $allProjects = $definedProjects;

        if (File::isDirectory($laragonPath)) {
            $dirs = File::directories($laragonPath);
            foreach ($dirs as $dir) {
                $folder = basename($dir);
                if (in_array(strtolower($folder), ['html', 'default', 'phpmyadmin', 'logs', 'tmp'])) {
                    continue;
                }
                if (in_array(strtolower($folder), $processedFolders)) {
                    continue;
                }
                $allProjects[] = [
                    'id' => str_replace('-', '_', strtolower($folder)),
                    'folder' => $folder,
                    'name' => ucwords(str_replace(['-', '_'], ' ', $folder)),
                    'path' => $dir,
                    'alt_paths' => [],
                    'desktop_report' => null,
                ];
            }
        }

        $projectsStatus = [];
        foreach ($allProjects as $proj) {
            $pathsToCheck = array_merge([$proj['path']], $proj['alt_paths'] ?? []);

            // 1. AGENTS.md Kontrolü (Ana yol veya alternatif yollar)
            $hasAgents = false;
            foreach ($pathsToCheck as $p) {
                if (File::exists($p.DIRECTORY_SEPARATOR.'AGENTS.md')) {
                    $hasAgents = true;
                    break;
                }
            }

            // 2. memory/ Klasörü veya MEMORY.md Kontrolü
            $hasMemory = false;
            foreach ($pathsToCheck as $p) {
                if (File::isDirectory($p.DIRECTORY_SEPARATOR.'memory') || File::exists($p.DIRECTORY_SEPARATOR.'MEMORY.md')) {
                    $hasMemory = true;
                    break;
                }
            }

            // 3. Masaüstü Raporu Kontrolü
            $hasDesktopReport = false;
            if (! empty($proj['desktop_report']) && File::exists($desktopPath.DIRECTORY_SEPARATOR.$proj['desktop_report'])) {
                $hasDesktopReport = true;
            } else {
                foreach ($desktopFiles as $df) {
                    $fn = strtolower($df->getFilename());
                    $cleanFolder = str_replace('-', '_', strtolower($proj['folder']));
                    if (str_ends_with($fn, '_gelisim_raporu.md') && (str_contains($fn, $cleanFolder) || str_contains($fn, str_replace('_', '', $cleanFolder)))) {
                        $hasDesktopReport = true;
                        break;
                    }
                }
            }

            $score = ($hasAgents ? 35 : 0) + ($hasMemory ? 35 : 0) + ($hasDesktopReport ? 30 : 0);

            $projectsStatus[] = [
                'folder' => $proj['folder'],
                'name' => $proj['name'],
                'path' => $proj['path'],
                'has_agents' => $hasAgents,
                'has_memory' => $hasMemory,
                'has_desktop_report' => $hasDesktopReport,
                'memory_score' => $score,
            ];
        }

        return view('admin.antigravity_guide.index', compact(
            'magicPrompts',
            'slashCommands',
            'projectsStatus'
        ));
    }
}
