<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Throwable;

class DesktopReportsService
{
    protected string $desktopPath = 'C:\\Users\\yigit\\Desktop';

    /**
     * Masaüstündeki tüm gelişim raporu (*_GELISIM_RAPORU.md) dosyalarını tarar ve yapılandırılmış dizi olarak döner.
     */
    public function getAllReports(): array
    {
        if (! File::isDirectory($this->desktopPath)) {
            return [];
        }

        $files = File::files($this->desktopPath);
        $projelerimPath = $this->desktopPath.DIRECTORY_SEPARATOR.'Projelerim';
        if (File::isDirectory($projelerimPath)) {
            try {
                // Sadece 1. seviye klasörleri tara (venv/node_modules/bin derinliklerine girmeden)
                foreach (File::directories($projelerimPath) as $subDir) {
                    $dirName = strtolower(basename($subDir));
                    if (in_array($dirName, ['venv', 'node_modules', '.git', 'bin', 'media_storage', '__pycache__'])) {
                        continue;
                    }
                    foreach (File::files($subDir) as $sf) {
                        if (str_ends_with(strtoupper($sf->getFilename()), '_GELISIM_RAPORU.MD')) {
                            $files[] = $sf;
                        }
                    }
                }
            } catch (Throwable) {
            }
        }

        $reports = [];
        $seen = [];

        foreach ($files as $file) {
            $filename = $file->getFilename();
            $lowerFn = strtolower($filename);

            if (isset($seen[$lowerFn])) {
                continue;
            }
            $seen[$lowerFn] = true;

            if (str_ends_with(strtoupper($filename), '_GELISIM_RAPORU.MD')) {
                try {
                    $parsed = $this->parseReportFile($file->getPathname());
                    if ($parsed) {
                        $reports[] = $parsed;
                    }
                } catch (Throwable) {
                    // Hatalı dosyayı atla
                }
            }
        }

        // Son güncellenen en üstte olacak şekilde sırala
        usort($reports, fn ($a, $b) => $b['mtime'] <=> $a['mtime']);

        return $reports;
    }

    /**
     * Tek bir rapor dosyasını dosya adına göre okur.
     */
    public function getReport(string $filename): ?array
    {
        $safeFilename = basename($filename);
        $fullPath = $this->desktopPath.DIRECTORY_SEPARATOR.$safeFilename;

        if (! File::exists($fullPath)) {
            return null;
        }

        return $this->parseReportFile($fullPath);
    }

    /**
     * Rapor içeriğini doğrudan masaüstü dosyasına kaydeder.
     */
    public function saveReport(string $filename, string $content): bool
    {
        $safeFilename = basename($filename);
        if (! str_ends_with(strtoupper($safeFilename), '_GELISIM_RAPORU.MD')) {
            return false;
        }

        $fullPath = $this->desktopPath.DIRECTORY_SEPARATOR.$safeFilename;

        return File::put($fullPath, $content) !== false;
    }

    /**
     * Rapora doğrudan yeni bir mühendislik aşaması (milestone) ekler ve Son Güncelleme zamanını günceller.
     */
    public function appendMilestone(string $filename, string $title, string $details, ?string $newVersion = null): bool
    {
        $report = $this->getReport($filename);
        if (! $report) {
            return false;
        }

        $content = $report['raw_content'];
        $nowStr = Carbon::now()->format('d.m.Y - H:i');

        // Yeni aşama numarası hesapla (mevcut aşama sayısı + 1)
        $nextStageNum = ($report['milestones_count'] ?? 0) + 1;

        // Aşama Markdown bloğu
        $milestoneBlock = "### 📌 [{$nowStr}] — Aşama {$nextStageNum}: ".trim($title)."\n";

        $detailsTrimmed = trim($details);
        if (! empty($detailsTrimmed)) {
            $lines = explode("\n", $detailsTrimmed);
            foreach ($lines as $line) {
                $line = trim($line);
                if (empty($line)) {
                    continue;
                }
                if (! str_starts_with($line, '*') && ! str_starts_with($line, '-')) {
                    $milestoneBlock .= '* '.$line."\n";
                } else {
                    $milestoneBlock .= $line."\n";
                }
            }
        }
        $milestoneBlock .= "\n";

        // 1. ZAMAN TÜNELİ başlığının hemen altına ekle
        $patternTimeline = '/(##\s*📅\s*2\.\s*ZAMAN TÜNELİ[^\n\r]*\r?\n)/i';
        if (preg_match($patternTimeline, $content, $m)) {
            $content = preg_replace($patternTimeline, '$1'."\n".$milestoneBlock, $content, 1);
        } else {
            $content .= "\n\n".$milestoneBlock;
        }

        // 2. Son Güncelleme satırını yenile
        $patternUpdate = '/>\s*\*\*Son Güncelleme:\*\*[^\n\r]*/i';
        $content = preg_replace($patternUpdate, "> **Son Güncelleme:** {$nowStr}", $content, 1);

        // 3. Varsa Aktif Sürüm satırını güncelle
        if (! empty($newVersion)) {
            $patternVersion = '/>\s*\*\*Aktif Sürüm:\*\*\s*`[^`]+`/i';
            $content = preg_replace($patternVersion, "> **Aktif Sürüm:** `{$newVersion}`", $content, 1);
        }

        return $this->saveReport($filename, $content);
    }

