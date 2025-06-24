<?php

namespace App\Http\Requests\Administration\Barangay;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class UpdateCaseSettingConciliatorRequest extends Request
{
    public function authorize()
    {
        return Auth::user()->account->account_type_id == 1;
    }

    public function rules()
    {
        return [
            'conciliator.*.name' => 'required',
            // 'conciliator.*.keyword' => 'required',
            'conciliator.*.path' => 'required',

            'conciliator.*.view.index' => 'required',
            'conciliator.*.view.header' => 'required',
            'conciliator.*.view.content' => 'required',
            'conciliator.*.view.footer' => 'required',

            'conciliator.*.header.title' => 'required',
            'conciliator.*.header.border' => 'nullable',

            'conciliator.*.content.title' => 'required',
            'conciliator.*.content.subtitle' => 'nullable',

            'conciliator.*.approval.left.label' => 'nullable',
            'conciliator.*.approval.left.name' => 'nullable',
            'conciliator.*.approval.left.position' => 'nullable',

            'conciliator.*.approval.right.label' => 'nullable',
            'conciliator.*.approval.right.name' => 'nullable',
            'conciliator.*.approval.right.position' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'conciliator.*.name.required' => 'Name of document is required.',
            // 'conciliator.*.keyword.required' => 'Keyword is required.',
            'conciliator.*.path.required' => 'File path is required.',

            'conciliator.*.view.index.required' => 'File index is required.',
            'conciliator.*.view.header.required' => 'File header is required.',
            'conciliator.*.view.content.required' => 'File content is required.',
            'conciliator.*.view.footer.required' => 'File footer is required.',

            'conciliator.*.header.title.required' => 'Header title is required.',

            'conciliator.*.content.title.required' => 'Content title is required.',
        ];
    }
}
