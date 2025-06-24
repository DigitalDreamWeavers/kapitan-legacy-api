<?php

namespace App\Http\Requests\Administration\CaseType;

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
        
        $caseType = $model->slug;

        return [
            'case_level' => 'required|in:MEDIATION,CONCILIATION,CFA',
            'name' => 'required|unique:case_types,name,'.$caseType->id,
            'description' => 'nullable',
            'view' => 'required',
            'content.title' => 'required',
            'content.salutation' => 'nullable',
            'content.body' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'case_level.required' => 'Case level is required.',
            'case_level.in' => 'Case level accepts valid values only.',
            'name.required' => 'Name of document is required.',
            'name.unique' => 'Name of document already exists.',
            'view.required' => 'View of document is required.',
            'content.title.required' => 'Title is required.',
            'content.salutation.required' => 'Salutation is required.',
            'content.body.required' => 'Body is required.',
        ];
    }
}
