<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\InvoicePayment;

class InvoicePaymentRepository
{
    public function new($data)
    {
        return new InvoicePayment([
            'amount' => $data['amount'],
            'payment_mode' => $data['payment_mode'],
            'payment_date' => $data['payment_date'],
            'bank_reference_no' => $data['bank_reference_no'],
            'bank_name' => $data['bank_name'],
            'remarks' => $data['remarks'],
            'status' => 1,
            'created_by' => Auth::id() ?: 1
        ]);
    }
}
?>