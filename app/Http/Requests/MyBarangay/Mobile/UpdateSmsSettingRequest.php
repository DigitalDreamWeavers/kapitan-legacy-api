<?php

namespace App\Http\Requests\MyBarangay\Mobile;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class UpdateSmsSettingRequest extends Request
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'header_name' => 'required',
            'footer_name' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'header_name.required' => 'Header message is required.',
            'footer_name.required' => 'Footer message is required.',
        ];
    }
}
