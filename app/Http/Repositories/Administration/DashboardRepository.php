<?php

namespace App\Http\Repositories\Administration;

use Illuminate\Support\Facades\Auth;

use App\Models\BarangayProfile;
use App\Models\Invoice;
use App\Models\BarangaySmsTransaction;
use App\Models\BarangaySmsSetting;
use App\Models\SystemSetting;

class DashboardRepository
{
    public function summaryOfConstituents($request, $dates)
    {
        $barangays = $this->barangaysTotal($dates);
        $residents = $this->residentsTotal($dates);
        $establishments = $this->establishmentsTotal($dates);
        $buildings = $this->buildingsTotal($dates);
        $documents = $this->documentsTotal($dates);
        $cases = $this->casesTotal($dates);
        $blotters = $this->blottersTotal($dates);

        return [
            'residents' => $residents,
            'establishments' => $establishments,
            'buildings' => $buildings,
            'documents' => $documents,
            'cases' => $cases,
            'blotters' => $blotters,
            'barangays' => $barangays,
        ];
    }

    public function unpaidWithPaymentAttachmentsInvoiceList($request, $dates)
    {
        $startDate = (new \Carbon\Carbon($dates['from']))->format('Y-m-d');
        $endDate = (new \Carbon\Carbon($dates['to']))->format('Y-m-d');
        $today = now()->format('Y-m-d');

        return Invoice::where('is_delivered', 1)
                        ->where('status', 1)
                        ->whereHas('attachments', function($q)
                        {
                            $q->where('attachment_type', 2);
                        })
                        ->orderBy('invoice_date', 'asc')
                        ->paginate();
    }

    public function summaryOfSmsService($request)
    {
        $activeBarangay = BarangayProfile::whereHas('smsSetting', function($q)
                                            {
                                                $q->where('sms_status', 1);
                                            })
                                            ->where('status', 1)
                                            ->count();

        $otpStatus = BarangayProfile::whereHas('smsSetting', function($q)
                                            {
                                                $q->where('otp_status', 1);
                                            })
                                            ->where('status', 1)
                                            ->count();

        $smsLoad = BarangayProfile::whereHas('smsSetting', function($q)
                                    {
                                        $q->where('sms_status', 1);
                                    })
                                    ->where('status', 1)
                                    ->sum('sms_credit');

        $setting = SystemSetting::where('is_default', 1)->first();

        return [
            'active_barangay' => $activeBarangay,
            'otp_login' => $otpStatus,
            'sms_load' => $smsLoad,
            'sms_status' => $setting->sms_service
        ];
    }

    public function updateSmsServiceStatus($request)
    {
        $setting = SystemSetting::where('is_default', 1)->first();

        $setting->update([
            'sms_service' => !$setting->sms_service,
            'updated_by' => Auth::id()
        ]);

        $currentSystemSetting = SystemSetting::where('is_default', 1)->first();

        return [
            'status' => $currentSystemSetting->sms_service
        ];
    }

    public function pendingSmsTransactionList($request, $dates)
    {
        $startDate = (new \Carbon\Carbon($dates['from']))->format('Y-m-d');
        $endDate = (new \Carbon\Carbon($dates['to']))->format('Y-m-d');
        $today = now()->format('Y-m-d');

        return BarangaySmsTransaction::where('status', 1)
                        ->where('transaction_type', 2)
                        ->orderBy('transaction_date', 'asc')
                        ->paginate();
    }

    public function barangaysServerStatus($request, $dates)
    {
        return BarangayProfile::where('status', 1)->get();
    }

    public function barangaysTotal($request)
    {
        $sql = "SELECT ";
        $sql .= "COUNT(brgyProfile.id) AS total, ";
        $sql .= "COUNT(CASE WHEN brgyProfile.status = 1 THEN 1 END) AS active ";
        $sql .= "FROM barangay_profiles brgyProfile ";
        $sql .= "WHERE brgyProfile.deleted_at IS NULL ";

        $data = \DB::select($sql);

        return [
            'total' => $data[0]->total ?: 0,
            'active' => $data[0]->active ?: 0,
        ];
    }

