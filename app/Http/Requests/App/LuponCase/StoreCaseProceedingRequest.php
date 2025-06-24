<?php

namespace App\Http\Requests\App\LuponCase;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class StoreCaseProceedingRequest extends Request
{
    public function rules()
    {
        return [
            'scheduled_date' => 'required|date_format:Y-m-d',
            'scheduled_time' => 'required|date_format:H:i',
            'proceeding_no' => 'required|numeric',
            'proceedings' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'scheduled_date.required' => 'Scheduled date is required.',
            'scheduled_date.date' => 'Scheduled date must be a valid date (2020-01-01)',
            'scheduled_date.date_format' => 'Scheduled date must be a valid date (2020-01-01)',

            'scheduled_time.required' => 'Scheduled time is required.',
            'scheduled_time.date' => 'Scheduled time must be a valid time (08:00:00)',
            'scheduled_time.date_format' => 'Scheduled time must be a valid time (08:00:00)',

            'proceeding_no.required' => 'No. of proceeding is required.',
            'proceeding_no.numeric' => 'No. of proceeding accepts numeric value only.',
            'proceedings.required' => 'Proceedings is required.'
        ];
    }
}
