<?php

namespace App\Http\Requests\Administration\Barangay;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class UpdateRequest extends Request
{
    public function authorize()
    {
        return Auth::user()->account->account_type_id == 1;
    }

    public function rules()
    {
        return [
            'barangay_name' => 'required',
            'city_name' => 'required',
            'province_name' => 'required',
            'start_term' => 'nullable|digits:4',
            'end_term' => 'nullable|digits:4',
            'address' => 'nullable',
            'contact_no' => 'nullable',
            'tagline' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'barangay_name.required' => 'Name of barangay is required.',
            'city_name.required' => 'Name of city is required.',
            'province_name.required' => 'Name of province is required.',
            'start_term.digits' => 'Start term accepts year value only.',
            'end_term.digits' => 'End term accepts year value only.',
        ];
    }
}
