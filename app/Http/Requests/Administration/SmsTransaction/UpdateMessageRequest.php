<?php

namespace App\Http\Requests\Administration\SmsTransaction;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class UpdateMessageRequest extends Request
{
    public function authorize()
    {
        return Auth::user()->account->account_type_id == 1;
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
