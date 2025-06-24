<?php

namespace App\Http\Controllers\API\Mobile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\BarangayPurok;
use App\Models\BarangayStreet;
use App\Models\Resident;
use App\Models\BarangaySmsTransaction;
use App\Models\BarangaySmsRecipient;

use App\Http\Repositories\Mobile\MyBarangay\SmsRepository;
use App\Http\Repositories\Mobile\MyBarangay\MyBarangayRepository;

use App\Http\Requests\MyBarangay\Mobile\StoreSmsTransactionRequest;
use App\Http\Requests\MyBarangay\Mobile\UpdateSmsTransactionMessageRequest;
use App\Http\Requests\MyBarangay\Mobile\UpdateSmsSettingRequest;
use App\Http\Requests\MyBarangay\Mobile\UpdateSmsRecipientRequest;

class MyBarangayController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.permission');

        $this->repository = new MyBarangayRepository;

        $this->smsRepository = new SmsRepository;
    }

    public function showSummaryOfConstituents(Request $request)
    {
        $dates = $this->queryDates($request);

        return $this->repository->showSummaryOfConstituents($request, $dates);
    }

    public function updateSmsSetting(Request $request, UpdateSmsSettingRequest $formRequest)
    {
        $request->merge([
            'my-barangay-sms-setting-related' => true
        ]);

        return $this->smsRepository->updateSmsSetting($formRequest);
    }

    public function storeSmsTransaction(Request $request, StoreSmsTransactionRequest $formRequest)
    {
        $request->merge([
            'my-barangay-sms-transactions-related' => true
        ]);

        return $this->smsRepository->storeSmsTransaction($formRequest);
    }

    public function updateSmsTransactionMessage(Request $request, UpdateSmsTransactionMessageRequest $formRequest, $code)
    {
        $request->merge([
            'my-barangay-sms-transactions-related' => true
        ]);

        return $this->smsRepository->updateSmsTransactionMessage($formRequest, $code);
    }

    public function showSmsTransactions(Request $request)
    {
        $barangay = Auth::user()->barangay();

        $filters = [
            'brgyCode' => $barangay->slug->code,
            'transactionType' => 2
        ];

        $sorts = [
            'created' => 'desc',
        ];

        $request->merge([
            'my-barangay-sms-transactions-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts)
        ]);

        $model = new BarangaySmsTransaction;

        return $model->build();
    }

    public function showSmsTransaction(Request $request, $code)
    {
        $request->merge([
            'my-barangay-sms-transactions-related' => true
        ]);

        return $this->smsRepository->showSmsTransaction($request, $code);
    }

    public function cancelSmsTransaction(Request $request, $code)
    {
        $request->merge([
            'my-barangay-sms-transactions-related' => true
        ]);

        return $this->smsRepository->cancelSmsTransaction($request, $code);
    }

    public function destroySmsTransaction(Request $request, $code)
    {
        $request->merge([
            'my-barangay-sms-transaction-deletion' => true
        ]);

        return $this->smsRepository->destroySmsTransaction($request, $code);
    }

    public function showSmsRecipients(Request $request, $code)
    {
        $filters = [
            'smsTransactionCode' => $code,
        ];

        $sorts = [
            'status' => 'asc',
            'created' => 'desc',
        ];

        $request->merge([
            'my-barangay-sms-transaction-recipients-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts)
        ]);
        
        return $this->smsRepository->showSmsRecipients($request, $code);
    }

    public function updateSmsRecipient(Request $request, UpdateSmsRecipientRequest $formRequest, $code, $recipientId)
    {
        $request->merge([
            'my-barangay-sms-transaction-recipients-related' => true
        ]);

        return $this->smsRepository->updateSmsRecipient($formRequest, $code, $recipientId);
    }

    public function sendSmsRecipient(Request $request, $code, $recipientId)
    {
        $request->merge([
            'my-barangay-sms-transaction-recipients-related' => true
        ]);

        return $this->smsRepository->sendSmsRecipient($request, $code, $recipientId);
    }

    public function destroySmsRecipient(Request $request, $code, $recipientId)
    {
        $request->merge([
            'my-barangay-sms-transaction-recipient-deletion' => true
        ]);

        return $this->smsRepository->destroySmsRecipient($request, $code, $recipientId);
    }

    public function showSmsResidents(Request $request)
    {
        $request->merge([
            'my-barangay-sms-residents-related' => true
        ]);

        return $this->smsRepository->showSmsResidents($request);
    }

    public function streetsOptions(Request $request)
    {
        $barangay = Auth::user()->barangay();

        $filters = [
            'brgyCode' => $barangay->slug->code
        ];

        $sorts = [
            'orderNo' => 'asc'
        ];

        $request->merge([
            'my-barangay-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayStreet;

        return $model->build();
    }

    public function puroksOptions(Request $request)
    {
        $barangay = Auth::user()->barangay();

        $filters = [
            'brgyCode' => $barangay->slug->code
        ];

        $sorts = [
            'orderNo' => 'asc'
        ];

        $request->merge([
            'my-barangay-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayPurok;

        return $model->build();
    }
}
