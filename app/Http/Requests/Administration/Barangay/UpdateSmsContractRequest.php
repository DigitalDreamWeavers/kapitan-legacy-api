<?php

namespace App\Http\Requests\Administration\Barangay;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class UpdateSmsContractRequest extends Request
{
    public function authorize()
    {
        return Auth::user()->account->account_type_id == 1;
    }

    public function rules()
    {
        return [
            'contract_date' => 'required|date|date_format:Y-m-d',
            'amount' => 'required|numeric|min:1',
            'mode' => 'required|in:1,2',
            'remarks' => 'nullable'
        ];
    }

    public function messages()
    {
        return [
            'contract_date.required' => 'Date of contract is required.',
            'contract_date.date' => 'Date of contract accepts valid format only (2022-01-01).',
            'contract_date.date_format' => 'Date of contract accepts valid format only (2022-01-01).',
            'amount.required' => 'Amount is required.',
            'amount.numeric' => 'Amount accepts numeric value only.',
            'amount.min' => 'Amount accepts minimum of 1 value only.',
            'mode.required' => 'Mode is required.',
            'mode.in' => 'Mode accepts valid value only.',
        ];
    }
}
