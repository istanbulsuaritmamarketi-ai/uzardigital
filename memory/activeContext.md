# ⚡ YİĞİT AJANS MASTER CORE (YAC) — AKTİF BAĞLAM (ACTIVE CONTEXT)

> **Belge:** `memory/activeContext.md`  
> **Son Güncelleme:** 11.10.2026 - 01:32  
> **Mevcut Durum:** CMS Fazlalıkları Tamamen Temizlendi, Otonom Ekosistem Tarayıcısı, Canlı Git Raporları & Yeni Proje AI Prompt Sihirbazı Devrede (31/31 Test Başarılı, %100 Sağlık)

---

## 🛠️ 1. GERÇEKLEŞTİRİLEN DÖNÜŞÜM & MİMARİ YENİLİKLER

### 1️⃣ Saf Geliştirici Kokpiti (Sıfır CMS Çöpü)
- Sol menüdeki tüm o eski web sitesi artıkları (`Blog, Yorumlar, SSS, Bannerlar, Gelen Mesajlar, Kuponlar, Müşteriler` vb.) **tamamen kaldırıldı**.
- Sol menü sadece 5 temel geliştirici komuta aracından oluşacak şekilde sadeleştirildi:
  1. 📊 **Yazılım Kokpiti:** `/dashboard` (Tüm projelerin anlık durum kartları, canlı pingler, keşfedilen modüller)
  2. 🪄 **Yeni Proje & AI Prompt Sihirbazı:** `/admin/project-forge` (Yeni proje künyesi, modül/tablo seçimi, 1-tıkla terminal kodu ve AI Promptu üretimi)
  3. 📡 **Ekosistem & Keşif Botu:** `/admin/ecosystem-scanner` (Laragon'daki tüm projeleri canlı tarayıp yeni modülleri bulan otonom bot)
  4. 📈 **Geliştirme & Git Raporu:** `/admin/development-reports` (Projelerdeki son commitler, değiştirilen dosyalar, aktif branchler)
  5. 🗄️ **Veritabanı & Şema Atlası:** `/admin/database-atlas` (Ham tablolar, kolonlar, kayıt sayıları)
  6. ⚡ **Otonom Kalite Botu & QA:** `/admin/site-audit` (918 buton ve rotanın denetimi)

### 2️⃣ 📡 Otonom Ekosistem Analiz & Keşif Botu (`EcosystemAnalyzerService`)
- `C:\laragon\www\` altındaki tüm projeleri (`su-aritma`, `onur-insaat`, `cicek-evi`, `petek`, `Yenicicek` vb.) otomatik tarar.
- **Canlı Çalışma Durumu (HTTP Ping):** `http://*.test` sitelerine hafif ping atar; `🟢 200 OK (ms)` veya `Kapalı/Dev` durumunu gösterir.
- **Git Durumu:** Aktif branch'i, son commit mesajını, yazarını, zamanını ve commit bekleyen dosya sayısını okur.
- **Modül & Yetenek Keşif Radarı (Auto-Discovery):** Diğer projelerde yazılan modeller ve controllerlar taranarak `yigit-core`'da olmayanlar anında **"Yeni Keşfedilen Modül / Yetenek"** olarak listelenir (Petek ve Yenicicek'ten 30 modül başarıyla tespit edildi).

### 3️⃣ 🪄 Yeni Proje & AI Prompt Sihirbazı (`/admin/project-forge`)
- Proje künyesini (adı, amacı, domain, Laragon klasörü), altyapıyı (Cenuta cPanel, PHP sürümü, DB, mod ve tema) alır.
- İhtiyaç duyulan modülleri (15 modül) ve veritabanı tablolarını (12 tablo) seçtirir.
- Anında 2 çıktı üretir:
  1. **Tek Tıkla Terminal Scripti (PowerShell):** `robocopy` ile çekirdekten klonlayıp `.env` değişkenlerini otomatik atar.
  2. **🚀 Kusursuz AI Agent (Antigravity) Master Promptu:** Yeni projede Antigravity'ye yapıştırıldığında projenin amacını, kurallarını, Core'dan miras aldığı modülleri ve veritabanı tablolarını anında bilerek projeyi 5 dakikada ayağa kaldırır.

### 4️⃣ Kalite & Test Güvencesi
- **Tüm Yeni Sayfalar:** `/dashboard`, `/admin/project-forge`, `/admin/ecosystem-scanner`, `/admin/development-reports`, `/admin/database-atlas` rotalarının tamamı **HTTP 200 OK** döndürmektedir.
- **PHPUnit Testleri:** 31/31 Test BAŞARILI (74 assertion, 0 hata).
- **Otonom Kalite Botu (`php artisan site:audit`):** %100 Sağlık Skoru (919/919 buton kusursuz).
- **Vite & Tailwind v4:** `npm run build` hatasız derleniyor.

