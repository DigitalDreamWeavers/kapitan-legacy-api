<?php

namespace App\Http\Requests\Administration\Invoice;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class StoreAttachmentRequest extends Request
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
        return [
            'attachment_type' => 'required|in:1,2',
            'name' => 'required',
            'description' => 'nullable',
            'file' => 'required|mimes:jpeg,png|max:5096'
        ];
    }

    public function messages()
    {
        return [
            'attachment_type.required' => 'Type of attachment is required.',
            'attachment_type.in' => 'Type of attachment accepts valid value only.',
            'name.required' => 'Name is required.',
            'file.required' => 'File is required.',
            'file.max' => 'File accepts maximum size of 2MB only',
            'file.mimes' => 'File accepts jpeg and png format only'
        ];
    }
}
