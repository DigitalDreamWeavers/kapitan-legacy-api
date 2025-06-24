<?php

namespace App\Http\Requests\Administration\Barangay;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class UpdateInvoiceSettingRequest extends Request
{
    public function authorize()
    {
        return Auth::user()->account->account_type_id == 1;
    }

    public function rules()
    {
        return [
            'domain_hosting' => 'required|numeric',
            'branding_sms' => 'required|numeric',
            'regular_sms' => 'required|numeric',
            'virtual_storage' => 'required|numeric',
        ];
    }

    public function messages()
    {
        return [
            'domain_hosting.required' => 'Domain & Hosting price is required.',
            'domain_hosting.numeric' => 'Domain & Hosting price accepts numeric value only.',
            'branding_sms.required' => 'Branding SMS price is required.',
            'branding_sms.numeric' => 'Branding SMS price accepts numeric value only.',
            'regular_sms.required' => 'Regular SMS price is required.',
            'regular_sms.numeric' => 'Regular SMS price accepts numeric value only.',
            'virtual_storage.required' => 'Virtual Storage price is required.',
            'virtual_storage.numeric' => 'Virtual Storage price accepts numeric value only.',
        ];
    }
}
