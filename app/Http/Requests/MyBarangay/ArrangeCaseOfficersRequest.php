<?php

namespace App\Http\Requests\MyBarangay;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Factory as ValidationFactory;

class ArrangeCaseOfficersRequest extends Request
{
    public function authorize()
    {
        return Auth::user()->account->account_type_id == 2;
    }

    public function __construct(ValidationFactory $validationFactory)
    {
        $validationFactory->extend('duplicate_order_no', function($attribute, $value, $parameters, $validator)
        {
            $data = $validator->getData();
            $orderNos = [];
            $hasDuplicate = false;

            foreach($data['officers'] as $row):

                if( !in_array($row['order_no'], $orderNos) ):

                    $orderNos[] = $row['order_no'];
                
                else:
                    $hasDuplicate = true;
                    break;
                endif;

            endforeach;

            return !$hasDuplicate;
        });
    }

    public function rules()
    {
        return [
            'officers' => 'required|array|duplicate_order_no',
            'officers.*.id' => 'required_if:officers,true|exists:barangay_case_officers,id',
            'officers.*.order_no' => 'required_if:officers,true'
        ];
    }

    public function messages()
    {
        return [
            'officers.required' => 'Officers is required.',
            'officers.array' => 'Officers accepts array value only.',
            'officers.duplicate_order_no' => 'Order number has duplicate.',
            'officers.*.id.required_if' => 'Officer is required.',
            'officers.*.id.exists' => 'Officer does not exists.',
            'officers.*.order_no.required_if' => 'Order no is required.'
        ];
    }
}
