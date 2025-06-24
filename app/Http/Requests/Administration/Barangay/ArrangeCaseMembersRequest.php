<?php

namespace App\Http\Requests\Administration\Barangay;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Factory as ValidationFactory;

class ArrangeCaseMembersRequest extends Request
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

            foreach($data['members'] as $row):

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
            'members' => 'required|array|duplicate_order_no',
            'members.*.id' => 'required_if:members,true|exists:barangay_case_members,id',
            'members.*.order_no' => 'required_if:members,true'
        ];
    }

    public function messages()
    {
        return [
            'membersr.required' => 'Members is required.',
            'membersr.array' => 'Members accepts array value only.',
            'membersr.duplicate_order_no' => 'Order number has duplicate.',
            'membersr.*.id.required_if' => 'Member is required.',
            'membersr.*.id.exists' => 'Member does not exists.',
            'membersr.*.order_no.required_if' => 'Order no is required.'


        ];
    }
}