### 5️⃣ 🛡️ Çoklu Proje İzolasyonu & Karışıklık Çözümleri
- **Apache Varsayılan Host Düzeltildi:** `00-default.conf` dosyasında varsayılan `DocumentRoot`, `Yenicicek` klasöründen `yigit-core`'a çekildi. Böylece `localhost` veya `127.0.0.1` çağrıldığında artık Yenicicek yerine Master Kokpit açılıyor.
- **VirtualHost Alias Çakışması Giderildi:** `auto.Yenicicek.test.conf` içindeki `localhost 127.0.0.1` takma adları temizlendi, `auto.yigit-core.test.conf`'a devredildi.
- **Yenicicek APP_URL Senkronizasyonu:** `Yenicicek/.env`'deki `APP_URL=http://tazecicekler.test` (hosts'ta bulunmayan domain), Windows hosts dosyasında tanımlı olan `http://yenicicek.test` ile eşitlendi.
- **İstanbul Çiçek Evi Klon Kalıntıları Temizlendi:** `VITE_APP_NAME` düzeltildi, `SITE_MODE=ecommerce`, `THEME=rose` ve izole `SESSION_COOKIE=istanbul_cicek_evi_session` tanımlandı.
- **Master Engine vs Ajans Ayrımı:** `config/site_matrix.php` içinde `yigit-core` (Master Çekirdek) ile `yigit-ajans` (ayrı kurumsal vitrin) birbirinden tamamen ayrıldı.
- **Reform İnşaat Klasör İsmi Standartlaştırıldı:** Olmayan `insaatsite` referansı `reform-insaat` olarak güncellendi.
- **Petek (Bağımsız Mobil App) İzolasyonu:** `EcosystemAnalyzerService`, üniversite sosyal ağı modellerini (vibe, hoca puanlama vb.) Core web modül keşif radarına taşımayacak şekilde filtrelendi.

### 6️⃣ 🖥️ Bağımsız Masaüstü Uygulaması & Emojisiz Sade Tasarım
- **Masaüstü Başlatıcı:** `C:\Users\yigit\Desktop\Yiğit Core Kokpit.lnk` ve `yigit-core-desktop.bat` oluşturuldu. Chromium `--app="http://yigit-core.test/dashboard"` modu ile tarayıcı sekmeleri ve URL barı olmaksızın native bir Windows masaüstü uygulaması gibi çalışır.
- **Emoji Temizliği:** Sol menüdeki çiğ emojiler tamamen temizlendi, FontAwesome vektörel ikonlarına geçildi; gereksiz "Altyapı & Sistem" menüsü kaldırıldı.

### 7️⃣ 📋 Masaüstü Gelişim Raporları Entegrasyonu (`DesktopReportsService`)
- `C:\Users\yigit\Desktop\*_GELISIM_RAPORU.md` dosyaları (7 aktif proje: İstanbul Su Arıtma Marketi, Petek, İstanbul Çiçek Evi, Yenicicek, Yiğit Core, Immersion Player, Yiğit Ders Uygulaması) canlı taranarak arayüze bağlandı.
- Core arayüzünden doğrudan raporları canlı düzenleme, tek tıkla yeni aşama ekleme ve projeler arası zaman tünelini okuma imkanı sağlandı.

### 8️⃣ 🤖 Antigravity Komuta Merkezi & Canlı Hafıza Rehberi (`/admin/antigravity-guide`)
- Kullanıcının rehberi interaktif Blade paneline dönüştürüldü.
- **8 Sihirli Chat Başlatıcı:** Tek tıkla kopyalanabilen promptlar (Kaldığın yerden devam, Eski projeyi uyandır, Yeni başla, Fikir kumbarası, /plan, /goal, Sağlık denetimi, Masaüstü raporuna işlet).
- **8 Slash (/) Komutu Sözlüğü:** `/plan`, `/teamwork-preview`, `/boost`, `/goal`, `/grill-me`, `/learn`, `/browser`, `/schedule`.
- **3 Ayaklı Canlı Hafıza Matrisi:** Yerel projelerin `AGENTS.md`, `memory/` ve Masaüstü raporu hazırlık skoru (%0-%100).
- **Pro Taktikler & Senaryolar:** 3 gerçek senaryo ve adımları.

