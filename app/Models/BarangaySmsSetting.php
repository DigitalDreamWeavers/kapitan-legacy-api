<?php

namespace App\Models;

use App\Models\Model;

class BarangaySmsSetting extends Model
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
            'max_char_per_sms' => $this->max_char_per_sms,
            'credit_per_branding_sms' => $this->credit_per_branding_sms,
            'credit_per_regular_sms' => $this->credit_per_regular_sms,
            'credit_threshold' => $this->credit_threshold,
            'header_name' => $this->header_name,
            'footer_name' => $this->footer_name,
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
            'sms_status' => $this->sms_status,
            'otp_status' => $this->otp_status,
            'resident_registration_status' => $this->resident_registration_status,
            'establishment_registration_status' => $this->establishment_registration_status,
            'building_registration_status' => $this->building_registration_status,
            'header_name' => $this->header_name,
            'footer_name' => $this->footer_name,
            'branding_api_url' => $this->branding_api_url,
            'branding_api_code' => $this->branding_api_code,
            'branding_api_priority' => $this->branding_api_priority,
            'branding_api_password' => $this->branding_api_password,
            'max_char_per_sms' => $this->max_char_per_sms,
            'credit_per_branding_sms' => $this->credit_per_branding_sms,
            'credit_per_regular_sms' => $this->credit_per_regular_sms,
            'credit_threshold' => $this->credit_threshold,
            'kabataan_sms_status' => $this->kabataan_sms_status,
            'kabataan_api_url' => $this->kabataan_api_url,
            'kabataan_api_code' => $this->kabataan_api_code,
            'kabataan_header_name' => $this->kabataan_header_name,
            'kabataan_footer_name' => $this->kabataan_footer_name,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];
    }

    public function toArrayMyBarangaySmsSettingRelated()
    {
        $setting = \App\Models\SystemSetting::where('is_default', 1)->first();

        return [
            'sms_status' => $this->sms_status,
            'header_name' => $this->header_name,
            'footer_name' => $this->footer_name,
            'max_char_per_sms' => $this->max_char_per_sms,
            'credit_per_branding_sms' => $this->credit_per_branding_sms,
            'credit_per_regular_sms' => $this->credit_per_regular_sms,
            'credit_threshold' => $this->credit_threshold,
            'sms_service_status' => $setting->sms_service,
        ];
    }
}
