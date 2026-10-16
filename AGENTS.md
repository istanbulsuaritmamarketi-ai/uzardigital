# 👑 YİĞİT AJANS MASTER CORE (YAC) — AJAN KOKPİTİ

> **Aktif Sürüm:** `v3.0 (Tüm Yazılım Ekosistemi & Modül Envanteri: Web, Mobil, Python Masaüstü, Çapraz Atlas & Canlı Karneler)`  
> **Yerel Dağıtım URL:** `http://127.0.0.1:8989/`  
> **Çalışma Dizini:** `C:\yigit-core`  
> **Sistem Sağlık Skoru:** `%100 (0 Kritik Hata, 919/919 Buton Kusursuz, Laragon Bağımsız)`  
> **Teknoloji:** PHP 8.5 | Laravel 13.29.0 | SQLite / MySQL | TailwindCSS v4 | Alpine.js v3 | Vite v8

---

## 🧭 1. PROJE VİZYONU & MİMARİ FELSEFE
**Yiğit Ajans Core (YAC)**, Yiğit Dijital Ajans bünyesindeki tüm müşteri ve iç projelerin (E-Ticaret, Çiçekçi, İnşaat & Mimarlık, Su Arıtma & Teknik Servis, B2B Ajans Portalı) **sıfır kod tekrarı ve tek tıkla** ayağa kaldırılmasını sağlayan **Nötr, Modüler ve Dinamik Temalı Master Yazılım Motorudur**.

Tüm sektörler ve siteler tek bir ana omurgadan beslenir; sitenin kurumsal veya ticari kimliği `.env` üzerindeki iki anahtar ile belirlenir:
- `SITE_MODE`: Sitenin fonksiyonel çalışma modu (`core`, `ecommerce`, `corporate`).
- `THEME`: Sitenin görsel renk paleti (`rose`, `amber`, `indigo`, `sky`).

---

## 🎛️ 2. HIZLI KONFİGÜRASYON & ÇALIŞMA MODLARI

### 🎨 Renk Paletleri (`.env -> THEME`)
CSS Değişkenleri (`--primary`, `--primary-hover`, `--accent`, vb.) Tailwind v4 ile dinamik olarak bağlanır:
- `THEME=rose` 🌸 **Çiçekçi Modu:** Gül Kurusu & Zümrüt Yeşili (İstanbul Çiçek Evi, Esenyurt Çiçekçisi).
- `THEME=amber` 🏗️ **İnşaat & Mimarlık Modu:** Lüks Antrasit & Sıcak Altın Sarısı (Onur İnşaat, Reform İnşaat).
- `THEME=indigo` 👑 **Ajans & Teknoloji Modu:** Modern İndigo & Canlı Turkuaz (Yiğit Dijital Ajans, Çözüm Portalı, Master Core).
- `THEME=sky` 💧 **Su Arıtma / Hizmet Modu:** Gök Mavisi & Nane Yeşili (İstanbul Su Arıtma Marketi).

### ⚙️ Fonksiyonel Modlar (`.env -> SITE_MODE`)
- `SITE_MODE=core`: Master yönetim & çoklu site komuta merkezi (Site Matrisi ve Otonom Denetçi panelleri açık).
- `SITE_MODE=ecommerce`: Online satış vitrini, sepet akışı (`/sepet`), ürün fiyatları, PayTR/Kapıda ödeme, sipariş takibi (`/siparis-takip`).
- `SITE_MODE=corporate`: Sepet ve fiyatlar gizli; Projeler & Portföy (`/projeler`), kat planları, "Teklif Al", mimari keşif ve WhatsApp lead formları ön planda.

---

## 🌐 3. ÇOKLU SİTE & EKOSİSTEM MATRİSİ (`config/site_matrix.php`)

