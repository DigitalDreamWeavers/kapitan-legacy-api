<?php

namespace App\Models;

use App\Models\Model;

use App\Observers\BarangayIDTemplateObserver as Observer;

class BarangayIdentificationTemplate extends Model
{
    use Observer;

    public $searchFields = [];

    public $filterFields = [
        'brgyCode' => 'slug:barangay_profile_id',
        'registeredDomain' => ':registered_domain',
    ];

    public $sortFields = [
        'name' => ':name',
        'created' => ':created_at',
    ];

    public $constituentTypes = [
        1 => 'RESIDENT',
        2 => 'ESTABLISHMENT',
        3 => 'LOT/BUILDING'
    ];

    public $registeredDomainOptions = [
        1 => 'KAPITAN.PH',
        2 => 'KABATAAN.PH'
    ];

    public function slug()
    {
        return $this->morphOne('App\Models\Slug', 'slug');
    }

    public function profile()
    {
        return $this->belongsTo('App\Models\BarangayProfile', 'barangay_profile_id');
    }

    public function toArray()
    {
        $arr = [
            'slug' => $this->slug,
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        if(request()->has('admin-id-templates-related')):
            $arr['barangay'] = $this->profile->toArrayAdminIDTemplatesRelated();
            $arr['registered_domain'] = [
                'id' => $this->registered_domain,
                'name' => $this->registeredDomainOptions[$this->registered_domain]
            ];
        endif;

        return $arr;
    }

    public function toArrayEdit()
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
            'constituent_type_id' => $this->constituent_type_id,
            'view' => $this->view
                ? json_decode($this->view)
                : null,
            'options' => $this->options
                ? json_decode($this->options)
                : null,
            'content' => $this->content
                ? json_decode($this->content)
                : null,
            'approvals' => $this->approvals
                ? json_decode($this->approvals)
                : null,
            'registered_domain' => $this->registered_domain,
        ];
    }

    public function toArrayAdminIDTemplatesEdit()
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
            'constituent_type_id' => $this->constituent_type_id,
            'view' => $this->view
                ? json_decode($this->view)
                : null,
            'options' => $this->options
                ? json_decode($this->options)
                : null,
            'content' => $this->content
                ? json_decode($this->content)
                : null,
            'approvals' => $this->approvals
                ? json_decode($this->approvals)
                : null,
            'barangay' => $this->profile->toArrayAdminIDTemplatesRelated(),
            'registered_domain' => $this->registered_domain,
        ];
    }

    public function toArrayAdminIDTemplatesRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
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
            'approvals' => $this->approvals
                ? json_decode($this->approvals)
                : null,
            'left_signature' => $this->left_signature
                ? env('CDN_URL', '') . '/storage/' . $this->left_signature
                : null,
            'right_signature' => $this->right_signature
                ? env('CDN_URL', '') . '/storage/' . $this->right_signature
                : null,
            'barangay' => $this->profile->toArrayAdminIDTemplatesRelated(),
            'registered_domain' => [
                'id' => $this->registered_domain,
                'name' => $this->registeredDomainOptions[$this->registered_domain]
            ],
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];
    }
}
