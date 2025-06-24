<?php

namespace App\Http\Requests\App\LuponCase;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class ManageMediatorRequest extends Request
{
    public function rules()
    {
        return [
            'scheduled_date' => 'nullable|date|date_format:Y-m-d',
            'scheduled_time' => 'nullable|date_format:H:i:s',
        ];
    }

    public function messages()
    {
        return [
            'scheduled_date.required' => 'Scheduled date is required.',
            'scheduled_date.date' => 'Scheduled date must be a valid date (2020-01-01)',
            'scheduled_date.date_format' => 'Scheduled date must ba valid date (2020-01-01)',
            'scheduled_time.required' => 'Scheduled time is required.',
            'scheduled_time.date_format' => 'Scheduled time must be valid time (00:00:00)',
        ];
    }
}
