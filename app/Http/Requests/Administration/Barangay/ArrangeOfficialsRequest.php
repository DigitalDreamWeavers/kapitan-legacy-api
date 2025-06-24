<?php

namespace App\Http\Requests\Administration\Barangay;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Factory as ValidationFactory;

class ArrangeOfficialsRequest extends Request
{
    public function authorize()
    {
        return Auth::user()->account->account_type_id == 1;
    }

    public function __construct(ValidationFactory $validationFactory)
    {
        $validationFactory->extend('duplicate_order_no', function($attribute, $value, $parameters, $validator)
        {
            $data = $validator->getData();
            $orderNos = [];
            $hasDuplicate = false;

            foreach($data['officials'] as $row):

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
            'officials' => 'required|array|duplicate_order_no',
            'officials.*.id' => 'required_if:officials,true|exists:barangay_officials,id',
            'officials.*.order_no' => 'required_if:officials,true'
        ];
    }

    public function messages()
    {
        return [
            'officials.required' => 'Officials is required.',
            'officials.array' => 'Officials accepts array value only.',
            'officials.duplicate_order_no' => 'Order number has duplicate.',
            'officials.*.id.required_if' => 'Official is required.',
            'officials.*.id.exists' => 'Official does not exists.',
            'officials.*.order_no.required_if' => 'Order no is required.'


        ];
    }
}
