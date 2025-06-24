<?php

namespace App\Http\Requests\Administration\Invoice;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class UpdatePaymentRequest extends Request
{
    public function authorize()
    {
        return Auth::user()->account->account_type_id == 1;
    }

    public function rules()
    {
        return [
            'amount' => 'required|numeric|min:0',
            'payment_mode' => 'required|in:1,2,3,4',
            'payment_date' => 'required|date|date_format:Y-m-d',
            'bank_reference_no' => 'nullable',
            'bank_name' => 'nullable',
            'remarks' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'amount.required' => 'Amount is required.',
            'amount.numeric' => 'Amount accepts numeric value only.',
            'amount.min' => 'Amount accepts minimum of 0 only.',
            'payment_mode.required' => 'Mode of payment is required.',
            'payment_mode.in' => 'Mode of payment accepts valid value only.'
        ];
    }
}
