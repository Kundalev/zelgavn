<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\PhotoReport;
use Carbon\Carbon;

class ConstructionProgressController extends Controller
{
    public function index()
    {
        $photoReports = PhotoReport::query()->latest('date')->get();

        $photoReportCurrent = PhotoReport::query()->latest('date')->first();

        return $this->view('index2024.construction-progress.index', compact('photoReports', 'photoReportCurrent'));
    }

    public function show($date)
    {
        $photoReports = PhotoReport::query()->latest('date')->get();

        $photoReportCurrent = PhotoReport::query()->with('images')->where('date', Carbon::parse('01.' . $date))->firstOrFail();

        return $this->view('index2024.construction-progress.index', compact('photoReports', 'photoReportCurrent'));
    }
}
