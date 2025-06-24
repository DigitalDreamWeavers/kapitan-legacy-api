<?php

namespace App\Models;

use App\Models\Model;

class ResidentCase extends Model
{
    public $searchFields = [];

    public $filterFields = [
        'residentCode' => 'slug:resident_id'
    ];

    public $sortFields = [
        'created' => ':created_at',
    ];

    public $rangeFields = [
        'created' => ':created_at',
    ];
    
    public $caseRoles = [
        1 => 'COMPLAINANT',
        2 => 'RESPONDENT'
    ];

    public function resident()
    {
        return $this->belongsTo('App\Models\Resident');
    }

    public function case()
    {
        return $this->belongsTo('App\Models\BarangayCase', 'barangay_case_id');
    }

    public function toArray()
    {
        $arr = [
            'role' => [
                'id' => $this->role,
                'name' => $this->caseRoles[$this->role]
            ],
            'is_confirmed' => $this->is_confirmed,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        if (request()->has('resident-cases-related')):
            $arr['id'] = $this->id;
            $arr['case'] = $this->case
                ? $this->case->toArrayResidentCasesRelated()
                : null;
        endif;

        if (request()->has('residents-profile-related')):
            $arr['case'] = $this->case
                ? $this->case->toArrayResidentCasesRelated()
                : null;
        endif;

        return $arr;
    }

    public function toArrayResidentCasesRelated()
    {
        return [
            'id' => $this->id,
            'role' => [
                'id' => $this->role,
                'name' => $this->caseRoles[$this->role]
            ],
            'is_confirmed' => $this->is_confirmed,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString(),
            'case' => $this->case
                ? $this->case->toArrayResidentCasesRelated()
                : null
        ];
    }
}
