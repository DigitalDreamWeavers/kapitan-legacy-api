<?php

namespace App\Http\Requests\App\LuponCase;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class UpdatePangkatRequest extends Request
{
    public function rules()
    {
        return [
            'pangkat_chairman' => 'required',
            'pangkat_secretary' => 'required',
            'pangkat_member' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'pangkat_chairman.required' => 'Pangkat Chairman is required.',
            'pangkat_secretary.required' => 'Pangkat Secretary is required.',
            'pangkat_member.required' => 'Pangkat Member is required.',
        ];
    }
}
