<?php

namespace App\Http\Requests\Administration\Barangay;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class UpdateCaseMemberRequest extends Request
{
    public function authorize()
    {
        return Auth::user()->account->account_type_id == 1;
    }

    public function rules()
    {
        return [
            'name' => 'required',
            'position' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Name is required.',

        ];
    }
}