    /**
     * Yeni bir proje için masaüstünde sıfır standart gelişim raporu üretir.
     */
    public function createReport(string $projectName, string $folder, string $type, string $localUrl): string
    {
        $slug = Str::upper(Str::slug($folder, '_'));
        $filename = "{$slug}_GELISIM_RAPORU.md";
        $fullPath = $this->desktopPath.DIRECTORY_SEPARATOR.$filename;
        $nowStr = Carbon::now()->format('d.m.Y - H:i');

        $template = <<<MARKDOWN
# 🚀 {$projectName} — Canlı Yönetici Özeti & Gelişim Raporu

> **Son Güncelleme:** {$nowStr}  
> **Aktif Sürüm:** `v1.0 (Master Core Klonu & İlk Kurulum)`  
> **Proje Sahibi:** Yiğit Uzar  
> **Yerel Dağıtım:** `{$localUrl}`  
> **Çalışma Ortamı:** Windows Laragon (Apache, PHP 8.4/8.5, SQLite/MySQL)  
> **Dosya Lokasyonu:** `C:\\laragon\\www\\{$folder}`  

---

## 📊 1. Canlı Sistem & Sağlık Panosu

| Rozet / Metrik | Durum | Açıklama |
| :--- | :--- | :--- |
| **🎯 Genel Sağlık Skoru** | **%100 KUSURSUZ** | Master Core şablonundan başarıyla türetildi. |
| **🌐 Web Dağıtımı** | **AKTİF (200 OK)** | `{$localUrl}` adresi yerel Apache üzerinden yayında. |
| **🛡️ Proje İzolasyonu** | **İZOLE EDİLDİ** | Bağımsız veritabanı, oturum çerezi ve .env yapılandırması. |
| **⚡ Mod & Tema** | **{$type}** | Yiğit Core master mimarisiyle entegre. |

---

## 📅 2. ZAMAN TÜNELİ (Mühendislik & Geliştirme Kütüğü)

### 📌 [{$nowStr}] — Aşama 1: Projenin Başlatılması & Core Entegrasyonu
* **İşlem:** Yiğit Core Master Konsol üzerinden yeni proje olarak üretildi.
* **Altyapı:** Yerel sanal sunucu ve bağımsız Git deposu hazırlandı.

---

## 💡 3. Fikir Kumbarasındaki Aktif Hedefler

1. [ ] Sektörel ürün ve içeriklerin yüklenmesi.
2. [ ] Tasarım ve renk paleti özelleştirmeleri.
3. [ ] Test ve kalite güvence (QA) denetimleri.

MARKDOWN;

        File::put($fullPath, $template);

        return $filename;
    }

