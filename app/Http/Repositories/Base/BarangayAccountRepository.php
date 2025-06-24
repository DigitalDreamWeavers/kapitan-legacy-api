<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\BarangayAccount;

class BarangayAccountRepository
{
    public function new($data)
    {
        return new BarangayAccount([
            'account_id' => $data['account_id'],
            'barangay_position_id' => $data['barangay_position_id'],
            'registered_domain' => isset($data['registered_domain']) && $data['registered_domain']
                ? $data['registered_domain']
                : 1,
            'created_by' => Auth::id() ?: 1
        ]);
    }
}
?>