    public function residentsTotal($dates)
    {
        $startDate = (new \Carbon\Carbon($dates['from']))->format('Y-m-d');
        $endDate = (new \Carbon\Carbon($dates['to']))->format('Y-m-d');
        
        $sql = "SELECT ";
        $sql .= "COUNT(res.id) AS total, ";
        $sql .= "SUM(CASE ";
        $sql .= "WHEN res.date_registered = '{$startDate}' OR res.date_registered = '{$endDate}' OR res.date_registered BETWEEN '{$startDate}' AND '{$endDate}' THEN 1 ";
        $sql .= "END) AS month ";
        $sql .= "FROM residents res ";
        $sql .= "WHERE res.deleted_at IS NULL ";

        $data = \DB::select($sql);

        return [
            'total' => $data[0]->total ?: 0,
            'month' => $data[0]->month ?: 0,
        ];
    }

    public function establishmentsTotal($dates)
    {
        $startDate = (new \Carbon\Carbon($dates['from']))->format('Y-m-d');
        $endDate = (new \Carbon\Carbon($dates['to']))->format('Y-m-d');
        
        $sql = "SELECT ";
        $sql .= "COUNT(est.id) AS total, ";
        $sql .= "SUM(CASE ";
        $sql .= "WHEN est.date_registered = '{$startDate}' OR est.date_registered = '{$endDate}' OR est.date_registered BETWEEN '{$startDate}' AND '{$endDate}' THEN 1 ";
        $sql .= "END) AS month ";
        $sql .= "FROM establishments est ";
        $sql .= "WHERE est.deleted_at IS NULL ";

        $data = \DB::select($sql);

        return [
            'total' => $data[0]->total ?: 0,
            'month' => $data[0]->month ?: 0,
        ];
    }

    public function buildingsTotal($dates)
    {
        $startDate = (new \Carbon\Carbon($dates['from']))->format('Y-m-d');
        $endDate = (new \Carbon\Carbon($dates['to']))->format('Y-m-d');
        
        $sql = "SELECT ";
        $sql .= "COUNT(build.id) AS total, ";
        $sql .= "SUM(CASE ";
        $sql .= "WHEN build.date_registered = '{$startDate}' OR build.date_registered = '{$endDate}' OR build.date_registered BETWEEN '{$startDate}' AND '{$endDate}' THEN 1 ";
        $sql .= "END) AS month ";
        $sql .= "FROM buildings build ";
        $sql .= "WHERE build.deleted_at IS NULL ";

        $data = \DB::select($sql);

        return [
            'total' => $data[0]->total ?: 0,
            'month' => $data[0]->month ?: 0,
        ];
    }

    public function casesTotal($dates)
    {

        $startDate = (new \Carbon\Carbon($dates['from']))->format('Y-m-d');
        $endDate = (new \Carbon\Carbon($dates['to']))->format('Y-m-d');
        
        $sql = "SELECT ";
        $sql .= "COUNT(brgyCase.id) AS total, ";
        $sql .= "SUM(CASE ";
        $sql .= "WHEN brgyCase.case_filed_date = '{$startDate}' OR brgyCase.case_filed_date = '{$endDate}' OR brgyCase.case_filed_date BETWEEN '{$startDate}' AND '{$endDate}' THEN 1 ";
        $sql .= "END) AS month ";
        $sql .= "FROM barangay_cases brgyCase ";
        $sql .= "WHERE brgyCase.deleted_at IS NULL ";

        $data = \DB::select($sql);

        return [
            'total' => $data[0]->total ?: 0,
            'month' => $data[0]->month ?: 0,
        ];
    }

