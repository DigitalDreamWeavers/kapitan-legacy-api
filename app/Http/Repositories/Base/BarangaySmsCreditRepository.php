<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\BarangaySmsCredit;
use App\Models\BarangaySmsTransaction;
use App\Models\BarangaySmsRecipient;
use App\Models\TransactionYear;

use App\Http\Repositories\Base\SlugRepository;

class BarangaySmsCreditRepository
{
    public function new($data, $barangay)
    {
        $transactionYear = TransactionYear::where('is_default', 1)->first();

        return new BarangaySmsCredit([
            'code' => self::generateCode($data['credit_date'], $barangay),
            'transaction_year_id' => $transactionYear->id,
            'credit_date' => $data['credit_date'],
            'amount' => $data['amount'],
            'credit_mode' => $data['credit_mode'],
            'remarks' => $data['remarks'],
            'registered_domain' => $data['registered_domain'],
            'created_by' => Auth::id() ?: 1
        ]);
    }

    public function newTransaction($barangay, $transaction)
    {
        $smsTransaction = BarangaySmsTransaction::find($transaction->id);

        $remarks = $smsTransaction->code . PHP_EOL;
        $remarks .= 'CREDIT / SMS: ' . $smsTransaction->credit_per_sent . PHP_EOL;
        $remarks .= 'TOTAL RECIPIENT: ' . $smsTransaction->smsRecipients->count() . PHP_EOL;
        $remarks .= 'SENT SMS: ' . $smsTransaction->successRecipientsCount() . PHP_EOL;
        $remarks .= 'FAILED SMS: ' . $smsTransaction->failedRecipientsCount() . PHP_EOL;
        $remarks .= 'PENDING SMS: ' . $smsTransaction->pendingRecipientsCount() . PHP_EOL;
        $remarks .= 'REGISTERED DOMAIN: ' . $smsTransaction->registeredDomainOptions[$smsTransaction->registered_domain] . PHP_EOL;
        $remarks .= 'MESSAGE: ' . $smsTransaction->message; 

        $barangay->smsCredits()->save(
            $this->new([
                'credit_date' => now()->format('Y-m-d'),
                'credit_mode' => 2,
                'amount' => $smsTransaction->amount,
                'remarks' => $remarks,
                'registered_domain' => $smsTransaction->registered_domain,
            ], $barangay)
        );
    }

    public function newRecipient($barangay, $recipient)
    {
        $smsRecipient = BarangaySmsRecipient::find($recipient->id);

        $smsTransaction = $smsRecipient->smsTransaction;

        $remarks = 'RECIPIENT: ' . $recipient->mobile_number . PHP_EOL;
        $remarks .= 'SMS TRANSACTION: ' . $smsTransaction->code . PHP_EOL;
        $remarks .= 'CREDIT / SMS: ' . $smsTransaction->credit_per_sent . PHP_EOL;
        $remarks .= 'STATUS: ' . $smsRecipient->statuses[$smsRecipient->status] . PHP_EOL;
        $remarks .= 'MESSAGE: ' . $smsTransaction->message; 

        $barangay->smsCredits()->save(
            $this->new([
                'credit_date' => now()->format('Y-m-d'),
                'credit_mode' => 2,
                'amount' => $smsTransaction->credit_per_sent,
                'remarks' => $remarks,
                'registered_domain' => $smsTransaction->registered_domain,
            ], $barangay)
        );
    }

    public function generateCode($date, $barangay)
    {
        $credit = $barangay->smsCredits()->whereYear('credit_date', $date)->latest()->first();

        $creditCode = 'SMSCRDT-';
        $creditCode .= customDateFormat($date, 'MMYYYY') . leadingZeros($barangay->id) . '-';
        $creditCode .= self::formSmsCreditCode($credit);

        return $creditCode;
    }

    public function formSmsCreditCode($credit)
    {
        if (!$credit) return leadingZeros(1, $strType = 's', $padChar = 0, $padLength = 3);

        $creditCode = $credit->code;

        $arrCreditCode = explode('-', $creditCode);

        $currentCreditCode = (int) $arrCreditCode[2];

        return leadingZeros($currentCreditCode+1, $strType = 's', $padChar = 0, $padLength = 3);
    }
}
?>