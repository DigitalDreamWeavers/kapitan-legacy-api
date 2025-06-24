<?php

namespace App\Http\Repositories\Mobile\MyBarangay;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\BarangayProfile;
use App\Models\BarangaySmsTransaction;
use App\Models\BarangaySmsRecipient;
use App\Models\BarangaySmsSetting;
use App\Models\Resident;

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
    
    public function updateSmsSetting($request)
    {
        $barangay = Auth::user()->barangay();

        $smsSetting = $barangay->smsSetting;

        $smsSetting->update([
            'header_name' => $request->input('header_name'),
            'footer_name' => $request->input('footer_name'),
            'updated_by' => Auth::id()
        ]);

        return (BarangaySmsSetting::find($smsSetting->id))->toArrayMyBarangaySmsSettingRelated();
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

    public function storeSmsTransaction($request)
    {
        $barangay = Auth::user()->barangay();

        $this->systemSettingRepository->serviceStatus();

        $this->profileRepository->barangaySmsServiceStatus($barangay);

        $residents = Resident::where('barangay_id', $barangay->barangay_id)
                        ->where(function($q) use ($request)
                        {
                            if ($request->input('resident_filter.search')):
                                $q->where(function($q) use ($request)
                                {
                                    $q->where('first_name', $request->input('resident_filter.search').'%')
                                        ->orWhere('middle_name', 'LIKE', '%'.$request->input('resident_filter.search').'%')
                                        ->orWhere('last_name', 'LIKE', '%'.$request->input('resident_filter.search').'%');
                                });
                            endif;

                            if ($request->input('resident_filter.gender')):

                                $q->where('gender', $request->input('resident_filter.gender'));

                            endif;

                            if ($request->input('resident_filter.civil_status')):

                                $q->where('civil_status', $request->input('resident_filter.civil_status'));

                            endif;

                            if ($request->input('resident_filter.from_date') && $request->input('resident_filter.to_date')):

                                $q->where(function($q) use ($request)
                                {
                                    $q->whereDate('date_of_birth', $request->input('resident_filter.from_date'))
                                        ->orWhereDate('date_of_birth', $request->input('resident_filter.to_date'))
                                        ->orWhereBetween('date_of_birth', [$request->input('resident_filter.from_date'), $request->input('resident_filter.to_date')]);
                                });

                            endif;

                            if ($request->input('resident_filter.barangay_purok_id')):

                                $q->where('barangay_purok_id', $request->input('resident_filter.barangay_purok_id'));

                            endif;

                            if ($request->input('resident_filter.barangay_street_id')):

                                $q->where('barangay_street_id', $request->input('resident_filter.barangay_street_id'));

                            endif;
                        })
                        ->get();

        $newSmsTransaction = $barangay->smsTransactions()->save(
            $this->smsTransactionRepository->new($request, $barangay, true)
        );

        $newSmsTransaction->slug()->save(
            $this->slugRepository->new(
                $newSmsTransaction->code . ' SMS Transaction'
            )
        );

        // EVENT
        dispatch(new \App\Events\SMSTransaction\GenerateRecipients($newSmsTransaction, $residents));

        return response([
            'sms_transaction' => $newSmsTransaction,
            'possible_amount' => $residents->count() * $newSmsTransaction->credit_per_sent,
            'recipients_count' => $residents->count()
        ], 201);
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

        if ($smsTransaction->status == 2) return abort(403, 'Forbidden: You cannot delete an approved transaction.');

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

        $this->smsTransactionRepository->sendSmsRecipient($recipient);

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

    public function showSmsResidentsOptions($request)
    {
        $barangay = Auth::user()->barangay();

        $barangayId = $barangay->barangay_id;

        $sql = "SELECT ";
        $sql .= "res.first_name AS first_name, ";
        $sql .= "res.middle_name AS middle_name, ";
        $sql .= "res.last_name AS last_name, ";
        $sql .= "res.contact_no AS mobile_number ";
        $sql .= "FROM residents res ";
        $sql .= "WHERE res.barangay_id = {$barangayId} ";
        $sql .= "AND res.deleted_at IS NULL ";
        $sql .= "ORDER BY res.last_name ASC ";

        $data = \DB::select($sql);

        return $data;
    }

    public function showSmsResidentsCount($request)
    {
        $barangay = Auth::user()->barangay();

        $barangayId = $barangay->barangay_id;

        $sql = "SELECT ";
        $sql .= "COUNT(res.id) AS total ";
        $sql .= "FROM residents res ";
        $sql .= "WHERE res.barangay_id = {$barangayId} ";
        $sql .= "AND res.deleted_at IS NULL ";
        $sql .= "ORDER BY res.last_name ASC ";

        $data = \DB::select($sql);

        return $data[0]->total;
    }

    public function filterSmsResidentsCount($request)
    {
        $barangay = Auth::user()->barangay();

        $barangayId = $barangay->barangay_id;

        return Resident::where('barangay_id', $barangayId)
                        ->where(function($q) use ($request)
                        {
                            if ($request->input('search')):
                                $q->where(function($q) use ($request)
                                {
                                    $q->where('first_name', $request->input('search').'%')
                                        ->orWhere('middle_name', 'LIKE', '%'.$request->input('search').'%')
                                        ->orWhere('last_name', 'LIKE', '%'.$request->input('search').'%');
                                });
                            endif;

                            if ($request->input('gender')):

                                $q->where('gender', $request->input('gender'));

                            endif;

                            if ($request->input('civil_status')):

                                $q->where('civil_status', $request->input('civil_status'));

                            endif;

                            if ($request->input('from_date') && $request->input('to_date')):

                                $q->where(function($q) use ($request)
                                {
                                    $q->whereDate('date_of_birth', $request->input('from_date'))
                                        ->orWhereDate('date_of_birth', $request->input('to_date'))
                                        ->orWhereBetween('date_of_birth', [$request->input('from_date'), $request->input('to_date')]);
                                });

                            endif;

                            if ($request->input('barangay_purok_id')):

                                $q->where('barangay_purok_id', $request->input('barangay_purok_id'));

                            endif;

                            if ($request->input('barangay_street_id')):

                                $q->where('barangay_street_id', $request->input('barangay_street_id'));

                            endif;
                        })
                        ->count();
    }

    public function showSmsResidents($request)
    {
        $barangay = Auth::user()->barangay();

        $barangayId = $barangay->barangay_id;

        return Resident::where('barangay_id', $barangayId)
                        ->where(function($q) use ($request)
                        {
                            if ($request->input('search')):
                                $q->where(function($q) use ($request)
                                {
                                    $q->where('first_name', $request->input('search').'%')
                                        ->orWhere('middle_name', 'LIKE', '%'.$request->input('search').'%')
                                        ->orWhere('last_name', 'LIKE', '%'.$request->input('search').'%');
                                });
                            endif;

                            if ($request->input('gender')):

                                $q->where('gender', $request->input('gender'));

                            endif;

                            if ($request->input('civil_status')):

                                $q->where('civil_status', $request->input('civil_status'));

                            endif;

                            if ($request->input('from_date') && $request->input('to_date')):

                                $q->where(function($q) use ($request)
                                {
                                    $q->whereDate('date_of_birth', $request->input('from_date'))
                                        ->orWhereDate('date_of_birth', $request->input('to_date'))
                                        ->orWhereBetween('date_of_birth', [$request->input('from_date'), $request->input('to_date')]);
                                });

                            endif;

                            if ($request->input('barangay_purok_id')):

                                $q->where('barangay_purok_id', $request->input('barangay_purok_id'));

                            endif;

                            if ($request->input('barangay_street_id')):

                                $q->where('barangay_street_id', $request->input('barangay_street_id'));

                            endif;
                        })
                        ->orderBy('last_name', 'ASC')
                        ->paginate(10);
    }

}
?>