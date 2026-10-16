<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DesktopReportsService;
use App\Services\EcosystemAnalyzerService;
use Illuminate\Http\Request;

class DevelopmentReportsController extends Controller
{
    /**
     * Masaüstü Gelişim Raporları & Git Değişiklik Zaman Çizelgesi
     */
    public function index(Request $request, DesktopReportsService $reportsService, EcosystemAnalyzerService $analyzer)
    {
        $force = $request->boolean('refresh', false);

        // 1. Masaüstündeki Canlı *_GELISIM_RAPORU.md Dosyaları
        $desktopReports = $reportsService->getAllReports();

        // 2. Git ve Laragon Projeleri
        $gitData = $analyzer->scanAll($force);

        // 3. İstatistikler
        $totalReports = count($desktopReports);
        $totalMilestones = collect($desktopReports)->sum('milestones_count');

        // Seçili proje (varsayılan: son güncellenen)
        $selectedSlug = $request->query('project');
        $activeReport = null;

        if ($selectedSlug) {
            $activeReport = collect($desktopReports)->firstWhere('slug', $selectedSlug);
        }
        if (! $activeReport && ! empty($desktopReports)) {
            $activeReport = $desktopReports[0];
        }

        return view('admin.development_reports.index', compact(
            'desktopReports',
            'gitData',
            'totalReports',
            'totalMilestones',
            'activeReport'
        ));
    }

    /**
     * Tek bir raporun detaylarını JSON veya metin olarak döndürür (AJAX/Modal için).
     */
    public function show(string $filename, DesktopReportsService $reportsService)
    {
        $report = $reportsService->getReport($filename);
        if (! $report) {
            return response()->json(['error' => 'Rapor bulunamadı.'], 404);
        }

        return response()->json($report);
    }

    /**
     * Masaüstü rapor dosyasını doğrudan günceller ve kaydeder.
     */
    public function save(Request $request, DesktopReportsService $reportsService)
    {
        $request->validate([
            'filename' => 'required|string',
            'content' => 'required|string',
        ]);

        $success = $reportsService->saveReport($request->input('filename'), $request->input('content'));

        if ($request->wantsJson()) {
            return response()->json([
                'success' => $success,
                'message' => $success ? 'Gelişim raporu başarıyla masaüstüne kaydedildi.' : 'Kayıt sırasında hata oluştu.',
            ]);
        }

        return back()->with('success', 'Gelişim raporu başarıyla masaüstüne kaydedildi.');
    }

    /**
     * Rapora doğrudan yeni bir mühendislik aşaması (Aşama X) ekler.
     */
    public function appendMilestone(Request $request, DesktopReportsService $reportsService)
    {
        $request->validate([
            'filename' => 'required|string',
            'stage_title' => 'required|string|max:255',
            'details' => 'nullable|string',
            'new_version' => 'nullable|string|max:50',
        ]);

        $success = $reportsService->appendMilestone(
            $request->input('filename'),
            $request->input('stage_title'),
            $request->input('details', ''),
            $request->input('new_version')
        );

        if ($request->wantsJson()) {
            return response()->json([
                'success' => $success,
                'message' => $success ? 'Yeni aşama gelişim raporuna işlendi ve zaman damgası güncellendi.' : 'Aşama eklenemedi.',
            ]);
        }

        return back()->with('success', 'Yeni aşama gelişim raporuna işlendi ve zaman damgası güncellendi.');
    }

    /**
     * Yeni bir proje için masaüstünde rapor oluşturur.
     */
    public function create(Request $request, DesktopReportsService $reportsService)
    {
        $request->validate([
            'project_name' => 'required|string|max:100',
            'folder' => 'required|string|max:100',
            'type' => 'required|string|max:50',
            'local_url' => 'required|string|max:255',
        ]);

        $filename = $reportsService->createReport(
            $request->input('project_name'),
            $request->input('folder'),
            $request->input('type'),
            $request->input('local_url')
        );

        return back()->with('success', "Yeni gelişim raporu masaüstünde oluşturuldu: {$filename}");
    }
}
