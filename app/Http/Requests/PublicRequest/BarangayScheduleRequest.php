<?php

namespace App\Http\Requests\PublicRequest;

use Illuminate\Foundation\Http\FormRequest;

class BarangayScheduleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'first_name'=>'required|string',
            'last_name'=>'required|string',
            'gender'=>'required',
            'date_requested'=>'required',
            'province_id'=>'required',
            'city_id'=>'required',
            'barangay_id'=>'required',
            'request_document'=>'required',
            'isAccepted'=>'numeric',
            'contact_no'=>'required',
            'purpose'=>'string',
            'address'=> 'string',
            'date_of_birth'=>'date'
        ];
    }
}
