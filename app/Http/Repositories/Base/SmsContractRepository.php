<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\SmsContract;
use App\Models\TransactionYear;

use App\Http\Repositories\Base\SlugRepository;

class SmsContractRepository
{
    public function new($data, $barangay)
    {
        $transactionYear = TransactionYear::where('is_default', 1)->first();

        return new SmsContract([
            'code' => self::generateCode($data['contract_date'], $barangay),
            'transaction_year_id' => $transactionYear->id,
            'contract_date' => $data['contract_date'],
            'amount' => $data['amount'],
            'mode' => $data['mode'],
            'remarks' => $data['remarks'],
            'created_by' => Auth::id() ?: 1
        ]);
    }

    public function generateCode($date, $barangay)
    {
        $smsContract = $barangay->smsContracts()->whereYear('contract_date', $date)->latest()->first();

        $smsContractCode = 'SMSCT-';
        $smsContractCode .= customDateFormat($date, 'MMYYYY') . leadingZeros($barangay->id) . '-';
        $smsContractCode .= self::formSmsContractCode($smsContract);

        return $smsContractCode;
    }

    public function formSmsContractCode($smsContract)
    {
        if (!$smsContract) return leadingZeros(1, $strType = 's', $padChar = 0, $padLength = 3);

        $smsContractCode = $smsContract->code;

        $arrSmsCreditCode = explode('-', $smsContractCode);

        $currentSmsCreditCode = (int) $arrSmsCreditCode[2];

        return leadingZeros($currentSmsCreditCode+1, $strType = 's', $padChar = 0, $padLength = 3);
    }
}
?>