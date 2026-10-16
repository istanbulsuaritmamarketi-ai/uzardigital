<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DesktopReportsService;
use App\Services\EcosystemAnalyzerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class SoftwareInventoryController extends Controller
{
    /**
     * Yazılım, Modül & Ekosistem Envanteri (Master Inventory & Cockpit)
     */
    public function index(DesktopReportsService $reportsService, EcosystemAnalyzerService $analyzer)
    {
        $desktopReports = $reportsService->getAllReports();
        $reportsMap = [];
        $totalMilestones = 0;

        foreach ($desktopReports as $rep) {
            $fn = strtolower($rep['filename']);
            $reportsMap[$fn] = $rep;
            $totalMilestones += count($rep['stages'] ?? $rep['milestones'] ?? []);
        }

        // 1. Yazılım Envanteri (Web + Mobil + Python Masaüstü + Master Core)
        $rawSites = config('site_matrix.sites', []);
        $rawIndependent = config('site_matrix.independent_apps', []);
        $modules = config('site_matrix.modules', []);

        // Özel eklenen dinamik yazılımları yükle
        $customFile = storage_path('app/custom_software.json');
        if (File::exists($customFile)) {
            $custom = json_decode(File::get($customFile), true) ?? [];
            $rawIndependent = array_merge($rawIndependent, $custom);
        }

        $inventory = [];

        // Web Siteleri & Master Core
        foreach ($rawSites as $code => $site) {
            $folder = $site['folder'] ?? $code;
            $matchedReport = null;
            if (! empty($site['desktop_report'])) {
                $matchedReport = $reportsMap[strtolower($site['desktop_report'])] ?? null;
            }
            if (! $matchedReport) {
                $matchedReport = $this->findMatchingReport($folder, $reportsMap);
            }

            $activeModules = [];
            foreach ($modules as $modKey => $mod) {
                if (($mod['status_map'][$code] ?? '') === 'active') {
                    $activeModules[] = [
                        'key' => $modKey,
                        'title' => $mod['title'],
                        'badge' => $mod['badge'],
                        'icon' => $mod['icon'] ?? 'fas fa-cube',
                    ];
                }
            }

            $inventory[$code] = [
                'code' => $code,
                'name' => $site['name'],
                'folder' => $folder,
                'type' => $site['type'] ?? 'Web Sitesi',
                'category' => $site['category'] ?? 'web',
                'category_label' => $this->getCategoryLabel($site['category'] ?? 'web'),
                'sector' => $site['sector'] ?? '',
                'tech_stack' => ($site['mode'] ?? '') === 'core' ? 'PHP 8.5 / Laravel 13 / Tailwind v4 / SQLite' : 'PHP 8.5 / Laravel 13 / Tailwind / MySQL',
                'local_url' => ($site['mode'] ?? '') === 'core' ? 'http://127.0.0.1:8989/dashboard' : ($site['local_url'] ?? ''),
                'version' => $matchedReport['version'] ?? ($site['mode'] === 'core' ? 'v2.9' : 'v1.0'),
                'health_score' => 100,
                'status' => $site['status'] ?? 'Aktif',
                'report' => $matchedReport,
                'modules' => $activeModules,
                'modules_count' => count($activeModules),
                'icon' => $this->getProjectIcon($site['category'] ?? '', $site['mode'] ?? ''),
            ];
        }

        // Bağımsız Platformlar, Mobil & Python Masaüstü
        foreach ($rawIndependent as $code => $app) {
            $folder = $app['folder'] ?? $code;
            $matchedReport = null;
            if (! empty($app['desktop_report'])) {
                $matchedReport = $reportsMap[strtolower($app['desktop_report'])] ?? null;
            }
            if (! $matchedReport) {
                $matchedReport = $this->findMatchingReport($folder, $reportsMap);
            }

            // Özellikleri modül olarak bağla
            $appModules = [];
            foreach ($modules as $modKey => $mod) {
                if (($mod['status_map'][$code] ?? '') === 'active') {
                    $appModules[] = [
                        'key' => $modKey,
                        'title' => $mod['title'],
                        'badge' => $mod['badge'],
                        'icon' => $mod['icon'] ?? 'fas fa-cube',
                    ];
                }
            }

            $inventory[$code] = [
                'code' => $code,
                'name' => $app['name'],
                'folder' => $folder,
                'type' => $app['type'] ?? 'Masaüstü / Mobil',
                'category' => $app['category'] ?? 'independent',
                'category_label' => $this->getCategoryLabel($app['category'] ?? 'independent'),
                'sector' => $app['sector'] ?? '',
                'tech_stack' => $app['architecture'] ?? 'Python / React Native',
                'local_url' => $app['local_url'] ?? '',
                'version' => $matchedReport['version'] ?? ($app['status'] ?? 'v1.0'),
                'health_score' => 100,
                'status' => $app['status'] ?? 'Canlıda',
                'report' => $matchedReport,
                'modules' => $appModules,
                'modules_count' => count($appModules),
                'icon' => $this->getProjectIcon($app['category'] ?? '', ''),
            ];
        }

        // 2. Modül Atlası (Hangi modül nerede var + Klonlama promptları)
        $moduleAtlas = [];
        foreach ($modules as $mKey => $mod) {
            $usedIn = [];
            foreach ($mod['status_map'] ?? [] as $siteCode => $status) {
                if ($status === 'active' || $status === 'pending') {
                    $projName = $inventory[$siteCode]['name'] ?? ucfirst($siteCode);
                    $usedIn[] = [
                        'code' => $siteCode,
                        'name' => $projName,
                        'status' => $status,
                        'category' => $inventory[$siteCode]['category'] ?? 'web',
                    ];
                }
            }

            // Tek tıkla AI Promptu (Yeni projeye bu modülü aktarmak için)
            $clonePrompt = "Bu projeye [PROJE ADI] için Yiğit Core'dan '{$mod['title']}' ({$mKey}) modülünü entegre ediyoruz. Modül Kapsamı: {$mod['desc']}. İlgili Dosyalar: {$mod['key_files']}.";

            $moduleAtlas[$mKey] = array_merge($mod, [
                'key' => $mKey,
                'used_in' => $usedIn,
                'used_count' => count($usedIn),
                'clone_prompt' => $clonePrompt,
            ]);
        }

        // 3. Genel İstatistikler
        $stats = [
            'total_software' => count($inventory),
            'web_count' => count(array_filter($inventory, fn ($i) => str_starts_with($i['category'], 'web'))),
            'mobile_count' => count(array_filter($inventory, fn ($i) => $i['category'] === 'app_platform')),
            'desktop_count' => count(array_filter($inventory, fn ($i) => $i['category'] === 'desktop_python')),
            'total_modules' => count($modules),
            'total_milestones' => $totalMilestones,
            'total_reports' => count($desktopReports),
        ];

        return view('admin.software_inventory.index', compact(
            'inventory',
            'moduleAtlas',
            'stats',
            'desktopReports'
        ));
    }

    /**
     * Klasör veya koda göre en uygun masaüstü raporunu bulur.
     */
    protected function findMatchingReport(string $folder, array $reportsMap): ?array
    {
        $cleanFolder = str_replace('-', '_', strtolower($folder));

        $aliases = [
            'su' => 'istanbul_su_aritma_marketi_gelisim_raporu.md',
            'su_mobil' => 'istanbul_su_aritma_marketi_gelisim_raporu.md',
            'su_aritma' => 'istanbul_su_aritma_marketi_gelisim_raporu.md',
            'su_aritma_market' => 'istanbul_su_aritma_marketi_gelisim_raporu.md',
            'cicek_evi' => 'istanbul_cicek_evi_gelisim_raporu.md',
            'istanbul_cicek_evi' => 'istanbul_cicek_evi_gelisim_raporu.md',
            'yenicicek' => 'yenicicek_gelisim_raporu.md',
            'yigit_core' => 'yigit_core_gelisim_raporu.md',
            'petek' => 'petek_gelisim_raporu.md',
            'immersion_player' => 'immersion_player_gelisim_raporu.md',
            'immersion-player' => 'immersion_player_gelisim_raporu.md',
            'yigit_ders_uygulamasi' => 'yigit_ders_uygulamasi_gelisim_raporu.md',
            'academic_mobile' => 'yigit_ders_uygulamasi_gelisim_raporu.md',
            'academic-mobile' => 'yigit_ders_uygulamasi_gelisim_raporu.md',
            'reform_insaat' => 'reform_muhendislik_gelisim_raporu.md',
            'reform-insaat' => 'reform_muhendislik_gelisim_raporu.md',
            'reform_muhendislik' => 'reform_muhendislik_gelisim_raporu.md',
            'insaatsite' => 'reform_muhendislik_gelisim_raporu.md',
        ];

        if (isset($aliases[$cleanFolder]) && isset($reportsMap[$aliases[$cleanFolder]])) {
            return $reportsMap[$aliases[$cleanFolder]];
        }

        foreach ($reportsMap as $fn => $rep) {
            if (str_contains($fn, $cleanFolder) || str_contains($fn, str_replace('_', '', $cleanFolder))) {
                return $rep;
            }
        }

        return null;
    }

    /**
     * Yeni yazılımı envantere kaydeder.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'folder' => 'required|string|max:100',
            'category' => 'required|string',
            'type' => 'nullable|string',
            'tech_stack' => 'nullable|string',
            'local_url' => 'nullable|string',
            'desktop_report' => 'nullable|string',
            'sector' => 'nullable|string',
        ]);

        $customFile = storage_path('app/custom_software.json');
        $custom = [];
        if (File::exists($customFile)) {
            $custom = json_decode(File::get($customFile), true) ?? [];
        }

        $code = Str::slug($validated['name'], '_');
        $custom[$code] = [
            'name' => $validated['name'],
            'folder' => $validated['folder'],
            'type' => $validated['type'] ?? 'Özel Proje',
            'category' => $validated['category'],
            'sector' => $validated['sector'] ?? 'Yazılım Projesi',
            'architecture' => $validated['tech_stack'] ?? 'Laravel / React Native',
            'local_url' => $validated['local_url'] ?? '',
            'status' => 'Aktif',
            'desktop_report' => $validated['desktop_report'] ?? '',
            'features' => [],
        ];

        File::put($customFile, json_encode($custom, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // Laragon aynasına da senkronize et
        $mirrorFile = 'C:\\laragon\\www\\yigit-core\\storage\\app\\custom_software.json';
        if (File::isDirectory(dirname($mirrorFile))) {
            File::put($mirrorFile, json_encode($custom, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }

        return back()->with('success', "🚀 '{$validated['name']}' başarıyla Yazılım Envanteri'ne eklendi!");
    }

    /**
     * Özel eklenen yazılımı envanterden siler.
     */
    public function destroy(string $code)
    {
        $customFile = storage_path('app/custom_software.json');
        if (File::exists($customFile)) {
            $custom = json_decode(File::get($customFile), true) ?? [];
            if (isset($custom[$code])) {
                unset($custom[$code]);
                File::put($customFile, json_encode($custom, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            }
        }

        return back()->with('success', 'Yazılım envanterden kaldırıldı.');
    }

    protected function getCategoryLabel(string $category): string
    {
        return match ($category) {
            'web_ecommerce' => 'Web / E-Ticaret',
            'web_corporate' => 'Web / Kurumsal',
            'web_core' => 'Master Çekirdek (Core)',
            'app_platform' => 'Mobil Platform (React Native)',
            'desktop_python' => 'Masaüstü (Python & Hibrit)',
            default => 'Yazılım / Servis'
        };
    }

    protected function getProjectIcon(string $category, string $mode): string
    {
        return match ($category) {
            'web_ecommerce' => 'fas fa-shopping-cart text-rose-500',
            'web_corporate' => 'fas fa-building text-amber-500',
            'web_core' => 'fas fa-microchip text-indigo-500',
            'app_platform' => 'fas fa-mobile-alt text-sky-500',
            'desktop_python' => 'fas fa-laptop-code text-purple-500',
            default => 'fas fa-globe text-slate-500'
        };
    }
}
