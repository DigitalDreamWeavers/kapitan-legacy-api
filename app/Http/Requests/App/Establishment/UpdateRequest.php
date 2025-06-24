<?php

namespace App\Http\Requests\App\Establishment;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class UpdateRequest extends Request
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'barangay_street_id' => 'nullable|exists:barangay_streets,id',
            'barangay_purok_id' => 'nullable|exists:barangay_puroks,id',
            'barangay_business_type_id' => 'nullable|exists:barangay_business_types,id',

            'name' => 'required',
            'type' => 'nullable',
            'contact_no' => 'required',
            'email' => 'nullable|email',
            'address' => 'nullable',

            'owner_name' => 'required',
            'owner_contact_no' => 'required',
            'owner_email' => 'nullable|email',
            'owner_address' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'barangay_purok_id.exists' => 'Selected purok/sitio does not exists.',
            'barangay_street_id.exists' => 'Selected street does not exists.',
            'barangay_business_type_id.exists' => 'Selected business type does not exists.',
            
            'name.required' => 'Business name is required.',
            'type.required' => 'Type of business is required.',
            'contact_no.required' => 'Business contact info is required.',
            'email.email' => 'E-mail accepts valid format only.',
            
            'owner_name.required' => 'Owner complete name is required.',
            'owner_contact_no.required' => 'Owner contact info is required.',
            'owner_email.email' => 'Owner email accepts valid format only.',
        ];
    }
}
