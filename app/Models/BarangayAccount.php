<?php

namespace App\Models;

use App\Models\Model;

use App\Observers\BarangayAccountObserver as Observer;

class BarangayAccount extends Model
{
    use Observer;

    public $searchFields = [];

    public $filterFields = [
        'brgyCode' => 'slug:barangay_profile_id',
        'registeredDomain' => ':registered_domain',
    ];

    public $sortFields = [
        'created' => ':created_at',
    ];

    public $registeredDomainOptions = [
        1 => 'KAPITAN.PH',
        2 => 'KABATAAN.PH'
    ];

    public $rangeFields = [];

    public function profile()
    {
        return $this->belongsTo('App\Models\BarangayProfile', 'barangay_profile_id');
    }

    public function account()
    {
        return $this->belongsTo('App\Models\Account');
    }

    public function barangay()
    {
        return $this->belongsTo('App\Models\Barangay');
    }

    public function barangayPosition()
    {
        return $this->belongsTo('App\Models\BarangayPosition');
    }

    public function toArray()
    {
        $arr = [
            'barangay_position' => $this->barangayPosition,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        if(request()->has('admin-barangays-related')):
            $arr['id'] = $this->id;
            $arr['account'] = $this->account->toArrayAdminBarangaysRelated();
            $arr['registered_domain'] = [
                'id' => $this->registered_domain,
                'name' => $this->registeredDomainOptions[$this->registered_domain]
            ];
        endif;

        if(request()->has('my-barangay-related')):
            $arr['id'] = $this->id;
            $arr['account'] = $this->account->toArrayMyBarangayRelated();
            $arr['registered_domain'] = [
                'id' => $this->registered_domain,
                'name' => $this->registeredDomainOptions[$this->registered_domain]
            ];
        endif;

        if(request()->has('my-barangay-options')):
            $arr['id'] = $this->id;
            $arr['account'] = $this->account->toArrayMyBarangayRelated();
        endif;

        if(request()->has('admin-template-options')):
            $arr['id'] = $this->id;
            $arr['account'] = $this->account->toArrayAdminTemplateOptions();
        endif;

        if(request()->has('admin-id-template-options')):
            $arr['id'] = $this->id;
            $arr['account'] = $this->account->toArrayAdminIDTemplateOptions();
        endif;

        if(request()->has('document-options')):
            $arr['id'] = $this->id;
            $arr['account'] = $this->account->toArrayDocumentOptions();
        endif;

        if(request()->has('admin-barangay-options')):
            $arr['id'] = $this->id;
            $arr['account'] = $this->account->toArrayAdminBarangayOptions();
        endif;

        if(request()->has('admin-invoice-options')):
            $arr['id'] = $this->id;
            $arr['account'] = $this->account->toArrayAdminInvoiceOptions();
        endif;

        return $arr;
    }

    public function toArrayAdminBarangaysRelated()
    {
        return [
            'id' => $this->id,
            'barangay_position' => $this->barangayPosition,
            'registered_domain' => [
                'id' => $this->registered_domain,
                'name' => $this->registeredDomainOptions[$this->registered_domain]
            ],
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString(),
            'account' => $this->account->toArrayAdminBarangaysRelated()
        ];
    }

    public function toArrayMyBarangayRelated()
    {
        return [
            'id' => $this->id,
            'barangay_position' => $this->barangayPosition,
            'registered_domain' => [
                'id' => $this->registered_domain,
                'name' => $this->registeredDomainOptions[$this->registered_domain]
            ],
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString(),
            'account' => $this->account->toArrayMyBarangayRelated()
        ];
    }
}
