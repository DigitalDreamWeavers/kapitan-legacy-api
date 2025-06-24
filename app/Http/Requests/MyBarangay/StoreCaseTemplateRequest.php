<?php

namespace App\Http\Requests\MyBarangay;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Factory as ValidationFactory;

use App\Models\Slug;

class StoreCaseTemplateRequest extends Request
{
    public function authorize()
    {
        return Auth::user()->account->account_type_id == 2;
    }

    public function __construct(ValidationFactory $validationFactory)
    {
        $validationFactory->extend('unique_name', function($attribute, $value, $parameters, $validator)
        {
            $data = $validator->getData();

            $barangay = Auth::user()->barangay();

            $checking = $barangay->caseTemplates()
                                ->where('case_level', $data['case_level'])
                                ->where('name', $data['name'])
                                ->first();

            if($checking) return false;

            return true;
        });
    }

    public function rules()
    {
        return [
            'case_level' => 'required|in:MEDIATION,CONCILIATION,CFA',
            'name' => 'required|unique_name',
            'description' => 'nullable',
            'view.index' => 'required',
            'view.header' => 'required',
            'view.content' => 'required',
            'content.title' => 'required',
            'content.subtitle' => 'nullable',
            'content.body' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'case_level.required' => 'Case level is required.',
            'case_level.in' => 'Case level accepts valid values only.',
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
        ];
    }
}