    /**
     * Tek bir .md dosyasını satır satır çözümler.
     */
    protected function parseReportFile(string $filePath): ?array
    {
        $raw = File::get($filePath);
        $filename = basename($filePath);
        $mtime = File::lastModified($filePath);

        // 1. Proje İsmi & İkonu
        $title = str_replace(['_GELISIM_RAPORU.md', '_GELISIM_RAPORU.MD', '.md'], '', $filename);
        $title = ucwords(str_replace('_', ' ', strtolower($title)));

        if (preg_match('/^#\s*(.+?)(?:—|--|-|Canlı|$)/um', $raw, $m)) {
            $parsedTitle = trim(preg_replace('/[\x{1F600}-\x{1F64F}\x{1F300}-\x{1F5FF}\x{1F680}-\x{1F6FF}\x{2600}-\x{26FF}\x{2700}-\x{27BF}]/u', '', $m[1]));
            if (! empty($parsedTitle)) {
                $title = $parsedTitle;
            }
        }

        // 2. Metadata (Sürüm, Son Güncelleme, Sahibi, Dağıtım)
        $version = 'v1.0';
        if (preg_match('/>\s*\*\*Aktif Sürüm:\*\*\s*`?([^`\n\r]+)`?/i', $raw, $m)) {
            $version = trim($m[1]);
        }

        $lastUpdated = Carbon::createFromTimestamp($mtime)->translatedFormat('d F Y, H:i');
        if (preg_match('/>\s*\*\*Son Güncelleme:\*\*\s*([^\n\r]+)/i', $raw, $m)) {
            $lastUpdated = trim($m[1]);
        }

        $owner = 'Yiğit Uzar';
        if (preg_match('/>\s*\*\*Proje Sahibi:\*\*\s*([^\n\r]+)/i', $raw, $m)) {
            $owner = trim($m[1]);
        }

        $localUrl = null;
        if (preg_match('/>\s*\*\*Yerel Dağıtım[^:]*:\*\*\s*`?([^\`\n\r]+)`?/i', $raw, $m)) {
            $localUrl = trim($m[1]);
            // Parantez içi temizle
            if (str_contains($localUrl, '(')) {
                $localUrl = trim(explode('(', $localUrl)[0]);
            }
        }

        // 3. Sağlık Puanı
        $healthScore = '%100';
        if (preg_match('/🎯[^*]+\*\*\s*\|\s*\*\*([^*|\r\n]+)\*\*/i', $raw, $m)) {
            $healthScore = trim($m[1]);
        } elseif (preg_match('/Sağlık[^*]+\*\*\s*\|\s*\*\*([^*|\r\n]+)\*\*/i', $raw, $m)) {
            $healthScore = trim($m[1]);
        }

        // 4. Aşamalar (Milestones) Tespiti
        $stages = [];
        if (preg_match_all('/###\s*📌\s*\[(.*?)\]\s*—\s*(Aşama\s*\d+[^:\n\r]*):?(.*?)(?=(?:###\s*📌|\Z|##\s*💡|##\s*🎯))/uis', $raw, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $dateStr = trim($match[1]);
                $stageTag = trim($match[2]);
                $stageTitle = trim($match[3] ?? '');

                // Bullet points topla
                $bullets = [];
                $rawBody = $match[0];
                if (preg_match_all('/^\s*[\*\-]\s+(.+)$/m', $rawBody, $bMatches)) {
                    $bullets = array_map('trim', $bMatches[1]);
                }

                $stages[] = [
                    'date' => $dateStr,
                    'stage' => $stageTag,
                    'title' => $stageTitle,
                    'bullets' => array_slice($bullets, 0, 5),
                    'items' => array_slice($bullets, 0, 5),
                ];
            }
        }

        $latestMilestone = ! empty($stages) ? ($stages[0]['stage'].': '.$stages[0]['title']) : 'Kayıtlı aşama bulunmuyor';

        // 5. İkon ve Renk Belirleme
        $meta = $this->determineProjectMeta($filename, $title);

        return [
            'filename' => $filename,
            'slug' => Str::slug(str_replace('_GELISIM_RAPORU.md', '', $filename)),
            'title' => $title,
            'version' => $version,
            'last_updated' => $lastUpdated,
            'owner' => $owner,
            'local_url' => $localUrl,
            'health_score' => $healthScore,
            'milestones_count' => count($stages),
            'latest_milestone' => $latestMilestone,
            'stages' => $stages,
            'milestones' => $stages,
            'filesize_kb' => round(filesize($filePath) / 1024, 1),
            'mtime' => $mtime,
            'mtime_diff' => Carbon::createFromTimestamp($mtime)->diffForHumans(),
            'icon' => $meta['icon'],
            'color' => $meta['color'],
            'raw_content' => $raw,
        ];
    }

    /**
     * Proje ismine göre temiz FontAwesome ikonu ve tema rengi atar.
     */
    protected function determineProjectMeta(string $filename, string $title): array
    {
        $fn = strtolower($filename);
        $t = strtolower($title);

        if (str_contains($fn, 'su_aritma') || str_contains($t, 'su arıtma')) {
            return ['icon' => 'fas fa-tint', 'color' => 'sky'];
        }
        if (str_contains($fn, 'cicek_evi') || str_contains($t, 'çiçek evi')) {
            return ['icon' => 'fas fa-spa', 'color' => 'rose'];
        }
        if (str_contains($fn, 'yenicicek') || str_contains($t, 'yeniçiçek')) {
            return ['icon' => 'fas fa-fan', 'color' => 'blue'];
        }
        if (str_contains($fn, 'petek') || str_contains($t, 'petek')) {
            return ['icon' => 'fas fa-graduation-cap', 'color' => 'amber'];
        }
        if (str_contains($fn, 'yigit_core') || str_contains($t, 'core')) {
            return ['icon' => 'fas fa-microchip', 'color' => 'indigo'];
        }
        if (str_contains($fn, 'immersion') || str_contains($t, 'immersion')) {
            return ['icon' => 'fas fa-play-circle', 'color' => 'purple'];
        }
        if (str_contains($fn, 'ders') || str_contains($t, 'ders')) {
            return ['icon' => 'fas fa-book-open', 'color' => 'emerald'];
        }
        if (str_contains($fn, 'reform') || str_contains($t, 'reform')) {
            return ['icon' => 'fas fa-building', 'color' => 'amber'];
        }

        return ['icon' => 'fas fa-file-code', 'color' => 'slate'];
    }
}
