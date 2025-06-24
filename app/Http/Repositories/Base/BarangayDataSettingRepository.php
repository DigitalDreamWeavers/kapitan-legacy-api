<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

use App\Models\BarangayDataSetting;

class BarangayDataSettingRepository
{
    public $defaultData = [
        'kapitan_merge_residents_kabataan' => 1,
        'kapitan_merge_establishments_kabataan' => 1,
        'kapitan_merge_buildings_kabataan' => 1,
        'kapitan_merge_documents_kabataan' => 1,
        'kapitan_merge_cases_kabataan' => 1,
        'kapitan_merge_blotters_kabataan' => 1,

        'kabataan_merge_residents_kapitan' => 0,
        'kabataan_merge_establishments_kapitan' => 0,
        'kabataan_merge_buildings_kapitan' => 0,
        'kabataan_merge_documents_kapitan' => 0,
        'kabataan_merge_cases_kapitan' => 0,
        'kabataan_merge_blotters_kapitan' => 0,
    ];

    public function new($data)
    {
        return new BarangayDataSetting([
            'kapitan_merge_residents_kabataan' => $data['kapitan_merge_residents_kabataan'],
            'kapitan_merge_establishments_kabataan' => $data['kapitan_merge_establishments_kabataan'],
            'kapitan_merge_buildings_kabataan' => $data['kapitan_merge_buildings_kabataan'],
            'kapitan_merge_documents_kabataan' => $data['kapitan_merge_documents_kabataan'],
            'kapitan_merge_cases_kabataan' => $data['kapitan_merge_cases_kabataan'],
            'kapitan_merge_blotters_kabataan' => $data['kapitan_merge_blotters_kabataan'],
            
            'kabataan_merge_residents_kapitan' => $data['kabataan_merge_residents_kapitan'],
            'kabataan_merge_establishments_kapitan' => $data['kabataan_merge_establishments_kapitan'],
            'kabataan_merge_buildings_kapitan' => $data['kabataan_merge_buildings_kapitan'],
            'kabataan_merge_documents_kapitan' => $data['kabataan_merge_documents_kapitan'],
            'kabataan_merge_cases_kapitan' => $data['kabataan_merge_cases_kapitan'],
            'kabataan_merge_blotters_kapitan' => $data['kabataan_merge_blotters_kapitan'],
            'created_by' => Auth::id() ?: 1
        ]);
    }
}
?>