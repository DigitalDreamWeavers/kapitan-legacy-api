<?php

namespace App\Http\Requests\Administration\Barangay;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class UpdateCaseSettingCbaRequest extends Request
{
    public function authorize()
    {
        return Auth::user()->account->account_type_id == 1;
    }

    public function rules()
    {
        return [
            'cba.*.name' => 'required',
            // 'cba.*.keyword' => 'required',
            'cba.*.path' => 'required',

            'cba.*.view.index' => 'required',
            'cba.*.view.header' => 'required',
            'cba.*.view.content' => 'required',
            'cba.*.view.footer' => 'required',

            'cba.*.header.title' => 'required',
            'cba.*.header.border' => 'nullable',

            'cba.*.content.title' => 'required',
            'cba.*.content.subtitle' => 'nullable',

            'cba.*.approval.left.label' => 'nullable',
            'cba.*.approval.left.name' => 'nullable',
            'cba.*.approval.left.position' => 'nullable',

            'cba.*.approval.right.label' => 'nullable',
            'cba.*.approval.right.name' => 'nullable',
            'cba.*.approval.right.position' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'cba.*.name.required' => 'Name of document is required.',
            // 'cba.*.keyword.required' => 'Keyword is required.',
            'cba.*.path.required' => 'File path is required.',

            'cba.*.view.index.required' => 'File index is required.',
            'cba.*.view.header.required' => 'File header is required.',
            'cba.*.view.content.required' => 'File content is required.',
            'cba.*.view.footer.required' => 'File footer is required.',

            'cba.*.header.title.required' => 'Header title is required.',

            'cba.*.content.title.required' => 'Content title is required.',
        ];
    }
}
