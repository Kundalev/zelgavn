<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Services\ApartmentPdfService;
use Illuminate\Http\Request;

use Carbon\Carbon;



class GeneratePdfController extends Controller
{
    protected $pdfService;
    
    public function __construct(ApartmentPdfService $pdfService)
    {
        $this->pdfService = $pdfService;
    }

    public function generate(Request $request)
    {
        $now = Carbon::now('Europe/Minsk');
        $start = Carbon::today('Europe/Minsk')->setTime(0, 0);
        $end = Carbon::today('Europe/Minsk')->setTime(0, 15);
        
        if ($now->between($start, $end)) {
            abort(503, 'PDF генерация временно недоступна');
        }

        try {
            $pdfContent = $this->pdfService->generate($request);
            
            return $pdfContent;
            
			} catch (\Throwable $e) {
				file_put_contents(
					storage_path('logs/pdf-download-error.log'),
					sprintf(
						"[%s]\nApartment ID: %s\nError: %s\nFile: %s\nLine: %d\nTrace:\n%s\n\n",
						now()->format('Y-m-d H:i:s'),
						$request->input('apartment_id', 'unknown'),
						$e->getMessage(),
						$e->getFile(),
						$e->getLine(),
						$e->getTraceAsString()
					),
					FILE_APPEND
				);

				return response()->json([
					'error' => $e->getMessage(),
				], 500);
			}
    }

    public function test(Request $request) {

        return $this->pdfService->test($request);
        
    }
}
