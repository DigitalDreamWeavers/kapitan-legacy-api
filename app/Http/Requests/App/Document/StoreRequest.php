<?php

namespace App\Http\Requests\App\Document;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class StoreRequest extends Request
{
    public function rules()
    {
        return [
            'barangayCode' => 'required|exists:slugs,code',
            'constituentCode' => 'required_unless:constituent_type_id,1|nullable|exists:slugs,code',
            'templateCode' => 'required|exists:slugs,code',
            'constituent_type_id' => 'required|in:1,2,3,4',

            'view.header' => 'required',
            'view.sidebar' => 'required',
            'view.content' => 'required',
            'view.footer' => 'required',

            'content.title' => 'required',
            'content.salutation' => 'nullable',
            'content.body' => 'required',

            'content.barangay_id' => 'required_if:options.with_barangay_id,1',
            // 'content.control_no' => 'required_if:options.with_control_no,1',
            'content.or_no' => 'required_if:options.with_or_no,1',
            'content.issuance_date' => 'required_if:options.with_issuance_date,1',
            'content.expiration_date' => 'required_if:options.with_expiration_date,1',

            'content.res_cert_no' => 'required_if:options.with_res_cert_no,1',
            'content.ctc_no' => 'required_if:options.with_ctc_no,1',
            'content.ctc_date' => 'required_if:options.with_ctc_date,1',

            'options.with_barangay_id' => 'required|in:0,1',
            'options.with_control_no' => 'required|in:0,1',
            'options.with_qr_code' => 'required|in:0,1',
            'options.with_or_no' => 'required|in:0,1',
            'options.with_issuance_date' => 'required|in:0,1',
            'options.with_expiration_date' => 'required|in:0,1',

            'options.with_res_cert_no' => 'required|in:0,1',
            'options.with_ctc_no' => 'required|in:0,1',
            'options.with_ctc_date' => 'required|in:0,1',
            'options.with_applicant_photo' => 'required|in:0,1',
            'options.with_applicant_signature' => 'required|in:0,1',
            'options.with_left_thumbmark' => 'required|in:0,1',
            'options.with_right_thumbmark' => 'required|in:0,1',

            'options.with_left_approval' => 'required|in:0,1',
            'options.with_right_approval' => 'required|in:0,1',

            'inputs' => 'nullable|array',
            'tables' => 'nullable|array',

            'approvals.left_approval.label' => 'required_if:options.with_left_approval,1',
            'approvals.left_approval.name' => 'required_if:options.with_left_approval,1',
            'approvals.left_approval.position' => 'required_if:options.with_left_approval,1',
            'approvals.right_approval.label' => 'required_if:options.with_right_approval,1',
            'approvals.right_approval.name' => 'required_if:options.with_right_approval,1',
            'approvals.right_approval.position' => 'required_if:options.with_right_approval,1',
        ];
    }

    public function messages()
    {
        return [
            'barangayCode.required' => 'Barangay is required.',
            'barangayCode.exists' => 'Selected barangay does not exists.',
            'constituentCode.required_unless' => 'Constituent is required.',
            'constituentCode.exists' => 'Selected constituent does not exists.',
            'templateCode.required' => 'Template is required.',
            'templateCode.exists' => 'Selected teemplate does not exists.',
            'constituent_type_id.required' => 'Type of constituent is required.',
            'constituent_type_id.in' => 'Type of constituent accepts valid values only.',

            'view.header.required' => 'View header of document is required.',
            'view.sidebar.required' => 'View sidebar of document is required.',
            'view.content.required' => 'View content of document is required.',
            'view.footer.required' => 'View footer of document is required.',

            'content.title.required' => 'Title is required.',
            'content.salutation.required' => 'Salutation is required.',
            'content.body.required' => 'Body is required.',

            'content.barangay_id.required_if' => 'Barangay ID is required.',
            'content.control_no.required_if' => 'Document no. is required.',
            'content.or_no.required_if' => 'OR no. is required.',
            'content.issuance_date.required_if' => 'Date of issuance is required.',
            'content.expiration_date.required_if' => 'Date of expiration is required.',

            'content.res_cert_no.required_if' => 'Resident cert. no. is required.',
            'content.ctc_no.required_if' => 'CTC no. is required.',
            'content.ctc_date.required_if' => 'CTC date is required.',

            'options.with_barangay_id.required' => 'Document setting is required.',
            'options.with_barangay_id.in' => 'Document setting accepts valid value only.',
            'options.with_control_no.required' => 'Document setting is required.',
            'options.with_control_no.in' => 'Document setting accepts valid value only.',
            'options.with_qr_code.required' => 'Document setting is required.',
            'options.with_qr_code.in' => 'Document setting accepts valid value only.',
            'options.with_or_no.required' => 'Document setting is required.',
            'options.with_or_no.in' => 'Document setting accepts valid value only.',
            'options.with_issuance_date.required' => 'Document setting is required.',
            'options.with_issuance_date.in' => 'Document setting accepts valid value only.',
            'options.with_expiration_date.required' => 'Document setting is required.',
            'options.with_expiration_date.in' => 'Document setting accepts valid value only.',

            'options.with_res_cert_no.required' => 'Applicant setting is required.',
            'options.with_res_cert_no.in' => 'Applicant setting accepts valid value only.',
            'options.with_ctc_no.required' => 'Document setting is required.',
            'options.with_ctc_no.in' => 'Document setting accepts valid value only.',
            'options.with_ctc_date.required' => 'Document setting is required.',
            'options.with_ctc_date.in' => 'Document setting accepts valid value only.',

            'options.with_applicant_photo.required' => 'Applicant setting is required.',
            'options.with_applicant_photo.in' => 'Applicant setting accepts valid value only.',
            'options.with_applicant_signature.required' => 'Applicant signature is required.',
            'options.with_applicant_signature.in' => 'Applicant signature accepts valid value only.',
            'options.with_left_thumbmark.required' => 'Applicant setting is required.',
            'options.with_left_thumbmark.in' => 'Applicant setting accepts valid value only.',
            'options.with_right_thumbmark.required' => 'Applicant setting is required.',
            'options.with_right_thumbmark.in' => 'Applicant setting accepts valid value only.',

            'options.with_left_approval.required' => 'Attested by approval is required.',
            'options.with_left_approval.in' => 'Attested by approval accepts valid value only.',
            'options.with_right_approval.required' => 'Approved by approval is required.',
            'options.with_right_approval.in' => 'Approved by approval accepts valid value only.',
            'inputs.array' => 'Word or phrase inputs accepts array format only.',
            'tables.array' => 'Table inputs accepts array format only.',

            'approvals.left_approval.label.required_if' => 'Approval label is required.',
            'approvals.left_approval.name.required_if' => 'Name is required.',
            'approvals.left_approval.position.required_if' => 'Position is required.',

            'approvals.right_approval.label.required_if' => 'Approval label is required.',
            'approvals.right_approval.name.required_if' => 'Name is required.',
            'approvals.right_approval.position.required_if' => 'Position is required.',
        ];
    }
}
