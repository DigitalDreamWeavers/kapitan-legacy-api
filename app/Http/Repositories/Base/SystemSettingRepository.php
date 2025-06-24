<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\SystemSetting;

use App\Traits\MeSender;

class SystemSettingRepository
{
    use MeSender;

    public function sender($senderId, $mobileNumber, $message)
    {
        if (!mobileNumberValidator($mobileNumber))
            return abort(403, 'Invalid contact number.');

        $setting = SystemSetting::where('is_default', 1)->first();

        if($senderId == 'barangay'):

            $response = $this->fireTxtbox(
                $setting->barangay_api_url,
                $setting->barangay_api_code,
                $mobileNumber,
                $message
            );

        elseif($senderId == 'velcro'):

            $response = $this->fireTxtbox(
                env('VELCRO_TXTBOX_URL'),
                env('VELCRO_TXTBOX_API_KEY'),
                $mobileNumber,
                $message
            );

        endif;

        return $response;
    }

    public function diafaan($senderId, $mobileNumber, $message)
    {
        if (!mobileNumberValidator($mobileNumber))
            return abort(403, 'Invalid contact number.');

        $setting = SystemSetting::where('is_default', 1)->first();

        if($senderId == 'otp'):

            $response = $this->fireDiafaanOtp(
                diafaanMobileNumber($mobileNumber),
                $message
            );

        else:
            $response = [
                'response' => 'Invalid senderId.',
                'statusCode' => 404
            ];

        endif;

        return $response;
    }

    public function serviceStatus()
    {
        $setting = SystemSetting::where('is_default', 1)->first();

        if (!$setting->sms_service)
            return abort(403, 'SMS service is not available at the moment. Please try again later.');
    }

    public function isSmsServiceActive()
    {
        $setting = SystemSetting::where('is_default', 1)->first();

        return $setting->sms_service;
    }
}
?>