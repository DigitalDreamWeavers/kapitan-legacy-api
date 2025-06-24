<?php

namespace App\Models;

use App\Models\Model;

use App\Observers\BarangayCaseProceedingObserver as Observer;

class BarangayCaseProceeding extends Model
{
    use Observer;

    public $searchFields = [
        'caseLevel' => ':case_level',
    ];

    public $filterFields = [
        'caseCode' => 'slug:barangay_case_id',
        'caseLevel' => ':case_level',
    ];

    public $sortFields = [
        'scheduledDate' => ':scheduled_date',
        'created' => ':created_at',
    ];

    public $rangeFields = [
        'created' => ':created_at',
    ];

    public function case()
    {
        return $this->belongsTo('App\Models\BarangayCase', 'barangay_case_id');
    }

    public function createdBy()
    {
        return $this->belongsTo('App\Models\User', 'created_by');
    }

    public function toArray()
    {
        $arr = [
            'case_level' => $this->case_level,
            'scheduled_date' => $this->scheduled_date,
            'scheduled_time' => $this->scheduled_time,
            'proceeding_no' => $this->proceeding_no,
            'proceedings' => $this->proceedings,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        if (request()->has('cases-related')):
            $arr['id'] = $this->id;
            $arr['created_by'] = $this->createdBy->account;
        endif;

        return $arr;
    }

    public function toArrayCasesRelated()
    {
        return [
            'id' => $this->id,
            'case_level' => $this->case_level,
            'scheduled_date' => $this->scheduled_date,
            'scheduled_time' => $this->scheduled_time,
            'proceeding_no' => $this->proceeding_no,
            'proceedings' => $this->proceedings,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString(),
            'created_by' => $this->createdBy->account,
        ];
    }

    public function toArrayCaseProceedingEdit()
    {
        return [
            'scheduled_date' => $this->scheduled_date,
            'scheduled_time' => (new \Carbon\Carbon($this->scheduled_time))->format('H:i'),
            'proceeding_no' => $this->proceeding_no,
            'proceedings' => $this->proceedings,
            'remarks' => $this->remarks
        ];
    }
}
