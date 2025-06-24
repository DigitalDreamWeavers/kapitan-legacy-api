<?php

namespace App\Http\Requests\MyBarangay\Mobile;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class StoreSmsTransactionRequest extends Request
{
    public function authorize()
    {
        return Auth::user()->account->account_type_id == 2;
    }

    public function rules()
    {
        return [
            'sms_type' => 'required|in:1,2',
            'transaction_date' => 'required|date|date_format:Y-m-d',
            'transaction_type' => 'required|in:1,2',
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
            'transaction_date.required' => 'Date of SMS is required.',
            'transaction_date.date' => 'Date of SMS must be a valid date (2020-01-01)',
            'transaction_date.date_format' => 'Date of SMS must be a valid date (2020-01-01)',
            'scheduled_date.date' => 'Date schedule must be a valid date (2020-01-01)',
            'scheduled_date.date_format' => 'Date schedule must be a valid date (2020-01-01)',
            'scheduled_time.date' => 'Date schedule must be a valid time (08:00:00)',
            'scheduled_time.date_format' => 'Date schedule must be a valid time (08:00:00)',
            'message.required' => 'Message is required.',
        ];
    }
}
