<?php

namespace App\Http\Repositories\MyBarangay;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\BarangayProfile;
use App\Models\BarangaySmsTransaction;
use App\Models\BarangaySmsRecipient;

use App\Http\Repositories\Base\BarangayProfileRepository;
use App\Http\Repositories\Base\BarangaySmsTransactionRepository;
use App\Http\Repositories\Base\BarangaySmsRecipientRepository;
use App\Http\Repositories\Base\BarangaySmsSettingRepository;
use App\Http\Repositories\Base\SystemSettingRepository;
use App\Http\Repositories\Base\SlugRepository;

class SmsRepository
{
    public function __construct()
    {
        $this->profileRepository = new BarangayProfileRepository;
        $this->smsTransactionRepository = new BarangaySmsTransactionRepository;
        $this->smsRecipientRepository = new BarangaySmsRecipientRepository;
        $this->systemSettingRepository = new SystemSettingRepository;
        $this->smsSettingRepository = new BarangaySmsSettingRepository;
        $this->slugRepository = new SlugRepository;
    }

    public function showSmsTransaction($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $smsTransaction = $model->slug;

        $barangay = Auth::user()->barangay();

        $this->profileRepository->isSmsTransactionRelated($barangay, $smsTransaction->id);

        return $smsTransaction->toArrayMyBarangaySmsTransactionsRelated();
    }

    public function updateSmsTransactionMessage($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $smsTransaction = $model->slug;

        $barangay = Auth::user()->barangay();

        $this->profileRepository->isSmsTransactionRelated($barangay, $smsTransaction->id);

        if($smsTransaction->status != 1) return abort(403, 'Forbidden: You cannot update a transaction on not PENDING status.');

        $smsTransaction->update([
            'message' => $request->input('message'),
            'updated_by' => Auth::id()
        ]);

        $this->smsTransactionRepository->computeCreditPerSent($smsTransaction);

        return (BarangaySmsTransaction::find($smsTransaction->id))->toArrayMyBarangaySmsTransactionsRelated();
    }

    public function cancelSmsTransaction($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $smsTransaction = $model->slug;

        $barangay = Auth::user()->barangay();

        $this->profileRepository->isSmsTransactionRelated($barangay, $smsTransaction->id);

        $smsTransaction->update([
            'status' => 3,
            'updated_by' => Auth::id()
        ]);

        return (BarangaySmsTransaction::find($smsTransaction->id))->toArrayMyBarangaySmsTransactionsRelated();
    }

    public function destroySmsTransaction($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $smsTransaction = $model->slug;

        $barangay = Auth::user()->barangay();

        $this->profileRepository->isSmsTransactionRelated($barangay, $smsTransaction->id);

        if ($smsTransaction->status != 1) return abort(403, 'Forbidden: You cannot delete a transaction on not PENDING status of transaction.');

        $smsTransaction->delete();

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }

    public function showSmsRecipients($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $smsTransaction = $model->slug;

        $barangay = Auth::user()->barangay();

        $this->profileRepository->isSmsTransactionRelated($barangay, $smsTransaction->id);

        $model = new BarangaySmsRecipient;

        return $model->build();
    }

    public function updateSmsRecipient($request, $code, $recipientId)
    {
        $model = Slug::findCodeOrDie($code);

        $smsTransaction = $model->slug;

        $barangay = Auth::user()->barangay();

        $this->profileRepository->isSmsTransactionRelated($barangay, $smsTransaction->id);

        $recipient = $this->smsTransactionRepository->isRecipientRelated($smsTransaction, $recipientId);

        if ($smsTransaction->status != 2) return abort(403, 'Forbidden: You cannot update a recipient on APPROVED status of transaction.');

        if ($recipient->status == 2) return abort(403, 'Forbidden: You cannot update a recipient on a SENT status.');

        $recipient->update([
            'mobile_number' => $request->input('mobile_number'),
            'status' => 1,
            'updated_by' => Auth::id()
        ]);

        return (BarangaySmsRecipient::find($recipient->id))->toArrayMyBarangaySmsTransactionRecipientsRelated();
    }

    public function sendSmsRecipient($request, $code, $recipientId)
    {
        $barangay = Auth::user()->barangay();

        $model = Slug::findCodeOrDie($code);

        $smsTransaction = $model->slug;

        $recipient = $this->smsTransactionRepository->isRecipientRelated($smsTransaction, $recipientId);

        if ($smsTransaction->status != 2) return abort(403, 'Forbidden: You cannot send a recipient on not APPROVED status of transaction.');

        if ($recipient->status == 2) return abort(403, 'Forbidden: You cannot send a recipient on a SENT status.');

        $this->profileRepository->checkCreditBalance($barangay, 1, $smsTransaction->message);

        if ($smsTransaction->registered_domain == 2):

            $this->smsTransactionRepository->sendKabataanSmsRecipient($recipient);
        else:

            $this->smsTransactionRepository->sendSmsRecipient($recipient);
        endif;

        return (BarangaySmsRecipient::find($recipient->id))->toArrayMyBarangaySmsTransactionRecipientsRelated();
    }

    public function destroySmsRecipient($request, $code, $recipientId)
    {
        $model = Slug::findCodeOrDie($code);

        $smsTransaction = $model->slug;

        $recipient = $this->smsTransactionRepository->isRecipientRelated($smsTransaction, $recipientId);

        if ($smsTransaction->status != 1) return abort(403, 'Forbidden: You cannot delete a recipient on not PENDING status of transaction.');

        if ($recipient->status == 2) return abort(403, 'Forbidden: You cannot send a recipient on a SENT status.');

        $recipient->delete();

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }

    public function storeSmsTransaction($request)
    {
        $user = Auth::user();

        $barangayAccount = $user->account->barangayAccount;

        $barangay = $user->barangay();

        $this->systemSettingRepository->serviceStatus();

        if ($barangayAccount->barangay_position_id == 6):

            $this->profileRepository->kabataanSmsServiceStatus($barangay);

            $this->smsSettingRepository->checkKabataanCreditBalance(
                $barangay,
                1,
                $request->input('message')
            );
        else:

            $this->profileRepository->barangaySmsServiceStatus($barangay);

            $this->smsSettingRepository->checkCreditBalance(
                $barangay,
                1,
                $request->input('message')
            );
        endif;

        $newSmsTransaction = $barangay->smsTransactions()->save(
            $this->smsTransactionRepository->new($request, $barangay)
        );

        $newSmsTransaction->slug()->save(
            $this->slugRepository->new(
                $newSmsTransaction->code . ' SMS Transaction'
            )
        );

        $newSmsRecipient = $newSmsTransaction->smsRecipients()->save(
            $this->smsRecipientRepository->new([
                'mobile_number' => $request->input('mobile_number'),
                'message' => $newSmsTransaction->message,
            ])
        );

        if ($barangayAccount->barangay_position_id == 6):

            $this->smsTransactionRepository->sendKabataanSmsTransaction($newSmsTransaction);
        else:

            $this->smsTransactionRepository->sendSmsTransaction($newSmsTransaction);
        endif;

        $updatedTransaction = BarangaySmsTransaction::find($newSmsTransaction->id);
        $updatedRecipient = BarangaySmsRecipient::find($newSmsRecipient->id);

        if ($updatedRecipient->status == 2):
            return response([
                'code' => $updatedTransaction->code,
                'possible_amount' => $updatedTransaction->amount,
            ],
            201);
        endif;

        return abort(403, 'Your message was not sent to the recipient due to some reason. Kindly contact your System Provider to confirm.');
    }

}
?>