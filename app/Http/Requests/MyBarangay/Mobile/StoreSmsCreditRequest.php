<?php

namespace App\Http\Requests\MyBarangay\Mobile;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class StoreSmsCreditRequest extends Request
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'sms_type' => 'required|in:1,2',
            'credit_date' => 'required|date|date_format:Y-m-d',
            'credit_type' => 'required|in:1,2',
            'scheduled_date' => 'nullable|date|date_format:Y-m-d',
            'scheduled_time' => 'nullable|date_format:H:i',
            'message' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'sms_type.required' => 'Type of SMS is required.',
            'sms_type.in' => 'Selected type accepts valid value only.',
            'credit_date.required' => 'Date of SMS is required.',
            'credit_date.date' => 'Date of SMS must be a valid date (2020-01-01)',
            'credit_date.date_format' => 'Date of SMS must be a valid date (2020-01-01)',
            'scheduled_date.date' => 'Date schedule must be a valid date (2020-01-01)',
            'scheduled_date.date_format' => 'Date schedule must be a valid date (2020-01-01)',
            'scheduled_time.date' => 'Date schedule must be a valid time (08:00:00)',
            'scheduled_time.date_format' => 'Date schedule must be a valid time (08:00:00)',
            'message.required' => 'Message is required.',
            'mobile_numbers.required' => 'Mobile number is required.',
            'mobile_numbers.array' => 'Mobile number accepts list value only.',
        ];
    }
}
