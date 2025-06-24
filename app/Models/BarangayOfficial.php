<?php

namespace App\Models;

use App\Models\Model;

use App\Observers\BarangayOfficialObserver as Observer;

class BarangayOfficial extends Model
{
    use Observer;

    public $searchFields = [];

    public $filterFields = [
        'brgyCode' => 'slug:barangay_profile_id',
        'registeredDomain' => ':registered_domain',
    ];

    public $sortFields = [
        'orderNo' => ':order_no',
        'created' => ':created_at',
    ];

    public $rangeFields = [];

    public $positionOptions = [
        1 => 'Punong Barangay',
        2 => 'Kagawad',
        3 => 'SK Chairman',
        4 => 'SK Kagawad',
        5 => 'Barangay Secretary',
        6 => 'Barangay Treasurer',
        7 => 'Barangay Administrator',
        8 => 'Barangay Executive Assistant',
        9 => 'Barangay Clerk',
        10 => 'SK Secretary',
        11 => 'SK Treasurer',
        12 => 'SK Clerk',
    ];

    public $registeredDomainOptions = [
        1 => 'KAPITAN.PH',
        2 => 'KABATAAN.PH'
    ];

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

    public function toArray()
    {
        $arr = [
            'code' => $this->code,
            'name' => $this->name,
            'prefix' => $this->prefix,
            'position' => [
                'id' => $this->position_id,
                'name' => $this->positionOptions[$this->position_id]
            ],
            'photo' => $this->photo
                ? env('CDN_URL', '') . '/storage/' . $this->photo
                : '',
        ];

        if(request()->has('admin-barangays-related')):
            $arr['id'] = $this->id;
            $arr['order_no'] = $this->order_no;
            $arr['committees'] = $this->committees
                ? explode('~', $this->committees)
                : [];
            $arr['signature'] = $this->signature
                ? env('CDN_URL', '') . '/storage/' . $this->signature
                : '';
            $arr['show_certificate'] = $this->show_certificate;
            $arr['show_certificate_photo'] = $this->show_certificate_photo;
            $arr['show_certificate_position'] = $this->show_certificate_position;
            $arr['show_certificate_committees'] = $this->show_certificate_committees;
            $arr['registered_domain'] = [
                'id' => $this->registered_domain,
                'name' => $this->registeredDomainOptions[$this->registered_domain]
            ];
        endif;

        if(request()->has('my-barangay-related')):
            $arr['id'] = $this->id;
            $arr['order_no'] = $this->order_no;
            $arr['committees'] = $this->committees
                ? explode('~', $this->committees)
                : [];
            $arr['signature'] = $this->signature
                ? env('CDN_URL', '') . '/storage/' . $this->signature
                : '';
            $arr['show_certificate'] = $this->show_certificate;
            $arr['show_certificate_photo'] = $this->show_certificate_photo;
            $arr['show_certificate_position'] = $this->show_certificate_position;
            $arr['show_certificate_committees'] = $this->show_certificate_committees;
            $arr['registered_domain'] = [
                'id' => $this->registered_domain,
                'name' => $this->registeredDomainOptions[$this->registered_domain]
            ];
        endif;

        if(request()->has('document-options')):
            $arr['id'] = $this->id;
            $arr['order_no'] = $this->order_no;
            $arr['committees'] = $this->committees
                ? explode('~', $this->committees)
                : [];
            $arr['show_certificate'] = $this->show_certificate;
            $arr['show_certificate_photo'] = $this->show_certificate_photo;
            $arr['show_certificate_position'] = $this->show_certificate_position;
            $arr['show_certificate_committees'] = $this->show_certificate_committees;
        endif;

        if(request()->has('documents-related')):
            $arr['id'] = $this->id;
            $arr['order_no'] = $this->order_no;
            $arr['committees'] = $this->committees
                ? explode('~', $this->committees)
                : [];
            $arr['show_certificate'] = $this->show_certificate;
            $arr['show_certificate_photo'] = $this->show_certificate_photo;
            $arr['show_certificate_position'] = $this->show_certificate_position;
            $arr['show_certificate_committees'] = $this->show_certificate_committees;
        endif;

        if(request()->has('my-barangay-options')):
            $arr['id'] = $this->id;
            $arr['signature'] = $this->signature
                ? env('CDN_URL', '') . '/storage/' . $this->signature
                : '';
        endif;

        if(request()->has('admin-template-options')):
            $arr['id'] = $this->id;
            $arr['signature'] = $this->signature
                ? env('CDN_URL', '') . '/storage/' . $this->signature
                : '';
        endif;

        if(request()->has('admin-invoice-options')):
            $arr['id'] = $this->id;
        endif;

        if(request()->has('admin-id-template-options')):
            $arr['id'] = $this->id;
            $arr['signature'] = $this->signature
                ? env('CDN_URL', '') . '/storage/' . $this->signature
                : '';
        endif;

        if(request()->has('admin-barangay-options')):
            $arr['id'] = $this->id;
        endif;

        if(request()->has('admin-case-template-options')):
            $arr['id'] = $this->id;
        endif;

        if(request()->has('case-options')):
            $arr['id'] = $this->id;
        endif;

        return $arr;
    }

    public function toArrayAdminBarangaysRelated()
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'prefix' => $this->prefix,
            'position' => [
                'id' => $this->position_id,
                'name' => $this->positionOptions[$this->position_id]
            ],
            'photo' => $this->photo
                ? env('CDN_URL', '') . '/storage/' . $this->photo
                : '',
            'committees' => $this->committees
                ? explode('~', $this->committees)
                : [],
            'signature' => $this->signature
                ? env('CDN_URL', '') . '/storage/' . $this->signature
                : '',
            'show_certificate' => $this->show_certificate,
            'show_certificate_photo' => $this->show_certificate_photo,
            'show_certificate_position' => $this->show_certificate_position,
            'show_certificate_committees' => $this->show_certificate_committees,
            'registered_domain' => [
                'id' => $this->registered_domain,
                'name' => $this->registeredDomainOptions[$this->registered_domain]
            ],
        ];
    }

    public function toArrayMyBarangayRelated()
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'prefix' => $this->prefix,
            'position' => [
                'id' => $this->position_id,
                'name' => $this->positionOptions[$this->position_id]
            ],
            'photo' => $this->photo
                ? env('CDN_URL', '') . '/storage/' . $this->photo
                : '',
            'committees' => $this->committees
                ? explode('~', $this->committees)
                : [],
            'signature' => $this->signature
                ? env('CDN_URL', '') . '/storage/' . $this->signature
                : '',
            'show_certificate' => $this->show_certificate,
            'show_certificate_photo' => $this->show_certificate_photo,
            'show_certificate_position' => $this->show_certificate_position,
            'show_certificate_committees' => $this->show_certificate_committees,
            'registered_domain' => [
                'id' => $this->registered_domain,
                'name' => $this->registeredDomainOptions[$this->registered_domain]
            ],
        ];
    }

}
