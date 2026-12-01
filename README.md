# Uzar Digital — Mobil Oyun, Uygulama, Yazılım & Performans Reklamcılığı Stüdyosu

Bu depo, **Uzar Digital** (`https://uzardigital.com.tr`) resmi web platformu ve yönetim paneli kaynak kodlarını içerir.

## Temel Alanlar & Özellikler

- **Mobil Oyun Geliştirme (Unity C#):** iOS & Android için 2D/3D performans odaklı oyun vitrini ve portföyü.
- **Mobil Uygulama Geliştirme:** Swift, Kotlin ve Flutter tabanlı kurumsal mobil uygulama çözümleri.
- **Web & Kurumsal Yazılım:** Laravel & modern JavaScript (Alpine.js, React/Next.js) tabanlı SaaS ve B2B sistemler.
- **Sosyal Medya Yönetimi & Meta / Google Ads:** Meta (Instagram, Facebook), TikTok ve Google Ads performans yönetimi.
- **İnteraktif Kapsam & Süre Sihirbazı:** Ziyaretçilerin platform ve ölçeğe göre tahmini sprint süresini görebildiği interaktif planlama aracı.
- **Teklif & Brief CRM (`/servis-talebi`):** Bütçe, platform ve brief dosya eklemeli proje teklif altyapısı.
- **Yönetici Komuta Merkezi (`/admin`):** Projeler, blog makaleleri, gelen teklifler, iletişim mesajları, müşteri referansları, SSS, KVKK sayfaları, SEO ve site ayarları yönetimi.
- **Otonom Kalite & Buton Denetçisi:** `php artisan site:audit` ile tüm rotalar ve bağlantılar için otomatik sağlık taraması.

## Teknoloji Yığını

- **Backend:** PHP 8.3+ / Laravel 13
- **Frontend:** Tailwind CSS v4, Alpine.js v3, Vite v8
- **Veritabanı:** MySQL / MariaDB (canlı) · SQLite (yerel geliştirme)

## Cenuta / Sunucu Dağıtımı

```bash
git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan db:seed --class=UzarDigitalSeeder --force
php artisan optimize:clear
php artisan optimize
```
