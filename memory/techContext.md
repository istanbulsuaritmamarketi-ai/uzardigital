# 💻 YİĞİT AJANS MASTER CORE (YAC) — TEKNOLOJİ BAĞLAMI (TECH CONTEXT)

> **Belge:** `memory/techContext.md`  
> **Son Güncelleme:** 01.10.2026  
> **Çalışma Ortamı:** Windows 11 + Laragon / Herd-Lite + Cenuta Linux Sunucuları

---

## 🛠️ 1. TEKNOLOJİ YIĞINI & SÜRÜMLER

| Katman | Teknoloji / Kütüphane | Sürüm | Açıklama |
| :--- | :--- | :--- | :--- |
| **Çalışma Zamanı (PHP)** | PHP (CLI / NTS VC2022) | `8.5.0` | `C:\Users\yigit\.config\herd-lite\bin\php.exe` |
| **Framework** | Laravel Framework | `13.29.0` | MVC, Eloquent ORM, Artisan, Blade |
| **Kimlik Doğrulama** | Laravel Breeze | `2.4` | Blade tabanlı oturum yönetimi |
| **Ajan Entegrasyonu** | Laravel Boost | `2.7` | MCP araç seti, kural yönetimi |
| **Veritabanı (Yerel)** | SQLite 3 | `3.x` | `database/database.sqlite` (102 MB veri kümesi) |
| **Veritabanı (Canlı)** | MySQL / MariaDB | `8.0 / 10.6+`| Cenuta cPanel sunucuları |
| **Stil Motoru** | Tailwind CSS | `v4.x` | CSS Değişkenleri ile dinamik tema desteği |
| **Reaktif Arayüz** | Alpine.js | `v3.x` | Modallar, sepet bildirimleri, şans çarkı |
| **Paketleyici** | Vite | `v8.x` | Ultra hızlı modül yenileme & üretim derlemesi |
| **Test Çatısı** | PHPUnit | `12.5.33` | Doğrudan ve `--compact` test koşucu |
| **Kod Formatlayıcı** | Laravel Pint | `1.27` | PSR-12 / Laravel standart formatlayıcı |

---

## ⚙️ 2. KRİTİK ORTAM DEĞİŞKENLERİ (`.env`)

```ini
APP_NAME="Yiğit Core"
APP_ENV=local
APP_KEY=base64:rwN39wGzLIdZ6XXfMxMytsslmhRYFBlSTFbc/JA61n8=
APP_DEBUG=true
APP_URL=http://yigit-core.test

# Mode Switcher: 'core' (master altyapı & komuta), 'ecommerce' (ürün, sepet) veya 'corporate' (inşaat, teklif al, portföy)
SITE_MODE=core
THEME=indigo
ACTIVE_DISTRICTS=all

# Veritabanı (Yerel Testte SQLite, Canlıda MySQL)
DB_CONNECTION=sqlite
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

---

## 🔐 3. GİT VE VERİTABANI DEPOLAMA STRATEJİSİ

- **Git Başlatıldı:** Depo `git init` ile ayağa kaldırıldı.
- **SQLite İzolasyonu:** `database/database.sqlite` dosyası (~102.6 MB), kart ve slide görselleri içerdiğinden GitHub'ın 100 MB tekil dosya sınırını aşmaktadır. Bu nedenle `database/.gitignore` içinde `*.sqlite*` kuralı ile güvenceye alınmıştır.
- **Büyük Veri Arşivi:** `database/data/mongo_data.json` (~11.9 MB), MongoDB'den aktarılan müşteri ve servis kayıtlarının yedek şablonudur.

---

## 🚀 4. GELİŞTİRME & CANLIYA ÇIKIŞ PROTOKOLÜ

### Yerel Test & QA:
```bash
# 1. Kod Bütünlük & QA Taraması
php artisan site:audit

# 2. PHPUnit Birim Testleri
& "C:\Users\yigit\.config\herd-lite\bin\php.exe" vendor/phpunit/phpunit/phpunit

# 3. CSS/JS Derleme
npm run build
```

### Cenuta SSH Dağıtım Kuralı (Dual Directory):
```bash
cd /home/{cpanel_user}/laravel_core
git pull origin main
cp public/.htaccess /home/{cpanel_user}/public_html/
rm -rf /home/{cpanel_user}/public_html/build
cp -r public/build /home/{cpanel_user}/public_html/
php artisan optimize:clear
```