### 9️⃣ 📦 Tüm Yazılım Ekosistemi & Modül Envanteri (`/admin/software-inventory`)
- Kullanıcının elindeki tüm yazılımların tamamı (9 Web Sitesi + 3 Mobil Uygulama + 2 Python Masaüstü İstasyonu) tek bir çatı altında toplandı.
- **3 Mobil Uygulama Tam Entegrasyonu:**
  1. **İTÜ Petek:** React Native / Expo Web SPA + Sanctum API
  2. **İstanbul Su Arıtma Marketi Mobil Uygulaması (`su_mobil`):** `C:\su` bağımsız React Native / Expo Router (`com.isam.istanbulsuaritma`), EAS Build, filtre/yedek parça siparişi, periyodik bakım sayacı ve servis randevu modülleri. Bağlı Rapor: `ISTANBUL_SU_ARITMA_MARKETI_GELISIM_RAPORU.md`.
  3. **Yiğit Not & Tekrar Android Kilit Ekranı (`academic_mobile`):** `C:\academic-mobile` React Native 0.86 / Expo 57 / Kotlin Foreground Service (`com.workeryigit.academic`), WordBit tarzı kilit ekranı pop-up (`LockScreenService.kt`), SM-2 aralıklı tekrar algoritması, Cenuta bulut senkronu. Bağlı Rapor: `YIGIT_DERS_UYGULAMASI_GELISIM_RAPORU.md`.
- **Canlı Proje Karneleri:** Aktif sürüm, sağlık skoru (%100), son tamamlanan aşama, teknoloji yığını ve kullanılan modül sayısı gösteriliyor.
- **Aşama & Milestone Senkronu:** `DesktopReportsService`, `SoftwareInventoryController` ve Blade arayüzündeki `milestones` vs `stages` sayım uyumsuzluğu giderildi; toplam 150 kayıtlı mühendislik aşaması ve zaman tüneli eksiksiz listeleniyor.
- **Modül Künyesi & Çapraz Atlas:** 18+ modülün fonksiyonel açıklamaları, bağlı dosyaları, kullanıldığı projeler ve yeni projeye tek tıkla aktarma (klonlama promptu) desteği sağlandı.
- **Birleşik Zaman Tüneli:** Tüm masaüstü raporlarındaki aşamalar tek bir kronolojik akışta birleştirildi.

### 🔟 🗄️ Dinamik Veritabanı Atlası & Canlı Şema Denetimi (`/admin/database-atlas`)
- Statik 12 tablo sınırlandırması tamamen kaldırılarak, SQLite/MySQL üzerindeki **42 fiziksel tablonun ve 31 Eloquent modelinin tamamı** dinamik şema sorgulama motoruyla sisteme bağlandı.
- Tablolar 6 temel sektörel alana ayrıldı: E-Ticaret & Satış (11 tablo), Kurumsal & Portföy (5 tablo), SRS & Akademik (4 tablo), İçerik & SEO (8 tablo), Hukuk & KVKK (2 tablo), Sistem & Altyapı (12 tablo).
- Her tablonun canlı kayıt sayısı, gerçek kolon listesi, model eşleşmesi ve yönetim bağlantıları gösteriliyor. Bekleyen migrationlar (`php artisan migrate`) başarıyla tamamlandı (%100 Bütünlük).

### 1️⃣1️⃣ 📥 Tek Tıkla Modül & Yazılım Aktarma Butonları
- **Keşfedilen Modülleri Çekirdeğe Aktar (`/admin/ecosystem-scanner`):** Diğer projelerde yazılan modeller ve controllerlar için **"📥 Çekirdeğe Ekle"** butonu eklendi. Tek tıkla ilgili dosyayı `yigit-core`'a kopyalar ve modül kataloğuna katar.
- **Bulunan Projeleri Envantere Ekle (`/admin/ecosystem-scanner`):** Laragon veya yerel diskteki projeleri tek tıkla **"➕ Envantere Ekle"** butonu ile canlı matrise bağlar.
- **Yeni Yazılım Ekle Modalı (`/admin/software-inventory`):** Kullanıcı istediği herhangi bir projeyi veya botu görsel modal üzerinden adı, yolu, kategorisi ve rapor bağlantısıyla envantere ekleyebilir (`storage/app/custom_software.json`).

