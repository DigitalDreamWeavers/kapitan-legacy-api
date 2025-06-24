<?php

namespace App\Models;

use App\Models\Model;

use App\Observers\BarangayCaseTemplateObserver as Observer;

class BarangayCaseTemplate extends Model
{
    use Observer;

    public $searchFields = [
        'name' => ':name',
        'barangayName' => 'profile:barangay_name'
    ];

    public $filterFields = [
        'brgyCode' => 'slug:barangay_profile_id',
        'brgyId' => ':barangay_profile_id',
        'caseLevel' => ':case_level'
    ];

    public $sortFields = [
        'name' => ':name',
        'orderNo' => ':order_no',
        'created' => ':created_at',
    ];

    public function slug()
    {
        return $this->morphOne('App\Models\Slug', 'slug');
    }

    public function profile()
    {
        return $this->belongsTo('App\Models\BarangayProfile', 'barangay_profile_id');
    }

    public function activities()
    {
        return $this->morphMany('App\Models\Activity', 'module');
    }

    public function toArray()
    {
        $arr = [
            'slug' => $this->slug,
            'code' => $this->code,
            'order_no' => $this->order_no,
            'case_level' => $this->case_level,
            'name' => $this->name,
            'description' => $this->description,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        if(request()->has('admin-case-templates-related')):
            $arr['barangay'] = $this->profile->toArrayAdminCaseTemplatesRelated();
        endif;

        if(request()->has('my-barangay-case-templates-related')):
            $arr['barangay'] = $this->profile->toArrayMyBarangayCaseTemplatesRelated();
        endif;

        return $arr;
    }

    public function toArrayAdminCaseTemplatesRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'order_no' => $this->order_no,
            'case_level' => $this->case_level,
            'name' => $this->name,
            'description' => $this->description,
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
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString(),
            'barangay' => $this->profile->toArrayAdminCaseTemplatesRelated(),
        ];
    }

    public function toArrayMyBarangayCaseTemplatesRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'order_no' => $this->order_no,
            'case_level' => $this->case_level,
            'name' => $this->name,
            'description' => $this->description,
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
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString(),
            'barangay' => $this->profile->toArrayMyBarangayCaseTemplatesRelated(),
        ];
    }

    public function toArrayEdit()
    {
        return [
            'order_no' => $this->order_no,
            'case_level' => $this->case_level,
            'name' => $this->name,
            'description' => $this->description,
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
        ];
    }

    public function toArrayCaseTemplateRelated()
    {
        return [
            'case_level' => $this->case_level,
            'name' => $this->name,
            'description' => $this->description,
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
        ];
    }
}