| Site Kodu | Proje Adı | Domain | Yerel URL | Mod | Tema | Durum |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `su_aritma` | **İstanbul Su Arıtma Marketi** | `istanbulsuaritmamarketi.com` | `http://su-aritma-market.test` | `ecommerce` | `sky` | 🟢 Canlıda |
| `yigit_ajans` | **Yiğit Dijital Ajans** | `yigitdijital.com` | `http://yigit-ajans.test` | `corporate` | `indigo` | 🟡 Vitrin Hazırlığı |
| `cicek_evi` | **İstanbul Çiçek Evi** | `istanbulcicekevi.com` | `http://istanbul-cicek-evi.test` | `ecommerce` | `rose` | 🟡 Entegrasyon |
| `esenyurt_cicek`| **Esenyurt Çiçekçisi** | `esenyurtcicekcisi.com` | `http://esenyurt-cicekcisi.test`| `ecommerce` | `rose` | ⚪ Hazırlık |
| `onur_insaat` | **Onur İnşaat Mimarlık** | `onurinsaat.com.tr` | `http://onur-insaat.test` | `corporate` | `amber` | 🟡 Geliştirme |
| `reform_insaat`| **Reform İnşaat** | `reforminsaat.com` | `http://reform-insaat.test` | `corporate` | `amber` | 🟡 Geliştirme |
| `cozum_portali`| **Çözüm Portalı** | `cozumportali.com` | `http://cozum-portali.test` | `corporate` | `indigo` | ⚪ Planlama |
| `petek` | **İTÜ Petek (Mobil Platform)**| `itupetek.com` | `http://petek.test` | `app_platform`| `sky` | 🟢 Aktif (React Native/Sanctum) |

---

## 🧩 4. 14 ÇEKİRDEK MASTER MODÜLÜ

1. 🛒 **E-Ticaret & Sepet Akışı (`catalog_cart`):** Dinamik sepet, kupon indirim motoru, ilçe teslimat bedeli.
2. 💳 **PayTR Sanal POS (`paytr_payment`):** Hosted iFrame, taksit tablosu, güvenli webhook callback.
3. 🚚 **Kapıda Ödeme & Kurye (`cash_delivery`):** Nakit / Kredi kartı kapıda ödeme opsiyonu.
4. 🏗️ **Projeler & Portföy (`projects_portfolio`):** Kat planları, görsel galerisi, m² künyesi, WhatsApp teklif butonu.
5. 📋 **Hizmet / Keşif Talebi CRM (`service_quote`):** Müşteri adayı (Lead) toplama ve admin takip paneli.
6. 🤖 **AI Asistanı Motoru (`ai_assistant`):** Arimo AI, Flora AI, Mimar AI; sektöre göre dinamik kimlikli öneri motoru.
7. ⚖️ **6698 KVKK & Hukuki Uyum (`kvkk_compliance`):** IP, User-Agent ve zaman damgalı rıza kaydı (`cookie_consents`).
8. 🎡 **Şans Çarkı (`lucky_wheel`):** Terk etme niyetinde (exit-intent) telefon/ilçe toplayan gamification çarkı.
9. 💰 **Tasarruf Hesaplayıcı (`calculator`):** Damacana vs arıtma amortisman simülatörü.
10. 🪄 **Akıllı Seçim Sihirbazı (`filter_wizard`):** 3 adımlı nokta atışı ürün/hizmet tavsiye rehberi.
11. 🔧 **Periyodik Bakım CRM (`maintenance_reminders`):** 6 ay/1 yıl sayaçlı otomatik WhatsApp bildirim tetikleyicisi.
12. 📰 **Blog & SEO Altyapısı (`blog_seo`):** Zengin makale, SERP önizleme, OpenGraph sosyal etiketleri.
13. 📈 **Google Ads & GTM DataLayer (`google_ads_conversion`):** WhatsApp ve telefon tıklamalarını anında reklama sayan JS kancası.
14. 🗺️ **Dinamik İlçe & Yerel SEO (`district_landing`):** 39 veya filtrelenmiş ilçeler için özel iniş sayfaları ve sitemap.

---

## ⚡ 5. OPERASYONEL KOMUTLAR & ARAÇLAR

