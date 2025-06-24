<?php

namespace App\Http\Repositories\Administration;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\Invoice;
use App\Models\InvoiceInclusion;
use App\Models\InvoicePayment;
use App\Models\InvoiceAttachment;

use App\Http\Repositories\Base\SlugRepository;
use App\Http\Repositories\Base\PDFRepository;
use App\Http\Repositories\Base\InvoiceInclusionRepository;
use App\Http\Repositories\Base\InvoicePaymentRepository;
use App\Http\Repositories\Base\InvoiceAttachmentRepository;
use App\Http\Repositories\Base\BarangayProfileRepository;
use App\Http\Repositories\Base\InvoiceRepository as Repository;

class InvoiceRepository
{
    public function __construct()
    {
        $this->mainRepository = new Repository;
        $this->pdfRepository = new PDFRepository;
        $this->inclusionRepository = new InvoiceInclusionRepository;
        $this->paymentRepository = new InvoicePaymentRepository;
        $this->attachmentRepository = new InvoiceAttachmentRepository;
        $this->profileRepository = new BarangayProfileRepository;
        $this->slugRepository = new SlugRepository;
    }

    public function store($request)
    {
        $newInvoice = $this->mainRepository->store($request);

        if ($request->input('inclusions')):

            foreach ($request->input('inclusions') as $inclusion):
                $newInclusion = $newInvoice->inclusions()->save(
                    $this->inclusionRepository->new($inclusion)
                );

                $this->inclusionRepository->refreshAmount($newInclusion);
            endforeach;

        endif;

        $this->mainRepository->refreshInvoiceAmount($newInvoice);

        return $newInvoice;
    }

    public function update($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $invoice = $model->slug;

        $invoice->update([
            'invoice_date' => $request->input('invoice_date'),
            'invoice_due_date' => $request->input('invoice_due_date'),
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'issued_invoice_no' => $request->input('issued_invoice_no'),
            'issued_or_no' => $request->input('issued_or_no'),
            'remarks' => $request->input('remarks'),
            'show_left_representative' => $request->input('show_left_representative'),
            'left_representative_name' => $request->input('left_representative_name'),
            'left_representative_position' => $request->input('left_representative_position'),
            'show_right_representative' => $request->input('show_right_representative'),
            'right_representative_name' => $request->input('right_representative_name'),
            'right_representative_position' => $request->input('right_representative_position'),
            'updated_by' => Auth::id()
        ]);

        $this->mainRepository->refreshInvoiceAmount($invoice);

        return (Invoice::find($invoice->id))->toArrayAdminInvoicesRelated();
    }

    public function updateDiscountTax($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $invoice = $model->slug;

        $invoice->update([
            'discount' => $request->input('discount'),
            // 'tax' => $request->input('tax'),
            'remarks' => $request->input('remarks'),
            'updated_by' => Auth::id()
        ]);

        $this->mainRepository->refreshInvoiceAmount($invoice);

        return (Invoice::find($invoice->id))->toArrayAdminInvoicesRelated();
    }

    public function updateStatusUnpaid($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $invoice = $model->slug;

        $invoice->update([
            'status' => 1,
            'updated_by' => Auth::id()
        ]);

        $this->mainRepository->refreshInvoiceAmount($invoice);

        return (Invoice::find($invoice->id))->toArrayAdminInvoicesRelated();
    }

    public function updateStatusPaid($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $invoice = $model->slug;

        $invoice->update([
            'status' => 2,
            'updated_by' => Auth::id()
        ]);

        $this->mainRepository->refreshInvoiceAmount($invoice);

        return (Invoice::find($invoice->id))->toArrayAdminInvoicesRelated();
    }

    public function updateStatusCanceled($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $invoice = $model->slug;

        $invoice->update([
            'status' => 3,
            'updated_by' => Auth::id()
        ]);

        $this->mainRepository->refreshInvoiceAmount($invoice);

        return (Invoice::find($invoice->id))->toArrayAdminInvoicesRelated();
    }

    public function updateDelivered($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $invoice = $model->slug;

        $invoice->update([
            'is_delivered' => !$invoice->is_delivered,
            'updated_by' => Auth::id()
        ]);

        $this->mainRepository->refreshInvoiceAmount($invoice);

        return (Invoice::find($invoice->id))->toArrayAdminInvoicesRelated();
    }

    public function destroy($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $invoice = $model->slug;

        $invoice->delete();

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }

    public function download($request, $code)
    {
        $invoiceSlug = Slug::findCodeOrDie($code);
        $invoice = $invoiceSlug->slug;

        $now = now()->format('Y-m-d');

        $filename = $this->pdfRepository->fileName(
            $now,
            $now,
            'primex-enterprise-ph-' . $invoice->invoice_no . '-billing-statement',
            '.pdf'
        );

        $header = \View::make('layouts.velcro.header');
        $footer = \View::make('layouts.velcro.footer');
        $pdf = \PDF::loadView(
            "print.invoice.index",
            [
                'invoice' => $invoice,
            ]
        );

        return response(
            [
                'path' => $this->pdfRepository->export(
                    $pdf->output(),
                    $filename,
                    'pdf/invoices/'
                )
            ],
            200
        );
    }

