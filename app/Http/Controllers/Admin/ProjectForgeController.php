<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class ProjectForgeController extends Controller
{
    /**
     * Yeni Proje Başlatma & Modüler AI Prompt Sihirbazı
     */
    public function index()
    {
        $modules = [
            [
                'id' => 'catalog_cart',
                'name' => 'E-Ticaret & Sepet Akışı',
                'category' => 'E-Ticaret',
                'desc' => 'Dinamik sepet, tek sayfa ödeme, kupon motoru ve ilçe teslimat ücretleri.',
                'default' => false,
            ],
            [
                'id' => 'paytr_payment',
                'name' => 'PayTR Sanal POS & Webhook',
                'category' => 'Ödeme',
                'desc' => 'Hosted iFrame sanal POS, taksit tablosu ve HMAC imzalı webhook callback.',
                'default' => false,
            ],
            [
                'id' => 'cash_delivery',
                'name' => 'Kapıda Ödeme & Kurye Akışı',
                'category' => 'Ödeme',
                'desc' => 'Kapıda nakit/kart seçeneği, teslimat saat dilimleri ve kurye fişi.',
                'default' => false,
            ],
            [
                'id' => 'projects_portfolio',
                'name' => 'Kurumsal Projeler & Portföy',
                'category' => 'Kurumsal',
                'desc' => 'İnşaat/mimarlık/ajans portföyü, kat planları, m² künyesi ve WhatsApp keşif butonu.',
                'default' => true,
            ],
            [
                'id' => 'service_quote',
                'name' => 'Keşif & Hizmet Talebi CRM',
                'category' => 'CRM',
                'desc' => 'Online keşif randevusu, arıza/montaj formu, randevu takvimi ve termal fiş.',
                'default' => true,
            ],
            [
                'id' => 'ai_assistant',
                'name' => 'Yapay Zeka Müşteri Temsilcisi (Gemini)',
                'category' => 'Yapay Zeka',
                'desc' => 'Sektöre göre dinamik kimlikli Arimo/Flora/Mimar AI sohbet robotu.',
                'default' => true,
            ],
            [
                'id' => 'kvkk_compliance',
                'name' => '6698 KVKK & Çerez Rıza Kütüğü',
                'category' => 'Hukuk',
                'desc' => 'IP ve zaman damgalı rıza veritabanı, onay bannerı ve sözleşmeler CMS.',
                'default' => true,
            ],
            [
                'id' => 'lucky_wheel',
                'name' => 'Şans Çarkı Gamification',
                'category' => 'Pazarlama',
                'desc' => 'Exit-intent anında telefon/ilçe toplayarak kupon veren pazarlama çarkı.',
                'default' => false,
            ],
            [
                'id' => 'calculator',
                'name' => 'Tasarruf & Amortisman Simülatörü',
                'category' => 'Hesaplayıcı',
                'desc' => 'Damacana vs arıtma veya maliyet amortisman simülatörü.',
                'default' => false,
            ],
            [
                'id' => 'filter_wizard',
                'name' => 'Akıllı Seçim Sihirbazı',
                'category' => 'Pazarlama',
                'desc' => '3 adımlı soru-cevap ile nokta atışı ürün/hizmet tavsiyesi rehberi.',
                'default' => false,
            ],
            [
                'id' => 'maintenance_reminders',
                'name' => 'Periyodik Bakım CRM',
                'category' => 'CRM',
                'desc' => '6 ay/1 yıl sayaçlı otomatik WhatsApp bakım hatırlatma motoru.',
                'default' => false,
            ],
            [
                'id' => 'blog_seo',
                'name' => 'Blog, İçerik & Canlı SERP Motoru',
                'category' => 'SEO',
                'desc' => 'Google arama sonuçları canlı SERP önizlemesi, Article JSON-LD ve etiketler.',
                'default' => true,
            ],
            [
                'id' => 'google_ads_conversion',
                'name' => 'Google Ads & GTM DataLayer',
                'category' => 'Pazarlama',
                'desc' => 'WhatsApp ve telefon tıklamalarını anında reklama sayan JS kancası.',
                'default' => true,
            ],
            [
                'id' => 'district_landing',
                'name' => '39 İlçe Dinamik Yerel SEO',
                'category' => 'SEO',
                'desc' => '39 İstanbul ilçesi için özel iniş sayfaları (/bolge/{ilce}) ve sitemap.',
                'default' => true,
            ],
            [
                'id' => 'site_audit',
                'name' => 'Otonom Kalite & Buton Denetçisi',
                'category' => 'Test',
                'desc' => 'Tüm rotaları ve 900+ butonu arka planda otonom test eden QA botu.',
                'default' => true,
            ],
        ];

        $tables = [
            ['name' => 'products', 'desc' => 'Ürünler, fiyatlar, stok ve varyantlar'],
            ['name' => 'orders', 'desc' => 'Siparişler, sepet detayları ve kurye saatleri'],
            ['name' => 'projects', 'desc' => 'Projeler, kat planları, galeri ve m² künyesi'],
            ['name' => 'service_requests', 'desc' => 'Servis/keşif randevuları ve müşteri talepleri'],
            ['name' => 'leads', 'desc' => 'Şans çarkı ve teklif formundan gelen müşteri adayları'],
            ['name' => 'coupons', 'desc' => 'Sepet indirim kuponları ve kodları'],
            ['name' => 'categories', 'desc' => 'Kategoriler ve menü ağacı'],
            ['name' => 'posts', 'desc' => 'Blog makaleleri ve SEO yazıları'],
            ['name' => 'pages', 'desc' => 'KVKK, Gizlilik ve Hukuki Sözleşmeler'],
            ['name' => 'cookie_consents', 'desc' => 'IP ve zaman damgalı çerez rıza kayıtları'],
            ['name' => 'settings', 'desc' => 'Site ayarları (telefon, WhatsApp, logo, tema)'],
            ['name' => 'users', 'desc' => 'Yöneticiler ve yetkilendirme'],
        ];

        $hostingOptions = [
            'Cenuta cPanel 1 (E-Ticaret / Port 80)',
            'Cenuta cPanel 2 (Kurumsal / Ajans)',
            'Plesk Panel (VPS)',
            'DirectAdmin',
            'Dedicated / Cloud Linux',
            'Yerel Geliştirme (Laragon / Localhost)',
        ];

        $phpVersions = ['PHP 8.5 (Önerilen)', 'PHP 8.4', 'PHP 8.3', 'PHP 8.2'];
        $dbSystems = ['MySQL 8.0 / MariaDB', 'SQLite (Yerel / Hafif)', 'PostgreSQL'];

        return view('admin.project_forge.index', compact(
            'modules',
            'tables',
            'hostingOptions',
            'phpVersions',
            'dbSystems'
        ));
    }
}
