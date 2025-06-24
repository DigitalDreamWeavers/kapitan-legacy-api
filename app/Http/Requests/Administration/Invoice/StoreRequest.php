<?php

namespace App\Http\Requests\Administration\Invoice;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class StoreRequest extends Request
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
            'barangayCode' => 'required|exists:slugs,code',
            'invoice_date' => 'required|date|date_format:Y-m-d',
            'invoice_due_date' => 'required|date|date_format:Y-m-d|after_or_equal:invoice_date',
            'start_date' => 'required|date|date_format:Y-m-d',
            'end_date' => 'required|date|date_format:Y-m-d|after_or_equal:start_date',

            'show_left_representative' => 'required|in:0,1',
            'left_representative_name' => 'required_if:show_left_representative,true',
            'left_representative_position' => 'required_if:show_left_representative,true',
            'show_right_representative' => 'required|in:0,1',
            'right_representative_name' => 'required_if:show_right_representative,true',
            'right_representative_position' => 'required_if:show_right_representative,true',

            'inclusions' => 'required|array',
            'inclusions.*.inclusion_type' => 'required|in:1,2,3,4,5',
            'inclusions.*.start_date' => 'required|date|date_format:Y-m-d',
            'inclusions.*.end_date' => 'required|date|date_format:Y-m-d|after:inclusions.*.start_date',
            'inclusions.*.name' => 'required',
            'inclusions.*.amount' => 'required',
            'inclusions.*.discount' => 'required|min:0',
            'inclusions.*.tax' => 'required|min:0',
        ];
    }

    public function messages()
    {
        return [
            'barangayCode.required' => 'Please select a barangay.',
            'barangayCode.exists' => 'Selected barangay does not exists.',
            'invoice_date.required' => 'Date of invoice is required.',
            'invoice_date.date' => 'Date of invoice accepts valid format only (2022-01-01).',
            'invoice_date.date_format' => 'Date of invoice accepts valid format only (2022-01-01).',
            'invoice_due_date.required' => 'Due date is required.',
            'invoice_due_date.date' => 'Due date accepts valid format only (2022-01-01).',
            'invoice_due_date.date_format' => 'Due date accepts valid format only (2022-01-01).',
            'start_date.required' => 'Start date is required.',
            'start_date.date' => 'Start date accepts valid format only (2022-01-01).',
            'start_date.date_format' => 'Start date accepts valid format only (2022-01-01).',
            'end_date.required' => 'End date is required.',
            'end_date.date' => 'End date accepts valid format only (2022-01-01).',
            'end_date.date_format' => 'End date accepts valid format only (2022-01-01).',
            'end_date.after_or_equal' => 'End date must be ahead of Start date.',

            'show_left_representative.required' => 'Representative checkbox is required.',
            'show_left_representative.in' => 'Representative checkbox accepts valid value only.',
            'left_representative_name.required_if' => 'Name of representative is required.',
            'left_representative_position.required_if' => 'Position of representative is required.',
            'show_right_representative.required' => 'Representative checkbox is required.',
            'show_right_representative.in' => 'Representative checkbox accepts valid value only.',
            'right_representative_name.required_if' => 'Name of representative is required.',
            'right_representative_position.required_if' => 'Position of representative is required.',

            'inclusions.required' => 'Inclusion is required.',
            'inclusions.array' => 'Inclusions accepts valid value only.',
            'inclusions.*.inclusion_type.required' => 'Type of inclusion is required.',
            'inclusions.*.inclusion_type.in' => 'Type of inclusion accepts valid value only.',
            'inclusions.*.start_date.required' => 'Start date is required.',
            'inclusions.*.start_date.date' => 'Start date accepts valid format only (2022-01-01).',
            'inclusions.*.start_date.date_format' => 'Start date accepts valid format only (2022-01-01).',
            'inclusions.*.end_date.required' => 'End date is required.',
            'inclusions.*.end_date.date' => 'End date accepts valid format only (2022-01-01).',
            'inclusions.*.end_date.date_format' => 'End date accepts valid format only (2022-01-01).',
            'inclusions.*.end_date.after' => 'End date accepts after end date.',
            'inclusions.*.name.required' => 'Service is required.',
            'inclusions.*.amount.required' => 'Amount of service is required.',
            'inclusions.*.amount.numeric' => 'Amount of service accepts numeric value only.',
            'inclusions.*.discount.required' => 'Discount is required.',
            'inclusions.*.discount.min' => 'Discount accepts minimum of 0 only.',
            'inclusions.*.tax.required' => 'Tax amount is required.',
            'inclusions.*.tax.min' => 'Tax amount accepts minimum of 0 only.',

        ];
    }
}
