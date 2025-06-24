<?php

namespace App\Http\Controllers\API\Administration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Slug;
use App\Models\BarangaySmsTransaction;
use App\Models\BarangaySmsRecipient;

use App\Http\Requests\Administration\SmsTransaction\UpdateMessageRequest;
use App\Http\Requests\Administration\SmsTransaction\UpdateSmsRecipientRequest;

use App\Http\Repositories\Administration\SmsTransactionRepository as Repository;

class SmsTransactionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.permission');

        $this->repository = new Repository;
    }

    public function index(Request $request)
    {
        $sorts = [
            'created' => 'desc',
        ];

        $request->merge([
            'admin-sms-transactions-related' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts)
        ]);

        $model = new BarangaySmsTransaction;

        return $model->build();
    }

    public function show(Request $request, $code)
    {
        $request->merge([
            'admin-sms-transactions-related' => true
        ]);

        $model = Slug::findCodeOrDie($code);

        return $model->slug->toArrayAdminSmsTransactionsRelated();
    }

    public function updateMessage(Request $request, UpdateMessageRequest $formRequest, $code)
    {
        $request->merge([
            'admin-sms-transactions-related' => true
        ]);

        return $this->repository->updateMessage($formRequest, $code);
    }

    public function updateStatusPending(Request $request, $code)
    {
        $request->merge([
            'admin-sms-transactions-related' => true
        ]);

        return $this->repository->updateStatus($request, $code, 1);
    }

    public function updateStatusApprove(Request $request, $code)
    {
        $request->merge([
            'admin-sms-transactions-related' => true
        ]);

        return $this->repository->updateStatus($request, $code, 2);
    }

    public function updateStatusCancel(Request $request, $code)
    {
        $request->merge([
            'admin-sms-transactions-related' => true
        ]);

        return $this->repository->updateStatus($request, $code, 3);
    }

    public function send(Request $request, $code)
    {
        $request->merge([
            'admin-sms-transactions-related' => true
        ]);

        return $this->repository->send($request, $code);
    }

    public function destroy(Request $request, $code)
    {
        $request->merge([
            'admin-sms-transaction-deletion' => true
        ]);

        return $this->repository->destroy($request, $code);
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
            'admin-sms-transaction-recipients-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
        ]);

        $model = new BarangaySmsRecipient;

        return $model->build();
    }

    public function updateSmsRecipient(Request $request, UpdateSmsRecipientRequest $formRequest, $code, $recipientId)
    {
        $request->merge([
            'admin-sms-transaction-recipients-related' => true
        ]);

        return $this->repository->updateSmsRecipient($formRequest, $code, $recipientId);
    }

    public function sendSmsRecipient(Request $request, $code, $recipientId)
    {
        $request->merge([
            'admin-sms-transaction-recipients-related' => true
        ]);

        return $this->repository->sendSmsRecipient($request, $code, $recipientId);
    }

    public function destroySmsRecipient(Request $request, $code, $recipientId)
    {
        $request->merge([
            'admin-sms-transaction-recipient-deletion' => true
        ]);

        return $this->repository->destroySmsRecipient($request, $code, $recipientId);
    }
}
