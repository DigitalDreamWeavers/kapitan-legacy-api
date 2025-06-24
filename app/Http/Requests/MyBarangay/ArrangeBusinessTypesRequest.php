<?php

namespace App\Http\Requests\MyBarangay;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Factory as ValidationFactory;

class ArrangeBusinessTypesRequest extends Request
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

            foreach($data['puroks'] as $row):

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
            'business_types' => 'required|array|duplicate_order_no',
            'business_types.*.id' => 'required_if:business_types,true|exists:barangay_business_types,id',
            'business_types.*.order_no' => 'required_if:puroks,true'
        ];
    }

    public function messages()
    {
        return [
            'business_types.required' => 'Business types is required.',
            'business_types.array' => 'Business Types accepts array value only.',
            'business_types.duplicate_order_no' => 'Order number has duplicate.',
            'business_types.*.id.required_if' => 'Business type is required.',
            'business_types.*.id.exists' => 'Business type does not exists.',
            'business_types.*.order_no.required_if' => 'Order no is required.'


        ];
    }
}
