<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\ResidentCase;

class ResidentCaseRepository
{
    public function new($data)
    {
        return new ResidentCase([
            'barangay_case_id' => $data['barangay_case_id'],
            'role' => $data['role'],
            'is_confirmed' => 0,
            'created_by' => Auth::id() ?: 1
        ]);
    }
}
?>