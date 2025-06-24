<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\InvoiceInclusion;

class InvoiceInclusionRepository
{
    public function new($data)
    {
        return new InvoiceInclusion([
            'inclusion_type' => $data['inclusion_type'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'quantity' => $data['quantity'],
            'name' => strtoupper($data['name']),
            'description' => $data['description'],
            'unit_price' => $data['unit_price'],
            'amount' => 0,
            'discount' => $data['discount'],
            'tax' => $data['tax'],
            'remarks' => $data['remarks'],
            'created_by' => Auth::id() ?: 1
        ]);
    }

    public function refreshAmount($inclusion)
    {
        $amount = $inclusion->unit_price * $inclusion->quantity;

        $totalAmount = $amount
            ? $amount - ($inclusion->discount + $inclusion->tax)
            : 0;

        $inclusion->update([
            'amount' => $totalAmount,
            'updated_by' => Auth::id() ?: 1
        ]);
    }
}
?>