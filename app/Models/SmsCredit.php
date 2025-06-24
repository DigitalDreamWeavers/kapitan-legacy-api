<?php

namespace App\Models;

use App\Models\Model;

use App\Observers\SmsCreditObserver as Observer;

class SmsCredit extends Model
{
    use Observer;
    
    public $searchFields = [
        'code' => ':code',
    ];

    public $filterFields = [
        'brgyCode' => 'slug:barangay_profile_id',
        'status' => ':status',
    ];
    
	public $sortFields = [
        'created' => ':created_at',
        'creditDate' => ':credit_date',
        'status' => ':status',
    ];

    public $rangeFields = [
        'created' => ':created_at',
        'creditDate' => ':credit_date'
    ];

    public $smsTypes = [
        1 => 'REGULAR SMS',
        2 => 'BRANDING SMS'
    ];

    public $creditTypes = [
        1 => 'INDIVIDUAL',
        2 => 'GROUP'
    ];

    public $statuses = [
        1 => 'PENDING',
        2 => 'APPROVED',
        3 => 'CANCELED'
    ];

    public $maxChar = 159;

    public function transactionYear()
    {
        return $this->belongsTo('App\Models\TransactionYear');
    }

    public function profile()
    {
        return $this->belongsTo('App\Models\BarangayProfile', 'barangay_profile_id');
    }

    public function smsTransactions()
    {
        return $this->hasMany('App\Models\SmsTransaction');
    }

    public function activities()
    {
        return $this->morphMany('App\Models\Activity', 'module');
    }

    public function createdBy()
    {
        return $this->belongsTo('App\Models\User', 'created_by');
    }

    public function successTransactionsCount()
    {
        return $this->smsTransactions()->where('status', 2)->count();
    }

    public function possibleAmount()
    {
        $noOfTransactions = $this->smsTransactions->count();

        return $this->credit_per_sent * $noOfTransactions;
    }

    public function toArray()
    {
        $arr = [
            'code' => $this->code,
            'sms_type' => [
                'id' => $this->sms_type,
                'name' => $this->smsTypes[$this->sms_type]
            ],
            'amount' => $this->amount,
            'credit_date' => $this->credit_date,
            'credit_type' => [
                'id' => $this->credit_type,
                'name' => $this->creditTypes[$this->credit_type]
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

        if(request()->has('my-barangay-sms-related')):
            $arr['id'] = $this->id;
            $arr['message'] = $this->message;
            $arr['message_length'] = strlen($this->message);
            $arr['max_char_length'] = $this->maxChar;
            $arr['credit_per_sent'] = $this->credit_per_sent;
            $arr['no_of_credit'] = computeNoOfCredit($this->message);
            $arr['success_transactions_count'] = $this->smsTransactions()->where('status', 2)->count();
            $arr['transactions_count'] = $this->smsTransactions->count();
            $arr['possible_amount'] = $this->possibleAmount();
            $arr['created_by'] = $this->createdBy->account;
        endif;

        if(request()->has('admin-sms-credits-related')):
            $arr['id'] = $this->id;
            $arr['message'] = $this->message;
            $arr['message_length'] = strlen($this->message);
            $arr['max_char_length'] = $this->maxChar;
            $arr['credit_per_sent'] = $this->credit_per_sent;
            $arr['no_of_credit'] = computeNoOfCredit($this->message);
            $arr['success_transactions_count'] = $this->smsTransactions()->where('status', 2)->count();
            $arr['transactions_count'] = $this->smsTransactions->count();
            $arr['possible_amount'] = $this->possibleAmount();
            $arr['created_by'] = $this->createdBy->account;
            $arr['barangay'] = $this->profile->toArrayAdminSmsCreditsRelated();
        endif;

        if(request()->has('admin-dashboard-sms-related')):
            $arr['id'] = $this->id;
            $arr['transactions_count'] = $this->smsTransactions->count();
            $arr['barangay'] = $this->profile->toArrayAdminSmsCreditsRelated();
        endif;

        return $arr;
    }

    public function toArrayAdminSmsCreditsRelated()
    {
        return [
            'code' => $this->code,
            'sms_type' => [
                'id' => $this->sms_type,
                'name' => $this->smsTypes[$this->sms_type]
            ],
            'amount' => $this->amount,
            'credit_date' => $this->credit_date,
            'credit_type' => [
                'id' => $this->credit_type,
                'name' => $this->creditTypes[$this->credit_type]
            ],
            'status' => [
                'id' => $this->status,
                'name' => $this->statuses[$this->status]
            ],
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString(),
            'id' => $this->id,
            'message' => $this->message,
            'message_length' => strlen($this->message),
            'max_char_length' => $this->maxChar,
            'credit_per_sent' => $this->credit_per_sent,
            'no_of_credit' => computeNoOfCredit($this->message),
            'success_transactions_count' => $this->smsTransactions()->where('status', 2)->count(),
            'transactions_count' => $this->smsTransactions->count(),
            'possible_amount' => $this->possibleAmount(),
            'created_by' => $this->createdBy->account,
            'barangay' => $this->profile->toArrayAdminSmsCreditsRelated(),
        ];
    }

    public function toArrayMyBarangaySmsCreditsRelated()
    {
        return [
            'code' => $this->code,
            'sms_type' => [
                'id' => $this->sms_type,
                'name' => $this->smsTypes[$this->sms_type]
            ],
            'amount' => $this->amount,
            'credit_date' => $this->credit_date,
            'credit_type' => [
                'id' => $this->credit_type,
                'name' => $this->creditTypes[$this->credit_type]
            ],
            'status' => [
                'id' => $this->status,
                'name' => $this->statuses[$this->status]
            ],
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString(),
            'id' => $this->id,
            'message' => $this->message,
            'message_length' => strlen($this->message),
            'max_char_length' => $this->maxChar,
            'credit_per_sent' => $this->credit_per_sent,
            'no_of_credit' => computeNoOfCredit($this->message),
            'success_transactions_count' => $this->smsTransactions()->where('status', 2)->count(),
            'transactions_count' => $this->smsTransactions->count(),
            'possible_amount' => $this->possibleAmount(),
            'created_by' => $this->createdBy->account
        ];
    }

    public function toArrayMobileMyBarangaySmsRelated()
    {
        return [
            'code' => $this->code,
            'sms_type' => [
                'id' => $this->sms_type,
                'name' => $this->smsTypes[$this->sms_type]
            ],
            'amount' => $this->amount,
            'credit_date' => $this->credit_date,
            'credit_type' => [
                'id' => $this->credit_type,
                'name' => $this->creditTypes[$this->credit_type]
            ],
            'status' => [
                'id' => $this->status,
                'name' => $this->statuses[$this->status]
            ],
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString(),
            'id' => $this->id,
            'message' => $this->message,
            'message_length' => strlen($this->message),
            'max_char_length' => $this->maxChar,
            'credit_per_sent' => $this->credit_per_sent,
            'no_of_credit' => computeNoOfCredit($this->message),
            'success_transactions_count' => $this->smsTransactions()->where('status', 2)->count(),
            'transactions_count' => $this->smsTransactions->count(),
            'possible_amount' => $this->possibleAmount(),
            'created_by' => $this->createdBy->account
        ];
    }
}
