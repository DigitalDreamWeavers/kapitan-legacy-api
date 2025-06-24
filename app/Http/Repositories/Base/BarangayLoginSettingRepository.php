<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

use App\Models\BarangayLoginSetting;

class BarangayLoginSettingRepository
{
    public $defaultData = [
        'otp_status' => 0,
    ];

    public function new($data)
    {
        return new BarangayLoginSetting([
            'otp_status' => $data['otp_status'],
            'created_by' => Auth::id() ?: 1
        ]);
    }
}
?>