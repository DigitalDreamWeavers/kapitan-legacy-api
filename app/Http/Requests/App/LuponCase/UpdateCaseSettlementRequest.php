<?php

namespace App\Http\Requests\App\LuponCase;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class UpdateCaseSettlementRequest extends Request
{
    public function rules()
    {
        return [
            'scheduled_date' => 'required|date_format:Y-m-d',
            'scheduled_time' => 'required|date_format:H:i',
            'settlement_no' => 'required|numeric',
            'settlements' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'scheduled_date.required' => 'Scheduled date is required.',
            'scheduled_date.date' => 'Scheduled date must be a valid date (2020-01-01)',
            'scheduled_date.date_format' => 'Scheduled date must be a valid date (2020-01-01)',

            'scheduled_time.required' => 'Scheduled time is required.',
            'scheduled_time.date' => 'Scheduled time must be a valid time (08:00)',
            'scheduled_time.date_format' => 'Scheduled time must be a valid time (08:00)',
            
            'settlement_no.required' => 'No. of settlement is required.',
            'settlement_no.numeric' => 'No. of settlement accepts numeric value only.',
            'settlements.required' => 'Settlements is required.'
        ];
    }
}
