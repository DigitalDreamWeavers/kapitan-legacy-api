<?php

namespace App\Http\Requests\MyBarangay;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class UpdateBusinessTypeRequest extends Request
{
    public function rules()
    {
        return [
            'name' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Name of business type is required.',
            'name.unique_name' => 'Name of business type already exists.',

        ];
    }
}
