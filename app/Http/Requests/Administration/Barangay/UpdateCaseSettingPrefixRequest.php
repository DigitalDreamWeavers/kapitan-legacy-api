<?php

namespace App\Http\Requests\Administration\Barangay;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class UpdateCaseSettingPrefixRequest extends Request
{
    public function authorize()
    {
        return Auth::user()->account->account_type_id == 1;
    }

    public function rules()
    {
        return [
            'case_prefix' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'case_prefix.required' => 'Case prefix is required.'
        ];
    }
}
