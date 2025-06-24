<?php

namespace App\Models;

use App\Models\Model;

use App\Observers\BarangayCaseOfficerObserver as Observer;

class BarangayCaseOfficer extends Model
{
    use Observer;

    public $searchFields = [
        'name' => ':name'
    ];

    public $filterFields = [
        'brgyCode' => 'slug:barangay_profile_id',
    ];

    public $sortFields = [
        'orderNo' => ':order_no',
        'created' => ':created_at',
    ];

    public function profile()
    {
        return $this->belongsTo('App\Models\BarangayProfile', 'barangay_profile_id');
    }

    public function toArray()
    {
        $arr = [
            'code' => $this->code,
            'name' => $this->name,
            'enabled' => $this->enabled,
        ];

        if(request()->has('my-barangay-related')):
            $arr['id'] = $this->id;
            $arr['order_no'] = $this->order_no;
        endif;

        if(request()->has('my-barangay-options')):
            $arr['id'] = $this->id;
        endif;

        if(request()->has('admin-barangay-options')):
            $arr['id'] = $this->id;
        endif;

        if(request()->has('admin-case-template-options')):
            $arr['id'] = $this->id;
        endif;

        if(request()->has('my-barangay-case-template-options')):
            $arr['id'] = $this->id;
        endif;

        if(request()->has('case-options')):
            $arr['id'] = $this->id;
        endif;

        return $arr;
    }

    public function toArrayMyBarangayRelated()
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'order_no' => $this->order_no,
            'enabled' => $this->enabled
        ];
    }
}
