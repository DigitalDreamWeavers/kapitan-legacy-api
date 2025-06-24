<?php

namespace App\Http\Requests\App\Building;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class StoreRequest extends Request
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'province_id' => 'required|exists:provinces,prov_code',
            'city_id' => 'required|exists:cities,city_code',
            'barangay_id' => 'required|exists:barangays,id',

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
            'province_id.required' => 'Province is required.',
            'province_id.exists' => 'Selected province does not exists.',
            'city_id.required' => 'City is required.',
            'city_id.exists' => 'Selected city does not exists.',
            'barangay_id.required' => 'Barangay is required.',
            'barangay_id.exists' => 'Selected barangay does not exists.',
            'barangay_id.unique_barangay' => 'Selected barangay is already registered.',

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
