<?php

namespace App\Http\Requests\Administration\Barangay;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class UpdateCaseSettingRequest extends Request
{
    public function authorize()
    {
        return Auth::user()->account->account_type_id == 1;
    }

    public function rules()
    {
        return [
            'case_prefix' => 'required',
            'punong_barangay_name' => 'required',
            'punong_barangay_position' => 'required',
            'barangay_secretary_name' => 'required',
            'barangay_secretary_position' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'case_prefix.required' => 'Case prefix is required.',
            'punong_barangay_name.required' => 'Punong Barangay is required.',
            'punong_barangay_position.required' => 'Punong barangay position is required.',
            'barangay_secretary_name.required' => 'Barangay secretary is required.',
            'barangay_secretary_position.required' => 'Barangay secretary position is required.',
        ];
    }
}
