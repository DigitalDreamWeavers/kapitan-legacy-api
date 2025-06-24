<?php

namespace App\Http\Controllers\API\Administration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Repositories\Administration\DashboardRepository as Repository;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.permission');

        $this->repository = new Repository;
    }

    public function summaryOfBarangays(Request $request)
    {
        return $this->repository->barangaysTotal($request);
    }

    public function summaryOfConstituents(Request $request)
    {
        $dates = $this->queryDates($request);

        return $this->repository->summaryOfConstituents($request, $dates);
    }

    public function summaryOfUnpaidBillings(Request $request)
    {
        $dates = $this->queryDates($request);

        return $this->repository->invoicesTotal($request, $dates);
    }

    public function summaryOfSmsService(Request $request)
    {
        return $this->repository->summaryOfSmsService($request);
    }

    public function unpaidWithPaymentAttachmentsInvoiceList(Request $request)
    {
        $request->merge([
            'admin-dashboard-invoices-related' => true
        ]);

        $dates = $this->queryDates($request);

        return $this->repository->unpaidWithPaymentAttachmentsInvoiceList($request, $dates);
    }

    public function barangaysServerStatus(Request $request)
    {
        $request->merge([
            'admin-dashboard-barangays-server-related' => true
        ]);

        $dates = $this->queryDates($request);

        return $this->repository->barangaysServerStatus($request, $dates);
    }

    
    public function pendingSmsTransactionList(Request $request)
    {
        $request->merge([
            'admin-dashboard-sms-related' => true
        ]);

        $dates = $this->queryDates($request);

        return $this->repository->pendingSmsTransactionList($request, $dates);
    }

    public function updateSmsServiceStatus(Request $request)
    {
        return $this->repository->updateSmsServiceStatus($request);
    }

}
