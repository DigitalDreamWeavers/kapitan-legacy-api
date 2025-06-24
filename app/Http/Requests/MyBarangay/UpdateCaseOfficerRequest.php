<?php

namespace App\Http\Requests\MyBarangay;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class UpdateCaseOfficerRequest extends Request
{
    public function authorize()
    {
        return Auth::user()->account->account_type_id == 2;
    }

    public function rules()
    {
        return [
            'name' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Name is required.',

        ];
    }
}
