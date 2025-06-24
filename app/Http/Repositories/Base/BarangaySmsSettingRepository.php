<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

use App\Models\BarangaySmsSetting;

class BarangaySmsSettingRepository
{
    public $defaultData = [
        'sms_status' => 0,
        'otp_status' => 0,
        'resident_registration_status' => 0,
        'establishment_registration_status' => 0,
        'building_registration_status' => 0,
        'header_name' => 'BARANGAY :',
        'footer_name' => 'PUNONG BARANGAY',
        'branding_api_url' => 'https://ws-v2.txtbox.com/messaging/v1/sms/push',
        'branding_api_code' => '1a5fef9024bab8040ef8f22b98e7b2ea',
        'branding_api_priority' => null,
        'branding_api_password' => null,
        'max_char_per_sms' => 159,
        'credit_per_branding_sms' => 0.50,
        'credit_per_regular_sms' => 0.30,
        'credit_threshold' => 0.00,
        'kabataan_sms_status' => 0,
        'kabataan_api_url' => 'https://ws-v2.txtbox.com/messaging/v1/sms/push',
        'kabataan_api_code' => '1a5fef9024bab8040ef8f22b98e7b2ea',
    ];

    public function new($data)
    {
        return new BarangaySmsSetting([
            'sms_status' => 0,
            'otp_status' => 0,
            'resident_registration_status' => 0,
            'establishment_registration_status' => 0,
            'building_registration_status' => 0,
            'header_name' => $data['header_name']
                ? strtoupper($data['header_name'])
                : null,
            'footer_name' => $data['footer_name'] ?: null,
            'branding_api_url' => $data['branding_api_url'] ?: null,
            'branding_api_code' => $data['branding_api_code'] ?: null,
            'branding_api_priority' => $data['branding_api_priority'] ?: null,
            'branding_api_password' => $data['branding_api_password'] ?: null,
            'credit_threshold' => 0.00,
            'kabataan_sms_status' => 0,
            'kabataan_api_url' => null,
            'kabataan_api_code' => null,
            'created_by' => Auth::id() ?: 1
        ]);
    }

    public function checkCreditBalance($barangay, $noOfRecipient, $rawMessage, $insertFooter = false)
    {
        $smsSetting = $barangay->smsSetting;

        $loadAmount = $barangay->sms_credit + $smsSetting->credit_threshold;

        $message = formSmsMessage(
            $rawMessage,
            $smsSetting ? $smsSetting->header_name : '',
            $smsSetting ? $smsSetting->footer_name : '',
            $insertFooter
        );

        $creditPerMessage = computeMessageCreditCharge(
            $message,
            $smsSetting->credit_per_branding_sms,
            $smsSetting->max_char_per_sms 
        );

        $forSendingAmount = $creditPerMessage * $noOfRecipient;

        if ($loadAmount <= $forSendingAmount):
            return abort(403, 'SMS credit balance is insufficient.');
        endif;
    }

    public function checkKabataanCreditBalance($barangay, $noOfRecipient, $rawMessage, $insertFooter = false)
    {
        $smsSetting = $barangay->smsSetting;

        $loadAmount = $barangay->sms_credit + $smsSetting->credit_threshold;

        $message = formSmsMessage(
            $rawMessage,
            $smsSetting ? $smsSetting->kabataan_header_name : '',
            $smsSetting ? $smsSetting->kabataan_footer_name : '',
            $insertFooter
        );

        $creditPerMessage = computeMessageCreditCharge(
            $message,
            $smsSetting->credit_per_branding_sms,
            $smsSetting->max_char_per_sms 
        );

        $forSendingAmount = $creditPerMessage * $noOfRecipient;

        if ($loadAmount <= $forSendingAmount):
            return abort(403, 'SMS credit balance is insufficient.');
        endif;
    }
}
?>