<?php

namespace App\Models;

use App\Models\Model;

use App\Observers\BarangaySmsTransactionObserver as Observer;

class BarangaySmsTransaction extends Model
{
    use Observer;
    
    public $searchFields = [
        'code' => ':code',
    ];

    public $filterFields = [
        'brgyCode' => 'slug:barangay_profile_id',
        'status' => ':status',
        'transactionType' => ':transaction_type',
    ];
    
	public $sortFields = [
        'created' => ':created_at',
        'transactionDate' => ':transaction_date',
        'status' => ':status',
    ];

    public $rangeFields = [
        'created' => ':created_at',
        'transactionDate' => ':transaction_date'
    ];

    public $smsTypes = [
        1 => 'REGULAR SMS',
        2 => 'BRANDING SMS'
    ];

    public $transactionTypes = [
        1 => 'INDIVIDUAL',
        2 => 'GROUP'
    ];

    public $statuses = [
        1 => 'PENDING',
        2 => 'APPROVED',
        3 => 'CANCELED'
    ];
    
    public $registeredDomainOptions = [
        1 => 'KAPITAN.PH',
        2 => 'KABATAAN.PH'
    ];

    public function slug()
    {
        return $this->morphOne('App\Models\Slug', 'slug');
    }

    public function transactionYear()
    {
        return $this->belongsTo('App\Models\TransactionYear');
    }

    public function profile()
    {
        return $this->belongsTo('App\Models\BarangayProfile', 'barangay_profile_id');
    }

    public function smsRecipients()
    {
        return $this->hasMany('App\Models\BarangaySmsRecipient');
    }

    public function activities()
    {
        return $this->morphMany('App\Models\Activity', 'module');
    }

    public function createdBy()
    {
        return $this->belongsTo('App\Models\User', 'created_by');
    }

    public function pendingRecipientsCount()
    {
        return $this->smsRecipients()->where('status', 1)->count();
    }

    public function successRecipientsCount()
    {
        return $this->smsRecipients()->where('status', 2)->count();
    }

    public function failedRecipientsCount()
    {
        return $this->smsRecipients()->where('status', 3)->count();
    }

    public function possibleAmount()
    {
        $noOfRecipients = $this->smsRecipients->count();

        return $this->credit_per_sent * $noOfRecipients;
    }

