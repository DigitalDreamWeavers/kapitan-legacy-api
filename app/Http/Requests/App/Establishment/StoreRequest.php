<?php

namespace App\Http\Requests\App\Establishment;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Factory as ValidationFactory;

class StoreRequest extends Request
{
    public function authorize()
    {
        return true;
    }

    public function __construct(ValidationFactory $validationFactory)
    {
        $validationFactory->extend('unique_establishment', function($attribute, $value, $parameters, $validator)
        {
            $data = $validator->getData();

            $model = new \App\Models\Establishment;

            $results = $model->where('name', $data['name'])
                            ->where('owner_name', $data['owner_name'])
                            ->where('barangay_id', $data['barangay_id'])
                            ->get();

            return !($results->count());
        });
    }

    public function rules()
    {
        return [
            'establishment_validation' => 'unique_establishment',

            'province_id' => 'required|exists:provinces,prov_code',
            'city_id' => 'required|exists:cities,city_code',
            'barangay_id' => 'required|exists:barangays,id',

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
            'establishment_validation.unique_establishment' => 'Establishment is already registered in this barangay.',
            'province_id.required' => 'Province is required.',
            'province_id.exists' => 'Selected province does not exists.',
            'city_id.required' => 'City is required.',
            'city_id.exists' => 'Selected city does not exists.',
            'barangay_id.required' => 'Barangay is required.',
            'barangay_id.exists' => 'Selected barangay does not exists.',
            'barangay_id.unique_barangay' => 'Selected barangay is already registered.',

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
