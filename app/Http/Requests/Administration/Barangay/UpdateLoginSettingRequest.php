<?php

namespace App\Http\Requests\Administration\Barangay;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class UpdateLoginSettingRequest extends Request
{
    public function authorize()
    {
        return Auth::user()->account->account_type_id == 1;
    }

    public function rules()
    {
        return [
            'otp_status' => 'required|in:0,1',
        ];
    }

    public function messages()
    {
        return [
            'otp_status.required' => 'Status is required.',
            'otp_status.in' => 'Status accepts valid value only.',
        ];
    }
}
