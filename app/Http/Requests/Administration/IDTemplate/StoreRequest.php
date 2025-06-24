<?php

namespace App\Http\Requests\Administration\IDTemplate;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Factory as ValidationFactory;

use App\Models\Slug;

class StoreRequest extends Request
{
    public function authorize()
    {
        return Auth::user()->account->account_type_id == 1;
    }

    public function __construct(ValidationFactory $validationFactory)
    {
        $validationFactory->extend('unique_name', function($attribute, $value, $parameters, $validator)
        {
            $data = $validator->getData();

            $barangaySlug = Slug::findCodeOrDie($data['barangayCode']);
            $barangay = $barangaySlug->slug;

            $checking = $barangay->identificationTemplates()->where('name', $data['name'])->first();

            if($checking) return false;

            return true;
        });
    }

    public function rules()
    {
        return [
            'barangayCode' => 'required|exists:slugs,code',
            'constituent_type_id' => 'required|in:1,2,3,4',
            'name' => 'required|unique_name',
            'description' => 'nullable',
            'view.index' => 'required',
            'view.header' => 'required',
            'view.front' => 'required',
            'view.back' => 'required',
            'content.title' => 'required',
            'content.salutation' => 'nullable',
            'content.body' => 'nullable',
            'options.with_barangay_id' => 'required|in:0,1',
            'options.with_control_no' => 'required|in:0,1',
            'options.with_res_cert_no' => 'required|in:0,1',
            'options.with_or_no' => 'required|in:0,1',
            'options.with_ctc_no' => 'required|in:0,1',
            'options.with_ctc_date' => 'required|in:0,1',
            'options.with_issuance_date' => 'required|in:0,1',
            'options.with_expiration_date' => 'required|in:0,1',
            'options.with_applicant_photo' => 'required|in:0,1',
            'options.with_applicant_signature' => 'required|in:0,1',
            'options.with_left_thumbmark' => 'required|in:0,1',
            'options.with_right_thumbmark' => 'required|in:0,1',
            'options.with_left_approval' => 'required|in:0,1',
            'options.with_right_approval' => 'required|in:0,1',
            'approvals.left_approval.label' => 'nullable',
            'approvals.left_approval.name' => 'nullable',
            'approvals.left_approval.position' => 'nullable',
            'approvals.right_approval.label' => 'nullable',
            'approvals.right_approval.name' => 'nullable',
            'approvals.right_approval.position' => 'nullable',
            'left_signature' => 'nullable',
            'right_signature' => 'nullable',
            'registered_domain' => 'required|in:1,2'
        ];
    }

    public function messages()
    {
        return [
            'barangayCode.required' => 'Please select a barangay.',
            'barangayCode.exists' => 'Selected barangay does not exists.',
            'constituent_type_id.required' => 'Type of constituent is required.',
            'constituent_type_id.in' => 'Type of constituent accepts valid values only.',
            'name.required' => 'Name of document is required.',
            'name.unique_name' => 'Name of document already exists.',
            'view.index.required' => 'View of document is required.',
            'view.header.required' => 'View of document is required.',
            'view.sidebar.required' => 'View of document is required.',
            'view.content.required' => 'View of document is required.',
            'view.footer.required' => 'View of document is required.',
            'content.title.required' => 'Title is required.',
            'content.salutation.required' => 'Salutation is required.',
            'content.body.required' => 'Body is required.',
            'options.with_barangay_id.required' => 'Document setting is required.',
            'options.with_barangay_id.in' => 'Document setting accepts valid value only.',
            'options.with_control_no.required' => 'Document setting is required.',
            'options.with_control_no.in' => 'Document setting accepts valid value only.',
            'options.with_res_cert_no.required' => 'Applicant setting is required.',
            'options.with_res_cert_no.in' => 'Applicant setting accepts valid value only.',
            'options.with_or_no.required' => 'Document setting is required.',
            'options.with_or_no.in' => 'Document setting accepts valid value only.',
            'options.with_ctc_no.required' => 'Document setting is required.',
            'options.with_ctc_no.in' => 'Document setting accepts valid value only.',
            'options.with_ctc_date.required' => 'Document setting is required.',
            'options.with_ctc_date.in' => 'Document setting accepts valid value only.',
            'options.with_issuance_date.required' => 'Document setting is required.',
            'options.with_issuance_date.in' => 'Document setting accepts valid value only.',
            'options.with_expiration_date.required' => 'Document setting is required.',
            'options.with_expiration_date.in' => 'Document setting accepts valid value only.',
            'options.with_applicant_photo.required' => 'Applicant setting is required.',
            'options.with_applicant_photo.in' => 'Applicant setting accepts valid value only.',
            'options.with_applicant_signature.required' => 'Applicant signature is required.',
            'options.with_applicant_signature.in' => 'Applicant signature accepts valid value only.',
            'options.with_left_thumbmark.required' => 'Applicant setting is required.',
            'options.with_left_thumbmark.in' => 'Applicant setting accepts valid value only.',
            'options.with_right_thumbmark.required' => 'Applicant setting is required.',
            'options.with_right_thumbmark.in' => 'Applicant setting accepts valid value only.',
            'options.with_left_approval.required' => 'Left approval is required.',
            'options.with_left_approval.in' => 'Left approval accepts valid value only.',
            'options.with_right_approval.required' => 'Right approval is required.',
            'options.with_right_approval.in' => 'Right approval accepts valid value only.',
            'inputs.array' => 'Word or phrase inputs accepts array format only.',
            'tables.array' => 'Tableinputs accepts array format only.',
            'registered_domain.required' => 'Registered domain is required.',
            'registered_domain.in' => 'Registered domain accepts valid value only.',
        ];
    }
}
