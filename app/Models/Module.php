<?php

namespace App\Models;

use App\Models\Model;

class Module extends Model
{
    public $searchFields = [
        'name' => ':name'
    ];

    public $filterFields = [
        'isAdmin' => ':is_admin'
    ];

    public $sortFields = [
        'name' => ':name',
        'created' => ':created_at'
    ];
    
    public function toArray()
    {
        $arr = [
            'name' => $this->name,
            'route_name' => $this->route_name,
            'is_admin' => $this->is_admin
        ];

        if(request()->has('admin-accounts-view-related')):
            $arr['id'] = $this->id;
        endif;

        if(request()->has('admin-account-options')):
            $arr['id'] = $this->id;
        endif;

        if(request()->has('my-barangay-options')):
            $arr['id'] = $this->id;
        endif;

        if(request()->has('my-barangay-related')):
            $arr['id'] = $this->id;
        endif;

        if(request()->has('admin-barangay-options')):
            $arr['id'] = $this->id;
        endif;

        if(request()->has('admin-barangays-related')):
            $arr['id'] = $this->id;
        endif;

        return $arr;
    }
}
