<?php

namespace App\Models;

use App\Models\Model;

use App\Observers\InvoiceObserver as Observer;

class Invoice extends Model
{
    use Observer;

    public $searchFields = [
        'invoiceNo' => ':invoice_no',
        'barangayName' => 'profile:barangay_name'
    ];

    public $filterFields = [
        'brgyId' => ':barangay_profile_id',
        'brgyCode' => 'slug:barangay_profile_id',
        'status' => ':status',
        'isDelivered' => ':is_delivered'
    ];

    public $sortFields = [
        'invoiceDate' => ':invoice_date',
        'dueDate' => ':invoice_due_date',
        'created' => ':created_at',
        'status' => ':status',
    ];

    public $rangeFields = [];

    public $statuses = [
        1 => 'UNPAID',
        2 => 'PAID',
        3 => 'CANCELED'
    ];

    public function slug()
    {
        return $this->morphOne('App\Models\Slug', 'slug');
    }

    public function profile()
    {
        return $this->belongsTo('App\Models\BarangayProfile', 'barangay_profile_id');
    }

    public function inclusions()
    {
        return $this->hasMany('App\Models\InvoiceInclusion');
    }

    public function payments()
    {
        return $this->hasMany('App\Models\InvoicePayment');
    }

    public function attachments()
    {
        return $this->hasMany('App\Models\InvoiceAttachment');
    }

    public function activities()
    {
        return $this->morphMany('App\Models\Activity', 'module');
    }

    public function createdBy()
    {
        return $this->belongsTo('App\Models\User', 'created_by');
    }

    public function billAmount()
    {
        $less = $this->discount;

        $amount = $this->amount - $less;

        return $amount > 0 ? $amount : 0;
    }

    public function totalInclusions()
    {
        $amount = $this->inclusions()->sum('amount');
        $discount = $this->inclusions()->sum('discount');

        return $amount - $discount;
    }

    public function totalPayments()
    {
        return $this->payments()->sum('amount');
    }

    public function runningBalance()
    {
        $less = $this->discount + $this->payments()->sum('amount');

        $amount = $this->amount - $less;

        return $amount > 0 ? $amount : 0;
    }

    public function representativeName($position = 'left')
    {
        return $this->{$position.'_representative_name'};
    }

    public function cityName()
    {
        $city = $this->profile->city->name;
        $city .= $this->profile->city_id != '037107'
            ? ', ' . $this->profile->province->name
            : '';

        return $city;
    }
    
    public function toArray()
    {
        $arr = [
            'slug' => $this->slug,
            'code' => $this->code,
            'invoice_no' => $this->invoice_no,
            'invoice_date' => $this->invoice_date,
            'invoice_due_date' => $this->invoice_due_date,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'amount' => $this->amount,
            'tax' => $this->tax,
            'discount' => $this->discount,
            'status' => [
                'id' => $this->status,
                'name' => $this->statuses[$this->status]
            ],
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        if (request()->has('admin-invoices-related')):
            $arr['is_delivered'] = $this->is_delivered;
            $arr['barangay'] = $this->profile->toArrayAdminInvoicesRelated();
            $arr['bill_amount'] = $this->billAmount();
            $arr['running_balance'] = $this->runningBalance();
        endif;

        if (request()->has('my-barangay-billings-related')):
            $arr['barangay'] = $this->profile->toArrayMyBarangayBillingsRelated();
            $arr['bill_amount'] = $this->billAmount();
            $arr['running_balance'] = $this->runningBalance();
        endif;

        if (request()->has('admin-dashboard-invoices-related')):
            $arr['is_delivered'] = $this->is_delivered;
            $arr['barangay'] = $this->profile->toArrayAdminInvoicesRelated();
            $arr['bill_amount'] = $this->billAmount();
            $arr['running_balance'] = $this->runningBalance();
            $arr['attachments'] = $this->attachments()->where('attachment_type', 2)->get();
        endif;

        return $arr;
    }
    
    public function toArrayEdit()
    {
        return [
            'invoice_no' => $this->invoice_no,
            'invoice_date' => $this->invoice_date,
            'invoice_due_date' => $this->invoice_due_date,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'discount' => $this->discount,
            'tax' => $this->tax,
            'issued_invoice_no' => $this->issued_invoice_no,
            'issued_or_no' => $this->issued_or_no,
            'remarks' => $this->remarks,
            'show_left_representative' => $this->show_left_representative,
            'left_representative_name' => $this->left_representative_name,
            'left_representative_position' => $this->left_representative_position,
            'show_right_representative' => $this->show_right_representative,
            'right_representative_name' => $this->right_representative_name,
            'right_representative_position' => $this->right_representative_position,
            'barangay' => $this->profile->toArrayAdminInvoiceOptions(),
        ];
    }

    public function toArrayAdminInvoicesRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'invoice_no' => $this->invoice_no,
            'invoice_date' => $this->invoice_date,
            'invoice_due_date' => $this->invoice_due_date,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'amount' => $this->amount,
            'discount' => $this->discount,
            'tax' => $this->tax,
            'is_delivered' => $this->is_delivered,
            'status' => [
                'id' => $this->status,
                'name' => $this->statuses[$this->status]
            ],
            'remarks' => $this->remarks,
            'show_left_representative' => $this->show_left_representative,
            'left_representative_name' => $this->left_representative_name,
            'left_representative_position' => $this->left_representative_position,
            'show_right_representative' => $this->show_right_representative,
            'right_representative_name' => $this->right_representative_name,
            'right_representative_position' => $this->right_representative_position,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString(),
            'barangay' => $this->profile->toArrayAdminInvoicesRelated(),
            'total_inclusions' => $this->totalInclusions(),
            'total_payments' => $this->totalPayments(),
        ];
    }
}
