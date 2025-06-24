<?php

namespace App\Http\Repositories\Administration;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\BarangaySmsTransaction;
use App\Models\BarangaySmsRecipient;

use App\Http\Repositories\Base\BarangaySmsTransactionRepository as Repository;
use App\Http\Repositories\Base\BarangayProfileRepository;

class SmsTransactionRepository
{
    public function __construct()
    {
        $this->mainRepository = new Repository;
        $this->profileRepository = new BarangayProfileRepository;
    }

    public function updateMessage($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $smsTransaction = $model->slug;

        if($smsTransaction->status != 1) return abort(403, 'Forbidden: You cannot update a transaction on not PENDING status.');

        $smsTransaction->update([
            'message' => $request->input('message'),
            'updated_by' => Auth::id()
        ]);

        $this->mainRepository->computeCreditPerSent($smsTransaction);

        return (BarangaySmsTransaction::find($smsTransaction->id))->toArrayAdminSmsTransactionsRelated();
    }

    public function updateStatus($request, $code, $status)
    {
        $model = Slug::findCodeOrDie($code);

        $smsTransaction = $model->slug;

        $smsTransaction->update([
            'status' => $status,
            'updated_by' => Auth::id()
        ]);

        return (BarangaySmsTransaction::find($smsTransaction->id))->toArrayAdminSmsTransactionsRelated();
    }

    public function send($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $smsTransaction = $model->slug;

        if($smsTransaction->status != 1) return abort(403, 'Forbidden: Status is not on pending.');

        // EVENT
        dispatch(new \App\Events\SMSSender\SendBarangaySMSTransaction($smsTransaction));

        return (BarangaySmsTransaction::find($smsTransaction->id))->toArrayAdminSmsTransactionsRelated();
    }

    public function destroy($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $smsTransaction = $model->slug;

        if ($smsTransaction->status != 1) return abort(403, 'Forbidden: You cannot delete a transaction on not PENDING status of transaction.');

        $smsTransaction->delete();

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }

    public function updateSmsRecipient($request, $code, $recipientId)
    {
        $model = Slug::findCodeOrDie($code);

        $smsTransaction = $model->slug;

        $recipient = $this->mainRepository->isRecipientRelated($smsTransaction, $recipientId);

        if ($smsTransaction->status != 2) return abort(403, 'Forbidden: You cannot update a recipient on not APPROVED status of transaction.');

        if ($recipient->status == 2) return abort(403, 'Forbidden: You cannot update a recipient on a SENT status.');

        $recipient->update([
            'mobile_number' => $request->input('mobile_number'),
            'status' => 1,
            'updated_by' => Auth::id()
        ]);

        return (BarangaySmsRecipient::find($recipient->id))->toArrayAdminSmsTransactionRecipientsRelated();
    }

    public function sendSmsRecipient($request, $code, $recipientId)
    {
        $model = Slug::findCodeOrDie($code);

        $smsTransaction = $model->slug;

        $barangay = $smsTransaction->profile;

        $recipient = $this->mainRepository->isRecipientRelated($smsTransaction, $recipientId);

        if ($smsTransaction->status != 2) return abort(403, 'Forbidden: You cannot send a recipient on APPROVED status of transaction.');

        if ($recipient->status == 2) return abort(403, 'Forbidden: You cannot send a recipient on a SENT status.');

        $this->profileRepository->checkCreditBalance($barangay, 1, $smsTransaction->message);

        $this->mainRepository->sendSmsRecipient($recipient);

        return (BarangaySmsRecipient::find($recipient->id))->toArrayAdminSmsTransactionRecipientsRelated();
    }

    public function destroySmsRecipient($request, $code, $recipientId)
    {
        $model = Slug::findCodeOrDie($code);

        $smsTransaction = $model->slug;

        $recipient = $this->mainRepository->isRecipientRelated($smsTransaction, $recipientId);

        if ($smsTransaction->status != 1) return abort(403, 'Forbidden: You cannot delete a recipient on not PENDING status of transaction.');

        if ($recipient->status == 2) return abort(403, 'Forbidden: You cannot send a recipient on a SENT status.');

        $recipient->delete();

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }
}
?>