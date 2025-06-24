<?php

namespace App\Http\Requests\MyBarangay;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Factory as ValidationFactory;

class ArrangePuroksRequest extends Request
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
            'puroks' => 'required|array|duplicate_order_no',
            'puroks.*.id' => 'required_if:puroks,true|exists:barangay_puroks,id',
            'puroks.*.order_no' => 'required_if:puroks,true'
        ];
    }

    public function messages()
    {
        return [
            'puroks.required' => 'Puroks/Sitios is required.',
            'puroks.array' => 'Puroks/Sitios accepts array value only.',
            'puroks.duplicate_order_no' => 'Order number has duplicate.',
            'puroks.*.id.required_if' => 'Purok/Sitio is required.',
            'puroks.*.id.exists' => 'Purok/Sitio does not exists.',
            'puroks.*.order_no.required_if' => 'Order no is required.'


        ];
    }
}
