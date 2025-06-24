<?php

namespace App\Http\Requests\MyBarangay;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class StoreOfficialRequest extends Request
{
    public function authorize()
    {
        return Auth::user()->account->account_type_id == 2;
    }

    public function rules()
    {
        return [
            'position_id' => 'required|in:1,2,3,4,5,6,7,8,9',
            'name' => 'required',
            'prefix' => 'required',
            'committees' => 'array',
            'show_certificate' => 'in:0,1',
            'show_certificate_photo' => 'in:0,1',
            'show_certificate_position' => 'in:0,1',
            'show_certificate_committees' => 'in:0,1',

        ];
    }

    public function messages()
    {
        return [
            'position_id.required' => 'Position is required.',
            'position_id.in' => 'Selected position accepts valid values only.',
            'name.required' => 'Full name is required.',
            'prefix.required' => 'Prefix of name is required.',
            'committees.array' => 'Committees accepts array values only.',
            'show_certificate.in' => 'Certificate settings to be displayed accepts valid value only.',
            'show_certificate_photo.in' => 'Certificate settings show photo accepts valid value only.',
            'show_certificate_photo.in' => 'Certificate settings show photo accepts valid value only.',
            'show_certificate_position.in' => 'Certificate settings show position accepts valid value only.',
            'show_certificate_committees.in' => 'Certificate settings show committees accepts valid value only.',

        ];
    }
}
