<?php

namespace App\Http\Controllers\Admin;

use App\Models\PhotoReport;
use Illuminate\Http\Request;

class PhotoReportController extends Controller
{
    protected function getModel()
    {
        return PhotoReport::class;
    }

    protected function save(Request $request, $model)
    {
        $model = parent::save($request, $model);
        $model->syncImages($request->input('images', []));

        return $model;
    }

    protected function getDataFromSaveRequest(Request $request, $model)
    {
        $data = parent::getDataFromSaveRequest($request, $model);

        $data['date'] = '01.' . $data['date'];

        return $data;
    }
}

