<?php

namespace App\Http\Requests\MyBarangay;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class UpdateCaseSettingPrefixRequest extends Request
{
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
