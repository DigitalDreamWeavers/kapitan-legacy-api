<?php

namespace App\Http\Requests\Administration\Invoice;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class GenerateInvoicesRequest extends Request
{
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
            'barangayCodes' => 'required|array',
            'invoice_date' => 'required|date|date_format:Y-m-d',
            'invoice_due_date' => 'required|date|date_format:Y-m-d|after_or_equal:invoice_date',
            'start_date' => 'required|date|date_format:Y-m-d',
            'end_date' => 'required|date|date_format:Y-m-d|after_or_equal:start_date',
        ];
    }

    public function messages()
    {
        return [
            'barangayCodes.required' => 'Please select a barangay.',
            'barangayCodes.array' => 'Barangay accepts list values.',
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
        ];
    }
}
