<?php

namespace App\Models;

use App\Models\Model;

class BarangayIdentification extends Model
{
    public $searchFields = [
        'documentCode' => ':code',
        'templateName' => 'template:name'
    ];

    public $filterFields = [
        'brgyCode' => 'slug:barangay_profile_id',
        'brgyId' => ':barangay_profile_id',
        'constituentType' => ':constituent_type',
        'constituentId' => ':constituent_id',
        'templateType' => ':template_type',
        'templateId' => ':template_id',
        'constituentTypeId' => ':constituent_type_id',
    ];

    public $sortFields = [
        'created' => ':created_at',
    ];

    public $rangeFields = [
        'created' => ':created_at',
    ];

    public $constituentTypes = [
        1 => 'RESIDENT',
        2 => 'ESTABLISHMENT',
        3 => 'LOT/BUILDING'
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
        $expirationDate = now();

        $options = $this->options
            ? json_decode($this->options)
            : null;

        if ($options):
            if($options->expiration_date->default === 'months'):
                $expirationDate = now()->addMonths($options->expiration_date->months)->format('M d, Y');
            elseif($options->expiration_date->default === 'specific'):
                $expirationDate = (new \Carbon\Carbon($options->expiration_date->specific))->format('M d, Y');
            else:
                $expirationDate = now()->addMonths(12)->format('M d, Y');
            endif;
        endif;

        return $expirationDate;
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
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        if(request()->has('identifications-related')):
            $arr['barangay'] = $this->profile->toArrayDocumentsRelated();
            $arr['template'] = $this->template->toArrayDocumentsRelated();
            $arr['constituent'] = $this->constituent->toArrayDocumentsRelated();
            $arr['expiration_date'] = $this->expirationDate();
            $arr['issuance_date'] = $this->issuanceDate();
        endif;

        return $arr;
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
            'constituent' => $this->constituent->toArrayPublicDocumentRelated(),
            // 'issuance_date' => $this->issuanceDate(),
            'expiration_date' => $this->expirationDate(),
        ];
    }
}
