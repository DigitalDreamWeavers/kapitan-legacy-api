<?php

namespace App\Models;

use App\Models\Model;

use App\Observers\BarangayTemplateObserver as Observer;

class BarangayTemplate extends Model
{
    use Observer;

    public $searchFields = [
        'name' => ':name',
        'barangayName' => 'profile:barangay_name'
    ];

    public $filterFields = [
        'brgyCode' => 'slug:barangay_profile_id',
        'brgyId' => ':barangay_profile_id',
        'constituentTypeId' => ':constituent_type_id'
    ];

    public $sortFields = [
        'name' => ':name',
        'created' => ':created_at',
    ];

    public $constituentTypes = [
        1 => 'NOT CONSTITUENT',
        2 => 'RESIDENT',
        3 => 'ESTABLISHMENT',
        4 => 'LOT/BUILDING'
    ];

    public function slug()
    {
        return $this->morphOne('App\Models\Slug', 'slug');
    }

    public function profile()
    {
        return $this->belongsTo('App\Models\BarangayProfile', 'barangay_profile_id');
    }

    public function documents()
    {
        return $this->morphMany('App\Models\BarangayDocument', 'template');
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
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        if(request()->has('document-options')):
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
            $arr['approvals'] = $this->approvals
                ? json_decode($this->approvals)
                : null;
            $arr['left_signature'] = $this->left_signature
                ? env('CDN_URL', '') . '/storage/' . $this->left_signature
                : '';
            $arr['right_signature'] = $this->right_signature
                ? env('CDN_URL', '') . '/storage/' . $this->right_signature
                : '';
        endif;

        if(request()->has('admin-templates-related')):
            $arr['barangay'] = $this->profile->toArrayAdminTemplatesRelated();
        endif;

        if(request()->has('document-template-filters')):
            $arr['id'] = $this->id;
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
            'approvals' => $this->approvals
                ? json_decode($this->approvals)
                : null,
            'left_signature' => $this->left_signature
                ? env('CDN_URL', '') . '/storage/' . $this->left_signature
                : null,
            'right_signature' => $this->right_signature
                ? env('CDN_URL', '') . '/storage/' . $this->right_signature
                : null,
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
            'approvals' => $this->approvals
                ? json_decode($this->approvals)
                : null,
        ];
    }

    public function toArrayEditAdminTemplatesRelated()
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
            'approvals' => $this->approvals
                ? json_decode($this->approvals)
                : null,
            'barangay' => $this->profile->toArrayAdminTemplatesRelated(),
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
            'approvals' => $this->approvals
                ? json_decode($this->approvals)
                : null,
            'header_border' => $this->header_border
                ? env('CDN_URL', '') . '/storage/' . $this->header_border
                : null,
            'left_signature' => $this->left_signature
                ? env('CDN_URL', '') . '/storage/' . $this->left_signature
                : null,
            'right_signature' => $this->right_signature
                ? env('CDN_URL', '') . '/storage/' . $this->right_signature
                : null,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];
    }

    public function toArrayAdminTemplatesRelated()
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
            'approvals' => $this->approvals
                ? json_decode($this->approvals)
                : null,
            'header_border' => $this->header_border
                ? env('CDN_URL', '') . '/storage/' . $this->header_border
                : null,
            'left_signature' => $this->left_signature
                ? env('CDN_URL', '') . '/storage/' . $this->left_signature
                : null,
            'right_signature' => $this->right_signature
                ? env('CDN_URL', '') . '/storage/' . $this->right_signature
                : null,
            'barangay' => $this->profile->toArrayAdminTemplatesRelated(),
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];
    }

    public function toArrayDocumentOptions()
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
            'approvals' => $this->approvals
                ? json_decode($this->approvals)
                : null,
            'left_signature' => $this->left_signature
                ? env('CDN_URL', '') . '/storage/' . $this->left_signature
                : null,
            'right_signature' => $this->right_signature
                ? env('CDN_URL', '') . '/storage/' . $this->right_signature
                : null,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];
    }

    public function toArrayDocumentsRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'name' => $this->name,
        ];
    }

    public function toArrayDocumentViewRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'name' => $this->name,
        ];
    }

    public function toArrayResidentDocumentsRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'name' => $this->name,
        ];
    }
}
