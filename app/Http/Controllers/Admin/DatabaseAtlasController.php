<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DatabaseAtlasController extends Controller
{
    /**
     * Ham Veritabanı Tabloları & Eloquent Model Atlası (Canlı Şema & Bütünlük)
     */
    public function index()
    {
        // 1. Veritabanındaki tüm fiziksel tabloları listele
        $rawTables = Schema::getTableListing();
        $tableNames = [];
        foreach ($rawTables as $tbl) {
            $cleaned = str_replace('main.', '', $tbl);
            if (! in_array($cleaned, ['sqlite_sequence'])) {
                $tableNames[] = $cleaned;
            }
        }
        sort($tableNames);

        // 2. app/Models altındaki tüm modelleri tara
        $modelFiles = File::files(app_path('Models'));
        $modelMap = [];
        foreach ($modelFiles as $file) {
            $className = $file->getFilenameWithoutExtension();
            $fullClass = 'App\\Models\\'.$className;
            if (class_exists($fullClass)) {
                try {
                    $instance = new $fullClass;
                    $tName = $instance->getTable();
                    $modelMap[$tName] = $fullClass;
                } catch (\Throwable) {
                    $tName = Str::snake(Str::pluralStudly($className));
                    $modelMap[$tName] = $fullClass;
                }
            }
        }

        // 3. Tablo meta-veri sözlüğü (Kategori, İkon, Açıklama, Rota)
        $metaDictionary = [
            'products' => ['name' => 'Ürün Kataloğu & Varyantlar', 'cat' => 'ecommerce', 'icon' => 'fas fa-box text-cyan-400', 'desc' => 'Fiziksel ürünler, indirimli fiyatlar, stok takibi, çoklu galeri ve teknik özellikler.', 'admin_route' => 'admin.products.index', 'public_route' => 'products.index'],
            'orders' => ['name' => 'Siparişler & Ödeme Akışı', 'cat' => 'ecommerce', 'icon' => 'fas fa-shopping-cart text-emerald-400', 'desc' => 'Kapıda ödeme, PayTR sanal POS çekimleri, ilçe kurye teslimat saatleri ve fiş kaydı.', 'admin_route' => 'admin.orders.index', 'public_route' => 'order.track'],
            'order_items' => ['name' => 'Sipariş Ürün Kalemleri', 'cat' => 'ecommerce', 'icon' => 'fas fa-receipt text-emerald-400', 'desc' => 'Her siparişteki ürünler, birim fiyatlar, adetler ve alt toplamlar.'],
            'product_images' => ['name' => 'Ürün Görselleri Galerisi', 'cat' => 'ecommerce', 'icon' => 'fas fa-images text-cyan-400', 'desc' => 'Ürünlere ait çoklu fotoğraf albümü, sıralama ve vitrin kapakları.'],
            'coupons' => ['name' => 'İndirim Kupon Motoru', 'cat' => 'ecommerce', 'icon' => 'fas fa-ticket-alt text-yellow-400', 'desc' => 'Sepette anında yüzde veya TL indirimi uygulayan kupon kodları motoru.', 'admin_route' => 'admin.coupons.index', 'public_route' => 'cart.index'],
            'user_coupons' => ['name' => 'Kullanıcı Kupon Kullanımları', 'cat' => 'ecommerce', 'icon' => 'fas fa-user-tag text-yellow-400', 'desc' => 'Hangi müşterinin hangi indirim kuponunu kullandığının takip günlüğü.'],
            'brands' => ['name' => 'Markalar & Üreticiler', 'cat' => 'ecommerce', 'icon' => 'fas fa-copyright text-blue-400', 'desc' => 'Cihaz ve filtre markaları, logolar ve yetkili distribütörler.', 'admin_route' => 'admin.brands.index'],
            'brand_product' => ['name' => 'Ürün - Marka İlişki Tablosu', 'cat' => 'ecommerce', 'icon' => 'fas fa-link text-blue-400', 'desc' => 'Çoktan-çoğa ürün ve marka eşleme pivot tablosu.'],
            'gifts' => ['name' => 'Hediye Ürünler & Promosyonlar', 'cat' => 'ecommerce', 'icon' => 'fas fa-gift text-rose-400', 'desc' => 'Sepet tutarına veya kampanyaya göre verilen ücretsiz promosyonlar.', 'admin_route' => 'admin.gifts.index'],
            'gift_product' => ['name' => 'Ürün - Hediye İlişki Tablosu', 'cat' => 'ecommerce', 'icon' => 'fas fa-link text-rose-400', 'desc' => 'Hangi ürünün yanında hangi hediyenin verileceği pivot tablosu.'],
            'customers' => ['name' => 'Müşteriler & Sadakat Profili', 'cat' => 'ecommerce', 'icon' => 'fas fa-users text-sky-400', 'desc' => 'Müşteri profilleri, adresleri, toplam harcama ve filtre değişim hatırlatmaları.', 'admin_route' => 'admin.customers.index'],

            'projects' => ['name' => 'Kurumsal Projeler & Portföy', 'cat' => 'corporate', 'icon' => 'fas fa-building text-amber-400', 'desc' => 'İnşaat, mimarlık, kentsel dönüşüm ve ajans referansları, kat planı galerisi ve künye.', 'admin_route' => 'admin.projects.index', 'public_route' => 'projects.index'],
            'service_requests' => ['name' => 'Keşif & Hizmet Talebi CRM', 'cat' => 'corporate', 'icon' => 'fas fa-tools text-orange-400', 'desc' => 'Müşteri randevu takvimi, arıza/montaj/keşif talepleri ve servis takip fişi.', 'admin_route' => 'admin.services.index', 'public_route' => 'service.create'],
            'renovation_projects' => ['name' => 'Tadilat & Dönüşüm Projeleri', 'cat' => 'corporate', 'icon' => 'fas fa-hammer text-amber-400', 'desc' => 'Statik proje, iç mimari ve kentsel dönüşüm kapsamındaki şantiye işleri.'],
            'renovation_leads' => ['name' => 'Mimari Keşif Lead Formları', 'cat' => 'corporate', 'icon' => 'fas fa-clipboard-list text-amber-400', 'desc' => 'Web sitesinden gelen m² keşif ve mimari teklif alma başvuruları.'],
            'leads' => ['name' => 'Müşteri Adayları (Leads)', 'cat' => 'corporate', 'icon' => 'fas fa-bullseye text-rose-400', 'desc' => 'Şans çarkından, WhatsApp teklif formlarından toplanan potansiyel müşteri listesi.', 'admin_route' => 'admin.leads.index'],

            'academic_cards' => ['name' => 'Akademik SRS Tekrar Kartları', 'cat' => 'academic', 'icon' => 'fas fa-layer-group text-purple-400', 'desc' => 'WordBit & SuperMemo-2 aralıklı tekrar kartları, soru/cevap ve kolaylık faktörü (EF).', 'admin_route' => 'admin.softwareInventory.index'],
            'academic_courses' => ['name' => 'Dersler & Çalışma Alanları', 'cat' => 'academic', 'icon' => 'fas fa-graduation-cap text-purple-400', 'desc' => 'Kullanıcının kayıtlı olduğu dersler, krediler ve sınav takvimi.'],
            'academic_topics' => ['name' => 'Konular & Üniteler', 'cat' => 'academic', 'icon' => 'fas fa-book text-purple-400', 'desc' => 'Derslere ait alt üniteler, soru sayıları ve başarı yüzdeleri.'],
            'academic_reviews' => ['name' => 'Tekrar Geçmişi & Sayaçlar', 'cat' => 'academic', 'icon' => 'fas fa-history text-purple-400', 'desc' => 'Mobil kilit ekranından ve PC den çözülen kartların aralık (interval) kayıtları.'],

            'posts' => ['name' => 'Blog & SEO Makaleleri', 'cat' => 'content', 'icon' => 'fas fa-newspaper text-cyan-400', 'desc' => 'Zengin SEO içerikleri, SERP önizlemesi, okuma süresi ve etiketler.', 'admin_route' => 'admin.posts.index', 'public_route' => 'blog.index'],
            'categories' => ['name' => 'Kategoriler & Menü Ağacı', 'cat' => 'content', 'icon' => 'fas fa-tags text-indigo-400', 'desc' => 'Hiyerarşik e-ticaret ve hizmet kategorileri, ikonlar ve sıralama.', 'admin_route' => 'admin.categories.index', 'public_route' => 'categories.index'],
            'faqs' => ['name' => 'Sıkça Sorulan Sorular (SSS)', 'cat' => 'content', 'icon' => 'fas fa-question-circle text-teal-400', 'desc' => 'SEO zengin SSS şeması ve müşterilere hızlı bilgilendirme.', 'admin_route' => 'admin.faqs.index'],
            'testimonials' => ['name' => 'Referans Müşteri Yorumları', 'cat' => 'content', 'icon' => 'fas fa-comment-dots text-emerald-400', 'desc' => 'Vitrin referansları, müşteri şirketleri ve onaylı alıntılar.', 'admin_route' => 'admin.testimonials.index'],
            'reviews' => ['name' => 'Ürün Değerlendirmeleri', 'cat' => 'content', 'icon' => 'fas fa-star text-yellow-400', 'desc' => 'Ürünlere yapılan yıldızlı puanlar ve onay bekleyen değerlendirmeler.', 'admin_route' => 'admin.reviews.index'],
            'banners' => ['name' => 'Vitrin Bannerları & Slider', 'cat' => 'content', 'icon' => 'fas fa-image text-amber-400', 'desc' => 'Hero slider, duyuru şeritleri ve kampanya görselleri.', 'admin_route' => 'admin.banners.index'],
            'regions' => ['name' => 'Bölgeler & İlçe SEO', 'cat' => 'content', 'icon' => 'fas fa-map-marker-alt text-red-400', 'desc' => 'İstanbul 39 ilçe ve bölgesel servis teslimat alanları.', 'admin_route' => 'admin.regions.index', 'public_route' => 'districts.index'],
            'contact_messages' => ['name' => 'İletişim Formu Mesajları', 'cat' => 'content', 'icon' => 'fas fa-envelope text-blue-400', 'desc' => 'Web sitesi iletişim sayfasından ziyaretçilerin gönderdiği formlar.', 'admin_route' => 'admin.contactMessages.index'],

            'cookie_consents' => ['name' => 'KVKK Çerez Rıza Günlüğü', 'cat' => 'legal', 'icon' => 'fas fa-fingerprint text-emerald-400', 'desc' => 'Yasal çerez rıza ispat kütüğü, IP ve tarayıcı kullanıcı aracısı kayıtları.', 'admin_route' => 'admin.pages.index'],
            'pages' => ['name' => 'Hukuki Sayfalar & Sözleşmeler', 'cat' => 'legal', 'icon' => 'fas fa-balance-scale text-pink-400', 'desc' => '6698 KVKK, Mesafeli Satış Sözleşmesi, Çerez Politikası ve İade Koşulları.', 'admin_route' => 'admin.pages.index'],

            'users' => ['name' => 'Yöneticiler & Personel', 'cat' => 'system', 'icon' => 'fas fa-user-shield text-blue-400', 'desc' => 'Superadmin, Admin ve Personel yetkilendirme sistemi.', 'admin_route' => 'admin.users.index'],
            'settings' => ['name' => 'Site Değişkenleri & Ayarlar', 'cat' => 'system', 'icon' => 'fas fa-sliders-h text-purple-400', 'desc' => 'Telefon, WhatsApp, logo, SEO kodları, tema paletleri ve sosyal medya.', 'admin_route' => 'admin.settings.index'],
            'activity_logs' => ['name' => 'Sistem Hareket & Denetim Günlüğü', 'cat' => 'system', 'icon' => 'fas fa-history text-slate-400', 'desc' => 'Yöneticilerin sistemde yaptığı işlemlerin güvenlik log kütüğü.', 'admin_route' => 'admin.activityLogs.index'],
            'personal_access_tokens' => ['name' => 'Sanctum API Erişim Tokenları', 'cat' => 'system', 'icon' => 'fas fa-key text-yellow-400', 'desc' => 'Mobil uygulamalar ve harici istemciler için Sanctum yetkilendirme jetonları.'],
            'sessions' => ['name' => 'Aktif Oturumlar', 'cat' => 'system', 'icon' => 'fas fa-desktop text-slate-400', 'desc' => 'Giriş yapan kullanıcıların anlık web oturum kayıtları.'],
            'cache' => ['name' => 'Uygulama Önbelleği (Cache)', 'cat' => 'system', 'icon' => 'fas fa-bolt text-amber-400', 'desc' => 'Sistem hızlandırma ve yüksek performans önbellek deposu.'],
            'cache_locks' => ['name' => 'Önbellek Kilitleri (Cache Locks)', 'cat' => 'system', 'icon' => 'fas fa-lock text-slate-400', 'desc' => 'Eşzamanlı işlemleri senkronize eden atomic lock kayıtları.'],
            'jobs' => ['name' => 'Kuyruk İşleri (Queue Jobs)', 'cat' => 'system', 'icon' => 'fas fa-tasks text-slate-400', 'desc' => 'Arka planda asenkron yürütülen bildirim ve e-posta işleri.'],
            'job_batches' => ['name' => 'Toplu Kuyruk Grupları', 'cat' => 'system', 'icon' => 'fas fa-layer-group text-slate-400', 'desc' => 'Paralel ve toplu kuyruk yürütme grupları.'],
            'failed_jobs' => ['name' => 'Başarısız Kuyruk Kayıtları', 'cat' => 'system', 'icon' => 'fas fa-exclamation-triangle text-red-400', 'desc' => 'İşlenirken hata alan ve yeniden deneme bekleyen arka plan işleri.'],
            'migrations' => ['name' => 'Veritabanı Göç Kütüğü (Migrations)', 'cat' => 'system', 'icon' => 'fas fa-database text-slate-400', 'desc' => 'Çalıştırılan tüm Laravel migration dosyalarının sürüm kütüğü.'],
            'password_reset_tokens' => ['name' => 'Şifre Sıfırlama Jetonları', 'cat' => 'system', 'icon' => 'fas fa-key text-slate-400', 'desc' => 'Geçici şifre yenileme bağlantı tokenları.'],
        ];

        // 4. Tüm tabloları dinamik verilerle harmanla
        $tables = [];
        foreach ($tableNames as $tbl) {
            $meta = $metaDictionary[$tbl] ?? [
                'name' => ucwords(str_replace('_', ' ', $tbl)),
                'cat' => 'system',
                'icon' => 'fas fa-table text-slate-400',
                'desc' => 'Çekirdek veritabanı tablosu.',
                'admin_route' => null,
                'public_route' => null,
            ];

            $modelClass = $modelMap[$tbl] ?? null;
            $count = 0;
            try {
                $count = DB::table($tbl)->count();
            } catch (\Throwable) {
            }

            $cols = [];
            try {
                $cols = Schema::getColumnListing($tbl);
            } catch (\Throwable) {
            }

            $tables[$tbl] = [
                'table' => $tbl,
                'name' => $meta['name'],
                'category' => $meta['cat'] ?? 'system',
                'category_label' => $this->getCategoryLabel($meta['cat'] ?? 'system'),
                'icon' => $meta['icon'] ?? 'fas fa-table text-slate-400',
                'model' => $modelClass ?? 'Ham DB Tablosu',
                'has_model' => (bool) $modelClass,
                'count' => $count,
                'columns' => $cols,
                'columns_count' => count($cols),
                'description' => $meta['desc'] ?? 'Çekirdek veritabanı tablosu.',
                'admin_route' => $meta['admin_route'] ?? null,
                'public_route' => $meta['public_route'] ?? null,
            ];
        }

        $stats = [
            'total_tables' => count($tables),
            'total_models' => count(array_filter($tables, fn ($t) => $t['has_model'])),
            'total_records' => array_sum(array_column($tables, 'count')),
            'ecommerce_count' => count(array_filter($tables, fn ($t) => $t['category'] === 'ecommerce')),
            'corporate_count' => count(array_filter($tables, fn ($t) => $t['category'] === 'corporate')),
            'academic_count' => count(array_filter($tables, fn ($t) => $t['category'] === 'academic')),
            'content_count' => count(array_filter($tables, fn ($t) => $t['category'] === 'content')),
            'legal_count' => count(array_filter($tables, fn ($t) => $t['category'] === 'legal')),
            'system_count' => count(array_filter($tables, fn ($t) => $t['category'] === 'system')),
        ];

        return view('admin.database_atlas.index', compact('tables', 'stats'));
    }

    protected function getCategoryLabel(string $category): string
    {
        return match ($category) {
            'ecommerce' => 'E-Ticaret & Satış',
            'corporate' => 'Kurumsal & Hizmet',
            'academic' => 'SRS & Akademik',
            'content' => 'İçerik & SEO',
            'legal' => 'Hukuk & KVKK',
            default => 'Sistem & Altyapı'
        };
    }
}
