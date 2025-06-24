<?php

namespace App\Http\Requests\MyBarangay;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Factory as ValidationFactory;

class StoreBusinessTypeRequest extends Request
{
    public function authorize()
    {
        return Auth::user()->account->account_type_id == 2;
    }

    public function __construct(ValidationFactory $validationFactory)
    {
        $validationFactory->extend('unique_name', function($attribute, $value, $parameters, $validator)
        {
            $data = $validator->getData();

            $barangay = Auth::user()->barangay();

            $checking = $barangay->businessTypes()->where('name', $data['name'])->first();

            if($checking) return false;

            return true;
        });
    }

    public function rules()
    {
        return [
            'name' => 'required|unique_name',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Name of business type is required.',
            'name.unique_name' => 'Name of business type already exists.',

        ];
    }
}
