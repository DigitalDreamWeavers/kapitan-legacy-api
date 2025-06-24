<?php

namespace App\Models;

use App\Models\Model;

class Barangay extends Model
{
    public $searchFields = [
        'name' => ':name',
    ];
    
    public $filterFields = [
        'cityCode' => ':city_code',
    ];

    public $sortFields = [
        'name' => ':name',
        'created' => ':created_at',
    ];

    public function city()
    {
        return $this->belongsTo('App\Models\City', 'city_code', 'city_code');
    }

    public function barangayProfile()
    {
        return $this->hasOne('App\Models\BarangayProfile');
    }

    public function toArray()
    {
        $arr = [
            'name' => strtoupper($this->name),
            'city_code' => $this->city_code,
            'prov_code' => $this->prov_code,
            'reg_code' => $this->reg_code,
            'psgc_code' => $this->psgc_code,
        ];

        if(
            request()->has('my-account-related') ||
            request()->has('admin-barangay-options') ||
            request()->has('resident-options') ||
            request()->has('clearance-options')
        ):
            $arr['id'] = $this->id;
        endif;

        return $arr;
    }

    public function toArrayMyBarangayRelated()
    {
        $arr = [
            'id' => $this->id,
            'name' => strtoupper($this->name),
            'city_code' => $this->city_code,
            'prov_code' => $this->prov_code,
            'reg_code' => $this->reg_code,
            'psgc_code' => $this->psgc_code,
        ];

        return $arr;
    }
}
