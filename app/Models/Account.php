<?php

namespace App\Models;

use App\Models\Model;

class Account extends Model
{
    public $searchFields = [
        'fullName' => ':full_name',
        'username' => 'user:username'
    ];

    public $filterFields = [
        'accountType' => ':account_type_id',
        'userStatus' => 'user:locked',
    ];

    public $sortFields = [
        'fullName' => ':full_name',
        'created' => ':created_at',
    ];

    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }

    public function accountType()
    {
        return $this->belongsTo('App\Models\AccountType');
    }

    public function barangayAccount()
    {
        return $this->hasOne('App\Models\BarangayAccount', 'account_id');
    }

    public function slug()
    {
        return $this->morphOne('App\Models\Slug', 'slug');
    }

    public function permissions()
    {
        return $this->hasMany('App\Models\AccountPermission');
    }

    public function activities()
    {
        return $this->hasMany('App\Models\Activity', 'audit_by');
    }

    public function toArray()
    {
        $arr = [
            'slug' => $this->slug,
            'full_name' => $this->full_name,
            'email' => $this->email,
            'mobile_number' => $this->mobile_number,
            'photo' => $this->photo
                ? env('CDN_URL', '') . '/storage/' . $this->photo
                : '',
        ];

        if(request()->has('my-account-related')):
            $arr['account_type'] = $this->accountType;
            $arr['user'] = $this->user;
            $arr['permissions'] = $this->permissions;

            if($this->account_type_id == 2):
                $arr['barangay_profile'] = $this->barangayAccount->profile
                    ? $this->barangayAccount->profile->barangay->name
                    : 'DELETED';
            endif;
        endif;

        if(
            request()->has('admin-accounts-list-related')
        ):
            $arr['user'] = $this->user;
            $arr['account_type'] = $this->accountType;
            
            if($this->account_type_id == 2):
                $arr['barangay_profile_name'] = $this->barangayAccount->profile ? $this->barangayAccount->profile->barangay->name: 'DELETED';
            endif;
        endif;

        return $arr;
    }

    public function toArrayMyAccountRelated()
    {
        $arr = [
            'slug' => $this->slug,
            'full_name' => $this->full_name,
            'email' => $this->email,
            'mobile_number' => $this->mobile_number,
            'photo' => $this->photo
                ? env('CDN_URL', '') . '/storage/' . $this->photo
                : '',
            'account_type' => $this->accountType,
            'user' => $this->user,
            'permissions' => $this->permissions,
        ];

        if($this->account_type_id == 2):
            
            $barangayAccount = $this->barangayAccount;

            if ($barangayAccount->barangay_position_id == 6):
                $arr['barangay_profile'] = $this->barangayAccount->profile
                    ? $this->barangayAccount->profile->toArrayMyKabataanAccountRelated()
                    : 'DELETED';
            else:
                $arr['barangay_profile'] = $this->barangayAccount->profile
                    ? $this->barangayAccount->profile->toArrayMyAccountRelated()
                    : 'DELETED';
            endif;

            
            $arr['barangay_position'] = $barangayAccount->barangayPosition;
        endif;

        return $arr;
    }

    public function toArrayEdit()
    {
        return [
            'account_type_id' => $this->account_type_id,
            'username' => $this->user->username,
            'full_name' => $this->full_name,
            'email' => $this->email,
            'mobile_number' => $this->mobile_number,
        ];
    }

    public function toArrayView()
    {
        $arr = [
            'slug' => $this->slug,
            'full_name' => $this->full_name,
            'email' => $this->email,
            'mobile_number' => $this->mobile_number,
            'photo' => $this->photo
                ? env('CDN_URL', '') . '/storage/' . $this->photo
                : '',
            'account_type' => $this->accountType,
            'permissions' => $this->permissions,
            'user' => $this->user,
        ];

        return $arr;
    }

    public function toArrayAdminBarangaysRelated()
    {
        return [
            'slug' => $this->slug,
            'full_name' => $this->full_name,
            'email' => $this->email,
            'mobile_number' => $this->mobile_number,
            'photo' => $this->photo
                ? env('CDN_URL', '') . '/storage/' . $this->photo
                : '',
            'user' => $this->user,
            'permissions' => $this->permissions,
        ];
    }

    public function toArrayMyBarangayRelated()
    {
        return [
            'slug' => $this->slug,
            'full_name' => $this->full_name,
            'email' => $this->email,
            'mobile_number' => $this->mobile_number,
            'photo' => $this->photo
                ? env('CDN_URL', '') . '/storage/' . $this->photo
                : '',
            'user' => $this->user,
            'permissions' => $this->permissions,
        ];
    }

    public function toArrayAdminTemplateOptions()
    {
        return [
            'full_name' => $this->full_name,
            'photo' => $this->photo
                ? env('CDN_URL', '') . '/storage/' . $this->photo
                : '',
        ];
    }

    public function toArrayAdminIDTemplateOptions()
    {
        return [
            'full_name' => $this->full_name,
            'photo' => $this->photo
                ? env('CDN_URL', '') . '/storage/' . $this->photo
                : '',
        ];
    }

    public function toArrayMyBarangayOptions()
    {
        return [
            'full_name' => $this->full_name,
            'photo' => $this->photo
                ? env('CDN_URL', '') . '/storage/' . $this->photo
                : '',
        ];
    }

    public function toArrayDocumentOptions()
    {
        return [
            'full_name' => $this->full_name,
            'photo' => $this->photo
                ? env('CDN_URL', '') . '/storage/' . $this->photo
                : '',
        ];
    }

    public function toArrayAdminBarangayOptions()
    {
        return [
            'full_name' => $this->full_name,
            'photo' => $this->photo
                ? env('CDN_URL', '') . '/storage/' . $this->photo
                : '',
        ];
    }

    public function toArrayAdminInvoiceOptions()
    {
        return [
            'full_name' => $this->full_name,
            'photo' => $this->photo
                ? env('CDN_URL', '') . '/storage/' . $this->photo
                : '',
        ];
    }

    public function toArrayCreator()
    {
        return [
            'full_name' => $this->full_name,
        ];
    }
}
