<?php

namespace App\Models;

use App\Models\Model;

use App\Observers\BarangaySmsCreditObserver as Observer;

class BarangaySmsCredit extends Model
{
    use Observer;

    public $searchFields = [];

    public $filterFields = [
        'brgyCode' => 'slug:barangay_profile_id',
        'registeredDomain' => ':registered_domain',
    ];

    public $sortFields = [
        'creditDate' => ':credit_date',
        'created' => ':created_at'
    ];

    public $creditModeOptions = [
        1 => 'REPLENISH',
        2 => 'WITDRAWAL'
    ];

    public $registeredDomainOptions = [
        1 => 'KAPITAN.PH',
        2 => 'KABATAAN.PH'
    ];

    public function transactionYear()
    {
        return $this->belongsTo('App\Models\TransactionYear');
    }
    
    public function profile()
    {
        return $this->belongsTo('App\Models\BarangayProfile', 'barangay_profile_id');
    }

    public function createdBy()
    {
        return $this->belongsTo('App\Models\User', 'created_by');
    }

    public function toArray()
    {
        $arr = [
            'code' => $this->code,
            'amount' => $this->amount,
            'credit_date' => $this->credit_date,
            'credit_mode' => [
                'id' => $this->credit_mode,
                'name' => $this->creditModeOptions[$this->credit_mode]
            ],
            'remarks' => $this->remarks,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString(),
        ];

        if(request()->has('admin-barangay-sms-credits-related')):
            $arr['id'] = $this->id;
            $arr['created_by'] = $this->createdBy->account;
        endif;
        
        return $arr;
    }

    public function toArrayAdminBarangaySmsCreditsRelated()
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'amount' => $this->amount,
            'credit_date' => $this->credit_date,
            'credit_mode' => [
                'id' => $this->credit_mode,
                'name' => $this->creditModeOptions[$this->credit_mode]
            ],
            'remarks' => $this->remarks,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString(),
            'created_by' => $this->createdBy->account,
        ];
    }
}
