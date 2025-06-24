<?php

namespace App\Models;

use App\Models\Model;

use App\Observers\BarangayCaseDocumentObserver as Observer;

class BarangayCaseDocument extends Model
{
    use Observer;
    
    public $searchFields = [
        'name' => ':name',
        'caseLevel' => ':case_level',
    ];

    public $filterFields = [
        'caseCode' => 'slug:barangay_case_id',
        'caseLevel' => ':case_level',
    ];

    public $sortFields = [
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
            'name' => $this->name,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        if (request()->has('cases-related')):
            $arr['id'] = $this->id;
            $arr['created_by'] = $this->createdBy->account;
        endif;

        if (request()->has('case-documents-related')):
            $arr['id'] = $this->id;
            $arr['created_by'] = $this->createdBy->account;
        endif;

        return $arr;
    }

    public function toArrayEdit()
    {
        return [
            'case_level' => $this->case_level,
            'name' => $this->name,
            'view' => $this->view
                ? json_decode($this->view)
                : null,
            'options' => $this->options
                ? json_decode($this->options)
                : null,
            'content' => $this->content
                ? json_decode($this->content)
                : null,
            'inputs' => $this->inputs
                ? json_decode($this->inputs)
                : [],
            'tables' => $this->tables
                ? json_decode($this->tables)
                : [],
            'committees' => $this->committees
                ? json_decode($this->committees)
                : null,
        ];
    }

    public function toArrayCaseDocumentsRelated()
    {
        return [
            'id' => $this->id,
            'case_level' => $this->case_level,
            'name' => $this->name,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];
    }
}
