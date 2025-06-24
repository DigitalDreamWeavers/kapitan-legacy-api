<?php

namespace App\Http\Requests\Administration\Invoice;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class UpdateDiscountTaxRequest extends Request
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return Auth::user()->account->account_type_id == 1;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'discount' => 'required|numeric|min:0',
            'tax' => 'required|numeric|min:0',
        ];
    }

    public function messages()
    {
        return [
            'discount.required' => 'Discount is required.',
            'discount.numeric' => 'Discount accepts numeric value only.',
            'discount.min' => 'Discount accepts minimum of 0 only.',
            'tax.required' => 'Tax is required.',
            'tax.numeric' => 'Tax accepts numeric value only.',
            'tax.min' => 'Tax accepts minimum of 0 only.',

        ];
    }
}
