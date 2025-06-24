<?php

namespace App\Http\Requests\MyBarangay\Mobile;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class UpdateSmsCreditMessageRequest extends Request
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'message' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'message.required' => 'Message is required.',
        ];
    }
}
