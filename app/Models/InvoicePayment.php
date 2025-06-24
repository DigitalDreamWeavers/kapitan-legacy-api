<?php

namespace App\Models;

use App\Models\Model;

use App\Observers\InvoicePaymentObserver as Observer;

class InvoicePayment extends Model
{
    use Observer;

    public $searchFields = [];

    public $filterFields = [
        'invoiceCode' => 'slug:invoice_id',
    ];

    public $sortFields = [
        'paymentDate' => ':payment_date',
        'created' => ':created_at'
    ];

    public $rangeFields = [];

    public $paymentModes = [
        1 => 'CASH',
        2 => 'DEBIT/CREDIT CARD',
        3 => 'CHEQUE',
        4 => 'ONLINE/BANK TRANSFER'
    ];

    public function invoice()
    {
        return $this->belongsTo('App\Models\Invoice');
    }

    public function createdBy()
    {
        return $this->belongsTo('App\Models\User', 'created_by');
    }

    public function toArray()
    {
        $arr = [
            'amount' => $this->amount,
            'payment_mode' => [
                'id' => $this->payment_mode,
                'name' => $this->paymentModes[$this->payment_mode]
            ],
            'payment_date' => $this->payment_date,
            'bank_reference_no' => $this->bank_reference_no,
            'bank_name' => $this->bank_name,
            'remarks' => $this->remarks,
            'status' => $this->status,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        if (request()->has('admin-invoice-payments-related')):
            $arr['id'] = $this->id;
        endif;

        return $arr;
    }

    public function toArrayAdminInvoicePaymentsRelated()
    {
        return [
            'id' => $this->id,
            'amount' => $this->amount,
            'payment_mode' => [
                'id' => $this->payment_mode,
                'name' => $this->paymentModes[$this->payment_mode]
            ],
            'payment_date' => $this->payment_date,
            'bank_reference_no' => $this->bank_reference_no,
            'bank_name' => $this->bank_name,
            'remarks' => $this->remarks,
            'status' => $this->status,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];
    }
}
