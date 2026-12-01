<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\CookieConsent;
use App\Models\Coupon;
use App\Models\Faq;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Review;
use App\Models\ServiceRequest;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use App\Services\EcosystemAnalyzerService;
use App\Services\SiteAuditorService;
use Illuminate\Support\Facades\File;

class DashboardController extends Controller
{
    public function index(SiteAuditorService $auditor, EcosystemAnalyzerService $analyzer)
    {
        $siteMode = config('app.site_mode', 'service');
        $ecosystemData = $analyzer->scanAll();

        // 1. Ekosistem Projeleri
        $rawSites = config('site_matrix.sites', []);
        $baseWww = 'C:\\laragon\\www';

        $siteMatrix = [];
        foreach ($rawSites as $code => $site) {
            $folder = $site['folder'] ?? $code;
            $localPath = $baseWww.DIRECTORY_SEPARATOR.$folder;
            $existsLocally = File::isDirectory($localPath);

            $site['code'] = $code;
            $site['folder'] = $folder;
            $site['local_path'] = $localPath;
            $site['local_exists'] = $existsLocally;
            $site['sync_cmd'] = "php artisan site:sync {$code}";
            $site['clone_cmd'] = "robocopy \"C:\\laragon\\www\\yigit-core\" \"{$localPath}\" /E /XD vendor node_modules storage\\logs .git";
            $site['env_snippet'] = "SITE_MODE={$site['mode']}\nTHEME={$site['theme']}\nAPP_URL={$site['local_url']}";

            if ($site['mode'] === 'ecommerce') {
                $site['badge'] = 'bg-emerald-100 text-emerald-800';
            } elseif ($site['mode'] === 'corporate') {
                $site['badge'] = 'bg-amber-100 text-amber-800';
            } else {
                $site['badge'] = 'bg-indigo-100 text-indigo-800';
            }

            $siteMatrix[$code] = $site;
        }

        $independentApps = config('site_matrix.independent_apps', []);
        $audit = $auditor->runFullAudit();

        // 2. Ham Veritabanı & Model Atlası (Developer Schema Inspector)
        $databaseAtlas = [
            [
                'table' => 'products',
                'model' => 'App\Models\Product',
                'name' => 'Ürün Kataloğu & Varyantlar',
                'icon' => 'fas fa-box text-cyan-400',
                'count' => Product::count(),
                'columns' => ['id', 'name', 'slug', 'price', 'sale_price', 'stock', 'category_id', 'featured_image', 'images'],
                'description' => 'Fiziksel ürünler, indirimli fiyatlar, stok takibi, çoklu galeri ve teknik özellikler.',
                'admin_route' => 'admin.products.index',
                'public_route' => 'products.index',
            ],
            [
                'table' => 'orders',
                'model' => 'App\Models\Order',
                'name' => 'Siparişler & Ödeme Akışı',
                'icon' => 'fas fa-shopping-cart text-emerald-400',
                'count' => Order::count(),
                'columns' => ['id', 'order_number', 'total_amount', 'payment_method', 'status', 'delivery_date', 'customer_phone'],
                'description' => 'Kapıda ödeme, PayTR sanal POS çekimleri, ilçe kurye teslimat saatleri ve fiş kaydı.',
                'admin_route' => 'admin.orders.index',
                'public_route' => 'order.track',
            ],
            [
                'table' => 'projects',
                'model' => 'App\Models\Project',
                'name' => 'Kurumsal Projeler & Portföy',
                'icon' => 'fas fa-building text-amber-400',
                'count' => Project::count(),
                'columns' => ['id', 'title', 'slug', 'category', 'location', 'm2', 'floor_plans', 'gallery', 'status'],
                'description' => 'İnşaat, mimarlık, kentsel dönüşüm ve ajans referansları, kat planı galerisi ve künye.',
                'admin_route' => 'admin.projects.index',
                'public_route' => 'projects.index',
            ],
            [
                'table' => 'service_requests',
                'model' => 'App\Models\ServiceRequest',
                'name' => 'Keşif & Hizmet Talebi CRM',
                'icon' => 'fas fa-tools text-orange-400',
                'count' => ServiceRequest::count(),
                'columns' => ['id', 'customer_name', 'phone', 'district', 'service_type', 'scheduled_at', 'status'],
                'description' => 'Müşteri randevu takvimi, arıza/montaj/keşif talepleri ve termal yazdırma fişi.',
                'admin_route' => 'admin.services.index',
                'public_route' => 'service.create',
            ],
            [
                'table' => 'leads',
                'model' => 'App\Models\Lead',
                'name' => 'Müşteri Adayları (Leads)',
                'icon' => 'fas fa-bullseye text-rose-400',
                'count' => Lead::count(),
                'columns' => ['id', 'name', 'phone', 'source', 'district', 'prize_won', 'notes'],
                'description' => 'Şans çarkından, WhatsApp teklif formlarından ve ilçe iniş sayfalarından toplanan potansiyel müşteriler.',
                'admin_route' => 'admin.leads.index',
                'public_route' => null,
            ],
            [
                'table' => 'coupons',
                'model' => 'App\Models\Coupon',
                'name' => 'İndirim Kupon Motoru',
                'icon' => 'fas fa-ticket-alt text-yellow-400',
                'count' => Coupon::count(),
                'columns' => ['id', 'code', 'discount_type', 'discount_value', 'min_order_amount', 'expires_at'],
                'description' => 'Sepette anında yüzde veya TL indirimi uygulayan kupon kodları motoru.',
                'admin_route' => 'admin.coupons.index',
                'public_route' => 'cart.index',
            ],
            [
                'table' => 'categories',
                'model' => 'App\Models\Category',
                'name' => 'Kategoriler & Menü Ağacı',
                'icon' => 'fas fa-tags text-indigo-400',
                'count' => Category::count(),
                'columns' => ['id', 'name', 'slug', 'parent_id', 'icon', 'sort_order', 'is_active'],
                'description' => 'Hiyerarşik e-ticaret ve hizmet kategorileri, ikonlar ve sıralama.',
                'admin_route' => 'admin.categories.index',
                'public_route' => 'categories.index',
            ],
            [
                'table' => 'posts',
                'model' => 'App\Models\Post',
                'name' => 'Blog & SEO Makaleleri',
                'icon' => 'fas fa-newspaper text-cyan-400',
                'count' => Post::count(),
                'columns' => ['id', 'title', 'slug', 'summary', 'content', 'seo_title', 'view_count'],
                'description' => 'Zengin SEO içerikleri, SERP önizlemesi, okuma süresi ve etiketler.',
                'admin_route' => 'admin.posts.index',
                'public_route' => 'blog.index',
            ],
            [
                'table' => 'pages',
                'model' => 'App\Models\Page',
                'name' => 'Hukuki Sayfalar & Sözleşmeler',
                'icon' => 'fas fa-balance-scale text-pink-400',
                'count' => Page::count(),
                'columns' => ['id', 'title', 'slug', 'content', 'is_legal', 'meta_description'],
                'description' => '6698 KVKK, Mesafeli Satış Sözleşmesi, Çerez Politikası ve İade Koşulları.',
                'admin_route' => 'admin.pages.index',
                'public_route' => null,
            ],
            [
                'table' => 'cookie_consents',
                'model' => 'App\Models\CookieConsent',
                'name' => 'KVKK Çerez Rıza Günlüğü',
                'icon' => 'fas fa-fingerprint text-emerald-400',
                'count' => CookieConsent::count(),
                'columns' => ['id', 'ip_address', 'user_agent', 'consent_type', 'consented_at'],
                'description' => 'Yasal çerez rıza ispat kütüğü, IP ve tarayıcı kullanıcı aracısı kayıtları.',
                'admin_route' => 'admin.pages.index',
                'public_route' => null,
            ],
            [
                'table' => 'settings',
                'model' => 'App\Models\Setting',
                'name' => 'Site Değişkenleri & Ayarlar',
                'icon' => 'fas fa-sliders-h text-purple-400',
                'count' => Setting::count(),
                'columns' => ['id', 'key', 'value', 'group', 'description'],
                'description' => 'Telefon, WhatsApp, logo, SEO doğrulama kodları, tema paletleri ve sosyal medya.',
                'admin_route' => 'admin.settings.index',
                'public_route' => null,
            ],
            [
                'table' => 'users',
                'model' => 'App\Models\User',
                'name' => 'Yöneticiler & Personel',
                'icon' => 'fas fa-user-shield text-blue-400',
                'count' => User::count(),
                'columns' => ['id', 'name', 'email', 'role', 'is_admin', 'created_at'],
                'description' => 'Superadmin, Admin ve Personel yetkilendirme sistemi.',
                'admin_route' => 'admin.users.index',
                'public_route' => null,
            ],
        ];

        // 3. 14 Master Core Modülü & Backend Yetenekleri Ansiklopedisi
        $modulesCatalog = [
            [
                'id' => 'catalog_cart',
                'name' => 'E-Ticaret & Sepet Akışı',
                'category' => 'E-Ticaret',
                'badge' => 'bg-emerald-100 text-emerald-800',
                'controller' => 'App\Http\Controllers\CartController',
                'model' => 'App\Models\Order, OrderItem, Coupon',
                'features' => [
                    'Kayıtsız hızlı tek sayfa ödeme (Single-page checkout)',
                    'Session ve Veritabanı destekli dinamik sepet',
                    'Kupon indirim motoru (Yüzde veya Sabit TL)',
                    'İlçe bazlı kurye teslimat ücreti hesaplama',
                ],
                'preview_url' => route('cart.index'),
                'admin_url' => route('admin.orders.index'),
            ],
            [
                'id' => 'paytr_payment',
                'name' => 'PayTR Sanal POS & Webhook',
                'category' => 'Ödeme',
                'badge' => 'bg-emerald-100 text-emerald-800',
                'controller' => 'App\Http\Controllers\PayTRController',
                'model' => 'App\Services\PayTRService',
                'features' => [
                    'Hosted iFrame güvenli ödeme penceresi',
                    'HMAC-SHA256 hash imzalı güvenli webhook callback',
                    'Taksit seçenekleri tablosu ve otomatik sipariş tamamlama',
                    'Hata durumunda sepete güvenli geri dönüş',
                ],
                'preview_url' => route('checkout'),
                'admin_url' => route('admin.marketing.payment'),
            ],
            [
                'id' => 'cash_delivery',
                'name' => 'Kapıda Ödeme & Kurye Akışı',
                'category' => 'Ödeme / Lojistik',
                'badge' => 'bg-emerald-100 text-emerald-800',
                'controller' => 'App\Http\Controllers\CheckoutController',
                'model' => 'App\Models\Order',
                'features' => [
                    'Kapıda nakit ve kredi kartı ile tahsilat seçeneği',
                    '39 İstanbul ilçesi kurye teslimat saat dilimleri (Slot seçimi)',
                    'Sipariş alındığında otomatik WhatsApp / SMS bilgilendirme kancası',
                    'Kurye dağıtım listesi ve teslimat fişi oluşturma',
                ],
                'preview_url' => route('checkout'),
                'admin_url' => route('admin.orders.index'),
            ],
            [
                'id' => 'projects_portfolio',
                'name' => 'Kurumsal Projeler & Portföy',
                'category' => 'Kurumsal / İnşaat',
                'badge' => 'bg-amber-100 text-amber-800',
                'controller' => 'App\Http\Controllers\ProjectController',
                'model' => 'App\Models\Project',
                'features' => [
                    'İnşaat, mimarlık, kentsel dönüşüm ve ajans referansları',
                    'Kat planları, görsel galerisi ve m² künyesi',
                    'Doğrudan proje üzerinden WhatsApp keşif teklif butonu',
                    'Kategori ve duruma göre filtreleme (Devam Eden, Tamamlanan)',
                ],
                'preview_url' => route('projects.index'),
                'admin_url' => route('admin.projects.index'),
            ],
            [
                'id' => 'service_quote',
                'name' => 'Keşif & Hizmet Talebi CRM',
                'category' => 'Hizmet / Servis',
                'badge' => 'bg-orange-100 text-orange-800',
                'controller' => 'App\Http\Controllers\ServiceController',
                'model' => 'App\Models\ServiceRequest',
                'features' => [
                    'Online servis ve mimari keşif randevu formu',
                    'İlçe, adres ve arıza/hizmet tipi seçimi',
                    'Admin panelinde randevu takvimi ve aşama takibi',
                    'Termal fiş yazdırma (Teknik servis teslimat fişi)',
                ],
                'preview_url' => route('service.create'),
                'admin_url' => route('admin.services.index'),
            ],
            [
                'id' => 'ai_assistant',
                'name' => 'Yapay Zeka Asistanı Motoru',
                'category' => 'Yapay Zeka',
                'badge' => 'bg-purple-100 text-purple-800',
                'controller' => 'App\Http\Controllers\ArimoController',
                'model' => 'App\Services\GeminiService',
                'features' => [
                    'Sektöre göre kimlik değiştiren bot (Arimo AI, Flora AI, Mimar AI)',
                    'Müşteri sorularına ürün/hizmet tavsiyesi verme',
                    'WhatsApp yönlendirmesi ve sepete doğrudan ekleme kancası',
                    'Markdown biçimlendirmeli zengin sohbet arayüzü',
                ],
                'preview_url' => route('arimo'),
                'admin_url' => route('admin.settings.index'),
            ],
            [
                'id' => 'kvkk_compliance',
                'name' => '6698 KVKK & Çerez Rıza Kütüğü',
                'category' => 'Hukuki Uyum',
                'badge' => 'bg-pink-100 text-pink-800',
                'controller' => 'App\Http\Controllers\CookieConsentController',
                'model' => 'App\Models\CookieConsent, Page',
                'features' => [
                    'IP, User-Agent ve ISO zaman damgalı rıza veritabanı',
                    'Modern çerez onay banneri ve detaylı tercih modalı',
                    'KVKK Aydınlatma Metni ve Mesafeli Satış Sözleşmesi CMS',
                    'Denetimlerde yasal kanıt sunabilen export desteği',
                ],
                'preview_url' => route('page.show', 'kvkk-aydinlatma-metni'),
                'admin_url' => route('admin.pages.index'),
            ],
            [
                'id' => 'lucky_wheel',
                'name' => 'Şans Çarkı Gamification',
                'category' => 'Pazarlama',
                'badge' => 'bg-rose-100 text-rose-800',
                'controller' => 'App\Http\Controllers\LeadController',
                'model' => 'App\Models\Lead, Coupon',
                'features' => [
                    'Terk etme niyetinde (exit-intent) otomatik açılan gamification',
                    'Telefon ve ilçe toplayarak CRM aday listesine kaydetme',
                    'Kazanılan ödül için sepette geçerli anlık kupon kodu üretimi',
                    'SMS / WhatsApp ile kupon bildirim kancası',
                ],
                'preview_url' => url('/?wheel=test'),
                'admin_url' => route('admin.leads.index'),
            ],
            [
                'id' => 'calculator',
                'name' => 'Tasarruf & Amortisman Simülatörü',
                'category' => 'Hesaplayıcı',
                'badge' => 'bg-blue-100 text-blue-800',
                'controller' => 'App\Http\Controllers\FrontendController',
                'model' => 'resources/views/calculator.blade.php',
                'features' => [
                    'Damacana vs Arıtma / Proje maliyet amortisman simülatörü',
                    'Yıllık tasarruf ve amortisman süresi grafiksel çıktısı',
                    'Sonuç ekranında anında en uygun ürüne yönlendirme',
                ],
                'preview_url' => route('calculator'),
                'admin_url' => route('admin.settings.index'),
            ],
            [
                'id' => 'filter_wizard',
                'name' => 'Akıllı Seçim Sihirbazı',
                'category' => 'Seçim Rehberi',
                'badge' => 'bg-indigo-100 text-indigo-800',
                'controller' => 'App\Http\Controllers\FrontendController',
                'model' => 'resources/views/wizard.blade.php',
                'features' => [
                    '3 adımlı soru-cevap ile nokta atışı ürün/hizmet tavsiyesi',
                    'Bütçe, kullanım alanı ve kişi sayısına göre dinamik eşleşme',
                    'Doğrudan sepete ekleme veya WhatsApp keşif çağrısı',
                ],
                'preview_url' => route('wizard'),
                'admin_url' => route('admin.products.index'),
            ],
            [
                'id' => 'maintenance_reminders',
                'name' => 'Periyodik Bakım CRM',
                'category' => 'Teknik CRM',
                'badge' => 'bg-teal-100 text-teal-800',
                'controller' => 'App\Http\Controllers\Admin\MaintenanceController',
                'model' => 'App\Models\Order, ServiceRequest',
                'features' => [
                    '6 ay ve 1 yıllık bakım sayaçları',
                    'Vakti gelen müşteriler için hazır WhatsApp hatırlatma şablonu',
                    'Tek tıkla randevu oluşturma ve geçmiş bakım kartı',
                ],
                'preview_url' => route('admin.services.calendar'),
                'admin_url' => route('admin.services.index'),
            ],
            [
                'id' => 'blog_seo',
                'name' => 'Blog, İçerik & SERP Motoru',
                'category' => 'SEO / İçerik',
                'badge' => 'bg-cyan-100 text-cyan-800',
                'controller' => 'App\Http\Controllers\BlogController',
                'model' => 'App\Models\Post',
                'features' => [
                    'Google arama sonuçları canlı SERP başlık/açıklama önizleyicisi',
                    'OpenGraph sosyal medya kartları ve Schema.org Article JSON-LD',
                    'Okuma süresi hesaplama ve etiket bazlı çapraz makaleler',
                ],
                'preview_url' => route('blog.index'),
                'admin_url' => route('admin.posts.index'),
            ],
            [
                'id' => 'google_ads_conversion',
                'name' => 'Google Ads & GTM DataLayer',
                'category' => 'Pazarlama & Reklam',
                'badge' => 'bg-emerald-100 text-emerald-800',
                'controller' => 'resources/views/components/frontend-layout.blade.php',
                'model' => 'JavaScript DataLayer Hook',
                'features' => [
                    'WhatsApp tıklamalarını Google Ads dönüşümü olarak sayma (conversion_lead)',
                    'Telefon arama linklerine tıklandığında anında GTM tetikleme',
                    'Sipariş tamamlama sayfasında purchase e-ticaret dönüşüm kodu',
                ],
                'preview_url' => route('contact'),
                'admin_url' => route('admin.marketing.seo'),
            ],
            [
                'id' => 'district_landing',
                'name' => '39 İlçe Dinamik Yerel SEO',
                'category' => 'Yerel SEO',
                'badge' => 'bg-blue-100 text-blue-800',
                'controller' => 'App\Http\Controllers\DistrictController',
                'model' => 'config/districts.php',
                'features' => [
                    '39 İstanbul ilçesi için otomatik SEO sayfaları (/bolge/{ilce})',
                    'Her ilçe için özel başlık, harita, teslimat süresi ve teknik veri',
                    'İlçe sitemap.xml otomatik entegrasyonu',
                ],
                'preview_url' => route('districts.index'),
                'admin_url' => route('admin.regions.index'),
            ],
            [
                'id' => 'site_audit',
                'name' => 'Otonom Kalite, Buton & Link Botu',
                'category' => 'Otonom Test & QA',
                'badge' => 'bg-indigo-100 text-indigo-800',
                'controller' => 'App\Http\Controllers\Admin\SiteAuditController',
                'model' => 'App\Services\SiteAuditorService',
                'features' => [
                    'Tüm sayfaları ve 900+ butonu arka planda test eden otonom bot',
                    'Kırık linkleri (404/500) ve sahte (#) butonları anında tespit etme',
                    'Terminalden php artisan site:audit komutu ile çalışma',
                ],
                'preview_url' => route('admin.siteAudit.index'),
                'admin_url' => route('admin.siteAudit.index'),
            ],
        ];

        // 4. Stüdyo & Servis Yönetim Verileri
        $recentServices = ServiceRequest::latest()->take(6)->get();
        $pendingServicesCount = ServiceRequest::where('status', 'pending')->count();
        $recentMessages = ContactMessage::latest()->take(6)->get();
        $unreadMessagesCount = ContactMessage::where('is_read', 0)->count();
        $recentProjects = Project::orderBy('sort_order')->take(8)->get();
        $recentPosts = Post::latest()->take(5)->get();
        $recentLeads = Lead::latest()->take(5)->get();
        $totalTestimonials = Testimonial::count();
        $totalFaqs = Faq::count();
        $totalReviews = Review::count();
        $totalUsers = User::count();
        $totalMessages = ContactMessage::count();

        // 5. Genel İstatistikler
        $stats = [
            'total_sites' => count($siteMatrix) + count($independentApps),
            'total_modules' => count($modulesCatalog),
            'total_tables' => count($databaseAtlas),
            'health_score' => $audit['score'] ?? 100,
            'total_pages' => Page::count(),
            'total_posts' => Post::count(),
            'total_products' => Product::count(),
            'total_projects' => Project::count(),
            'total_services' => ServiceRequest::count(),
            'total_orders' => Order::count(),
            'total_leads' => Lead::count(),
            'active_districts' => config('districts.active', 'all'),
            'total_scanned_projects' => count($ecosystemData['projects'] ?? []),
            'online_projects' => $ecosystemData['summary']['online_projects'] ?? 0,
            'discovered_modules_count' => $ecosystemData['summary']['discovered_modules_count'] ?? 0,
            'total_messages' => $totalMessages,
            'unread_messages' => $unreadMessagesCount,
            'pending_services' => $pendingServicesCount,
            'total_testimonials' => $totalTestimonials,
            'total_faqs' => $totalFaqs,
            'total_reviews' => $totalReviews,
            'total_users' => $totalUsers,
        ];

        return view('dashboard', compact(
            'siteMatrix',
            'independentApps',
            'modulesCatalog',
            'databaseAtlas',
            'audit',
            'stats',
            'siteMode',
            'ecosystemData',
            'recentServices',
            'recentMessages',
            'recentProjects',
            'recentPosts',
            'recentLeads'
        ));
    }
}
