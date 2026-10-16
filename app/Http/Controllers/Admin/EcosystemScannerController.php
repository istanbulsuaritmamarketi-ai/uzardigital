<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\EcosystemAnalyzerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class EcosystemScannerController extends Controller
{
    /**
     * Laragon Ekosistem Tarayıcı & Modül Keşif Radarı
     */
    public function index(Request $request, EcosystemAnalyzerService $analyzer)
    {
        $force = $request->boolean('refresh', false);
        $data = $analyzer->scanAll($force);

        return view('admin.ecosystem_scanner.index', compact('data'));
    }

    /**
     * Zorunlu yeniden tarama tetikleyicisi
     */
    public function scan(EcosystemAnalyzerService $analyzer)
    {
        $analyzer->scanAll(true);

        return redirect()->route('admin.ecosystemScanner.index')->with('success', 'Tüm Laragon ekosistemi başarıyla yeniden tarandı ve güncellendi!');
    }

    /**
     * Keşfedilen yeni modülü (Model/Controller) doğrudan Yiğit Core çekirdeğine aktarır.
     */
    public function importModule(Request $request, EcosystemAnalyzerService $analyzer)
    {
        $validated = $request->validate([
            'project' => 'required|string',
            'type' => 'required|string',
            'name' => 'required|string',
            'path' => 'required|string',
        ]);

        $sourceFile = 'C:\\laragon\\www\\'.$validated['project'].'\\'.str_replace('/', DIRECTORY_SEPARATOR, $validated['path']);
        if (! File::exists($sourceFile)) {
            return back()->with('error', 'Kaynak dosya bulunamadı: '.$sourceFile);
        }

        $destFile = base_path(str_replace('/', DIRECTORY_SEPARATOR, $validated['path']));
        $destDir = dirname($destFile);
        if (! File::isDirectory($destDir)) {
            File::makeDirectory($destDir, 0755, true);
        }

        File::copy($sourceFile, $destFile);

        // Laragon aynasına da senkronize et
        $mirrorDest = 'C:\\laragon\\www\\yigit-core\\'.str_replace('/', DIRECTORY_SEPARATOR, $validated['path']);
        if (File::isDirectory(dirname($mirrorDest))) {
            File::copy($sourceFile, $mirrorDest);
        }

        // Önbelleği yenile
        $analyzer->scanAll(true);

        return back()->with('success', "✨ {$validated['name']} ({$validated['type']}) başarıyla Yiğit Core çekirdeğine aktarıldı ve modül havuzuna eklendi!");
    }

    /**
     * Laragon'da bulunan veya harici bir projeyi ekosistem matrisine & envantere ekler.
     */
    public function addSoftware(Request $request, EcosystemAnalyzerService $analyzer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'folder' => 'required|string|max:100',
            'category' => 'required|string',
            'type' => 'nullable|string',
            'local_url' => 'nullable|string',
            'desktop_report' => 'nullable|string',
            'sector' => 'nullable|string',
        ]);

        $customSoftwareFile = storage_path('app/custom_software.json');
        $custom = [];
        if (File::exists($customSoftwareFile)) {
            $custom = json_decode(File::get($customSoftwareFile), true) ?? [];
        }

        $slug = Str::slug($validated['name'], '_');
        $custom[$slug] = [
            'name' => $validated['name'],
            'folder' => $validated['folder'],
            'type' => $validated['type'] ?? 'Masaüstü / Web',
            'category' => $validated['category'],
            'sector' => $validated['sector'] ?? 'Yazılım Projesi',
            'architecture' => $validated['type'] ?? 'Web / Mobil',
            'local_url' => $validated['local_url'] ?? '',
            'status' => 'Aktif',
            'desktop_report' => $validated['desktop_report'] ?? '',
        ];

        File::put($customSoftwareFile, json_encode($custom, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // Laragon aynasına da kopyala
        $mirrorFile = 'C:\\laragon\\www\\yigit-core\\storage\\app\\custom_software.json';
        if (File::isDirectory(dirname($mirrorFile))) {
            File::put($mirrorFile, json_encode($custom, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }

        // Önbelleği yenile
        $analyzer->scanAll(true);

        return back()->with('success', "🚀 '{$validated['name']}' başarıyla Ekosistem Envanteri'ne eklendi!");
    }
}
