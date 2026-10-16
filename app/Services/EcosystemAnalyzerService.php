<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Throwable;

class EcosystemAnalyzerService
{
    protected string $basePath = 'C:\\laragon\\www';

    /**
     * Tüm Laragon projelerini canlı tara, Git durumlarını, HTTP erişimlerini
     * ve yeni geliştirilen modülleri otonom olarak keşfet.
     */
    public function scanAll(bool $force = false): array
    {
        $cacheKey = 'yigit_core_ecosystem_scan';

        if (! $force && Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $directories = [];
        if (File::isDirectory('C:\\yigit-core')) {
            $directories[] = 'C:\\yigit-core';
        }
        if (File::isDirectory($this->basePath)) {
            foreach (File::directories($this->basePath) as $d) {
                if (! in_array(strtolower(basename($d)), ['html', 'default', 'phpmyadmin', 'logs', 'tmp', 'yigit-core'])) {
                    $directories[] = $d;
                }
            }
        }

        $extraPaths = [
            'C:\\su',
            'C:\\academic-mobile',
            'C:\\PETEK',
            'C:\\Users\\yigit\\Desktop\\Projelerim\\İnşaat sitesi (Reform Mühendislik)',
        ];
        foreach ($extraPaths as $ep) {
            if (File::isDirectory($ep) && ! in_array($ep, $directories)) {
                $directories[] = $ep;
            }
        }

        $coreModels = $this->getPhpClassNames(base_path('app/Models'));
        $coreControllers = $this->getPhpClassNames(base_path('app/Http/Controllers'));

        $projects = [];
        $allDiscoveredModules = [];
        $totalOnline = 0;
        $totalWithPendingGit = 0;

        $matrixSites = config('site_matrix.sites', []);

        foreach ($directories as $dirPath) {
            $folderName = basename($dirPath);

            // Sistem klasörlerini atla
            if (in_array(strtolower($folderName), ['html', 'default', 'phpmyadmin', 'logs', 'tmp'])) {
                continue;
            }

            $isCurrentCore = ($dirPath === base_path() || strtolower($folderName) === 'yigit-core');

            // 1. Proje Türü & Yığın Tespiti
            $composerPath = $dirPath.DIRECTORY_SEPARATOR.'composer.json';
            $packageJsonPath = $dirPath.DIRECTORY_SEPARATOR.'package.json';
            $envPath = $dirPath.DIRECTORY_SEPARATOR.'.env';

            // Monorepo desteği (Örn: C:\PETEK\frontend\package.json)
            if (! File::exists($packageJsonPath) && File::exists($dirPath.DIRECTORY_SEPARATOR.'frontend'.DIRECTORY_SEPARATOR.'package.json')) {
                $packageJsonPath = $dirPath.DIRECTORY_SEPARATOR.'frontend'.DIRECTORY_SEPARATOR.'package.json';
            }

            $projectType = 'PHP / Web';
            $laravelVersion = null;
            $siteMode = 'custom';
            $theme = 'default';

            if (File::exists($composerPath)) {
                try {
                    $composerData = json_decode(File::get($composerPath), true) ?? [];
                    if (isset($composerData['require']['laravel/framework'])) {
                        $projectType = 'Laravel '.str_replace(['^', '~'], '', $composerData['require']['laravel/framework']);
                        $laravelVersion = $composerData['require']['laravel/framework'];
                    }
                } catch (Throwable) {
                }
            } elseif (File::exists($packageJsonPath)) {
                try {
                    $pkgData = json_decode(File::get($packageJsonPath), true) ?? [];
                    if (isset($pkgData['dependencies']['expo']) || isset($pkgData['dependencies']['react-native'])) {
                        $expoVer = isset($pkgData['dependencies']['expo']) ? 'Expo '.str_replace(['^', '~'], '', $pkgData['dependencies']['expo']) : 'React Native';
                        $projectType = "React Native / {$expoVer} (Mobil)";
                    } elseif (isset($pkgData['dependencies']['next'])) {
                        $projectType = 'Next.js';
                    } else {
                        $projectType = 'Node.js / JS';
                    }
                } catch (Throwable) {
                }
            }

            // .env Bilgileri
            $localUrl = "http://{$folderName}.test";
            if (File::exists($envPath)) {
                try {
                    $envContent = File::get($envPath);
                    if (preg_match('/^APP_URL=(.+)$/m', $envContent, $m)) {
                        $localUrl = trim($m[1], " \"'\r\n");
                    }
                    if (preg_match('/^SITE_MODE=(.+)$/m', $envContent, $m)) {
                        $siteMode = trim($m[1], " \"'\r\n");
                    }
                    if (preg_match('/^THEME=(.+)$/m', $envContent, $m)) {
                        $theme = trim($m[1], " \"'\r\n");
                    }
                } catch (Throwable) {
                }
            }

            // 2. Git & Geliştirme Raporu (Monorepo frontend/.git desteği)
            $gitCheckPath = $dirPath;
            if (! File::isDirectory($dirPath.DIRECTORY_SEPARATOR.'.git') && File::isDirectory($dirPath.DIRECTORY_SEPARATOR.'frontend'.DIRECTORY_SEPARATOR.'.git')) {
                $gitCheckPath = $dirPath.DIRECTORY_SEPARATOR.'frontend';
            }
            $gitInfo = $this->analyzeGit($gitCheckPath);
            if ($gitInfo['pending_changes_count'] > 0) {
                $totalWithPendingGit++;
            }

            // 3. Canlı HTTP Ping (Erişilebilirlik)
            $pingInfo = $this->pingUrl($localUrl);
            if ($pingInfo['is_online']) {
                $totalOnline++;
            }

            // 4. Modül & Yetenek Keşif Radarı (Auto-Discovery)
            $discoveredInProject = [];
            $independentApps = config('site_matrix.independent_apps', []);
            $isIndependent = collect($independentApps)->contains(fn ($app) => ($app['folder'] ?? '') === $folderName)
                || in_array(strtolower($folderName), ['petek', 'su', 'academic-mobile']);

            if (! $isCurrentCore && ! $isIndependent && File::isDirectory($dirPath.DIRECTORY_SEPARATOR.'app')) {
                $projectModels = $this->getPhpClassNames($dirPath.DIRECTORY_SEPARATOR.'app'.DIRECTORY_SEPARATOR.'Models');
                $projectControllers = $this->getPhpClassNames($dirPath.DIRECTORY_SEPARATOR.'app'.DIRECTORY_SEPARATOR.'Http'.DIRECTORY_SEPARATOR.'Controllers');

                $newModels = array_diff($projectModels, $coreModels);
                $newControllers = array_diff($projectControllers, $coreControllers);

                foreach ($newModels as $mName) {
                    $item = [
                        'type' => 'Model',
                        'name' => $mName,
                        'project' => $folderName,
                        'path' => "app/Models/{$mName}.php",
                    ];
                    $discoveredInProject[] = $item;
                    $allDiscoveredModules[] = $item;
                }

                foreach ($newControllers as $cName) {
                    $item = [
                        'type' => 'Controller',
                        'name' => $cName,
                        'project' => $folderName,
                        'path' => "app/Http/Controllers/{$cName}.php",
                    ];
                    $discoveredInProject[] = $item;
                    $allDiscoveredModules[] = $item;
                }
            }

            // 5. İsimlendirme, Rol & Platform Ayrımı
            $siteName = ucwords(str_replace(['-', '_'], ' ', $folderName));

            if ($folderName === 'PETEK' || $dirPath === 'C:\\PETEK') {
                $siteName = 'İTÜ Petek (Mobil Platform / App)';
                $projectType = 'React Native / Expo 57 (Mobil)';
                $localUrl = 'http://localhost:8081';
                $syncCmd = 'cd "C:\\PETEK\\frontend" && npx expo start';
            } elseif ($folderName === 'petek' || $dirPath === 'C:\\laragon\\www\\petek') {
                $siteName = 'İTÜ Petek (API & Web Backend)';
                $projectType = 'Laravel 11.0 (REST API)';
                $localUrl = 'http://petek.test';
                $syncCmd = 'php artisan site:sync petek';
            } elseif ($folderName === 'su' || $dirPath === 'C:\\su') {
                $siteName = 'İstanbul Su Arıtma (Mobil)';
                $projectType = 'React Native / Expo 54 (Mobil)';
                $localUrl = 'http://localhost:8081';
                $syncCmd = 'cd "C:\\su" && npx expo start';
            } elseif ($folderName === 'academic-mobile' || $dirPath === 'C:\\academic-mobile') {
                $siteName = 'Academic Mobile (Sınav Tekrar & Kilit Ekranı)';
                $projectType = 'React Native / Expo 57 (Mobil)';
                $localUrl = 'http://localhost:8081';
                $syncCmd = 'cd "C:\\academic-mobile" && npx expo start';
            } elseif (str_contains(strtolower($folderName), 'reform')) {
                $siteName = 'Reform Mühendislik & İnşaat';
                $localUrl = 'http://reform-insaat.test';
                $syncCmd = 'php artisan site:sync reform-insaat';
            } else {
                foreach ($matrixSites as $s) {
                    if (($s['folder'] ?? '') === $folderName) {
                        $siteName = $s['name'] ?? $siteName;
                        break;
                    }
                }
                foreach ($independentApps as $ia) {
                    if (($ia['folder'] ?? '') === $folderName) {
                        $siteName = $ia['name'] ?? $siteName;
                        break;
                    }
                }
                $syncCmd = "php artisan site:sync {$folderName}";
            }

            $projects[$folderName] = [
                'folder' => $folderName,
                'name' => $siteName,
                'path' => $dirPath,
                'is_core' => $isCurrentCore,
                'is_independent' => $isIndependent,
                'type' => $projectType,
                'mode' => $siteMode,
                'theme' => $theme,
                'local_url' => $localUrl,
                'ping' => $pingInfo,
                'git' => $gitInfo,
                'discovered_modules' => $discoveredInProject,
                'sync_cmd' => $syncCmd,
                'clone_cmd' => "robocopy \"C:\\laragon\\www\\yigit-core\" \"{$dirPath}\" /E /XD vendor node_modules storage\\logs .git",
            ];
        }

        $result = [
            'projects' => $projects,
            'summary' => [
                'total_projects' => count($projects),
                'online_projects' => $totalOnline,
                'pending_git_projects' => $totalWithPendingGit,
                'discovered_modules_count' => count($allDiscoveredModules),
            ],
            'discovered_modules' => $allDiscoveredModules,
            'scanned_at' => now()->translatedFormat('d F Y, H:i:s'),
        ];

        // 5 dakikalık önbellek (kullanıcı 'Tazele' butonuna basınca $force ile anında yenilenir)
        Cache::put($cacheKey, $result, 300);

        return $result;
    }

    /**
     * Bir klasördeki Git durumunu, son commit'i ve bekleyen dosyaları çözümler.
     */
    protected function analyzeGit(string $path): array
    {
        $gitDir = $path.DIRECTORY_SEPARATOR.'.git';
        if (! File::isDirectory($gitDir)) {
            return [
                'has_git' => false,
                'branch' => 'Git Yok',
                'last_commit_hash' => null,
                'last_commit_msg' => 'Git deposu başlatılmadı',
                'last_commit_author' => null,
                'last_commit_time' => null,
                'pending_changes_count' => 0,
            ];
        }

        // Branch tespiti
        $branch = 'main';
        $headFile = $gitDir.DIRECTORY_SEPARATOR.'HEAD';
        if (File::exists($headFile)) {
            $headContent = trim(File::get($headFile));
            if (str_starts_with($headContent, 'ref: refs/heads/')) {
                $branch = substr($headContent, 16);
            }
        }

        // Son Commit Bilgisi
        $lastCommitHash = null;
        $lastCommitMsg = 'Henüz commit atılmadı';
        $lastCommitAuthor = null;
        $lastCommitTime = null;

        $cmdLog = "git -C \"{$path}\" log -1 --pretty=format:\"%h|%an|%ar|%s\" 2>NUL";
        $logOutput = @shell_exec($cmdLog);

        if (! empty($logOutput) && str_contains($logOutput, '|')) {
            $parts = explode('|', trim($logOutput), 4);
            $lastCommitHash = $parts[0] ?? null;
            $lastCommitAuthor = $parts[1] ?? null;
            $lastCommitTime = $parts[2] ?? null;
            $lastCommitMsg = $parts[3] ?? 'Commit';
        }

        // Değiştirilmiş / Bekleyen Dosya Sayısı
        $cmdStatus = "git -C \"{$path}\" status --porcelain 2>NUL";
        $statusOutput = @shell_exec($cmdStatus);
        $pendingCount = 0;
        if (! empty($statusOutput)) {
            $lines = array_filter(explode("\n", trim($statusOutput)));
            $pendingCount = count($lines);
        }

        return [
            'has_git' => true,
            'branch' => $branch,
            'last_commit_hash' => $lastCommitHash,
            'last_commit_msg' => $lastCommitMsg,
            'last_commit_author' => $lastCommitAuthor,
            'last_commit_time' => $lastCommitTime,
            'pending_changes_count' => $pendingCount,
        ];
    }

    /**
     * Verilen yerel URL'e hafif ve hızlı bir HTTP ping atar.
     */
    protected function pingUrl(string $url): array
    {
        $start = microtime(true);
        try {
            $response = Http::timeout(2.5)->connectTimeout(1.5)->withoutVerifying()->get($url);
            $latency = round((microtime(true) - $start) * 1000, 1);

            return [
                'is_online' => $response->successful() || $response->redirect(),
                'status_code' => $response->status(),
                'latency_ms' => $latency,
            ];
        } catch (Throwable) {
            return [
                'is_online' => false,
                'status_code' => 'OFFLINE',
                'latency_ms' => null,
            ];
        }
    }

    /**
     * Belirtilen dizindeki PHP sınıflarının isimlerini dizi olarak toplar.
     */
    protected function getPhpClassNames(string $dir): array
    {
        if (! File::isDirectory($dir)) {
            return [];
        }

        $classes = [];
        $files = File::files($dir);
        foreach ($files as $file) {
            if ($file->getExtension() === 'php') {
                $classes[] = $file->getFilenameWithoutExtension();
            }
        }

        return $classes;
    }
}
