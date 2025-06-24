<?php

namespace App\Http\Requests\Administration\Barangay;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class UpdateServerCapacityRequest extends Request
{
    public function authorize()
    {
        return Auth::user()->account->account_type_id == 1;
    }

    public function rules()
    {
        return [
            'capacity' => 'required|min:1'
        ];
    }

    public function messages()
    {
        return [
            'capacity.required' => 'Server capacity is required.',
            'capacity.min' => 'Server capacity accepts minimum of 1GB',
        ];
    }
}
