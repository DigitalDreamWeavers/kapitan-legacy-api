<?php

namespace App\Models;

use App\Models\Model;

use App\Observers\CaseTypeObserver as Observer;

class CaseType extends Model
{
    use Observer;
    
    public $searchFields = [];

    public $filterFields = [];

    public $sortFields = [
        'name' => ':name',
        'created' => ':created_at',
    ];

    public function slug()
    {
        return $this->morphOne('App\Models\Slug', 'slug');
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
            'case_level' => $this->case_level,
            'name' => $this->name,
            'description' => $this->description,
            'enabled' => $this->enabled,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        if(request()->has('admin-case-template-options')):
            $arr['view'] = $this->view
                ? json_decode($this->view)
                : null;
            $arr['options'] = $this->options
                ? json_decode($this->options)
                : null;
            $arr['content'] = $this->content
                ? json_decode($this->content)
                : null;
            $arr['inputs'] = $this->inputs
                ? json_decode($this->inputs)
                : [];
            $arr['tables'] = $this->tables
                ? json_decode($this->tables)
                : [];
        endif;

        if(request()->has('my-barangay-options')):
            $arr['view'] = $this->view
                ? json_decode($this->view)
                : null;
            $arr['options'] = $this->options
                ? json_decode($this->options)
                : null;
            $arr['content'] = $this->content
                ? json_decode($this->content)
                : null;
            $arr['inputs'] = $this->inputs
                ? json_decode($this->inputs)
                : [];
            $arr['tables'] = $this->tables
                ? json_decode($this->tables)
                : [];
        endif;

        return $arr;
    }

    public function toArrayAdminCaseTypesRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'case_level' => $this->case_level,
            'name' => $this->name,
            'description' => $this->description,
            'enabled' => $this->enabled,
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
                : $this->created_at->toDateTimeString()
        ];
    }

    public function toArrayEdit()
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
