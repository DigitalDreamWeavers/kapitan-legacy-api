<?php

namespace App\Http\Requests\Administration\Barangay;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class UpdateCaseSettingMediatorRequest extends Request
{
    public function authorize()
    {
        return Auth::user()->account->account_type_id == 1;
    }

    public function rules()
    {
        return [
            'mediator.*.name' => 'required',
            // 'mediator.*.keyword' => 'required',
            'mediator.*.path' => 'required',

            'mediator.*.view.index' => 'required',
            'mediator.*.view.header' => 'required',
            'mediator.*.view.content' => 'required',
            'mediator.*.view.footer' => 'required',

            'mediator.*.header.title' => 'required',
            'mediator.*.header.border' => 'nullable',

            'mediator.*.content.title' => 'required',
            'mediator.*.content.subtitle' => 'nullable',

            'mediator.*.approval.left.label' => 'nullable',
            'mediator.*.approval.left.name' => 'nullable',
            'mediator.*.approval.left.position' => 'nullable',

            'mediator.*.approval.right.label' => 'nullable',
            'mediator.*.approval.right.name' => 'nullable',
            'mediator.*.approval.right.position' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'mediator.*.name.required' => 'Name of document is required.',
            // 'mediator.*.keyword.required' => 'Keyword is required.',
            'mediator.*.path.required' => 'File path is required.',

            'mediator.*.view.index.required' => 'File index is required.',
            'mediator.*.view.header.required' => 'File header is required.',
            'mediator.*.view.content.required' => 'File content is required.',
            'mediator.*.view.footer.required' => 'File footer is required.',

            'mediator.*.header.title.required' => 'Header title is required.',

            'mediator.*.content.title.required' => 'Content title is required.',
        ];
    }
}