### 1️⃣2️⃣ 🏗️ Reform Mühendislik & Ekosistem Raporları Tamamlandı
- `C:\Users\yigit\Desktop\Projelerim\İnşaat sitesi (Reform Mühendislik)` altındaki tam teşekküllü Laravel projesi ve 12 aşamalı `REFORM_MUHENDISLIK_GELISIM_RAPORU.md` sisteme bağlandı.
- `DesktopReportsService`, `Projelerim` klasörlerini de güvenli ve hızlı tarayarak toplam 8 gelişim raporunu birleşik zaman tüneline işledi.
### 1️⃣3️⃣ 🧠 3 Ayaklı Canlı Hafıza Matrisi Senkronizasyonu & Çoklu Kök Desteği
- **Kullanıcı Bildirimi:** İstanbul Çiçek Evi ve Petek projelerinde `memory/` klasörü "✗ Eksik" (%65) görünüyordu ("sanki vardı bunlarınki").
- **Kök Neden Tespiti:**
  - **İstanbul Çiçek Evi:** `C:\laragon\www\istanbul-cicek-evi` kökünde 26 KB'lık detaylı `MEMORY.md` dosyası ve ikiz proje `C:\laragon\www\Yenicicek` içinde `memory/` klasörü (`activeContext.md`, `progress.md`, `projectbrief.md`, `systemPatterns.md`, `techContext.md`) mevcuttu; ancak denetçi salt `File::isDirectory('.../memory')` arıyordu.
  - **Petek:** Mobil ve ana mimari hafızası `C:\PETEK\memory` altında zengin bir arşivle (`journal.md` 267 KB, `decisions.md`, `gotchas.md`, `ideas_backlog.md`) tutuluyordu; `C:\laragon\www\petek` ise API alt kökü olduğundan doğrudan `memory/` taşımıyordu.
  - **Ders & Su Mobil:** `C:\Users\yigit\Desktop\Projelerim\Yiğit Ders Uygulaması\memory` ve `C:\laragon\www\su-aritma-market\memory` klasörleri mevcuttu.
- **Uygulanan Çözüm & Kalıcı Entegrasyon:**
  1. `C:\laragon\www\istanbul-cicek-evi\memory` ve `C:\laragon\www\petek\memory` klasörlerine tam senkronizasyon yapıldı, `journal.md` günlükleri birleştirildi.
  2. `C:\academic-mobile\memory` ve `C:\su\memory` + `C:\su\AGENTS.md` kokpitleri kuruldu ve bağlandı.
  3. `AntigravityGuideController.php` denetleyicisi güncellendi:
     - Çoklu kök desteği (`alt_paths`) eklendi (Örn: `petek` için `C:\PETEK`, `istanbul-cicek-evi` için `C:\laragon\www\Yenicicek`).
     - Hem `memory/` dizini hem de `MEMORY.md` dosyası tespit edilecek şekilde esnetildi.
     - Ekosistemdeki bağımsız mobil ve masaüstü projeleri de matrise dahil edildi.
  4. Tablodaki tüm 7 projenin (Yiğit Core, İstanbul Çiçek Evi, İTÜ Petek, İstanbul Su Arıtma Marketi, Yiğit Sınav & Ders Tekrar, Reform Mühendislik, Yeniçiçek) skorları **%100 (AGENTS: Mevcut, memory: Mevcut, Masaüstü Raporu: Bağlı)** seviyesine yükseltildi.

### 1️⃣4️⃣ 📱 Petek Mimari Ayrımı: Mobil Uygulama vs API & Web Backend
- **Kullanıcı Bildirimi:** Ekosistem kartlarında iki adet "Petek" vardı ve biri "PHP / Web (Git Yok)" olarak görünüyordu ("peteklerden biri uygulama değil mi amk").
- **Kök Neden:**
  - `C:\laragon\www\petek`: Petek'in Laravel 11 Sanctum REST API backend'i ve web sunucusu.
  - `C:\PETEK`: Petek'in esas React Native / Expo 57 mobil ve web monorepo projesi. Ancak `package.json` ve `.git` kökte değil `C:\PETEK\frontend` altındaydı. Tarayıcı kökte bunları bulamayınca projeyi yanlışlıkla `PHP / Web` ve `Git Yok` olarak etiketliyordu.
- **Uygulanan Çözüm:**
  - `EcosystemAnalyzerService.php`: Monorepo projelerinde `frontend/package.json` ve `frontend/.git` otomatik taranacak şekilde güncellendi.
  - İsimlendirme ve rozetler netleştirildi:
    - **`C:\PETEK`:** `İTÜ Petek (Mobil Platform / App)` | Rozet: `React Native / Expo 57 (Mobil)` | Git: `master` dalı, son commit `style(desktop): remove emojis...`
    - **`C:\laragon\www\petek`:** `İTÜ Petek (API & Web Backend)` | Rozet: `Laravel 11.0 (REST API)` | Git: `main` dalı
  - Senkronizasyon komutu mobil uygulama için `cd "C:\PETEK\frontend" && npx expo start` olarak ayarlandı.