    public function storeInclusion($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $invoice = $model->slug;

        $newInclusion = $invoice->inclusions()->save(
            $this->inclusionRepository->new($request)
        );

        $this->inclusionRepository->refreshAmount($newInclusion);

        $this->mainRepository->refreshInvoiceAmount($invoice);

        return $newInclusion;
    }

    public function updateInclusion($request, $code, $id)
    {
        $model = Slug::findCodeOrDie($code);

        $invoice = $model->slug;

        $inclusion = $this->mainRepository->isInclusionRelated($invoice, $id);

        $inclusion->update([
            'inclusion_type' => $request->input('inclusion_type'),
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'name' => strtoupper($request->input('name')),
            'description' => $request->input('description'),
            'quantity' => $request->input('quantity'),
            'unit_price' => $request->input('unit_price'),
            'discount' => $request->input('discount'),
            'tax' => $request->input('tax'),
            'remarks' => $request->input('remarks'),
            'updated_by' => Auth::id()
        ]);

        $this->inclusionRepository->refreshAmount($inclusion);

        $this->mainRepository->refreshInvoiceAmount($invoice);

        return (InvoiceInclusion::find($inclusion->id))->toArrayAdminInvoiceInclusionsRelated();
    }

    public function destroyInclusion($request, $code, $id)
    {
        $model = Slug::findCodeOrDie($code);

        $invoice = $model->slug;

        $inclusion = $this->mainRepository->isInclusionRelated($invoice, $id);

        $inclusion->delete();

        $this->mainRepository->refreshInvoiceAmount($invoice);

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }

    public function storePayment($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $invoice = $model->slug;

        $newPayment = $invoice->payments()->save(
            $this->paymentRepository->new($request)
        );

        return $newPayment;
    }

    public function updatePayment($request, $code, $id)
    {
        $model = Slug::findCodeOrDie($code);

        $invoice = $model->slug;

        $payment = $this->mainRepository->isPaymentRelated($invoice, $id);

        $payment->update([
            'amount' => $request->input('amount'),
            'payment_mode' => $request->input('payment_mode'),
            'payment_date' => $request->input('payment_date'),
            'bank_reference_no' => $request->input('bank_reference_no'),
            'bank_name' => $request->input('bank_name'),
            'remarks' => $request->input('remarks'),
            'updated_by' => Auth::id()
        ]);

        return (InvoicePayment::find($payment->id))->toArrayAdminInvoicePaymentsRelated();
    }

    public function destroyPayment($request, $code, $id)
    {
        $model = Slug::findCodeOrDie($code);

        $invoice = $model->slug;

        $payment = $this->mainRepository->isPaymentRelated($invoice, $id);

        $payment->delete();

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }

    public function storeAttachment($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $invoice = $model->slug;

        $newAttachment = $invoice->attachments()->save(
            $this->attachmentRepository->upload(
                $request,
                'invoice/attachments'
            )
        );

        return $newAttachment;
    }

    public function updateAttachment($request, $code, $id)
    {
        $model = Slug::findCodeOrDie($code);

        $invoice = $model->slug;

        $attachment = $this->mainRepository->isAttachmentRelated($invoice, $id);

        $attachment->update([
            'attachment_type' => $request->input('attachment_type'),
            'name' => strtoupper($request->input('name')),
            'description' => $request->input('description'),
            'updated_by' => Auth::id()
        ]);

        return (InvoiceAttachment::find($attachment->id))->toArrayAdminInvoiceAttachmentsRelated();
    }

    public function destroyAttachment($request, $code, $id)
    {
        $model = Slug::findCodeOrDie($code);

        $invoice = $model->slug;

        $attachment = $this->mainRepository->isAttachmentRelated($invoice, $id);

        $this->attachmentRepository->destroy($attachment);

        $attachment->delete();

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }

