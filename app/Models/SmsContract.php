<?php

namespace App\Models;

use App\Models\Model;

use App\Observers\SmsContractObserver as Observer;

class SmsContract extends Model
{
    use Observer;

    public $searchFields = [];

    public $filterFields = [
        'brgyCode' => 'slug:barangay_profile_id',
    ];

    public $sortFields = [
        'contractDate' => ':contract_date',
        'created' => ':created_at'
    ];

    public $modeOptions = [
        1 => 'REPLENISH',
        2 => 'WITDRAWAL'
    ];

    public function transactionYear()
    {
        return $this->belongsTo('App\Models\TransactionYear');
    }
    
    public function profile()
    {
        return $this->belongsTo('App\Models\BarangayProfile');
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
            'contract_date' => $this->contract_date,
            'mode' => [
                'id' => $this->mode,
                'name' => $this->modeOptions[$this->mode]
            ],
            'remarks' => $this->remarks,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString(),
        ];

        if(request()->has('admin-barangay-sms-contracts-related')):
            $arr['id'] = $this->id;
            $arr['created_by'] = $this->createdBy->account;
        endif;
        
        return $arr;
    }

    public function toArrayAdminBarangaySmsContractsRelated()
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'amount' => $this->amount,
            'contract_date' => $this->contract_date,
            'mode' => [
                'id' => $this->mode,
                'name' => $this->modeOptions[$this->mode]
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
