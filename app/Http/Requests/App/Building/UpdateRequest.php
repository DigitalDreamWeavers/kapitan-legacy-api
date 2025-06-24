<?php

namespace App\Http\Requests\App\Building;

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

            'classification' => 'required|in:1,2,3,4',
            'size' => 'nullable',
            'address' => 'nullable',
            'north' => 'nullable',
            'south' => 'nullable',
            'east' => 'nullable',
            'west' => 'nullable',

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

            'classification.required' => 'Classification is required.',
            'classification.in' => 'Classification accepts valid values only.',
            'address.required' => 'Address is required.',
            
            'owner_name.required' => 'Owner complete name is required.',
            'owner_contact_no.required' => 'Owner contact info is required.',
            'owner_email.email' => 'Owner email accepts valid format only.',
        ];
    }
}
