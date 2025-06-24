<?php

namespace App\Http\Requests\App\Establishment;

use App\Http\Requests\Request;

class UpdatePhotoRequest extends Request
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'owner_photo' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'owner_photo.required' => 'Photo is required.',
        ];
    }
}
