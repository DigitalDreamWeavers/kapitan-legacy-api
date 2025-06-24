<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\Invoice;
use App\Models\TransactionYear;

use App\Http\Repositories\Base\SlugRepository;

class InvoiceRepository
{
    public function __construct()
    {
        $this->slugRepository = new SlugRepository;
    }

    public function store($data)
    {
        $barangaySlug = Slug::findCodeOrDie($data['barangayCode']);
        $barangay = $barangaySlug->slug;
        $psgcCode = $barangay->barangay->psgc_code;

        $transactionYear = TransactionYear::where('is_default', 1)->first();

        $model = new Invoice;
        $model->code = self::generateInvoiceNo($data['invoice_date'], $barangay);
        $model->transaction_year_id = $transactionYear->id;
        $model->barangay_profile_id = $barangay->id;
        $model->invoice_no = self::generateInvoiceNo($data['invoice_date'], $barangay);
        $model->invoice_date = $data['invoice_date'];
        $model->invoice_due_date = $data['invoice_due_date'];
        $model->start_date = $data['start_date'];
        $model->end_date = $data['end_date'];
        $model->amount = 0;
        $model->discount = 0;
        $model->tax = 0;
        $model->issued_invoice_no = $data['issued_invoice_no'] ?: null;
        $model->issued_or_no = $data['issued_or_no'] ?: null;
        $model->status = 1;
        $model->is_delivered = 0;
        $model->remarks = $data['remarks'] ?: null;

        $model->show_left_representative = $data['show_left_representative'];
        $model->left_representative_name = strtoupper($data['left_representative_name']) ?: null;
        $model->left_representative_position = strtoupper($data['left_representative_position']) ?: null;
        
        $model->show_right_representative = $data['show_right_representative'];
        $model->right_representative_name = strtoupper($data['right_representative_name']) ?: null;
        $model->right_representative_position = strtoupper($data['right_representative_position']) ?: null;
        $model->created_by = Auth::id() ?: 1;
        $model->save();

        $model->slug()->save(
            $this->slugRepository->new(
                $psgcCode . ' Invoice'
            )
        );

        return $model;
    }

    public function generateInvoiceNo($date, $barangay)
    {
        $invoice = $barangay->invoices()->whereYear('invoice_date', $date)->latest()->first();

        $invoiceNo = 'VELCRO-';
        $invoiceNo .= customDateFormat($date, 'MMYYYY') . leadingZeros($barangay->id) . '-';
        $invoiceNo .= self::formInvoiceCount($invoice);

        return $invoiceNo;
    }

    public function formInvoiceCount($invoice)
    {
        if (!$invoice) return leadingZeros(1, $strType = 's', $padChar = 0, $padLength = 3);

        $invoiceNo = $invoice->invoice_no;

        $arrInvoiceNo = explode('-', $invoiceNo);

        $currentInvoiceNo = (int) $arrInvoiceNo[2];

        return leadingZeros($currentInvoiceNo+1, $strType = 's', $padChar = 0, $padLength = 3);
    }

    public function refreshInvoiceAmount($invoice)
    {
        $amount = $invoice->inclusions()->sum('amount');
        $discount = $invoice->inclusions()->sum('discount');
        $tax = $invoice->inclusions()->sum('tax');

        $totalAmount = $amount - ($discount + $tax);

        $invoice->update([
            'amount' => $totalAmount,
            'updated_by' => Auth::id() ?: 1
        ]);
    }

    public function isInclusionRelated($invoice, $id)
    {
        $checking = $invoice->inclusions()->where('id', $id)->first();

        if (!$checking) return abort(404, 'Service inclusion is not related to invoice.');

        return $checking;
    }

    public function isPaymentRelated($invoice, $id)
    {
        $checking = $invoice->payments()->where('id', $id)->first();

        if (!$checking) return abort(404, 'Payment is not related to invoice.');

        return $checking;
    }

    public function isAttachmentRelated($invoice, $id)
    {
        $checking = $invoice->attachments()->where('id', $id)->first();

        if (!$checking) return abort(404, 'Attachment is not related to invoice.');

        return $checking;
    }
}
?>