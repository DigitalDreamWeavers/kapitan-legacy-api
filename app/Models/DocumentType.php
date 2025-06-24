<?php

namespace App\Models;

use App\Models\Model;

use App\Observers\DocumentTypeObserver as Observer;

class DocumentType extends Model
{
    use Observer;
    
    public $searchFields = [];

    public $filterFields = [];

    public $sortFields = [
        'name' => ':name',
        'created' => ':created_at',
    ];

    public $constituentTypes = [
        1 => 'FREE TEMPLATE',
        2 => 'RESIDENT',
        3 => 'ESTABLISHMENT',
        4 => 'LOT/BUILDING'
    ];

    public function slug()
    {
        return $this->morphOne('App\Models\Slug', 'slug');
    }

    public function barangayDocuments()
    {
        return $this->hasMany('App\Models\BarangayDocument', 'document_type_id');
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
            'constituent_type' => [
                'id' => $this->constituent_type_id,
                'name' => $this->constituentTypes[$this->constituent_type_id]
            ],
            'name' => $this->name,
            'description' => $this->description,
            'enabled' => $this->enabled,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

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

        if(request()->has('admin-template-options')):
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

    public function toArrayView()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'constituent_type' => [
                'id' => $this->constituent_type_id,
                'name' => $this->constituentTypes[$this->constituent_type_id]
            ],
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
            'constituent_type_id' => $this->constituent_type_id,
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

    public function toArrayMyBarangayRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'constituent_type' => [
                'id' => $this->constituent_type_id,
                'name' => $this->constituentTypes[$this->constituent_type_id]
            ],
            'name' => $this->name,
            'description' => $this->description,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];
    }
}
