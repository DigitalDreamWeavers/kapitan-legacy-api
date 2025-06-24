<?php

namespace App\Models;

use App\Models\Model;

use App\Observers\InvoiceInclusionObserver as Observer;

class InvoiceInclusion extends Model
{
    use Observer;

    public $searchFields = [
        'invoiceNo' => ':invoice_no'
    ];

    public $filterFields = [
        'invoiceCode' => 'slug:invoice_id',
    ];

    public $sortFields = [
        'created' => ':created_at'
    ];

    public $rangeFields = [];

    public $inclusionTypeOptions = [
        1 => 'OTHER CHARGES',
        2 => 'DOMAIN & HOSTING',
        3 => 'VIRTUAL STORAGE',
        4 => 'BRANDING SMS',
        5 => 'REGULAR SMS',
    ];

    public function invoice()
    {
        return $this->belongsTo('App\Models\Invoice');
    }
    
    public function createdBy()
    {
        return $this->belongsTo('App\Models\User', 'created_by');
    }

    public function totalAmount()
    {
        $amount = $this->unit_price * $this->quantity;

        $less = $this->discount + $this->tax;

        $totalAmount = $amount - $less;

        return $totalAmount > 0 ? $totalAmount : 0;
    }

    public function toArray()
    {
        $arr = [
            'inclusion_type' => [
                'id' => $this->inclusion_type,
                'name' => $this->inclusionTypeOptions[$this->inclusion_type]
            ],
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'quantity' => $this->quantity,
            'name' => $this->name,
            'description' => $this->description,
            'unit_price' => $this->unit_price,
            'amount' => $this->amount,
            'discount' => $this->discount,
            'tax' => $this->tax,
            'remarks' => $this->remarks,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        if (request()->has('admin-invoice-inclusions-related')):
            $arr['id'] = $this->id;
        endif;

        return $arr;
    }

    public function toArrayAdminInvoiceInclusionsRelated()
    {
        return [
            'id' => $this->id,
            'inclusion_type' => [
                'id' => $this->inclusion_type,
                'name' => $this->inclusionTypeOptions[$this->inclusion_type]
            ],
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'quantity' => $this->quantity,
            'name' => $this->name,
            'description' => $this->description,
            'unit_price' => $this->unit_price,
            'amount' => $this->amount,
            'discount' => $this->discount,
            'tax' => $this->tax,
            'remarks' => $this->remarks,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];
    }
}
