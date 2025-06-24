<?php

namespace App\Http\Controllers\API\Administration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\SmsCredit;
use App\Models\SmsTransaction;

use App\Http\Repositories\Administration\SmsCreditRepository as Repository;

use App\Http\Requests\Administration\SmsCredit\UpdateFailedSmsTransactionRequest;

class SmsCreditController extends Controller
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
            'admin-sms-credits-related' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts)
        ]);

        $model = new SmsCredit;

        return $model->build();
    }

    public function updateStatusPending(Request $request, $id)
    {
        $request->merge([
            'admin-sms-credits-related' => true
        ]);

        return $this->repository->updateStatus($request, $id, 1);
    }

    public function updateStatusApprove(Request $request, $id)
    {
        $request->merge([
            'admin-sms-credits-related' => true
        ]);

        return $this->repository->updateStatus($request, $id, 2);
    }

    public function updateStatusCancel(Request $request, $id)
    {
        $request->merge([
            'admin-sms-credits-related' => true
        ]);

        return $this->repository->updateStatus($request, $id, 3);
    }

    public function sendSmsCredit(Request $request, $id)
    {
        $request->merge([
            'admin-sms-credits-related' => true
        ]);

        return $this->repository->sendSmsCredit($request, $id);
    }

    public function showSmsTransactions(Request $request, $id)
    {
        $filters = [
            'smsCreditId' => $id,
        ];

        $sorts = [
            'status' => 'asc',
            'created' => 'desc',
        ];

        $request->merge([
            'admin-sms-transactions-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true,
        ]);

        $model = new SmsTransaction;

        return $model->build();
    }

    public function updateFailedSmsTransaction(Request $request, UpdateFailedSmsTransactionRequest $formRequest, $id, $transactionId)
    {
        $request->merge([
            'admin-sms-transactions-related' => true
        ]);

        return $this->repository->updateFailedSmsTransaction($formRequest, $id, $transactionId);
    }

    public function destroySmsTransaction(Request $request, $id, $transactionId)
    {
        $request->merge([
            'admin-sms-transaction-deletion' => true
        ]);

        return $this->repository->destroySmsTransaction($request, $id, $transactionId);
    }
}
