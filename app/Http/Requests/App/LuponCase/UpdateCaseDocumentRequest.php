<?php

namespace App\Http\Requests\App\LuponCase;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class UpdateCaseDocumentRequest extends Request
{
    public function rules()
    {
        return [
            'view.index' => 'required',
            'view.header' => 'required',
            'view.content' => 'required',
            'view.footer' => 'required',

            'options.show_punong_barangay' => 'required|in:0,1',
            'options.show_barangay_secretary' => 'required|in:0,1',
            'options.show_lupon_chairman' => 'required|in:0,1',
            'options.show_lupon_secretary' => 'required|in:0,1',
            'options.show_pangkat_chairman' => 'required|in:0,1',
            'options.show_pangkat_secretary' => 'required|in:0,1',
            'options.show_pangkat_member' => 'required|in:0,1',
            'options.show_warrant_officer' => 'required|in:0,1',

            'inputs' => 'nullable|array',
            'tables' => 'nullable|array',

            'committees.punong_barangay_name' => 'required_if:options.show_punong_barangay,1',
            'committees.punong_barangay_position' => 'required_if:options.show_punong_barangay,1',
            'committees.barangay_secretary_name' => 'required_if:options.show_barangay_secretary,1',
            'committees.barangay_secretary_position' => 'required_if:options.show_barangay_secretary,1',
            'committees.lupon_chairman_name' => 'required_if:options.show_lupon_chairman,1',
            'committees.lupon_chairman_position' => 'required_if:options.show_lupon_chairman,1',
            'committees.lupon_secretary_name' => 'required_if:options.show_lupon_secretary,1',
            'committees.lupon_secretary_position' => 'required_if:options.show_lupon_secretary,1',
            'committees.pangkat_chairman_name' => 'required_if:options.show_pangkat_chairman,1',
            'committees.pangkat_chairman_position' => 'required_if:options.show_pangkat_chairman,1',
            'committees.pangkat_secretary_name' => 'required_if:options.show_pangkat_secretary,1',
            'committees.pangkat_secretary_position' => 'required_if:options.show_pangkat_secretary,1',
            'committees.pangkat_member_name' => 'required_if:options.show_pangkat_member,1',
            'committees.pangkat_member_position' => 'required_if:options.show_pangkat_member,1',
            'committees.warrant_officer_name' => 'required_if:options.show_warrant_officer,1',
            'committees.warrant_officer_position' => 'required_if:options.show_warrant_officer,1',

        ];
    }

    public function messages()
    {
        return [
            'view.index.required' => 'Document file is required.', 
            'view.header.required' => 'Document header file is required.', 
            'view.content.required' => 'Document content file is required.', 
            'view.footer.required' => 'Document content file is required.',

            'options.show_punong_barangay.required' => 'Option is required.',
            'options.show_punong_barangay.in' => 'Option accepts valid value only.',
            'options.show_barangay_secretary.required' => 'Option is required.',
            'options.show_barangay_secretary.in' => 'Option accepts valid value only.',
            'options.show_lupon_chairman.required' => 'Option is required.',
            'options.show_lupon_chairman.in' => 'Option accepts valid value only.',
            'options.show_lupon_secretary.required' => 'Option is required.',
            'options.show_lupon_secretary.in' => 'Option accepts valid value only.',
            'options.show_pangkat_chairman.required' => 'Option is required.',
            'options.show_pangkat_chairman.in' => 'Option accepts valid value only.',
            'options.show_pangkat_secretary.required' => 'Option is required.',
            'options.show_pangkat_secretary.in' => 'Option accepts valid value only.',
            'options.show_pangkat_member.required' => 'Option is required.',
            'options.show_pangkat_member.in' => 'Option accepts valid value only.',
            'options.show_warrant_officer.required' => 'Option is required.',
            'options.show_warrant_officer.in' => 'Option accepts valid value only.',

            'committees.punong_barangay_name.required_if' => 'Name is required.',
            'committees.punong_barangay_position.required_if' => 'Position is required.',
            'committees.barangay_secretary_name.required_if' => 'Name is required.',
            'committees.barangay_secretary_position.required_if' => 'Position is required.',
            'committees.lupon_chairman_name.required_if' => 'Name is required.',
            'committees.lupon_chairman_position.required_if' => 'Position is required.',
            'committees.lupon_secretary_name.required_if' => 'Name is required.',
            'committees.lupon_secretary_position.required_if' => 'Position is required.',
            'committees.pangkat_chairman_name.required_if' => 'Name is required.',
            'committees.pangkat_chairman_position.required_if' => 'Position is required.',
            'committees.pangkat_secretary_name.required_if' => 'Name is required.',
            'committees.pangkat_secretary_position.required_if' => 'Position is required.',
            'committees.pangkat_member_name.required_if' => 'Name is required.',
            'committees.pangkat_member_position.required_if' => 'Position is required.',
            'committees.warrant_officer_name.required_if' => 'Name is required.',
            'committees.warrant_officer_position.required_if' => 'Position is required.',
        ];
    }
}
