<?php

namespace App\Http\Requests\Administration\Invoice;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class UpdateInclusionRequest extends Request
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
            'inclusion_type' => 'required|in:1,2,3,4,5',
            'start_date' => 'required|date|date_format:Y-m-d',
            'end_date' => 'required|date|date_format:Y-m-d|after_or_equal:start_date',
            'name' => 'required',
            'description' => 'nullable',
            'quantity' => 'required|numeric|min:0',
            'unit_price' => 'required|numeric|min:0',
            'discount' => 'required|numeric|min:0',
            'tax' => 'required|numeric|min:0',
            'remarks' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'inclusion_type.required' => 'Type of inclusion is required.',
            'inclusion_type.in' => 'Type of inclusion accepts valid value only.',
            'start_date.required' => 'Start date is required.',
            'start_date.date' => 'Start date accepts valid format only (2022-01-01).',
            'start_date.date_format' => 'Start date accepts valid format only (2022-01-01).',
            'end_date.required' => 'End date is required.',
            'end_date.date' => 'End date accepts valid format only (2022-01-01).',
            'end_date.date_format' => 'End date accepts valid format only (2022-01-01).',
            'end_date.after_or_equal' => 'End date accepts after or equal end date.',
            'name.required' => 'Service name is required.',
            'quantity.required' => 'Quantity is required.',
            'quantity.numeric' => 'Quantity accepts numeric value only.',
            'quantity.min' => 'Quantity accepts minimum of 0.',
            'unit_price.required' => 'Unit price is required.',
            'unit_price.numeric' => 'Unit price accepts numeric value only.',
            'unit_price.min' => 'Unit price accepts minimum of 0.',
            'discount.required' => 'Discount is required.',
            'discount.numeric' => 'Discount accepts numeric value only.',
            'discount.min' => 'Discount accepts minimum of 0.',
            'tax.required' => 'Tax is required.',
            'tax.numeric' => 'Tax accepts numeric value only.',
            'tax.min' => 'Tax accepts minimum of 0.',
        ];
    }
}