    public function generateInvoices($request)
    {
        $barangayCodes = $request->input('barangayCodes');

        $months = self::getMonthsOnTwoDates($request->input('start_date'), $request->input('end_date'));

        foreach ($barangayCodes as $barangayCode):

            $barangaySlug = Slug::findCodeOrDie($barangayCode);
            $barangay = $barangaySlug->slug;
            $invoiceSetting = $barangay->invoiceSetting;

            $newInvoice = $this->mainRepository->store([
                'barangayCode' => $barangayCode,
                'invoice_date' => $request->input('invoice_date'),
                'invoice_due_date' => $request->input('invoice_due_date'),
                'start_date' => $request->input('start_date'),
                'end_date' => $request->input('end_date'),
                'issued_invoice_no' => null,
                'issued_or_no' => null,
                'remarks' => null,
                'show_left_representative' => $invoiceSetting->show_left_representative ?: 1,
                'left_representative_name' => $invoiceSetting->left_representative_name ?: 'NOT INDICATED',
                'left_representative_position' => $invoiceSetting->left_representative_position ?: 'BARANGAY TREASURER',
                'show_right_representative' => $invoiceSetting->show_right_representative ?: 0,
                'right_representative_name' => $invoiceSetting->right_representative_name ?: 'NOT INDICATED',
                'right_representative_position' => $invoiceSetting->right_representative_position ?: 'PUNONG BARANGAY',
                ''
            ]);

            // DOMAIN & HOSTING

            foreach ($months as $month):

                $newInclusion = $newInvoice->inclusions()->save(
                    $this->inclusionRepository->new([
                        'inclusion_type' => 2,
                        'start_date' => $month['start_date'],
                        'end_date' => $month['end_date'],
                        'quantity' => 1,
                        'name' => 'DOMAIN & HOSTING',
                        'description' => null,
                        'unit_price' => $invoiceSetting->domain_hosting,
                        'discount' => 0,
                        'tax' => 0,
                        'remarks' => null
                    ])
                );

                $this->inclusionRepository->refreshAmount($newInclusion);

            endforeach;

            // VIRTUAL STORAGE

            // $serverCapacity = $this->profileRepository->checkAdditionalServerCapacity($barangay);

            // if ($serverCapacity['has_additional']):

            //     $newInclusion = $newInvoice->inclusions()->save(
            //         $this->inclusionRepository->new([
            //             'inclusion_type' => 3,
            //             'start_date' => $request->input('start_date'),
            //             'end_date' => $request->input('end_date'),
            //             'quantity' => $serverCapacity['additional_quantity'],
            //             'name' => 'ADDITIONAL VIRTUAL STORAGE CAPACITY',
            //             'description' => null,
            //             'unit_price' => $invoiceSetting->virtual_storage,
            //             'discount' => 0,
            //             'tax' => 0,
            //             'remarks' => 'Total Consumption: ' . $serverCapacity['total_consumptions']
            //         ])
            //     );

            //     $this->inclusionRepository->refreshAmount($newInclusion);

            // endif;

            // BRANDING SMS

            // foreach($months as $month):

            //     $smsCredits = $barangay->smsCredits()
            //                 ->where(function($q) use ($month)
            //                 {
            //                     $q->whereDate('credit_date', $month['start_date'])
            //                         ->orWhereDate('credit_date', $month['end_date'])
            //                         ->orWhereBetween('credit_date', [
            //                             $month['start_date'],
            //                             $month['end_date']
            //                         ]);
            //                 })
            //                 ->where('status', 2)
            //                 ->get();

            //     foreach($smsCredits as $smsCredit):

            //         $newInclusion = $newInvoice->inclusions()->save(
            //             $this->inclusionRepository->new([
            //                 'inclusion_type' => 4,
            //                 'start_date' => $smsCredit->credit_date,
            //                 'end_date' => $smsCredit->credit_date,
            //                 'quantity' => $smsCredit->successTransactionsCount(),
            //                 'name' =>  'SMS Service',
            //                 'description' => $smsCredit->code,
            //                 'unit_price' => $smsCredit->credit_per_sent,
            //                 'discount' => 0,
            //                 'tax' => 0,
            //                 'remarks' => null
            //             ])
            //         );

            //         $this->inclusionRepository->refreshAmount($newInclusion);

            //     endforeach;

            // endforeach;

            //REGULAR SMS
            //QUERY of SMS Batch by Months -> start_date to end_date

            $this->mainRepository->refreshInvoiceAmount($newInvoice);

        endforeach;

        return response([
            'message' => $newInvoice->invoice_no
        ], 200);
    }

    public function getMonthsOnTwoDates($startDate, $endDate)
    {
        $result = \Carbon\CarbonPeriod::create($startDate, '1 month', $endDate);

        $resultMonths = [];

        $months = [];

        foreach ($result as $date):
            $months[] = $date->format('Y-m');
        endforeach;

        foreach ($months as $key => $month):

            if (!$key):
                $resultMonths[] = self::getStartEndDateOfMonth($month, $startDate);
            elseif ($key == (count($months) - 1)):
                $resultMonths[] = self::getStartEndDateOfMonth($month, null, $endDate);
            else:
                $resultMonths[] = self::getStartEndDateOfMonth($month);
            endif;

        endforeach;

        return $resultMonths;
    }

    public function getStartEndDateOfMonth($month, $startingDate = null, $endingDate = null)
    {
        $startDate = (new \Carbon\Carbon($month))->startOfMonth()->format('Y-m-d');
        $endDate = (new \Carbon\Carbon($month))->endOfMonth()->format('Y-m-d');

        return [
            'month' => $month,
            'starting_date' => $startingDate,
            'ending_date' => $endingDate,
            'start_date' => $startDate,
            'end_date' => $endDate
        ];
    }
}
