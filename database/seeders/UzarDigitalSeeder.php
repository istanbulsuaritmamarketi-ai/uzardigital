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

        // 3. PROJELER (PORTFÖY)
        $projects = [
            [
                'title' => 'Cyber Siege: Tactical Defense',
                'slug' => 'cyber-siege-tactical-defense',
                'category' => 'Mobil Oyun',
                'location' => 'Global (App Store & Google Play)',
                'status' => 'Tamamlandı (Yayında)',
                'summary' => 'Unity motoruyla geliştirilen, gerçek zamanlı strateji ve kule savunma mekaniklerine sahip, 120 FPS akıcı grafikli mobil oyun.',
                'description' => "Cyber Siege: Tactical Defense, mobil oyunculara derin taktiksel strateji deneyimi sunmak amacıyla tasarlanmıştır.\n\nÖne Çıkan Mühendislik Detayları:\n• Unity C# mimarisi üzerinde sıfır bellek sızıntısı (Zero-GC) hedefli nesne havuzu (Object Pooling).\n• Düşük donanımlı cihazlarda bile sabit 60 FPS garantisi sağlayan GPU Instancing optimizasyonu.\n• GameAnalytics ve Firebase entegrasyonu ile anlık oyuncu davranış analitiği.\n• App Store ve Google Play'de 500.000+ organik oyuncu indirmesi.",
                'specifications' => [
                    'Platform' => 'iOS & Android',
                    'Oyun Motoru' => 'Unity 2023 LTS (C#)',
                    'Tür' => 'Gerçek Zamanlı Strateji / Tower Defense',
                    'Oyuncu Sayısı' => '500K+ Aktif Oyuncu',
                    'Performans' => '120 FPS Desteği & Düşük Pil Tüketimi',
                ],
                'client' => 'Uzar Games Studio',
                'sort_order' => 1,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'PulseTrack: Kurumsal Sağlık Platformu',
                'slug' => 'pulsetrack-kurumsal-saglik-mobil-platformu',
                'category' => 'Mobil Uygulama',
                'location' => 'İstanbul / Londra',
                'status' => 'Tamamlandı',
                'summary' => 'Flutter ve native modüllerle geliştirilen, giyilebilir cihazlarla (Apple Watch, WearOS) senkronize çalışan kurumsal sağlık mobil uygulaması.',
                'description' => "PulseTrack, çalışanların fiziksel aktivite, ergonomi ve stres seviyelerini takip eden B2B sağlık platformudur.\n\nÖne Çıkan Mühendislik Detayları:\n• Flutter mimarisiyle tek kod tabanından hem iOS hem Android için native hızında arayüz.\n• Apple HealthKit ve Google Fit / Health Connect çift yönlü arka plan senkronizasyonu.\n• Uçtan uca şifreli (E2EE) HIPAA ve KVKK uyumlu veri tabanı mimarisi.\n• Laravel 11 tabanlı mikroservis REST API ve Redis kuyruk yapısı.",
                'specifications' => [
                    'Platform' => 'iOS, Android & Smartwatch',
                    'Teknoloji' => 'Flutter, Dart, Swift, Kotlin',
                    'Backend' => 'Laravel REST API & Redis',
                    'Kullanıcı Hacmi' => '85.000+ Kurumsal Çalışan',
                    'Güvenlik' => 'KVKK & HIPAA Uyumlu Şifreleme',
                ],
                'client' => 'PulseTrack Health Ltd.',
                'sort_order' => 2,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'FinVantage: B2B Finansal Analitik Portalı',
                'slug' => 'finvantage-b2b-finansal-analitik-saas',
                'category' => 'Web & Kurumsal Yazılım',
                'location' => 'Maslak / İstanbul',
                'status' => 'Tamamlandı',
                'summary' => 'Finans ve yatırım kurumları için gerçek zamanlı piyasa verilerini işleyen, grafik görselleştirmeleri ve otomatik raporlama sunan SaaS platformu.',
                'description' => "FinVantage; borsa, döviz ve fon portföylerini saniyelik verilerle analiz eden kurumsal web çözümüdür.\n\nÖne Çıkan Mühendislik Detayları:\n• Vue.js 3 ve TailwindCSS ile yüksek tepki süreli, modüler dashboard panelleri.\n• WebSocket ve SSE (Server-Sent Events) protokolü ile anlık piyasa fiyat güncellemeleri.\n• Çok kiracılı (Multi-tenant) veri mimarisi ile şirket bazlı izole yetkilendirme.\n• Otomatik PDF bülten ve Excel dışa aktarım motoru.",
                'specifications' => [
                    'Teknoloji Yığını' => 'Laravel 11, Vue.js 3, TailwindCSS',
                    'Veri Akışı' => 'WebSocket & SSE Gerçek Zamanlı Veri',
                    'Veritabanı' => 'PostgreSQL & Redis Cache',
                    'Bulut Altyapısı' => 'AWS Docker & Kubernetes',
                    'Mimari' => 'Multi-Tenant B2B SaaS',
                ],
                'client' => 'FinVantage Capital A.Ş.',
                'sort_order' => 3,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Neon Drift Legends: Arcade Mobil Yarış Oyunu',
                'slug' => 'neon-drift-legends',
                'category' => 'Mobil Oyun',
                'location' => 'Global (iOS & Android)',
                'status' => 'Tamamlandı (Yayında)',
                'summary' => 'Cyberpunk estetiğine sahip, gelişmiş fizik simülasyonu ve çok oyunculu lig sistemi içeren mobil arcade yarış oyunu.',
                'description' => "Neon Drift Legends, neon ışıklı fütüristik pistlerde oyunculara refleks tabanlı drift heyecanı yaşatır.\n\nÖne Çıkan Mühendislik Detayları:\n• Özel tekerlek ve süspansiyon fiziği simülasyonu (Custom Wheel Raycast Physics).\n• Photon Fusion ile sıfır gecikmeli (low-latency) 8 kişilik çok oyunculu lobiler.\n• Dinamik aydınlatma ve Bloom efektlerinin mobil GPU için optimize edilmesi.\n• App Store ve Google Play'de 1.2 Milyon indirme barajını aşan başarı.",
                'specifications' => [
                    'Oyun Motoru' => 'Unity 3D',
                    'Çok Oyunculu' => 'Photon Fusion Serverless',
                    'Platform' => 'iOS, Android & iPadOS',
                    'İndirme Sayısı' => '1.200.000+',
                    'Grafik Mimarisi' => 'Universal Render Pipeline (URP)',
                ],
                'client' => 'NeonPlay Interactive',
                'sort_order' => 4,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'CoreLogistics: Gerçek Zamanlı Filo Yönetimi',
                'slug' => 'corelogistics-gercek-zamanli-filo-yonetimi',
                'category' => 'Web & Kurumsal Yazılım',
                'location' => 'İstanbul',
                'status' => 'Tamamlandı',
                'summary' => '1.500+ ticari aracın GPS ve telemetri verilerini harita üzerinde canlı takip eden rota optimizasyon web yazılımı.',
                'description' => "CoreLogistics, lojistik filolarının yakıt sarfiyatını %18 düşüren rota hesaplama ve canlı araç takip platformudur.\n\nÖne Çıkan Mühendislik Detayları:\n• Mapbox GL kütüphanesiyle harita üzerinde binlerce aracın anlık vektörel gösterimi.\n• IoT cihazlarından gelen telemetri verilerini işleyen yüksek verimli kuyruk sistemi.\n• Sürücü çalışma saatleri ve kural ihlali için anlık SMS / WhatsApp bildirim motoru.\n• SAP ve kurumsal ERP sistemleriyle çift yönlü REST entegrasyonu.",
                'specifications' => [
                    'Teknoloji' => 'Laravel, Vue.js, Mapbox GL',
                    'Telemetri' => 'IoT GPS Entegrasyonu (MQTT & REST)',
                    'Filo Boyutu' => '1.500+ Aktif Ticari Araç',
                    'Tasarruf Oranı' => '%18 Yakıt & Zaman İyileştirmesi',
                ],
                'client' => 'Core Taşımacılık & Dağıtım',
                'sort_order' => 5,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'EduSphere: Gamified Öğrenme Mobil Uygulaması',
                'slug' => 'edusphere-gamified-ogrenme-platformu',
                'category' => 'Mobil Uygulama',
                'location' => 'İstanbul',
                'status' => 'Geliştirme Aşamasında',
                'summary' => 'Oyunlaştırma dinamikleri ve rozet sistemleriyle öğrencilerin motivasyonunu artıran çok dilli mobil eğitim platformu.',
                'description' => "EduSphere, öğrencilere interaktif soru çözümü ve günlük görevler sunan yeni nesil eğitim platformudur.\n\nÖne Çıkan Mühendislik Detayları:\n• React Native mimarisiyle akıcı animasyonlar ve çevrimdışı (offline-first) soru çözme desteği.\n• SQLite yerel önbellek ile internet kesintilerinde veri kaybı yaşanmaması.\n• Başarı rozetleri, seviye atlama ve haftalık liderlik tablosu mekanikleri.",
                'specifications' => [
                    'Platform' => 'iOS & Android',
                    'Teknoloji' => 'React Native, TypeScript, Redux Toolkit',
                    'Backend' => 'Laravel 11 GraphQL API',
                    'Özellikler' => 'Offline Mod, Gamification, Push Notifications',
                ],
                'client' => 'EduSphere Eğitim Çözümleri',
                'sort_order' => 6,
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
