<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;

class PdfGenerationAuditController extends Controller
{
    public function index(Request $request)
    {
        $disk = Storage::disk('local');
        $files = array_values(array_filter(
            $disk->files('pdf-generation-audits'),
            fn (string $file) => str_ends_with($file, '.json')
        ));
        rsort($files, SORT_STRING);
        $files = array_slice($files, 0, 100);

        $requestedRun = $request->query('run');
        $selectedFile = $requestedRun ? 'pdf-generation-audits/' . basename($requestedRun) : ($files[0] ?? null);
        if ($selectedFile !== null && !in_array($selectedFile, $files, true)) {
            abort(404);
        }

        $report = $selectedFile ? json_decode($disk->get($selectedFile), true) : null;
        if ($selectedFile && !is_array($report)) {
            abort(500, 'Журнал генерации повреждён');
        }

        $runs = array_map(function (string $file) use ($disk) {
            $data = json_decode($disk->get($file), true);

            return [
                'file' => basename($file),
                'started_at' => $data['started_at'] ?? basename($file),
                'summary' => $data['summary'] ?? [],
                'exit_code' => $data['exit_code'] ?? null,
            ];
        }, $files);

        $tab = $request->query('tab') === 'not_generated' ? 'not_generated' : 'generated';
        $filteredItems = array_values(array_filter(
            $report['items'] ?? [],
            fn (array $item) => ($item['result'] ?? null) === $tab
        ));

        $perPage = 100;
        $page = LengthAwarePaginator::resolveCurrentPage();
        $items = new LengthAwarePaginator(
            array_slice($filteredItems, ($page - 1) * $perPage, $perPage),
            count($filteredItems),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.pdf-generation-audits.index', compact(
            'report',
            'runs',
            'selectedFile',
            'tab',
            'items'
        ));
    }
}
