<?php

namespace App\Http\Repositories\MyBarangay;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\BarangayProfile;
use App\Models\Invoice;
use App\Models\InvoiceInclusion;
use App\Models\InvoiceAttachment;

use App\Http\Repositories\Base\SlugRepository;
use App\Http\Repositories\Base\PDFRepository;
use App\Http\Repositories\Base\BarangayProfileRepository;
use App\Http\Repositories\Base\InvoiceRepository;
use App\Http\Repositories\Base\InvoiceAttachmentRepository;

class BillingRepository
{
    public function __construct()
    {
        $this->profileRepository = new BarangayProfileRepository;
        $this->slugRepository = new SlugRepository;
        $this->pdfRepository = new PDFRepository;
        $this->invoiceRepository = new InvoiceRepository;
        $this->attachmentRepository = new InvoiceAttachmentRepository;
    }

    public function showBillingInclusions($request, $code)
    {
        $barangay = Auth::user()->barangay();

        $billingSlug = Slug::findCodeOrDie($code);

        $billing = $billingSlug->slug;

        $this->profileRepository->isBillingRelated($barangay, $billing->id);

        $model = new InvoiceInclusion;

        return $model->build();
    }

    public function showBillingAttachments($request, $code)
    {
        $barangay = Auth::user()->barangay();

        $billingSlug = Slug::findCodeOrDie($code);

        $billing = $billingSlug->slug;

        $this->profileRepository->isBillingRelated($barangay, $billing->id);

        $model = new InvoiceAttachment;

        return $model->build();
    }

    public function storeBillingAttachment($request, $code)
    {
        $barangay = Auth::user()->barangay();

        $billingSlug = Slug::findCodeOrDie($code);

        $billing = $billingSlug->slug;

        $this->profileRepository->isBillingRelated($barangay, $billing->id);

        $newAttachment = $billing->attachments()->save(
            $this->attachmentRepository->upload(
                $request,
                'invoice/attachments'
            )
        );

        return $newAttachment;
    }

    public function destroyBillingAttachment($request, $code, $id)
    {
        $barangay = Auth::user()->barangay();

        $billingSlug = Slug::findCodeOrDie($code);

        $billing = $billingSlug->slug;

        $this->profileRepository->isBillingRelated($barangay, $billing->id);

        $attachment = $this->invoiceRepository->isAttachmentRelated($billing, $id);

        if ($billing->status != 1) return abort(403, 'Billing attachment cannot be deleted.');

        $this->attachmentRepository->destroy($attachment);

        $attachment->delete();

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }

    public function downloadBilling($request, $code)
    {
        $barangay = Auth::user()->barangay();

        $billingSlug = Slug::findCodeOrDie($code);

        $billing = $billingSlug->slug;

        $this->profileRepository->isBillingRelated($barangay, $billing->id);

        $now = now()->format('Y-m-d');

        $filename = $this->pdfRepository->fileName(
            $now,
            $now,
            'velcro-tech-ph-' . $billing->invoice_no . '-billing-statement',
            '.pdf');
        
        $header = \View::make('layouts.velcro.header');
        $footer = \View::make('layouts.velcro.footer');
        $pdf = \PDF::loadView(
            "print.invoice.index",
            [
                'invoice' => $billing,
            ]
        );

        return response([
            'path' => $this->pdfRepository->export(
                $pdf->output(),
                $filename,
                'pdf/invoices/'
            )
        ],
        200);
    }
}
?>