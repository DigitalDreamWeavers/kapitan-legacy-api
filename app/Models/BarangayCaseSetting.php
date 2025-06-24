<?php

namespace App\Models;

use App\Models\Model;

class BarangayCaseSetting extends Model
{
    public $searchFields = [];

    public $filterFields = [];

    public $sortFields = [
        'created' => ':created_at'
    ];

    public function profile()
    {
        return $this->belongsTo('App\Models\BarangayProfile', 'barangay_profile_id');
    }

    public function toArray()
    {
        $arr = [
            'case_prefix' => $this->case_prefix,
            'header_border' => $this->header_border
                ? env('CDN_URL', '') . '/storage/' . $this->header_border
                : '',
            'punong_barangay_name' => $this->punong_barangay_name,
            'punong_barangay_position' => $this->punong_barangay_position,
            'barangay_secretary_name' => $this->barangay_secretary_name,
            'barangay_secretary_position' => $this->barangay_secretary_position,
            'lupon_chairman_name' => $this->lupon_chairman_name,
            'lupon_chairman_position' => $this->lupon_chairman_position,
            'lupon_secretary_name' => $this->lupon_secretary_name,
            'lupon_secretary_position' => $this->lupon_secretary_position,
            'pangkat_chairman_name' => $this->pangkat_chairman_name,
            'pangkat_chairman_position' => $this->pangkat_chairman_position,
            'pangkat_secretary_name' => $this->pangkat_secretary_name,
            'pangkat_secretary_position' => $this->pangkat_secretary_position,
            'pangkat_member_name' => $this->pangkat_member_name,
            'pangkat_member_position' => $this->pangkat_member_position,
            'warrant_officer_name' => $this->warrant_officer_name,
            'warrant_officer_position' => $this->warrant_officer_position,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        return $arr;
    }

    public function toArrayAdminBarangaysRelated()
    {
        return [
            'case_prefix' => $this->case_prefix,
            'header_border' => $this->header_border
                ? env('CDN_URL', '') . '/storage/' . $this->header_border
                : '',
            'punong_barangay_name' => $this->punong_barangay_name,
            'punong_barangay_position' => $this->punong_barangay_position,
            'barangay_secretary_name' => $this->barangay_secretary_name,
            'barangay_secretary_position' => $this->barangay_secretary_position,
            'lupon_chairman_name' => $this->lupon_chairman_name,
            'lupon_chairman_position' => $this->lupon_chairman_position,
            'lupon_secretary_name' => $this->lupon_secretary_name,
            'lupon_secretary_position' => $this->lupon_secretary_position,
            'pangkat_chairman_name' => $this->pangkat_chairman_name,
            'pangkat_chairman_position' => $this->pangkat_chairman_position,
            'pangkat_secretary_name' => $this->pangkat_secretary_name,
            'pangkat_secretary_position' => $this->pangkat_secretary_position,
            'pangkat_member_name' => $this->pangkat_member_name,
            'pangkat_member_position' => $this->pangkat_member_position,
            'warrant_officer_name' => $this->warrant_officer_name,
            'warrant_officer_position' => $this->warrant_officer_position,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];
    }

    public function toArrayMyBarangayRelated()
    {
        return [
            'case_prefix' => $this->case_prefix,
            'header_border' => $this->header_border
                ? env('CDN_URL', '') . '/storage/' . $this->header_border
                : '',
            'punong_barangay_name' => $this->punong_barangay_name,
            'punong_barangay_position' => $this->punong_barangay_position,
            'barangay_secretary_name' => $this->barangay_secretary_name,
            'barangay_secretary_position' => $this->barangay_secretary_position,
            'lupon_chairman_name' => $this->lupon_chairman_name,
            'lupon_chairman_position' => $this->lupon_chairman_position,
            'lupon_secretary_name' => $this->lupon_secretary_name,
            'lupon_secretary_position' => $this->lupon_secretary_position,
            'pangkat_chairman_name' => $this->pangkat_chairman_name,
            'pangkat_chairman_position' => $this->pangkat_chairman_position,
            'pangkat_secretary_name' => $this->pangkat_secretary_name,
            'pangkat_secretary_position' => $this->pangkat_secretary_position,
            'pangkat_member_name' => $this->pangkat_member_name,
            'pangkat_member_position' => $this->pangkat_member_position,
            'warrant_officer_name' => $this->warrant_officer_name,
            'warrant_officer_position' => $this->warrant_officer_position,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];
    }

    public function toArrayCaseOptions()
    {
        return [
            'case_prefix' => $this->case_prefix,
            'punong_barangay_name' => $this->punong_barangay_name,
            'punong_barangay_position' => $this->punong_barangay_position,
            'barangay_secretary_name' => $this->barangay_secretary_name,
            'barangay_secretary_position' => $this->barangay_secretary_position,
            'lupon_chairman_name' => $this->lupon_chairman_name,
            'lupon_chairman_position' => $this->lupon_chairman_position,
            'lupon_secretary_name' => $this->lupon_secretary_name,
            'lupon_secretary_position' => $this->lupon_secretary_position,
            'pangkat_chairman_name' => $this->pangkat_chairman_name,
            'pangkat_chairman_position' => $this->pangkat_chairman_position,
            'pangkat_secretary_name' => $this->pangkat_secretary_name,
            'pangkat_secretary_position' => $this->pangkat_secretary_position,
            'pangkat_member_name' => $this->pangkat_member_name,
            'pangkat_member_position' => $this->pangkat_member_position,
            'warrant_officer_name' => $this->warrant_officer_name,
            'warrant_officer_position' => $this->warrant_officer_position,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];
    }
}
