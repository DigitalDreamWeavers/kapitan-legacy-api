<?php

namespace App\Http\Requests\App\LuponCase;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Factory as ValidationFactory;

class UpdateRequest extends Request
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

            'action_taken' => 'nullable',
            'status_of_compliance' => 'nullable',
            'remarks' => 'nullable',
            'initial_confrontation_date' => 'nullable|date|date_format:Y-m-d|after_or_equal:case_filed_date',
            'settlement_or_award_date' => 'nullable|date|date_format:Y-m-d|after_or_equal:case_filed_date',
            'execution_of_settlement_or_award_date' => 'nullable|date|date_format:Y-m-d|after_or_equal:case_filed_date',
            // 'nature_of_case' => 'nullable',
            'main_point_of_agreement' => 'nullable',
            'summary_of_proceedings' => 'nullable',
            'amicable_settlement' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'case_filed_date.required' => 'Date of filing is required.',
            'case_filed_date.date' => 'Date of filing must be a valid date (2020-01-01)',
            'case_filed_date.date_format' => 'Date of filing must be a valid date (2020-01-01)',

            'case_type.required' => 'Case For is required.',
            'case_level.required' => 'Level of case is required.',
            'nature_of_case.required' => 'Nature of case is required.',
            // 'case_status.required' => 'Status of case is required.',

            'complainant_type.required' => 'Type of complainant is required.',
            'complainant_type.in' => 'Type of complainant accepts valid value only.',
            'complainant_group_name.required_if' => 'Complainant name is required.',
            'complainant_first_name.required_if' => 'First name is required.',
            'complainant_last_name.required_if' => 'Last name is required.',
            'complainant_address.required' => 'Address is required.',
            'complainant_mobile_no.required' => 'Mobile no. is required.',
            'complainant_mobile_no.valid_number' => 'Mobile no. accepts valid format (09227503074)',

            'respondent_type.required' => 'Type of respondent is required.',
            'respondent_type.in' => 'Type of respondent accepts valid value only.',
            'respondent_group_name.required_if' => 'Respondent name is required.',
            'respondent_first_name.required_if' => 'First name is required.',
            'respondent_last_name.required_if' => 'Last name is required.',
            'respondent_address.required' => 'Address is required.',
            'respondent_mobile_no.required' => 'Mobile no. is required.',
            'respondent_mobile_no.valid_number' => 'Mobile no. accepts valid format (09227503074)',

            'initial_confrontation_date.required' => 'Date of initial confrontation is required.',
            'initial_confrontation_date.date' => 'Date of initial confrontation must be a valid date (2020-01-01)',
            'initial_confrontation_date.date_format' => 'Date of initial confrontation  must be a valid date (2020-01-01)',
            'initial_confrontation_date.after_or_equal' => 'Date of initial confrontation accepts the day or after of filing case.',

            'settlement_or_award_date.required' => 'Date of settlement or award is required.',
            'settlement_or_award_date.date' => 'Date of settlement or award must be a valid date (2020-01-01)',
            'settlement_or_award_date.date_format' => 'Date of settlement or award must be a valid date (2020-01-01)',
            'settlement_or_award_date.after_or_equal' => 'Date of settlement or award accepts the day or after filing of case.',

            'execution_of_settlement_or_award_date.required' => 'Date of settlement or award is required.',
            'execution_of_settlement_or_award_date.date' => 'Date of settlement or award must be a valid date (2020-01-01)',
            'execution_of_settlement_or_award_date.date_format' => 'Date of settlement or award must be a valid date (2020-01-01)',
            'execution_of_settlement_or_award_date.after_or_equal' => 'Date of execution of settlement or award accepts the day or after filing of case.',
        ];
    }
}
