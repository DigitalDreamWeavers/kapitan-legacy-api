<?php

namespace App\Http\Controllers\API\Administration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\Activity;
use App\Models\Invoice;
use App\Models\InvoiceInclusion;
use App\Models\InvoicePayment;
use App\Models\InvoiceAttachment;
use App\Models\BarangayProfile;
use App\Models\BarangayOfficial;
use App\Models\BarangayAccount;

use App\Http\Repositories\Administration\InvoiceRepository as Repository;

use App\Http\Requests\Administration\Invoice\StoreRequest;
use App\Http\Requests\Administration\Invoice\UpdateRequest;
use App\Http\Requests\Administration\Invoice\UpdateDiscountTaxRequest;
use App\Http\Requests\Administration\Invoice\StoreInclusionRequest;
use App\Http\Requests\Administration\Invoice\UpdateInclusionRequest;
use App\Http\Requests\Administration\Invoice\StorePaymentRequest;
use App\Http\Requests\Administration\Invoice\UpdatePaymentRequest;
use App\Http\Requests\Administration\Invoice\StoreAttachmentRequest;
use App\Http\Requests\Administration\Invoice\UpdateAttachmentRequest;
use App\Http\Requests\Administration\Invoice\GenerateInvoicesRequest;

class InvoiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.permission');

        $this->repository = new Repository;
    }

    public function index(Request $request)
    {
        $sorts = [
            'invoiceDate' => 'desc',
            'created' => 'desc',
            'status' => 'asc',
        ];

        $request->merge([
            'admin-invoices-related' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts)
        ]);

        $model = new Invoice;

        return $model->build();
    }

    public function generateInvoices(Request $request, GenerateInvoicesRequest $formRequest)
    {
        $request->merge([
            'admin-invoices-related' => true
        ]);

        return $this->repository->generateInvoices($formRequest);
    }

    public function show(Request $request, $code)
    {
        $request->merge([
            'admin-invoices-related' => true
        ]);

        $model = Slug::findCodeOrDie($code);

        return $model->slug->toArrayAdminInvoicesRelated();
    }

    public function edit(Request $request, $code)
    {
        $request->merge([
            'admin-invoices-related' => true
        ]);

        $model = Slug::findCodeOrDie($code);

        return $model->slug->toArrayEdit();
    }

    public function store(Request $request, StoreRequest $formRequest)
    {
        $request->merge([
            'admin-invoices-related' => true
        ]);

        return $this->repository->store($formRequest);
    }

    public function update(Request $request, UpdateRequest $formRequest, $code)
    {
        $request->merge([
            'admin-invoices-related' => true
        ]);

        return $this->repository->update($formRequest, $code);
    }

    public function updateDiscountTax(Request $request, UpdateDiscountTaxRequest $formRequest, $code)
    {
        $request->merge([
            'admin-invoices-related' => true
        ]);

        return $this->repository->updateDiscountTax($formRequest, $code);
    }

    public function updateStatusUnpaid(Request $request, $code)
    {
        $request->merge([
            'admin-invoices-related' => true
        ]);

        return $this->repository->updateStatusUnpaid($request, $code);
    }

    public function updateStatusPaid(Request $request, $code)
    {
        $request->merge([
            'admin-invoices-related' => true
        ]);

        return $this->repository->updateStatusPaid($request, $code);
    }

    public function updateStatusCanceled(Request $request, $code)
    {
        $request->merge([
            'admin-invoices-related' => true
        ]);

        return $this->repository->updateStatusCanceled($request, $code);
    }

    public function updateDelivered(Request $request, $code)
    {
        $request->merge([
            'admin-invoices-related' => true
        ]);

        return $this->repository->updateDelivered($request, $code);
    }

    public function destroy(Request $request, $code)
    {
        $request->merge([
            'admin-invoice-deletion' => true
        ]);

        return $this->repository->destroy($request, $code);
    }

    public function download(Request $request, $code)
    {
        $request->merge([
            'admin-invoices-related' => true,
        ]);

        return $this->repository->download($request, $code);
    }

    public function showInclusions(Request $request, $code)
    {
        $module = Slug::findCodeOrDie($code);

        $filters = [
            'invoiceCode' => $code
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'admin-invoice-inclusions-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new InvoiceInclusion;

        return $model->build();
    }

    public function storeInclusion(Request $request, StoreInclusionRequest $formRequest, $code)
    {
        $request->merge([
            'admin-invoice-inclusions-related' => true
        ]);

        return $this->repository->storeInclusion($formRequest, $code);
    }

    public function updateInclusion(Request $request, UpdateInclusionRequest $formRequest, $code, $id)
    {
        $request->merge([
            'admin-invoice-inclusions-related' => true
        ]);

        return $this->repository->updateInclusion($formRequest, $code, $id);
    }

    public function destroyInclusion(Request $request, $code, $id)
    {
        $request->merge([
            'admin-invoice-inclusion-deletion' => true
        ]);

        return $this->repository->destroyInclusion($request, $code, $id);
    }

    public function showPayments(Request $request, $code)
    {
        $module = Slug::findCodeOrDie($code);

        $filters = [
            'invoiceCode' => $code
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'admin-invoice-payments-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new InvoicePayment;

        return $model->build();
    }

    public function storePayment(Request $request, StorePaymentRequest $formRequest, $code)
    {
        $request->merge([
            'admin-invoice-payments-related' => true
        ]);

        return $this->repository->storePayment($formRequest, $code);
    }

    public function updatePayment(Request $request, UpdatePaymentRequest $formRequest, $code, $id)
    {
        $request->merge([
            'admin-invoice-payments-related' => true
        ]);

        return $this->repository->updatePayment($formRequest, $code, $id);
    }

    public function destroyPayment(Request $request, $code, $id)
    {
        $request->merge([
            'admin-invoice-payment-deletion' => true
        ]);

        return $this->repository->destroyPayment($request, $code, $id);
    }

    public function showAttachments(Request $request, $code)
    {
        $module = Slug::findCodeOrDie($code);

        $filters = [
            'invoiceCode' => $code
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'admin-invoice-attachments-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new InvoiceAttachment;

        return $model->build();
    }

    public function storeAttachment(Request $request, StoreAttachmentRequest $formRequest, $code)
    {
        $request->merge([
            'admin-invoice-attachments-related' => true
        ]);

        return $this->repository->storeAttachment($formRequest, $code);
    }

    public function updateAttachment(Request $request, UpdateAttachmentRequest $formRequest, $code, $id)
    {
        $request->merge([
            'admin-invoice-attachments-related' => true
        ]);

        return $this->repository->updateAttachment($formRequest, $code, $id);
    }

    public function destroyAttachment(Request $request, $code, $id)
    {
        $request->merge([
            'admin-invoice-attachment-deletion' => true
        ]);

        return $this->repository->destroyAttachment($request, $code, $id);
    }

    public function showActivities(Request $request, $code)
    {
        $module = Slug::findCodeOrDie($code);

        $filters = [
            'activityType' => 'App\\Models\\Invoice',
            'activityId' => $module->slug_id
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'admin-invoice-activities-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
        ]);

        $model = new Activity;

        return $model->build();
    }

    public function accountsOptions(Request $request, $barangayCode)
    {
        $filters = [
            'brgyCode' => $barangayCode
        ];

        $sorts = [
            'name' => 'asc'
        ];

        $request->merge([
            'admin-invoice-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayAccount;

        return $model->build();
    }

    public function officialsOptions(Request $request, $barangayCode)
    {
        $filters = [
            'brgyCode' => $barangayCode
        ];

        $sorts = [
            'name' => 'asc'
        ];

        $request->merge([
            'admin-invoice-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayOfficial;

        return $model->build();
    }

    public function barangaysOptions(Request $request)
    {
        $sorts = [
            'barangayName' => 'asc'
        ];

        $filters = [
            'status' => 1
        ];

        $request->merge([
            'admin-invoice-options' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'filter' => $this->handleQueries('filter', $request, $filters),
            'all' => true
        ]);

        $model = new BarangayProfile;

        return $model->build();
    }

    public function showBarangayOption(Request $request, $barangayCode)
    {
        $barangaySlug = Slug::findCodeOrDie($barangayCode);

        $barangay = $barangaySlug->slug;

        return $barangay->toArrayAdminInvoiceOptions();
    }
}
