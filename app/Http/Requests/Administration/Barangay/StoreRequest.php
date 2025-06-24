<?php

namespace App\Http\Requests\Administration\Barangay;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Factory as ValidationFactory;

class StoreRequest extends Request
{
    public function authorize()
    {
        return Auth::user()->account->account_type_id == 1;
    }

    public function __construct(ValidationFactory $validationFactory)
    {
        $validationFactory->extend('unique_barangay', function($attribute, $value, $parameters, $validator)
        {
            $model = new \App\Models\BarangayProfile;
            
            $data = $validator->getData();

            $results = $model->where('barangay_id', $data['barangay_id'])->get();

            return !($results->count());
        });
    }

    public function rules()
    {
        return [
            'province_id' => 'required|exists:provinces,prov_code',
            'city_id' => 'required|exists:cities,city_code',
            'barangay_id' => 'required|exists:barangays,id|unique_barangay',
            'province_name' => 'required',
            'city_name' => 'required',
            'barangay_name' => 'required',
            'start_term' => 'nullable|digits:4',
            'end_term' => 'nullable|digits:4',
            'address' => 'nullable',
            'contact_no' => 'nullable',
            'tagline' => 'nullable',

            'account_type_id' => 'required|exists:account_types,id',
            'username' => 'required|unique:users,username|min:6',
            'full_name' => 'required',
            'mobile_number' => 'nullable|min:11|max:11',
            'email' => 'nullable|email',

            'officials' => 'required|array',
            'officials.*.position_id' => 'required|in:1,2,3,4,5,6,7,8,9',
            'officials.*.name' => 'required',
            'officials.*.prefix' => 'required',
            'officials.*.committees' => 'array',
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

            'province_name.required' => 'Name of province is required.',
            'city_name.required' => 'Name of city is required.',
            'barangay_name.required' => 'Name of barangay is required.',

            'start_term.digits' => 'Start term accepts year value only.',
            'end_term.digits' => 'End term accepts year value only.',

            'account_type_id.required' => 'Account type is required.',
            'account_type_id.exists' => 'Selected account type does not exists.',
            'username.required' => 'Username is required',
            'username.unique' => 'Username is already taken.',
            'username.min' => 'Username accepts atleast 6 characters.',
            'full_name.required' => 'Full name is required.',
            'mobile_number.min' => 'Mobile number accepts valid value only (09123456789).',
            'mobile_number.max' => 'Mobile number accepts valid value only (09123456789).',

            'officials.required' => 'Barangay officials is required.',
            'officials.array' => 'Barangay officials accepts array values only.',
            'officials.*.position_id.required' => 'Position is required.',
            'officials.*.position_id.in' => 'Selected position accepts valid values only.',
            'officials.*.name.required' => 'Full name is required.',
            'officials.*.prefix.required' => 'Prefix is required.',
            'officials.*.committees.array' => 'Committees accepts array values only.',


        ];
    }
}
