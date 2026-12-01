<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UzarDigitalSeeder extends Seeder
{
    public function run(): void
    {
        // 0. VARSAYILAN STÜDYO YÖNETİCİSİ
        User::firstOrCreate(
            ['email' => 'admin@uzardigital.com'],
            [
                'name' => 'Uzar Digital Admin',
                'phone' => '02129094210',
                'password' => Hash::make('Uzar2026!'),
                'role' => 'superadmin',
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        // 1. KURUMSAL AYARLAR
        $settings = [
            'site_name' => 'Uzar Digital',
            'phone' => '0212 909 42 10',
            'whatsapp' => '905321112233',
            'email' => 'info@uzardigital.com',
            'address' => 'Büyükdere Cad. No:199, Levent, Şişli / İstanbul',
            'hero_title' => 'Mobil Oyun, Uygulama ve İleri Düzey Yazılım Çözümleri',
            'hero_subtitle' => 'Mobil oyun, mobil uygulama ve kurumsal yazılım geliştirme; profesyonel sosyal medya yönetimi ve yüksek ROAS odaklı Meta & Google Ads reklam stratejileri.',
            'hero_badge' => 'Yeni Nesil Teknoloji & Oyun Stüdyosu',
            'top_bar_text' => 'Uzar Digital — Mobil Oyun, Uygulama, Yazılım, Sosyal Medya Yönetimi & Meta Ads',
            'footer_about' => 'Uzar Digital; mobil oyun & mobil uygulama geliştirme, kurumsal web yazılımları, profesyonel sosyal medya yönetimi ve yüksek performanslı Meta & Google Ads reklamcılığı alanında uçtan uca dijital çözümler sunan yeni nesil teknoloji stüdyosudur.',
            'google_ads_id' => 'AW-307666873',
            'seo_title' => 'Uzar Digital | Mobil Oyun, Uygulama, Sosyal Medya & Meta Ads',
            'seo_description' => 'Uzar Digital; mobil oyun ve uygulama geliştirme, kurumsal yazılım, sosyal medya yönetimi ve Meta (Instagram/Facebook) & Google Ads performans reklamcılığı stüdyosudur.',
            'seo_keywords' => 'mobil oyun yapımı, mobil uygulama geliştirme, sosyal medya yönetimi, meta ads, facebook reklamları, instagram reklamları, google ads, kurumsal yazılım, roas optimizasyonu',
            'seo_footer_tags' => 'mobil oyun geliştirme, mobil uygulama yapımı, sosyal medya yönetimi, meta ads, instagram reklamları, facebook reklamları, google ads, unity oyun, flutter, kurumsal web yazılımı, roas optimizasyonu, tiktok ads',
            'theme_preset' => 'indigo',
        ];

        foreach ($settings as $key => $val) {
            Setting::updateOrCreate(['key' => $key], ['value' => $val]);
        }

        // 2. KATEGORİLER
        $categories = [
            [
                'name' => 'Mobil Oyun Geliştirme',
                'slug' => 'mobil-oyun-gelistirme',
                'description' => 'Unity oyun motoru ve C# ile iOS ve Android platformları için 2D/3D mobil oyun yapımı.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Mobil Uygulama Geliştirme',
                'slug' => 'mobil-uygulama-gelistirme',
                'description' => 'Flutter, React Native, Swift ve Kotlin ile native performanslı mobil uygulamalar.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Web & Kurumsal Yazılım',
                'slug' => 'web-ve-kurumsal-yazilim',
                'description' => 'Modern mimarilerle ölçeklenebilir web siteleri, SaaS portalları ve kurumsal yönetim sistemleri.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'UI/UX & Oyun Tasarımı',
                'slug' => 'ui-ux-ve-oyun-tasarimi',
                'description' => 'Kullanıcı odaklı dijital ürün arayüzleri, wireframe, prototipleme ve oyun mekanik tasarımı.',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Sosyal Medya Yönetimi & Meta Ads',
                'slug' => 'sosyal-medya-ve-meta-ads',
                'description' => 'Meta (Instagram & Facebook), TikTok ve Google Ads ile hedef kitle analizi, ROAS optimizasyonu ve profesyonel sosyal medya yönetimi.',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 3. PROJELER (PORTFÖY — CANLI REFERANSLAR & ÜRÜNLER)
        $placeholderSlugs = [
            'cyber-siege-tactical-defense',
            'pulsetrack-kurumsal-saglik-mobil-platformu',
            'finvantage-b2b-finansal-analitik-saas',
            'neon-drift-legends',
            'corelogistics-gercek-zamanli-filo-yonetimi',
            'edusphere-gamified-ogrenme-platformu',
        ];
        Project::whereIn('slug', $placeholderSlugs)->delete();

        $projects = [
            [
                'title' => 'PETEK (İTÜ Kovan) — Kampüs Süper Uygulaması & Sosyal Ağı',
                'slug' => 'petek-itu-kovan-kampus-platformu',
                'category' => 'Mobil Uygulama & Web',
                'location' => 'itupetek.com.tr',
                'status' => 'Tamamlandı (Yayında)',
                'featured_image' => 'images/projects/petek-itu-kovan-logo.png',
                'summary' => 'İTÜ öğrencileri için geliştirilmiş; hibrit sosyal akış, dikey Reels video, canlı yemekhane menüsü, kampüs radarı, ring takip ve akademi modüllerini barındıran iOS, Android ve Web platformu.',
                'description' => "PETEK (İTÜ Kovan), İstanbul Teknik Üniversitesi öğrencilerinin kampüs yaşamını tek noktada toplayan, React Native / Expo tabanlı mobil uygulama ve Web SPA ekosistemidir.\n\nÖne Çıkan Modüller ve Mühendislik Detayları:\n• Akış & İTÜ Reels: Son 24-48 saat etkileşim ağırlıklı hibrit akış algoritması, başa sabitleme, dikey swipe Reels video oynatıcı, @mention etiketlemeli thread yanıtları ve birebir anlık mesajlaşma (DM).\n• Kampüs Radarı & Canlı Yemekhane: Mustafa İnan Kütüphanesi kat/salon radarı, GPS Geofence kampüs varlık doğrulaması, 140ms paralel BİDB/SKS yemekhane crawler'ı, kalori değerleri ve öğrenci puanlama sistemi.\n• İTÜ Ring & Akademi: Kampüs ring servis saatleri, 16 Fakülte 50+ bölüm senkronu, hoca değerlendirme, haftalık ders programı ve Odak Odaları (Focus Timer).\n• Kulüp Hesapları & Yerel Widget: Tek tıkla kulüp hesabına geçiş, Google Play Store (.aab) derlemesi ve gerçek Android 4x2 ana ekran widget'ı (PetekSmartWidgetProvider).\n• Güvenlik & Moderasyon: @itu.edu.tr 6 haneli e-posta PIN doğrulama, rol bazlı yetkilendirme (RBAC) ve çok katmanlı Arı Muhafız NSFW/argo filtreleme kalkanı.",
                'specifications' => [
                    'Platform' => 'iOS, Android (.aab) & Web SPA',
                    'Teknoloji' => 'React Native, Expo Router, TypeScript',
                    'Backend & API' => 'Laravel Sanctum REST API',
                    'Kampüs Radarı' => 'Yemekhane Crawler (140ms), Kütüphane, Ring',
                    'Yerel Donanım' => 'Android 4x2 AppWidget & GPS Geofence',
                    'Güvenlik' => 'Arı Muhafız Moderasyon + @itu.edu.tr PIN',
                ],
                'client' => 'Uzar Digital (Öz Proje)',
                'sort_order' => 1,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Deste Çiçekçilik — Özel Buket Tasarım & Online Sipariş Platformu',
                'slug' => 'aksaray-deste-cicekcilik-e-ticaret',
                'category' => 'E-Ticaret & Yazılım',
                'location' => 'aksaraydestecicekcilik.com',
                'status' => 'Tamamlandı (Yayında)',
                'featured_image' => 'images/projects/deste-cicekcilik-logo.png',
                'summary' => '"Kendi Buketini Tasarla" sihirbazı, yola çıkmadan önce WhatsApp fotoğraf onaylı Atölye/Usta ekranı, AI kart notu asistanı ve PayTR 3D Secure ödeme altyapısına sahip çiçek e-ticaret sistemi.',
                'description' => "Deste Çiçekçilik için Aksaray içi aynı gün hızlı teslimat ve uçtan uca atölye operasyonunu dijitalleştiren özel e-ticaret platformudur.\n\nÖne Çıkan Modüller ve Özellikler:\n• Kendi Buketini Tasarla Sihirbazı: Müşterilerin gül, orkide, ambalaj ve ek ürünleri seçerek anlık görsel ve fiyatla kendi buketini oluşturduğu interaktif modül.\n• Atölye (Usta KDS) & WhatsApp Ön Onayı: Ödemesi tamamlanan siparişlerin düştüğü atölye hazırlama sırası; kurye yola çıkmadan önce hazırlanan buketin fotoğrafını müşteriye WhatsApp üzerinden onaylatma akışı.\n• AI Kart Notu & Dijital Kart: Yapay zeka destekli özel çiçek notu öneri asistanı ve QR / dijital hediye kartı modülü.\n• Ödeme & Bildirim Otomasyonu: Tutar doğrulamalı PayTR 3D Secure Sanal POS, kapıda ödeme, Netgsm REST v2 SMS otomasyonu ve WhatsApp bildirimleri.\n• Yönetim Araçları: Mahalle bazlı dinamik kurye ücreti, teslimat saat dilimleri, toplu fiyat/kampanya yönetimi ve Feature Flag kontrolü.",
                'specifications' => [
                    'Platform' => 'Web & Mobil E-Ticaret',
                    'Teknoloji' => 'Laravel, Tailwind CSS, Alpine.js',
                    'Ödeme' => 'PayTR 3D Secure, Havale & Kapıda Ödeme',
                    'Özel Modüller' => 'Buket Tasarla, Usta KDS, AI Kart Notu',
                    'Entegrasyon' => 'Netgsm REST v2 SMS & WhatsApp API',
                    'SEO & Hız' => 'Otomatik WebP + Schema.org JSON-LD',
                ],
                'client' => 'Deste Çiçekçilik (Aksaray)',
                'sort_order' => 2,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'İstanbul Su Arıtma Marketi — E-Ticaret, Arimo AI & Servis CRM',
                'slug' => 'istanbul-su-aritma-marketi-platformu',
                'category' => 'E-Ticaret & Yazılım',
                'location' => 'istanbulsuaritmamarketi.com',
                'status' => 'Tamamlandı (Yayında)',
                'featured_image' => 'images/projects/istanbul-su-aritma-marketi-logo.jpg',
                'summary' => 'Arimo AI cihaz danışmanı, 3 soruda cihaz bulucu sihirbazı, damacana tasarruf hesaplayıcı, 39 ilçe yerel SEO sayfaları ve periyodik filtre bakım CRM\'i içeren yüksek dönüşümlü platform.',
                'description' => "İstanbul Su Arıtma Marketi (İSAM) için geliştirilen; günlük teknik servis operasyonu ile online cihaz/filtre satışını birleştiren tam teşekküllü Laravel e-ticaret ve CRM platformudur.\n\nÖne Çıkan Modüller ve Mühendislik Detayları:\n• Dönüşüm & Etkileşim Araçları: Arimo AI akıllı cihaz tavsiye asistanı, 3 Soruda Doğru Model sihirbazı, Damacana vs Arıtma yıllık amortisman hesaplayıcı, Marka/Filtre bulucu ve promosyon hediye motoru.\n• Hızlı Sipariş & Ödeme Hattı: Kayıtsız tek tık sipariş akışı, PayTR 3D Secure iFrame Sanal POS, kapıda nakit/POS tahsilat ve canlı Sipariş Takip (/siparis-takip) ekranı.\n• Periyodik Bakım CRM: 6 ve 12 aylık filtre değişim sayaçları, randevulu ücretsiz montaj takvimi ve tek tıkla WhatsApp bakım hatırlatma tetikleyicisi.\n• Yerel SEO & Performans: İstanbul'un 39 ilçesine özel iniş sayfaları, Google Merchant Center XML feed, OAI-AdsBot/ChatGPT uyumlu robots.txt, GTM & Google Ads dönüşüm pikseli, WebP optimizasyonu (Mobil PageSpeed 96/100, SEO 100/100) ve Cloudflare Edge Cache.",
                'specifications' => [
                    'Platform' => 'Web E-Ticaret + Servis CRM',
                    'Teknoloji' => 'Laravel 12, Tailwind CSS v4, Alpine.js, Vite',
                    'Ödeme' => 'PayTR iFrame 3D Secure & Kapıda POS',
                    'AI & Dönüşüm' => 'Arimo AI, Tasarruf Hesaplayıcı, Sihirbaz',
                    'SEO & Performans' => '39 İlçe SEO, PageSpeed 96/100, WebP',
                    'Hukuk & Takip' => '6698 KVKK Rıza Kütüğü & Google Ads',
                ],
                'client' => 'İstanbul Su Arıtma Marketi',
                'sort_order' => 3,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'TazeBuketler.com — 81 İl Çiçek E-Ticaret & Atölye Sistemi',
                'slug' => 'tazebuketler-e-ticaret-platformu',
                'category' => 'E-Ticaret & Yazılım',
                'location' => 'tazebuketler.com',
                'status' => 'Tamamlandı (Yayında)',
                'featured_image' => 'images/projects/tazebuketler-logo.png',
                'summary' => 'Türkiye\'nin 81 il ve 974 ilçesine dinamik teslimat motoru, Kendi Buketini Oluştur sihirbazı, 8 bölmeli A4 teslimat fişi ve Google Yorum senkronizasyonlu yeni nesil çiçek e-ticaret sitesi.',
                'description' => "TazeBuketler.com için marka kimliğinden 81 il teslimat lojistiğine kadar uçtan uca geliştirilmiş çiçek & hediye e-ticaret sistemidir.\n\nÖne Çıkan Modüller ve Özellikler:\n• 81 İl / 974 İlçe Teslimat Motoru: İl-ilçe hiyerarşili dinamik adres ve kurye teslimat saat dilimi seçimi (Bugün / Yarın / İleri Tarih 4 zaman dilimi).\n• Kendi Buketini Oluştur & Stüdyo Katalog: Müşteri tarafından özelleştirilebilir buket tasarımı, canlı vitrin kartları ve sipariş takip ekranı.\n• Atölye & Yazdırma Otomasyonu: Usta hazırlama sırası (Workshop) ve çiçekçilere özel 8 bölmeli A4/termal sipariş & kart notu fişi.\n• AI İçerik & Google Yorum Senkronu: Yapay zeka ürün/blog içerik üreteci, Google Places yorum senkronizasyonu, toplu fiyatlandırma, PayTR sanal POS ve 419 CSRF oturum zırhı.",
                'specifications' => [
                    'Platform' => 'Web E-Ticaret (Multi-Region)',
                    'Teknoloji' => 'PHP 8.4, Laravel, Tailwind CSS v4, Alpine.js',
                    'Teslimat Ağı' => '81 İl & 974 İlçe + 4 Saat Dilimi',
                    'Özel Modüller' => 'Kendi Buketini Oluştur, 8 Bölmeli A4 Fiş',
                    'Otomasyon' => 'Google Yorum Sync, AI Ürün/Blog Yazarı',
                    'Güvenlik' => 'PayTR Sanal POS & 7 Günlük CSRF Zırhı',
                ],
                'client' => 'TazeBuketler.com',
                'sort_order' => 4,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'İstanbul Çiçek Evi — Çiçek & Orkide E-Ticaret Vitrini',
                'slug' => 'istanbul-cicek-evi-e-ticaret',
                'category' => 'E-Ticaret & Yazılım',
                'location' => 'istanbulcicekevi.com',
                'status' => 'Tamamlandı (Yayında)',
                'featured_image' => 'images/projects/istanbul-cicek-evi-logo.png',
                'summary' => 'Özgün altın sonsuzluk & papatya logosu, dinamik kampanya bannerları, İstanbul 39 ilçe teslimat saat dilimi ve toplu fiyat yönetim paneliyle butik çiçek e-ticaret sitesi.',
                'description' => "İstanbul Çiçek Evi için gül buketleri, orkide & saksı bitkileri ve açılış/düğün çelenklerine özel tasarlanmış e-ticaret platformudur.\n\nÖne Çıkan Özellikler ve Teknik Mimari:\n• Özel Vitrin & Kampanya Bannerları: Bugün Fiyatı Düşenler, En Trend Orkide & Saksı Bitkileri ve Açılış & Düğün Çelengi için yüksek dönüşümlü vitrin kartları ve mobil 2'li ürün ızgarası.\n• 39 İlçe Teslimat & Kurye Motoru: İlçe bazlı teslimat ücreti, saat dilimi seçimi ve özel aranjmanlar için tek tıkla WhatsApp destek entegrasyonu.\n• Ödeme & Toplu Yönetim: PayTR 3D Secure iFrame sanal POS, tüm kataloğa tek tıkla % veya TL bazlı toplu zam/indirim paneli (/admin/pricing/bulk) ve 6698 KVKK / Mesafeli Satış sözleşmesi yönetimi.",
                'specifications' => [
                    'Platform' => 'Web & Mobil E-Ticaret',
                    'Teknoloji' => 'Laravel 12, Tailwind CSS v4, Alpine.js',
                    'Marka Kimliği' => 'Özel Altın Sonsuzluk Logo & Gül Teması',
                    'Lojistik' => 'İstanbul 39 İlçe Saat Dilimi & Kurye Ücreti',
                    'Admin Araçları' => 'Toplu Fiyat/İndirim & Sipariş Takip CRM',
                    'Ödeme' => 'PayTR 3D Secure iFrame & Kapıda Ödeme',
                ],
                'client' => 'İstanbul Çiçek Evi',
                'sort_order' => 5,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Onur İnşaat Gayrimenkul — Kurumsal Müteahhitlik & Proje Vitrini',
                'slug' => 'onur-insaat-gayrimenkul-kurumsal-web',
                'category' => 'Kurumsal Web',
                'location' => 'onurinsaatgayrimenkul.com.tr',
                'status' => 'Tamamlandı (Yayında)',
                'featured_image' => 'images/projects/onur-insaat-gayrimenkul-logo.jpg',
                'summary' => 'İnşaat, müteahhitlik ve gayrimenkul yatırımları için özel altın/antrasit kurumsal kimlik, tam ekran şantiye arka planlı vitrin ve konum odaklı iletişim altyapısı.',
                'description' => "Onur İnşaat Gayrimenkul için geliştirilen, firmanın saha gücünü ve güvenilir müteahhitlik kimliğini öne çıkaran kurumsal tanıtım web sitesidir.\n\nÖne Çıkan Özellikler:\n• Kurumsal Görsel Kimlik: Şantiye ve mimari görsellerle bütünleşen tam ekran hero vitrini, özel altın-siyah kurumsal logo entegrasyonu ve modern tipografi.\n• Temel Sayfa Mimarisi: Hızlı gezinme menüsü (Ana Sayfa, Hakkımızda, İletişim), firma tanıtımı, proje ve hizmet tanıtım alanları.\n• Yerel SEO & Mobil Uyum: İstanbul konum meta etiketleri (ICBM / geo.position), doğrudan arama telefon bağlantısı ve tüm ekran boyutlarına duyarlı responsive yapı.",
                'specifications' => [
                    'Platform' => 'Kurumsal Web Sitesi',
                    'Sektör' => 'İnşaat, Müteahhitlik & Gayrimenkul',
                    'Konum' => 'Silivri / İstanbul',
                    'Özellikler' => 'Tam Ekran Şantiye Hero & Kurumsal Logo',
                    'SEO' => 'Yerel Geo-Meta & Kanonik URL Yapısı',
                    'Durum' => 'Canlı Yayında (HTTPS)',
                ],
                'client' => 'Onur İnşaat Gayrimenkul',
                'sort_order' => 6,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'ÇiçekçiBiziz — Türkiye Geneli Çiçek & Çikolata E-Ticaret Sitesi',
                'slug' => 'cicekcibiziz-e-ticaret-platformu',
                'category' => 'E-Ticaret & Yazılım',
                'location' => 'cicekcibiziz.com.tr',
                'status' => 'Tamamlandı (Yayında)',
                'featured_image' => 'images/projects/cicekcibiziz-logo.png',
                'summary' => 'Mega menülü çoklu kategori yapısı (Gönderime Göre, Çeşide Göre, Çikolata & Peluş, Sepet Çiçekleri), canlı ürün arama ve sepet/sipariş takip akışına sahip online çiçek mağazası.',
                'description' => "Türkiye geneli online çiçek, orkide, sepet çiçeği ve çikolata/peluş gönderimi sunan ÇiçekçiBiziz e-ticaret platformudur.\n\nÖne Çıkan Özellikler:\n• Akıllı Mega Menü Kategorizasyonu: Gönderim amacına göre, çiçek çeşidine göre, hazırlanış şekline göre (Sepet Çiçekleri, Ayaklı Sepet), Çikolata/Peluş ve özel günlere göre hızlı erişim menüsü.\n• Hızlı Arama & Vitrin Kartları: Kategori ve ürün içinde anlık arama çubuğu, net TL fiyat/kuruş gösterimi ve yüksek çözünürlüklü beyaz fonlu ürün kartları.\n• Sipariş & Teslimat Ağı: Türkiye geneli çok bölgeli gönderim kapsamı, sepet yönetimi ve anlık sipariş takip sayfası.",
                'specifications' => [
                    'Platform' => 'Web E-Ticaret Platformu',
                    'Kapsam' => 'Türkiye Geneli Çok Bölgeli Teslimat',
                    'Katalog' => 'Çiçek, Orkide, Ayaklı Sepet, Çikolata & Peluş',
                    'Navigasyon' => '5 Başlıklı Mega Menü & Canlı Arama',
                    'Dönüşüm' => 'Sepet Yönetimi & Sipariş Takip Akışı',
                ],
                'client' => 'ÇiçekçiBiziz',
                'sort_order' => 7,
                'is_featured' => true,
                'is_active' => true,
            ],
        ];

        foreach ($projects as $proj) {
            Project::updateOrCreate(['slug' => $proj['slug']], $proj);
        }

        // 4. STATİK & HUKUKİ SAYFALAR
        $pages = [
            [
                'title' => '6698 KVKK Aydınlatma Metni',
                'slug' => 'kvkk-aydinlatma-metni',
                'content' => "<p><strong>UZAR DİGİTAL KİŞİSEL VERİLERİN KORUNMASI VE İŞLENMESİ AYDINLATMA METNİ</strong></p><p>Uzar Digital olarak, 6698 sayılı Kişisel Verilerin Korunması Kanunu ('KVKK') uyarınca, veri sorumlusu sıfatıyla, ticari ve kurumsal ilişkilerimiz kapsamında kişisel verilerinizin güvenliğine azami önem vermekteyiz.</p><p><strong>1. Kişisel Verilerin İşlenme Amacı:</strong> Toplanan kişisel verileriniz (Ad, Soyad, Telefon, E-Posta, Şirket Bilgileri), teklif hazırlama, yazılım geliştirme sözleşmelerinin ifası, teknik destek ve yasal yükümlülüklerin yerine getirilmesi amacıyla işlenmektedir.</p><p><strong>2. Verilerin Aktarılması:</strong> Kişisel verileriniz, kanunen yetkili kamu kurum ve kuruluşları dışında hiçbir üçüncü tarafla ticari amaçla paylaşılmaz.</p><p><strong>3. Haklarınız:</strong> KVKK'nın 11. maddesi uyarınca dilediğiniz zaman info@uzardigital.com adresine yazılı başvuruda bulunarak verilerinizin silinmesini veya güncellenmesini talep edebilirsiniz.</p>",
                'is_active' => true,
            ],
            [
                'title' => 'Gizlilik & Çerez Politikası',
                'slug' => 'gizlilik-ve-cerez-politikasi',
                'content' => '<p><strong>UZAR DİGİTAL GİZLİLİK VE ÇEREZ POLİTİKASI</strong></p><p>Bu metin, uzardigital.com web sitemizi ziyaret ettiğinizde gizliliğinizin nasıl korunduğunu ve çerezlerin (cookies) nasıl kullanıldığını açıklamaktadır.</p><p><strong>Çerez Kullanımı:</strong> Sitemizde yalnızca oturum yönetimi, güvenli form gönderimi ve anonim trafik analitiği için zorunlu ve performans çerezleri kullanılmaktadır. Tarayıcı ayarlarınızdan çerez tercihlerinizi dilediğiniz an değiştirebilirsiniz.</p><p>Verileriniz hiçbir surette üçüncü taraf reklam ağlarıyla izinsiz paylaşılmaz.</p>',
                'is_active' => true,
            ],
            [
                'title' => 'Hakkımızda',
                'slug' => 'hakkimizda',
                'content' => '<p><strong>UZAR DIGITAL — YENİ NESİL TEKNOLOJİ, OYUN VE PERFORMANS PAZARLAMA STÜDYOSU</strong></p><p>Uzar Digital; mobil oyun geliştirme, iOS & Android mobil uygulama yapımı, kurumsal web/SaaS yazılım çözümleri, profesyonel sosyal medya yönetimi ve Meta & Google Ads performans reklamcılığı yürüten İstanbul merkezli bağımsız bir teknoloji stüdyosudur.</p><p><strong>Vizyonumuz:</strong> Fikirleri sadece çalışan kodlara değil, global pazarda ses getiren, milyonlarca kullanıcıya ve yüksek satış dönüşümüne ulaşan sürdürülebilir dijital ekosistemlere dönüştürmek.</p><p><strong>Çalışma Metodolojimiz:</strong> Çevik (Agile/Scrum) proje yönetimi ile şeffaf sprintler, düzenli canlı demo sunumları, şeffaf reklam metrikleri (ROAS/CPA) ve sözleşmeye dayalı zamanında teslimat garantisi sunuyoruz.</p>',
                'is_active' => true,
            ],
            [
                'title' => 'Hizmetlerimiz',
                'slug' => 'hizmetlerimiz',
                'content' => "<p><strong>UZAR DIGITAL MÜHENDİSLİK & DİJİTAL BÜYÜME HİZMETLERİ</strong></p><p>• <strong>Mobil Oyun Geliştirme:</strong> Unity oyun motoru ve C# mimarisi ile 2D/3D hypercasual, midcore ve simülasyon oyunlarının konsept tasarımından App Store / Google Play yayınına kadar uçtan uca üretimi.</p><p>• <strong>Mobil Uygulama Geliştirme:</strong> Flutter, React Native ve Swift/Kotlin ile kurumsal ve tüketici odaklı yüksek performanslı mobil uygulamalar.</p><p>• <strong>Web & SaaS Yazılımları:</strong> Modern bulut mimarileri (Laravel, Vue.js, Tailwind), güvenli API'lar ve B2B kurumsal yönetim panelleri.</p><p>• <strong>Sosyal Medya Yönetimi & Meta / Ads Reklamcılığı:</strong> Instagram, Facebook ve TikTok için kreatif içerik üretimi, topluluk yönetimi, Meta Pixel & CAPI kurulumları, Google Ads arama/görüntülü ağ ve yüksek ROAS hedefli performans pazarlaması.</p>",
                'is_active' => true,
            ],
        ];

        foreach ($pages as $p) {
            Page::updateOrCreate(['slug' => $p['slug']], $p);
        }

        // 5. BLOG YAZILARI
        $posts = [
            [
                'title' => 'Mobil Oyun Geliştirmede Unity Performans Optimizasyonu Rehberi',
                'slug' => 'mobil-oyun-gelistirmede-unity-performans-optimizasyonu',
                'excerpt' => 'Düşük FPS ve aşırı pil tüketimi sorunlarını aşmak için Draw Call optimizasyonu, GPU Instancing ve bellek yönetimi teknikleri.',
                'content' => '<p>Mobil cihazların donanım kısıtlamaları, oyun geliştiricilerinin her kareyi titizlikle optimize etmesini zorunlu kılar. Bu rehberde Unity motorunda 60+ FPS kararlılığı yakalamanın temel adımlarını ele alıyoruz.</p><h3>1. Draw Call ve Batching Optimizasyonu</h3><p>Aynı materyalleri paylaşan nesneleri Static ve Dynamic Batching ile birleştirerek CPU üzerindeki render yükünü asgariye indirebilirsiniz.</p><h3>2. Bellek Yönetimi ve Garbage Collector (GC)</h3><p>Update döngüsü içinde yeni nesne üretmekten (instantiate) kaçının. Bunun yerine Object Pooling (nesne havuzu) desenini uygulayın.</p>',
                'is_published' => true,
            ],
            [
                'title' => 'iOS ve Android İçin Doğru Teknoloji Seçimi: Flutter vs Native',
                'slug' => 'ios-ve-android-icin-dogru-teknoloji-secimi-native-vs-cross-platform',
                'excerpt' => 'Projenizin bütçesi, performansı ve pazara çıkış hızı açısından hangi mobil geliştirme mimarisini seçmelisiniz?',
                'content' => '<p>Yeni bir mobil projeye başlarken en kritik karar teknoloji seçimidir. Flutter, React Native veya Native Swift / Kotlin arasında doğru tercihi yapmak projenin kaderini belirler.</p><h3>Flutter Ne Zaman Tercih Edilmeli?</h3><p>Hızlı MVP çıkarma, her iki platformda birebir aynı piksel mükemmelliğinde arayüz ve tek kod tabanı avantajı arayan projeler için Flutter idealdir.</p><h3>Native Ne Zaman Zorunludur?</h3><p>Derin donanım erişimi, karmaşık Bluetooth LE / ARKit entegrasyonları gerektiren uygulamalarda saf Swift ve Kotlin tercih edilmelidir.</p>',
                'is_published' => true,
            ],
            [
                'title' => 'Modern Web Mimarilerinde Yüksek Trafikli Sistemler ve API Güvenliği',
                'slug' => 'modern-web-mimarilerinde-mikroservisler-ve-api-guvenligi',
                'excerpt' => 'Ölçeklenebilir SaaS ve kurumsal web uygulamalarında REST API güvenliği, rate limiting ve Redis önbellek mimarisi.',
                'content' => '<p>B2B ve B2C yazılımlarında yüz binlerce anlık isteği kesintisiz karşılayabilmek doğru mimari kurgusuyla mümkündür.</p><h3>Rate Limiting ve DDoS Önleme</h3><p>API uç noktalarına IP ve Token bazlı istek sınırlaması (throttle) getirerek kaynak tüketimini dengede tutun.</p><h3>Redis Önbellekleme Stratejisi</h3><p>Sık sorgulanan verileri bellek içi (in-memory) Redis katmanında önbelleğe alarak veritabanı yanıt sürelerini 5 milisaniyenin altına indirebilirsiniz.</p>',
                'is_published' => true,
            ],
        ];

        foreach ($posts as $post) {
            Post::updateOrCreate(['slug' => $post['slug']], $post);
        }

        // 6. TESTIMONIALS (MÜŞTERİ YORUMLARI)
        $testimonials = [
            [
                'customer_name' => 'Caner Öztürk (Studio Lead, Oyun Yapımcısı)',
                'comment' => 'Uzar Digital ile geliştirdiğimiz mobil kule savunma oyunu 3 ayda 500 bin organik indirmeye ulaştı. Kod mimarisi ve cihaz optimizasyonu beklentilerimizin çok ötesinde çıktı.',
                'rating' => 5,
                'is_active' => true,
            ],
            [
                'customer_name' => 'Zeynep Tekin (Teknoloji Direktörü, FinVantage)',
                'comment' => 'Finansal analitik web platformumuzun tüm backend ve arayüz mimarisini sıfırdan kurdular. Zamanında teslimat, temiz kod ve şeffaf iletişim için teşekkür ederiz.',
                'rating' => 5,
                'is_active' => true,
            ],
            [
                'customer_name' => 'Murat Karaca (Operasyon Müdürü, Core Lojistik)',
                'comment' => 'Canlı araç takip ve telemetri yazılımımızda harita optimizasyonunu mükemmel seviyede devreye aldılar. Kurumsal projelerde güvenilir bir teknoloji ortağı.',
                'rating' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $t) {
            Testimonial::updateOrCreate(['customer_name' => $t['customer_name']], $t);
        }

        // 7. SSS (SIKÇA SORULAN SORULAR)
        $faqs = [
            [
                'question' => 'Mobil oyun yapım süreci ne kadar sürer?',
                'answer' => 'Projenin kapsamına (Hypercasual, Midcore, 2D veya 3D) bağlı olarak hızlı bir mekanik prototipi 3-4 haftada, kapsamlı ve çok oyunculu bir mobil oyun ise 2 ila 4 ay arasında anahtar teslim olarak tamamlanır.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'question' => 'Geliştirilen mobil uygulama ve oyunlar App Store ve Google Play\'e nasıl yüklenir?',
                'answer' => 'Tüm mağaza yayınlama süreçlerini (App Store Connect ve Google Play Console hesap kurulumu, ASO mağaza optimizasyonu, gizlilik ve veri güvenliği beyanları) ekibimiz eksiksiz yönetir ve onay alana kadar takip eder.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'question' => 'Proje tamamlandıktan sonra bakım ve güncelleme desteği veriyor musunuz?',
                'answer' => 'Evet. Teslim edilen tüm projelerimizde canlıya alım sonrası sözleşmeli garanti, işletim sistemi güncellemelerine (iOS / Android yeni sürümleri) uyumluluk ve düzenli performans izleme desteği sağlıyoruz.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'question' => 'Teklif ve fiyatlandırma süreci nasıl işler?',
                'answer' => 'Web sitemizdeki formu doldurmanız veya WhatsApp üzerinden iletişime geçmeniz halinde, mühendislik ekibimiz gereksinimleri analiz edip en geç 24 saat içinde şeffaf modül maliyetleri ve sprint takvimini içeren detaylı teklif sunar.',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($faqs as $f) {
            Faq::updateOrCreate(['question' => $f['question']], $f);
        }
    }
}
