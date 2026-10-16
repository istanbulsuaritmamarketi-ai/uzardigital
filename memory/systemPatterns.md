# 🏛️ YİĞİT AJANS MASTER CORE (YAC) — SİSTEM MİMARİSİ & DESENLERİ (SYSTEM PATTERNS)

> **Belge:** `memory/systemPatterns.md`  
> **Son Güncelleme:** 01.10.2026  
> **Kapsam:** Yazılım Mimarisi, Tasarım Desenleri, Mod Switcher, Tema Motoru ve Güvenlik Standartları

---

## 🎛️ 1. DİNAMİK MOD DEĞİŞTİRİCİ DESENİ (MODE SWITCHER PATTERN)

Sistem çalışma modunu `.env` içerisindeki `SITE_MODE` değişkeninden okur. Bu bayrak Blade layout'larında, controller'larda ve rotalarda dinamik dallanma sağlar:

```php
// config/app.php veya doğrudan env('SITE_MODE')
$siteMode = env('SITE_MODE', 'corporate'); // 'core', 'ecommerce', 'corporate'
```

### Mod Karşılaştırma Matrisi:
| Bileşen / Davranış | `SITE_MODE=ecommerce` | `SITE_MODE=corporate` | `SITE_MODE=core` |
| :--- | :--- | :--- | :--- |
| **Navigasyon** | Kategoriler, Ürünler, Sepet, Takip | Projelerimiz, Hizmetler, Kurumsal, Teklif Al | Tüm Menüler + Matris & Denetçi Linki |
| **Sepet & Ödeme** | Aktif (`/sepet`, `/odeme`, PayTR) | Tamamen Gizli (Devre Dışı) | Panelden Yönetilebilir |
| **Fiyatlandırma** | TL Fiyatlar, İndirim Rozetleri | Gizli / "Fiyat Teklifi İsteyin" | Ham Değerler |
| **Portföy / Projeler** | İsteğe Bağlı / Pasif | Ön Planda (`/projeler`, Kat Planları) | Yönetim Aktif |
| **AI Danışman** | "Flora AI" veya "Arimo AI" (Alışveriş) | "Mimar AI" (Keşif & Proje Danışmanı) | "Master AI Asistanı" |
| **Halka Açık Kayıt**| Aktif (`/register`) | Pasif / Yalnızca Admin Girişi | Superadmin |

---

## 🎨 2. CSS DEĞİŞKENLERİ İLE DİNAMİK TEMA MOTORU (DYNAMIC THEMING)

Renk kodları Blade dosyalarında hardcoded değildir. `resources/views/components/frontend-layout.blade.php` içerisinde `:root` CSS değişkenleri enjekte edilir:

```css
/* THEME=rose (Çiçekçi) */
--primary: #e11d48; --primary-hover: #be123c; --accent: #059669;

/* THEME=amber (İnşaat & Mimarlık) */
--primary: #d97706; --primary-hover: #b45309; --accent: #1e293b;

/* THEME=indigo (Ajans & B2B) */
--primary: #4f46e5; --primary-hover: #4338ca; --accent: #06b6d4;

/* THEME=sky (Su Arıtma) */
--primary: #0284c7; --primary-hover: #0369a1; --accent: #10b981;
```

TailwindCSS v4 yapılandırmasında bu değişkenler `bg-[var(--primary)]`, `text-[var(--primary)]` şeklinde doğrudan tüketilir.

---

## 🤖 3. OTONOM KALİTE & BUTON DENETÇİSİ (`SiteAuditorService`)

Web sitelerinin yayına alınmadan önce kusursuz çalıştığını garanti eden yerleşik bir QA motorudur:
1. **HTTP Rota Taraması:** Laravel dahili `Kernel::handle` kullanarak tüm public ve sitemap rotalarını `200 OK` kontrolüyle tarar; yanıt sürelerini (ms) ölçer.
2. **Derin Buton Denetimi:** Sayfa HTML çıktılarını `DOMDocument` ve XPath ile ayrıştırır; `href="#"`, boş linkler ve kırık yönlendirmeleri tespit eder.
3. **Kritik Ayar Analizi:** WhatsApp, telefon hattı, KVKK, Gizlilik metinleri, PayTR anahtarları ve Google Ads ID'lerinin tanımlı olup olmadığını doğrular.
4. **Büyüme Tavsiyeleri:** Google SERP yıldızları için eksik yorumları, reklam optimizasyonu için eksik dönüşüm kodlarını raporlar.

---

## ⚖️ 4. HUKUKİ UYUM & TİCARET BAKANLIĞI STANDARTLARI

Tüm lead, sipariş ve çerez onaylarında adli kanıt zinciri oluşturulur:
- `customer_ip`: Ziyaretçinin doğrulanan IP adresi.
- `customer_user_agent`: Cihaz, işletim sistemi ve tarayıcı kütüğü.
- `kvkk_accepted_at`: KVKK Aydınlatma Metni rıza zaman damgası.
- `contract_accepted_at`: Mesafeli Satış Sözleşmesi onay zamanı.
- `cookie_consents` tablosu: Çerez kategorileri bazında verilen onayların saklandığı tablo.

---

## 📂 5. CENUTA CPANEL ÇİFT DİZİN (DUAL-DIRECTORY) MİMARİSİ

Güvenlik amacıyla web kök dizini ile Laravel uygulama çekirdeği ayrılmıştır:
```text
/home/{cpanel_user}/
├── laravel_core/         # Kaynak kodlar, vendor, config, storage (.env dışarıya kapalı)
└── public_html/          # Yalnızca statik varlıklar (index.php, build/, storage semlink, .htaccess)
```
Bu mimari sayesinde `.env` veya dahili PHP dosyalarının doğrudan web üzerinden indirilmesi imkansız kılınmıştır.