```bash
# Otonom Site Kalite & Buton Denetçisi (Tüm sayfalar, rotalar ve butonlar taranır)
php artisan site:audit

# Testleri Çalıştırma (PHPUnit doğrudan hızlı motor)
php artisan test --compact
& "C:\Users\yigit\.config\herd-lite\bin\php.exe" vendor/phpunit/phpunit/phpunit

# Kod Standartları & Pint Formatlama (Değiştirilen PHP dosyaları için zorunlu)
vendor/bin/pint --format agent

# Frontend Derleme (Tailwind v4 & Vite)
npm run build
npm run dev

# Yeni Müşteri Sitesi Klonlama Protokolü (Örn: Onur İnşaat)
robocopy "C:\laragon\www\yigit-core" "C:\laragon\www\onur-insaat" /E /XD vendor node_modules storage\logs .git
```

---

## 📂 6. YÜK TAŞIYICI DİZİN & DOSYA HARİTASI

- `app/Services/SiteAuditorService.php`: Otonom QA botu; HTTP kernel üzerinden tüm rotaları ve 900+ butonu test eder.
- `app/Console/Commands/SiteAuditCommand.php`: `php artisan site:audit` konsol komutu.
- `config/site_matrix.php`: 7 web sitesi + 1 bağımsız mobil platform + 14 çekirdek modül sözlüğü.
- `config/districts.php`: İstanbul 39 ilçe ve bölgesel SEO parametreleri.
- `routes/web.php`: Master frontend, sepet, portföy, servis ve `/admin/*` rotaları.
- `resources/views/welcome.blade.php`: `SITE_MODE` ve `THEME` duyarlı evrensel karşılama vitrini.
- `resources/views/components/frontend-layout.blade.php`: Google Ads DataLayer, tema CSS değişkenleri ve evrensel layout.
- `memory/`: Projenin uzun vadeli Antigravity hafıza bankası (`projectbrief`, `systemPatterns`, `techContext`, `activeContext`, `progress`).

---

## 🧠 7. ANTİGRAVİTY HAFIZA BANKASI REFERANSLARI
- 📜 Proje Özeti & Vizyon: [`memory/projectbrief.md`](file:///c:/laragon/www/yigit-core/memory/projectbrief.md)
- 🏗️ Sistem Tasarım Desenleri: [`memory/systemPatterns.md`](file:///c:/laragon/www/yigit-core/memory/systemPatterns.md)
- 💻 Teknoloji & Dağıtım: [`memory/techContext.md`](file:///c:/laragon/www/yigit-core/memory/techContext.md)
- 📌 Aktif Bağlam & Son Durum: [`memory/activeContext.md`](file:///c:/laragon/www/yigit-core/memory/activeContext.md)
- 📊 İlerleme & Modül Durumu: [`memory/progress.md`](file:///c:/laragon/www/yigit-core/memory/progress.md)

---

<laravel-boost-guidelines>
=== foundation rules ===
# Laravel Boost Guidelines
This application runs on PHP 8.5 and Laravel 13.
- Confirm installed versions using `composer show --direct` and `package.json`.
- Follow established conventions, use descriptive method and variable names.
- Do not create base directories or verification scripts without explicit purpose.
- If frontend changes do not appear, execute `npm run build` or ask user to run dev server.

=== boost rules ===
# Boost Tools & Project Rules
- Run Artisan commands directly via CLI (`php artisan route:list`, `php artisan config:show`).
- Pass `--no-interaction` to Artisan commands in automation scripts.
- Prefer single quotes in tinker scripts: `php artisan tinker --execute '...'`.

=== php & laravel rules ===
- Use PHP 8 constructor property promotion.
- Explicit return types and parameter types on all methods.
- Follow Laravel naming conventions (`php artisan make:*`).
- Format modified PHP files using `vendor/bin/pint --format agent`.
- Run tests using `vendor/bin/phpunit` or `php artisan test`.
</laravel-boost-guidelines>
