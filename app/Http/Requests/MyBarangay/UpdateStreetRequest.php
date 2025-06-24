<?php

namespace App\Http\Requests\MyBarangay;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class UpdateStreetRequest extends Request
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
            'name.required' => 'Name of purok/sitio is required.',
            'name.unique_name' => 'Name of purok/sitio already exists.',

        ];
    }
}
