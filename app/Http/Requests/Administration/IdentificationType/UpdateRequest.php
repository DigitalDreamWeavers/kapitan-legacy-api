<?php

namespace App\Http\Requests\Administration\IdentificationType;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Slug;

class UpdateRequest extends Request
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
        $code = $this->route('code');

        $model = Slug::findCodeOrDie($code);
        
        $identificationType = $model->slug;

        return [
            'constituent_type_id' => 'required|in:1,2,3,4',
            'name' => 'required|unique:document_types,name,'.$identificationType->id,
            'description' => 'nullable',
            'view' => 'required',
            'content.title' => 'required',
            'content.salutation' => 'nullable',
            'content.body' => 'required',
            'options.with_barangay_id' => 'required|in:0,1',
            'options.with_control_no' => 'required|in:0,1',
            'options.with_qr_code' => 'required|in:0,1',
            'options.with_res_cert_no' => 'required|in:0,1',
            'options.with_or_no' => 'required|in:0,1',
            'options.with_ctc_no' => 'required|in:0,1',
            'options.with_ctc_date' => 'required|in:0,1',
            'options.with_issuance_date' => 'required|in:0,1',
            'options.with_expiration_date' => 'required|in:0,1',
            'options.with_applicant_photo' => 'required|in:0,1',
            'options.with_left_thumbmark' => 'required|in:0,1',
            'options.with_right_thumbmark' => 'required|in:0,1',
            'options.with_left_approval' => 'required|in:0,1',
            'options.with_right_approval' => 'required|in:0,1',
            'options.with_left_approval_signature' => 'required|in:0,1',
            'options.with_right_approval_signature' => 'required|in:0,1',
        ];
    }

    public function messages()
    {
        return [
            'constituent_type_id.required' => 'Type of constituent is required.',
            'constituent_type_id.in' => 'Type of constituent accepts valid values only.',
            'name.required' => 'Name of document is required.',
            'name.unique' => 'Name of document already exists.',
            'view.required' => 'View of document is required.',
            'content.title.required' => 'Title is required.',
            'content.salutation.required' => 'Salutation is required.',
            'content.body.required' => 'Body is required.',
            'content.tagline.required' => 'Tagline is required.',
            'options.with_barangay_id.required' => 'Document setting is required.',
            'options.with_barangay_id.in' => 'Document setting accepts valid value only.',
            'options.with_control_no.required' => 'Document setting is required.',
            'options.with_control_no.in' => 'Document setting accepts valid value only.',
            'options.with_qr_code.required' => 'Document setting is required.',
            'options.with_qr_code.in' => 'Document setting accepts valid value only.',
            'options.with_res_cert_no.required' => 'Document setting is required.',
            'options.with_res_cert_no.in' => 'Document setting accepts valid value only.',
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
            'options.with_applicant_photo.required' => 'Document setting is required.',
            'options.with_applicant_photo.in' => 'Document setting accepts valid value only.',
            'options.with_left_thumbmark.required' => 'Document setting is required.',
            'options.with_left_thumbmark.in' => 'Document setting accepts valid value only.',
            'options.with_right_thumbmark.required' => 'Document setting is required.',
            'options.with_right_thumbmark.in' => 'Document setting accepts valid value only.',
            'options.with_left_approval.required' => 'Left approval is required.',
            'options.with_left_approval.in' => 'Left approval accepts valid value only.',
            'options.with_right_approval.required' => 'Right approval is required.',
            'options.with_right_approval.in' => 'Right approval accepts valid value only.',
            'options.with_left_approval.required' => 'Left approval signature is required.',
            'options.with_left_approval.in' => 'Left approval signature accepts valid value only.',
            'options.with_right_approval.required' => 'Right approval signature is required.',
            'options.with_right_approval.in' => 'Right approval signature accepts valid value only.',
        ];
    }
}
