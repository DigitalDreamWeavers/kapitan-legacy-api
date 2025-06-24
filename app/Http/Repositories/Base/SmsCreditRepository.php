<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\SmsCredit;
use App\Models\TransactionYear;
use App\Models\SystemSetting;

use App\Http\Repositories\Base\SlugRepository;

class SmsCreditRepository
{
    public function __construct()
    {
        $this->slugRepository = new SlugRepository;
    }

    public function new($data, $barangay, $mobile = false)
    {
        $transactionYear = TransactionYear::where('is_default', 1)->first();
        
        $invoiceSetting = $barangay->invoiceSetting;
        $smsSetting = $barangay->smsSetting;

        $smsMessage = self::formSmsMessage(
            $data['message'],
            $smsSetting,
            $mobile
        );

        $chargePerSms = $data['sms_type'] == 1
            ? ($invoiceSetting->regular_sms ?: .30)
            : ($invoiceSetting->branding_sms ?: .50);

        return new SmsCredit([
            'code' => self::generateCode($data['credit_date'], $barangay),
            'transaction_year_id' => $transactionYear->id,
            'amount' => 0,
            'message' => $smsMessage,
            'sms_type' => $data['sms_type'],
            'credit_date' => $data['credit_date'],
            'credit_type' => $data['credit_type'],
            'credit_per_sent' => computeMessageCreditCharge(
                $smsMessage,
                $chargePerSms,
            ),
            'scheduled_date' => $data['scheduled_date'] ?: null,
            'scheduled_time' => $data['scheduled_time'] ?: null,
            'status' => 1,
            'source' => $data['source'] ?: null,
            'created_by' => Auth::id() ?: 1
        ]);
    }

    public function newResetPassword($data, $barangay)
    {
        $transactionYear = TransactionYear::where('is_default', 1)->first();
        
        $invoiceSetting = $barangay->invoiceSetting;
        $smsSetting = $barangay->smsSetting;

        $chargePerSms = $data['sms_type'] == 1
            ? ($invoiceSetting->regular_sms ?: .30)
            : ($invoiceSetting->branding_sms ?: .50);

        return new SmsCredit([
            'code' => self::generateCode($data['credit_date'], $barangay),
            'transaction_year_id' => $transactionYear->id,
            'amount' => 0,
            'message' => $data['message'],
            'sms_type' => $data['sms_type'],
            'credit_date' => $data['credit_date'],
            'credit_type' => $data['credit_type'],
            'credit_per_sent' => computeMessageCreditCharge(
                $data['message'],
                $chargePerSms,
            ),
            'scheduled_date' => $data['scheduled_date'] ?: null,
            'scheduled_time' => $data['scheduled_time'] ?: null,
            'status' => 1,
            'source' => $data['source'] ?: null,
            'created_by' => Auth::id() ?: 1
        ]);
    }

    public function generateCode($date, $barangay)
    {
        $smsCredit = $barangay->smsCredits()->whereYear('credit_date', $date)->latest()->first();

        $smsCreditCode = 'BSMS-';
        $smsCreditCode .= customDateFormat($date, 'MMYYYY') . leadingZeros($barangay->id) . '-';
        $smsCreditCode .= self::formSmsCreditCount($smsCredit);

        return $smsCreditCode;
    }

    public function formSmsCreditCount($smsCredit)
    {
        if (!$smsCredit) return leadingZeros(1, $strType = 's', $padChar = 0, $padLength = 3);

        $smsCreditCode = $smsCredit->code;

        $arrSmsCreditCode = explode('-', $smsCreditCode);

        $currentSmsCreditCode = (int) $arrSmsCreditCode[2];

        return leadingZeros($currentSmsCreditCode+1, $strType = 's', $padChar = 0, $padLength = 3);
    }

    public function formSmsMessage($message, $setting, $insertFooter = false)
    {
        if (!$setting) return $message;

        $newMessage = $setting->header_name
            ? $setting->header_name . PHP_EOL
            : '';
        
        $newMessage .= $message;

        if($insertFooter):
            $newMessage .= PHP_EOL . PHP_EOL;
            $newMessage .= $setting->footer_name;
        endif;

        return $newMessage;
    }

    public function computeCreditAmount($smsCredit)
    {
        $smsTransactionsCount = $smsCredit->smsTransactions()->where('status', 2)->count();
        $creditPerSent = $smsCredit->credit_per_sent;

        $smsCredit->update([
            'amount' => $smsTransactionsCount * $creditPerSent,
            'updated_by' => 1
        ]);
    }

    public function checkCreditStatus($smsCredit)
    {
        $smsCredit->update([
            'status' => 2,
            'updated_by' => 1
        ]);
    }

    public function isTransactionRelated($smsCredit, $transactionId)
    {
        $checking = $smsCredit->smsTransactions()->where('id', $transactionId)->first();

        if (!$checking) return abort(404, 'SMS recipient is not related to SMS credit.');

        return $checking;
    }

    public function serviceStatus()
    {
        $setting = SystemSetting::where('is_default', 1)->first();

        if (!$setting->sms_service)
            return abort(403, 'SMS service is not available at the moment. Please try again later.');
    }
}
?>