<?php

namespace App\Http\Requests\Administration\Barangay;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class UpdateOfficialRequest extends Request
{
    public function authorize()
    {
        return Auth::user()->account->account_type_id == 1;
    }

    public function rules()
    {
        return [
            'position_id' => 'required|in:1,2,3,4,5,6,7,8,9,10,11,12',
            'name' => 'required',
            'prefix' => 'required',
            'committees' => 'array',
            'registered_domain' => 'required|in:1,2'
        ];
    }

    public function messages()
    {
        return [
            'position_id.required' => 'Position is required.',
            'position_id.in' => 'Selected position accepts valid values only.',
            'name.required' => 'Full name is required.',
            'prefix.required' => 'Prefix is required.',
            'committees.array' => 'Committees accepts array values only.',
            'registered_domain.required' => 'Registered domain is required.',
            'registered_domain.in' => 'Registered domain accepts valid value only.',

        ];
    }
}