    public function blottersTotal($dates)
    {

        $startDate = (new \Carbon\Carbon($dates['from']))->format('Y-m-d');
        $endDate = (new \Carbon\Carbon($dates['to']))->format('Y-m-d');
        
        $sql = "SELECT ";
        $sql .= "COUNT(brgyBlotter.id) AS total, ";
        $sql .= "SUM(CASE ";
        $sql .= "WHEN brgyBlotter.blotter_date = '{$startDate}' OR brgyBlotter.blotter_date = '{$endDate}' OR brgyBlotter.blotter_date BETWEEN '{$startDate}' AND '{$endDate}' THEN 1 ";
        $sql .= "END) AS month ";
        $sql .= "FROM barangay_blotters brgyBlotter ";
        $sql .= "WHERE brgyBlotter.deleted_at IS NULL ";

        $data = \DB::select($sql);

        return [
            'total' => $data[0]->total ?: 0,
            'month' => $data[0]->month ?: 0,
        ];
    }

    public function documentsTotal($dates)
    {
        $startDate = (new \Carbon\Carbon($dates['from']))->format('Y-m-d');
        $endDate = (new \Carbon\Carbon($dates['to']))->format('Y-m-d');
        
        $sql = "SELECT ";
        $sql .= "COUNT(document.id) AS total, ";
        $sql .= "SUM(CASE ";
        $sql .= "WHEN document.created_at = '{$startDate}' OR document.created_at = '{$endDate}' OR document.created_at BETWEEN '{$startDate}' AND '{$endDate}' THEN 1 ";
        $sql .= "END) AS month ";
        $sql .= "FROM barangay_documents document ";
        $sql .= "WHERE document.deleted_at IS NULL ";

        $data = \DB::select($sql);

        return [
            'total' => $data[0]->total ?: 0,
            'month' => $data[0]->month ?: 0,
        ];
    }

    public function invoicesTotal($dates)
    {
        $startDate = (new \Carbon\Carbon($dates['from']))->format('Y-m-d');
        $endDate = (new \Carbon\Carbon($dates['to']))->format('Y-m-d');
        $today = now()->format('Y-m-d');

        $sql = "SELECT ";
        $sql .= "COUNT(invoice.id) AS total, ";
        $sql .= "SUM(invoice.amount - invoice.discount) as totalAmount, ";
        $sql .= "COUNT(CASE ";
        $sql .= "WHEN invoice.status = 1 THEN 1 ";
        $sql .= "END) AS unpaid, ";
        $sql .= "SUM(CASE ";
        $sql .= "WHEN invoice.status = 1 THEN (invoice.amount - invoice.discount) ";
        $sql .= "END) AS unpaidAmount, ";
        $sql .= "COUNT(CASE ";
        $sql .= "WHEN invoice.is_delivered = 0 THEN 1 ";
        $sql .= "END) AS notDelivered, ";
        $sql .= "SUM(CASE ";
        $sql .= "WHEN invoice.is_delivered = 0 THEN (invoice.amount - invoice.discount) ";
        $sql .= "END) AS notDeliveredAmount, ";
        $sql .= "COUNT(CASE ";
        $sql .= "WHEN invoice.invoice_due_date < '{$today}' AND invoice.status = 1 THEN 1 ";
        $sql .= "END) AS dueDate, ";
        $sql .= "SUM(CASE ";
        $sql .= "WHEN invoice.invoice_due_date < '{$today}' AND invoice.status = 1 THEN (invoice.amount - invoice.discount) ";
        $sql .= "END) AS dueDateAmount ";
        $sql .= "FROM invoices invoice ";
        $sql .= "WHERE invoice.deleted_at IS NULL ";

        $data = \DB::select($sql);

        return [
            'total' => $data[0]->total ?: 0,
            'totalAmount' => $data[0]->totalAmount ?: 0,
            'unpaid' => $data[0]->unpaid ?: 0,
            'unpaidAmount' => $data[0]->unpaidAmount ?: 0,
            'notDelivered' => $data[0]->notDelivered ?: 0,
            'notDeliveredAmount' => $data[0]->notDeliveredAmount ?: 0,
            'dueDate' => $data[0]->dueDate ?: 0,
            'dueDateAmount' => $data[0]->dueDateAmount ?: 0,
        ];
    }
}
?>