    public function toArray()
    {
        $arr = [
            'slug' => $this->slug,
            'code' => $this->code,
            'sms_type' => [
                'id' => $this->sms_type,
                'name' => $this->smsTypes[$this->sms_type]
            ],
            'amount' => $this->amount,
            'transaction_date' => $this->transaction_date,
            'transaction_type' => [
                'id' => $this->transaction_type,
                'name' => $this->transactionTypes[$this->transaction_type]
            ],
            'status' => [
                'id' => $this->status,
                'name' => $this->statuses[$this->status]
            ],
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        if(request()->has('admin-sms-transactions-related')):
            $arr['message'] = $this->message;
            $arr['credit_per_sent'] = $this->credit_per_sent;
            $arr['recipients_count'] = $this->smsRecipients->count();
            $arr['success_recipients_count'] = $this->successRecipientsCount();
            $arr['possible_amount'] = $this->possibleAmount();
            $arr['created_by'] = $this->createdBy->account;
            $arr['barangay'] = $this->profile->toArrayAdminSmsTransactionsRelated();
            $arr['source'] = $this->source;
            $arr['registered_domain'] = [
                'id' => $this->registered_domain,
                'name' => $this->registeredDomainOptions[$this->registered_domain],
            ];
        endif;

        if(request()->has('my-barangay-sms-transactions-related')):
            $arr['message'] = $this->message;
            $arr['credit_per_sent'] = $this->credit_per_sent;
            $arr['recipients_count'] = $this->smsRecipients->count();
            $arr['success_recipients_count'] = $this->successRecipientsCount();
            $arr['possible_amount'] = $this->possibleAmount();
            $arr['created_by'] = $this->createdBy->account;
            $arr['barangay'] = $this->profile->toArrayMyBarangaySmsTransactionsRelated();

            $arr['registered_domain'] = [
                'id' => $this->registered_domain,
                'name' => $this->registeredDomainOptions[$this->registered_domain],
            ];
        endif;

        if(request()->has('admin-dashboard-sms-related')):
            $arr['recipients_count'] = $this->smsRecipients->count();
            $arr['possible_amount'] = $this->possibleAmount();
            $arr['barangay'] = $this->profile->toArrayAdminSmsTransactionsRelated();
            $arr['credit_balance'] = $this->profile->sms_credit;
            $arr['created_by'] = $this->createdBy->account;
        endif;

        return $arr;
    }

    public function toArrayAdminSmsTransactionsRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'sms_type' => [
                'id' => $this->sms_type,
                'name' => $this->smsTypes[$this->sms_type]
            ],
            'amount' => $this->amount,
            'transaction_date' => $this->transaction_date,
            'transaction_type' => [
                'id' => $this->transaction_type,
                'name' => $this->transactionTypes[$this->transaction_type]
            ],
            'status' => [
                'id' => $this->status,
                'name' => $this->statuses[$this->status]
            ],
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString(),
            'message' => $this->message,
            'credit_per_sent' => $this->credit_per_sent,
            'success_recipients_count' => $this->successRecipientsCount(),
            'recipients_count' => $this->smsRecipients->count(),
            'possible_amount' => $this->possibleAmount(),
            'created_by' => $this->createdBy->account,
            'barangay' => $this->profile->toArrayAdminSmsTransactionsRelated(),
            'registered_domain' => [
                'id' => $this->registered_domain,
                'name' => $this->registeredDomainOptions[$this->registered_domain]
            ],
        ];
    }

    
    public function toArrayMyBarangaySmsTransactionsRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'sms_type' => [
                'id' => $this->sms_type,
                'name' => $this->smsTypes[$this->sms_type]
            ],
            'amount' => $this->amount,
            'transaction_date' => $this->transaction_date,
            'transaction_type' => [
                'id' => $this->transaction_type,
                'name' => $this->transactionTypes[$this->transaction_type]
            ],
            'status' => [
                'id' => $this->status,
                'name' => $this->statuses[$this->status]
            ],
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString(),
            'message' => $this->message,
            'credit_per_sent' => $this->credit_per_sent,
            'success_recipients_count' => $this->successRecipientsCount(),
            'recipients_count' => $this->smsRecipients->count(),
            'possible_amount' => $this->possibleAmount(),
            'created_by' => $this->createdBy->account,
            'barangay' => $this->profile->toArrayMyBarangaySmsTransactionsRelated(),
            'registered_domain' => [
                'id' => $this->registered_domain,
                'name' => $this->registeredDomainOptions[$this->registered_domain]
            ],
        ];
    }

    public function toArrayMobileMyBarangaySmsRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'sms_type' => [
                'id' => $this->sms_type,
                'name' => $this->smsTypes[$this->sms_type]
            ],
            'amount' => $this->amount,
            'transaction_date' => $this->transaction_date,
            'transaction_type' => [
                'id' => $this->transaction_type,
                'name' => $this->transactionTypes[$this->transaction_type]
            ],
            'status' => [
                'id' => $this->status,
                'name' => $this->statuses[$this->status]
            ],
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString(),
            'message' => $this->message,
            'credit_per_sent' => $this->credit_per_sent,
            'success_recipients_count' => $this->successRecipientsCount(),
            'recipients_count' => $this->smsRecipients->count(),
            'possible_amount' => $this->possibleAmount(),
            'created_by' => $this->createdBy->account,
            'barangay' => $this->profile->toArrayMyBarangaySmsTransactionsRelated(),
        ];
    }
}
