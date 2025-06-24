<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\BarangayCaseMember;

class BarangayCaseMemberRepository
{
    public function new($data, $barangay)
    {
        $member = $barangay->caseMembers()->orderBy('order_no', 'desc')->first();
        $orderNo = 1;

        if($member) $orderNo = $member->order_no + 1;
        
        return new BarangayCaseMember([
            'code' => self::generateCode($barangay),
            'order_no' => $orderNo,
            'name' => strtoupper($data['name']),
            'enabled' => 1,
            'created_by' => Auth::id()
        ]);
    }

    public function refreshOrderNo($barangay)
    {
        $caseMembers = $barangay->caseMembers()->orderBy('order_no', 'asc')->get();
        $orderNo = 1;

        foreach($caseMembers as $member):

            $member->update([
                'order_no' => $orderNo,
                'updated_by' => Auth::id()
            ]);

            $orderNo++;

        endforeach;
    }

    public function generateCode($barangay)
    {
        $count = $barangay->caseMembers->count();
        $psgcCode = $barangay->barangay->psgc_code;

        return 'BRGY' . $psgcCode . '-CSMMBR-' . leadingZeros($count+1);
    }
}
?>