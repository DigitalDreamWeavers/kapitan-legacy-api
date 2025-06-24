<?php

namespace App\Http\Requests\Administration\Barangay;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class UpdateCaseSettingReportRequest extends Request
{
    public function authorize()
    {
        return Auth::user()->account->account_type_id == 1;
    }

    public function rules()
    {
        return [
            'report.*.name' => 'required',
            // 'report.*.keyword' => 'required',
            'report.*.path' => 'required',

            'report.*.view.index' => 'required',
            'report.*.view.header' => 'required',
            'report.*.view.content' => 'required',
            'report.*.view.footer' => 'required',

            'report.*.header.title' => 'required',
            'report.*.header.border' => 'nullable',

            'report.*.content.title' => 'required',
            'report.*.content.subtitle' => 'nullable',

            'report.*.approval.left.label' => 'nullable',
            'report.*.approval.left.name' => 'nullable',
            'report.*.approval.left.position' => 'nullable',

            'report.*.approval.right.label' => 'nullable',
            'report.*.approval.right.name' => 'nullable',
            'report.*.approval.right.position' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'report.*.name.required' => 'Name of document is required.',
            // 'report.*.keyword.required' => 'Keyword is required.',
            'report.*.path.required' => 'File path is required.',

            'report.*.view.index.required' => 'File index is required.',
            'report.*.view.header.required' => 'File header is required.',
            'report.*.view.content.required' => 'File content is required.',
            'report.*.view.footer.required' => 'File footer is required.',

            'report.*.header.title.required' => 'Header title is required.',

            'report.*.content.title.required' => 'Content title is required.',
        ];
    }
}
