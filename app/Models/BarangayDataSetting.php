<?php

namespace App\Models;

use App\Models\Model;

class BarangayDataSetting extends Model
{
    public $searchFields = [];

    public $filterFields = [];

    public $sortFields = [
        'created' => ':created_at'
    ];

    public function profile()
    {
        return $this->belongsTo('App\Models\BarangayProfile', 'barangay_profile_id');
    }

    public function toArray()
    {
        $arr = [
            'kapitan_merge_residents_kabataan' => $this->kapitan_merge_residents_kabataan,
            'kapitan_merge_establishments_kabataan' => $this->kapitan_merge_establishments_kabataan,
            'kapitan_merge_buildings_kabataan' => $this->kapitan_merge_buildings_kabataan,
            'kapitan_merge_documents_kabataan' => $this->kapitan_merge_documents_kabataan,
            'kapitan_merge_cases_kabataan' => $this->kapitan_merge_cases_kabataan,
            'kapitan_merge_blotters_kabataan' => $this->kapitan_merge_blotters_kabataan,
            
            'kabataan_merge_residents_kapitan' => $this->kabataan_merge_residents_kapitan,
            'kabataan_merge_establishments_kapitan' => $this->kabataan_merge_establishments_kapitan,
            'kabataan_merge_buildings_kapitan' => $this->kabataan_merge_buildings_kapitan,
            'kabataan_merge_documents_kapitan' => $this->kabataan_merge_documents_kapitan,
            'kabataan_merge_cases_kapitan' => $this->kabataan_merge_cases_kapitan,
            'kabataan_merge_blotters_kapitan' => $this->kabataan_merge_blotters_kapitan,
        ];

        return $arr;
    }

    public function toArrayAdminBarangaysRelated()
    {
        return [
            'kapitan_merge_residents_kabataan' => $this->kapitan_merge_residents_kabataan,
            'kapitan_merge_establishments_kabataan' => $this->kapitan_merge_establishments_kabataan,
            'kapitan_merge_buildings_kabataan' => $this->kapitan_merge_buildings_kabataan,
            'kapitan_merge_documents_kabataan' => $this->kapitan_merge_documents_kabataan,
            'kapitan_merge_cases_kabataan' => $this->kapitan_merge_cases_kabataan,
            'kapitan_merge_blotters_kabataan' => $this->kapitan_merge_blotters_kabataan,
            
            'kabataan_merge_residents_kapitan' => $this->kabataan_merge_residents_kapitan,
            'kabataan_merge_establishments_kapitan' => $this->kabataan_merge_establishments_kapitan,
            'kabataan_merge_buildings_kapitan' => $this->kabataan_merge_buildings_kapitan,
            'kabataan_merge_documents_kapitan' => $this->kabataan_merge_documents_kapitan,
            'kabataan_merge_cases_kapitan' => $this->kabataan_merge_cases_kapitan,
            'kabataan_merge_blotters_kapitan' => $this->kabataan_merge_blotters_kapitan,
        ];
    }
}
