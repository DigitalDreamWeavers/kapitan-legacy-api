<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\Activity;

class ActivityRepository
{
    public function new($data)
    {
        $profileId = null;

        if(Auth::id()):
            $accountTypeId = Auth::user()->account->account_type_id;

            if($accountTypeId == 2):
                $profileId = Auth::user()->barangay()->id;
            endif;

        endif;

        return new Activity([
            'description' => $data['description'],
            'action' => $data['action'],
            'data' => $data['data']
                ? json_encode($data['data'])
                : null,
            'audit_by' => Auth::id() ? Auth::user()->account->id : 1,
            'audit_at' => now(),
            'department_id' => $profileId,
            'created_by' => Auth::id() ?: 1
        ]);
    }
}
?>