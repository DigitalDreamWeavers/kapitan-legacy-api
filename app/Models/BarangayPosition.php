<?php

namespace App\Models;

use App\Models\Model;

class BarangayPosition extends Model
{
    public $searchFields = [];

    public $filterFields = [
        'id' => ':id',
    ];

    public $sortFields = [];

    public $rangeFields = [];

    public function toArray()
    {
        $arr = [
            'name' => $this->name,
            'description' => $this->description
        ];

        if(
            request()->has('admin-barangay-options') ||
            request()->has('admin-barangays-related') ||
            request()->has('my-barangay-options') ||
            request()->has('my-barangay-related')
        ):
            $arr['id'] = $this->id;
        endif;

        return $arr;
    }
}
