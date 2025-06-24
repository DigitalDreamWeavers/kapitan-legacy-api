<?php

namespace App\Models;

use App\Models\Model;

use App\Observers\BarangayDocumentObserver as Observer;

class BarangayDocument extends Model
{
    use Observer;

    public $searchFields = [
        'documentCode' => ':code'
    ];

    public $filterFields = [
        'brgyCode' => 'slug:barangay_profile_id',
        'brgyId' => ':barangay_profile_id',
        'constituentType' => ':constituent_type',
        'constituentId' => ':constituent_id',
        'templateType' => ':template_type',
        'templateId' => ':template_id',
        'constituentTypeId' => ':constituent_type_id',
        'registeredDomain' => ':registered_domain',
    ];

    public $sortFields = [
        'created' => ':created_at',
    ];

    public $rangeFields = [
        'created' => ':created_at',
    ];

    public $constituentTypes = [
        1 => 'NOT CONSTITUENT',
        2 => 'RESIDENT',
        3 => 'ESTABLISHMENT',
        4 => 'LOT/BUILDING'
    ];

    public $registeredDomainOptions = [
        1 => 'KAPITAN.PH',
        2 => 'KABATAAN.PH'
    ];

    public function slug()
    {
        return $this->morphOne('App\Models\Slug', 'slug');
    }

    public function constituent()
    {
        return $this->morphTo();
	}

    public function template()
    {
        return $this->morphTo();
	}

    public function profile()
    {
        return $this->belongsTo('App\Models\BarangayProfile', 'barangay_profile_id');
    }

    public function activities()
    {
        return $this->morphMany('App\Models\Activity', 'module');
    }

    public function createdBy()
    {
        return $this->belongsTo('App\Models\User', 'created_by');
    }

    public function expirationDate()
    {
        $content = $this->content
            ? json_decode($this->content)
            : null;

        return property_exists($content, 'expiration_date')
            ? $content->expiration_date
            : null;
    }

    public function issuanceDate()
    {
        $content = $this->content
            ? json_decode($this->content)
            : null;

        return property_exists($content, 'issuance_date')
            ? $content->issuance_date
            : null;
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
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        if(request()->has('residents-related')):
            $arr['template'] = $this->template->toArrayResidentDocumentsRelated();
            $arr['expiration_date'] = $this->expirationDate();
            $arr['issuance_date'] = $this->issuanceDate();
        endif;

        if(request()->has('documents-related')):
            $arr['barangay'] = $this->profile->toArrayDocumentsRelated();
            $arr['template'] = $this->template->toArrayDocumentsRelated();
            $arr['constituent'] = $this->constituent_type_id != 1
                ? $this->constituent->toArrayDocumentsRelated()
                : null;
            $arr['expiration_date'] = $this->expirationDate();
            $arr['issuance_date'] = $this->issuanceDate();
            $arr['registered_domain'] = [
                'id' => $this->registered_domain,
                'name' => $this->registeredDomainOptions[$this->registered_domain],
            ];
        endif;

        if(request()->has('resident-documents-related')):
            $arr['template'] = $this->template->toArrayResidentDocumentsRelated();
            $arr['created_by'] = $this->createdBy->account;
            $arr['expiration_date'] = $this->expirationDate();
            $arr['issuance_date'] = $this->issuanceDate();
        endif;

        if(request()->has('establishment-documents-related')):
            $arr['template'] = $this->template->toArrayResidentDocumentsRelated();
            $arr['created_by'] = $this->createdBy->account;
            $arr['expiration_date'] = $this->expirationDate();
            $arr['issuance_date'] = $this->issuanceDate();
        endif;

        if(request()->has('building-documents-related')):
            $arr['template'] = $this->template->toArrayResidentDocumentsRelated();
            $arr['created_by'] = $this->createdBy->account;
            $arr['expiration_date'] = $this->expirationDate();
            $arr['issuance_date'] = $this->issuanceDate();
        endif;

        if(request()->has('residents-profile-related')):
            $arr['template'] = $this->template->toArrayResidentDocumentsRelated();
            $arr['created_by'] = $this->createdBy->account;
            $arr['expiration_date'] = $this->expirationDate();
            $arr['issuance_date'] = $this->issuanceDate();
        endif;

        return $arr;
    }

    public function toArrayEdit()
    {
        return [
            'code' => $this->code,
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
            'inputs' => $this->inputs
                ? json_decode($this->inputs)
                : [],
            'tables' => $this->tables
                ? json_decode($this->tables)
                : [],
            'approvals' => $this->approvals
                ? json_decode($this->approvals)
                : null,

            'barangay' => $this->profile->toArrayDocumentViewRelated(),
            'template' => $this->template->toArrayDocumentViewRelated(),
            'constituent' => $this->constituent_type_id != 1
                ? $this->constituent->toArrayDocumentViewRelated()
                : null,
            'left_signature' => $this->left_signature
                ? env('CDN_URL', '') . '/storage/' . $this->left_signature
                : '',
            'right_signature' => $this->right_signature
                ? env('CDN_URL', '') . '/storage/' . $this->right_signature
                : '',
            'left_signature_substitute' => $this->left_signature_substitute
                ? env('CDN_URL', '') . '/storage/' . $this->left_signature_substitute
                : '',
            'right_signature_substitute' => $this->right_signature_substitute
                ? env('CDN_URL', '') . '/storage/' . $this->right_signature_substitute
                : '',
        ];
    }

    public function toArrayDocumentViewRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'constituent_type' => [
                'id' => $this->constituent_type_id,
                'name' => $this->constituentTypes[$this->constituent_type_id]
            ],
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
                : '',
            'right_signature' => $this->right_signature
                ? env('CDN_URL', '') . '/storage/' . $this->right_signature
                : '',
            'left_signature_substitute' => $this->left_signature_substitute
                ? env('CDN_URL', '') . '/storage/' . $this->left_signature_substitute
                : '',
            'right_signature_substitute' => $this->right_signature_substitute
                ? env('CDN_URL', '') . '/storage/' . $this->right_signature_substitute
                : '',
            'barangay' => $this->profile->toArrayDocumentViewRelated(),
            'template' => $this->template->toArrayDocumentViewRelated(),
            'constituent' => $this->constituent_type_id != 1
                ? $this->constituent->toArrayDocumentViewRelated()
                : null,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString(),
            'registered_domain' => [
                'id' => $this->registered_domain,
                'name' => $this->registeredDomainOptions[$this->registered_domain]
            ],
        ];
    }

    public function toArrayPublicDocumentRelated()
    {
        return [
            'code' => $this->code,
            'constituent_type' => [
                'id' => $this->constituent_type_id,
                'name' => $this->constituentTypes[$this->constituent_type_id]
            ],
            'barangay' => $this->profile->toArrayPublicDocumentRelated(),
            'constituent' => $this->constituent_type_id != 1
                ? $this->constituent->toArrayPublicDocumentRelated()
                : null,
            'issuance_date' => $this->issuanceDate(),
            'expiration_date' => $this->expirationDate(),
        ];
    }
}
