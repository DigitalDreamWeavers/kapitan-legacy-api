<?php

namespace App\Http\Requests\App\LuponCase;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Factory as ValidationFactory;

class StoreRequest extends Request
{
    public function __construct(ValidationFactory $validationFactory)
    {
        $validationFactory->extend('complainant_valid_number', function($attribute, $value, $parameters, $validator)
		{
			$data = $validator->getData();

			return ($data['complainant_mobile_no'][0] == '0' && $data['complainant_mobile_no'][1] == '9' && strlen($data['complainant_mobile_no']) == 11);
		});

        $validationFactory->extend('respondent_valid_number', function($attribute, $value, $parameters, $validator)
		{
			$data = $validator->getData();

			return ($data['respondent_mobile_no'][0] == '0' && $data['respondent_mobile_no'][1] == '9' && strlen($data['respondent_mobile_no']) == 11);
		});
    }

    public function rules()
    {
        return [
            'barangayCode' => 'required|exists:slugs,code',
            'case_filed_date' => 'required|date|date_format:Y-m-d',
            'case_type' => 'required',
            'case_level' => 'required',
            'nature_of_case' => 'required',
            // 'case_status' => 'required|in:1,2,3,4,5',
            
            'complainant_type' => 'required|in:1,2',
            'complainant_group_name' => 'required_if:complainant_type,2',
            'complainant_first_name' => 'required_if:complainant_type,1',
            'complainant_middle_name' => 'nullable',
            'complainant_last_name' => 'required_if:complainant_type,1',
            'complainant_address' => 'required',
            'complainant_mobile_no' => 'required|complainant_valid_number',

            'respondent_type' => 'required|in:1,2',
            'respondent_group_name' => 'required_if:respondent_type,2',
            'respondent_first_name' => 'required_if:respondent_type,1',
            'respondent_middle_name' => 'nullable',
            'respondent_last_name' => 'required_if:respondent_type,1',
            'respondent_address' => 'nullable',
            'respondent_mobile_no' => 'nullable|respondent_valid_number',
        ];
    }

    public function messages()
    {
        return [
            'barangayCode.required' => 'Barangay is required.',
            'barangayCode.exists' => 'Selected barangay does not exists.',

            'case_filed_date.required' => 'Date of filing is required.',
            'case_filed_date.date' => 'Date of filing must be a valid date (2020-01-01)',
            'case_filed_date.date_format' => 'Date of filing must be a valid date (2020-01-01)',

            'case_type.required' => 'Case For is required.',
            'case_level.required' => 'Level of case is required.',
            'nature_of_case.required' => 'Nature of case is required.',
            // 'case_status.required' => 'Status of case is required.',

            'complainant_type.required' => 'Type of complainant is required.',
            'complainant_type.in' => 'Type of complainant accepts valid value only.',
            'complainant_group_name.required_if' => 'Names are required.',
            'complainant_first_name.required_if' => 'First name is required.',
            'complainant_last_name.required_if' => 'Last name is required.',
            'complainant_address.required' => 'Address is required.',
            'complainant_mobile_no.required' => 'Mobile no. is required.',
            'complainant_mobile_no.valid_number' => 'Mobile no. accepts valid format (09227503074)',

            'respondent_type.required' => 'Type of respondent is required.',
            'respondent_type.in' => 'Type of respondent accepts valid value only.',
            'respondent_group_name.required_if' => 'Names are required.',
            'respondent_first_name.required_if' => 'First name is required.',
            'respondent_last_name.required_if' => 'Last name is required.',
        ];
    }
}
