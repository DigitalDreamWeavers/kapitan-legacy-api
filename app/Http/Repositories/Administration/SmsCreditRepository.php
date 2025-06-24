<?php

namespace App\Http\Repositories\Administration;

use Illuminate\Support\Facades\Auth;

use App\Models\SmsCredit;
use App\Models\SmsTransaction;

use App\Http\Repositories\Base\SmsCreditRepository as Repository;

class SmsCreditRepository
{
    public function __construct()
    {
        $this->mainRepository = new Repository;
    }

    public function updateStatus($request, $id, $status)
    {
        $smsCredit = SmsCredit::findOrDie($id);

        $smsCredit->update([
            'status' => $status,
            'updated_by' => Auth::id()
        ]);

        return (SmsCredit::find($smsCredit->id))->toArrayAdminSmsCreditsRelated();
    }

    public function sendSmsCredit($request, $id)
    {
        $smsCredit = SmsCredit::findOrDie($id);

        if($smsCredit->status != 1) return abort(403, 'Forbidden: Status is not on pending.');

        // EVENT
        dispatch(new \App\Events\SMSSender\SendSMSCredit($smsCredit));

        return (SmsCredit::find($smsCredit->id))->toArrayAdminSmsCreditsRelated();
    }

    public function updateFailedSmsTransaction($request, $id, $transactionId)
    {
        $smsCredit = SmsCredit::findOrDie($id);

        $transaction = $this->mainRepository->isTransactionRelated($smsCredit, $transactionId);

        if ($smsCredit->status != 1) return abort(403, 'Forbidden: You cannot update a transaction on not PENDING status.');

        if ($transaction->status != 3) return abort(403, 'Forbidden: You cannot update not FAILED transaction.');

        $transaction->update([
            'mobile_number' => $request->input('mobile_number'),
            'status' => 1,
            'updated_by' => Auth::id()
        ]);

        // EVENT
        dispatch(new \App\Events\SMSSender\SendSMSCredit($smsCredit));

        return (SmsTransaction::find($transaction->id))->toArrayAdminSmsTransactionsRelated();
    }

    public function destroySmsTransaction($request, $id, $transactionId)
    {
        $smsCredit = SmsCredit::findOrDie($id);

        $transaction = $this->mainRepository->isTransactionRelated($smsCredit, $transactionId);

        if ($smsCredit->status != 1) return abort(403, 'Forbidden: You cannot delete a transaction on not PENDING status.');

        if ($transaction->status == 2) return abort(403, 'Forbidden: You cannot delete a SENT transaction.');

        $transaction->delete();

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }
}
?>