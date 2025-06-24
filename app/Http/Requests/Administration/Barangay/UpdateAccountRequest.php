<?php

namespace App\Http\Requests\Administration\Barangay;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\BarangayAccount;

class UpdateAccountRequest extends Request
{
    public function authorize()
    {
        return Auth::user()->account->account_type_id == 1;
    }

    public function rules()
    {
        $id = $this->route('id');
        $brgyAccount = BarangayAccount::find($id);
        $account = $brgyAccount->account;
        $user = $account->user;

        return [
            'barangay_position_id' => 'required|exists:barangay_positions,id',
            'account_type_id' => 'required|exists:account_types,id',
            'username' => 'required|unique:users,username,' . $user->id,
            'full_name' => 'required',
            'mobile_number' => 'nullable|min:11|max:11',
            'email' => 'nullable|email',
        ];
    }

    public function messages()
    {
        return [
            'barangay_position_id.required' => 'Barangay position is required.',
            'barangay_position_id.exists' => 'Selected position does not exists.',
            'account_type_id.required' => 'Account type is required.',
            'account_type_id.exists' => 'Selected account type does not exists.',
            'username.required' => 'Username is required',
            'username.unique' => 'Username is already taken.',
            'username.min' => 'Username accepts atleast 6 characters.',
            'full_name.required' => 'First name is required.',
            'mobile_number.min' => 'Mobile number accepts valid value only (09123456789).',
            'mobile_number.max' => 'Mobile number accepts valid value only (09123456789).',
        ];
    }
}
