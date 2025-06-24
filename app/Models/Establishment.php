<?php

namespace App\Models;

use App\Models\Model;

use App\Observers\EstablishmentObserver as Observer;

class Establishment extends Model
{
    use Observer;

    public $searchFields = [
        'name' => ':name',
        'type' => ':type',
        'ownerName' => ':owner_name',
        'address' => ':address',
    ];

    public $filterFields = [
        'brgyId' => ':barangay_id',
        'registeredDomain' => ':registered_domain'
    ];

    public $sortFields = [
        'name' => ':name',
        'ownerName' => ':owner_name',
        'created' => ':created_at',
        'dateRegistered' => ':date_registered',
    ];

    public $rangeFields = [
        'dateRegistered' => ':date_registered'
    ];

    public $registeredDomainOptions = [
        1 => 'KAPITAN.PH',
        2 => 'KABATAAN.PH'
    ];

    public function slug()
    {
        return $this->morphOne('App\Models\Slug', 'slug');
    }

    public function barangayProfile()
    {
        return $this->belongsTo('App\Models\BarangayProfile', 'barangay_id', 'barangay_id');
    }

    public function province()
    {
        return $this->belongsTo('App\Models\Province', 'province_id', 'prov_code');
    }

    public function city()
    {
        return $this->belongsTo('App\Models\City', 'city_id', 'city_code');
    }

    public function barangay()
    {
        return $this->belongsTo('App\Models\Barangay', 'barangay_id');
    }

    public function purok()
    {
        return $this->belongsTo('App\Models\BarangayPurok', 'barangay_purok_id');
    }

    public function street()
    {
        return $this->belongsTo('App\Models\BarangayStreet', 'barangay_street_id');
    }

    public function businessType()
    {
        return $this->belongsTo('App\Models\BarangayBusinessType', 'barangay_business_type_id');
    }

    public function documents()
    {
        return $this->morphMany('App\Models\BarangayDocument', 'constituent');
    }

    public function attachments()
    {
        return $this->morphMany('App\Models\BarangayAttachment', 'module');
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
            'name' => $this->name,
            'type' => $this->type,
            'owner_name' => $this->owner_name,
            'owner_photo' => $this->owner_photo
                ? env('CDN_URL', '') . '/storage/' . $this->owner_photo
                : '',
            'date_registered' => $this->date_registered,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        if(request()->has('establishments-related')):
            $arr['profile'] = $this->barangayProfile->toArrayEstablishmentsRelated();
            $arr['barangay'] = $this->barangay;
            $arr['city'] = $this->city;
            $arr['province'] = $this->province;
            $arr['street'] = $this->street;
            $arr['purok'] = $this->purok;
            $arr['address'] = $this->address;
            $arr['contact_no'] = $this->contact_no;
            $arr['email'] = $this->email;
            $arr['owner_contact_no'] = $this->owner_contact_no;
            $arr['owner_email'] = $this->owner_email;
            $arr['owner_address'] = $this->owner_address;
            $arr['latest_document'] = $this->documents()->latest()->first();
            $arr['registered_domain'] = [
                'id' => $this->registered_domain,
                'name' => $this->registeredDomainOptions[$this->registered_domain],
            ];

        endif;

        if(request()->has('document-options')):
            $arr['barangay'] = $this->barangay;
            $arr['city'] = $this->city;
            $arr['province'] = $this->province;
        endif;

        return $arr;
    }

    public function toArrayEdit()
    {
        return [
            'province_id' => $this->province_id,
            'city_id' => $this->city_id,
            'barangay_id' => $this->barangay_id,
            'barangay_purok_id' => $this->barangay_purok_id ?: '',
            'barangay_street_id' => $this->barangay_street_id ?: '',
            'barangay_business_type_id' => $this->barangay_business_type_id ?: '',
            'name' => $this->name,
            'type' => $this->type,
            'email' => $this->email,
            'house_number' => $this->house_number,
            'address' => $this->address,
            'contact_no' => $this->contact_no,
            'owner_name' => $this->owner_name,
            'owner_contact_no' => $this->owner_contact_no,
            'owner_email' => $this->owner_email,
            'owner_address' => $this->owner_address,
        ];
    }

    public function toArrayEstablishmentsRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'province' => $this->province,
            'city' => $this->city,
            'barangay' => $this->barangay,
            'street' => $this->street,
            'purok' => $this->purok,
            'address' => $this->address,
            'name' => $this->name,
            'type' => $this->type,
            'email' => $this->email,
            'address' => $this->address,
            'contact_no' => $this->contact_no,
            'owner_name' => $this->owner_name,
            'owner_photo' => $this->owner_photo
                ? env('CDN_URL', '') . '/storage/' . $this->owner_photo
                : '',
            'owner_contact_no' => $this->owner_contact_no,
            'owner_email' => $this->owner_email,
            'owner_address' => $this->owner_address,
            'date_registered' => $this->date_registered,
            'profile' => $this->barangayProfile->toArrayEstablishmentsRelated(),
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

    public function toArrayDocumentOptions()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'province' => $this->province,
            'city' => $this->city,
            'barangay' => $this->barangay,
            'name' => $this->name,
            'type' => $this->type,
            'email' => $this->email,
            'address' => $this->address,
            'contact_no' => $this->contact_no,
            'owner_name' => $this->owner_name,
            'owner_photo' => $this->owner_photo
                ? env('CDN_URL', '') . '/storage/' . $this->owner_photo
                : '',
            'owner_contact_no' => $this->owner_contact_no,
            'owner_email' => $this->owner_email,
            'owner_address' => $this->owner_address,
            'date_registered' => $this->date_registered,
        ];
    }

    public function toArrayDocumentsRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'name' => $this->name,
            'type' => $this->type,
            'owner_name' => $this->owner_name,
            'owner_photo' => $this->owner_photo
                ? env('CDN_URL', '') . '/storage/' . $this->owner_photo
                : '',
        ];
    }

    public function toArrayDocumentViewRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'province' => $this->province,
            'city' => $this->city,
            'barangay' => $this->barangay,
            'name' => $this->name,
            'type' => $this->type,
            'email' => $this->email,
            'address' => $this->address,
            'contact_no' => $this->contact_no,
            'owner_name' => $this->owner_name,
            'owner_photo' => $this->owner_photo
                ? env('CDN_URL', '') . '/storage/' . $this->owner_photo
                : '',
            'owner_contact_no' => $this->owner_contact_no,
            'owner_email' => $this->owner_email,
            'owner_address' => $this->owner_address,
            'date_registered' => $this->date_registered,
        ];
    }

    public function toArrayPublicDocumentRelated()
    {
        return [
            'name' => $this->name,
            'type' => $this->type,
            'owner_name' => $this->owner_name,
        ];
    }
}
