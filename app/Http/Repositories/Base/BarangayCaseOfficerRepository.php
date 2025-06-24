<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\BarangayCaseOfficer;

class BarangayCaseOfficerRepository
{
    public function new($data, $barangay)
    {
        $member = $barangay->caseOfficers()->orderBy('order_no', 'desc')->first();
        $orderNo = 1;

        if($member) $orderNo = $member->order_no + 1;
        
        return new BarangayCaseOfficer([
            'code' => self::generateCode($barangay),
            'order_no' => $orderNo,
            'name' => strtoupper($data['name']),
            'enabled' => 1,
            'created_by' => Auth::id()
        ]);
    }

    public function refreshOrderNo($barangay)
    {
        $caseOfficers = $barangay->caseOfficers()->orderBy('order_no', 'asc')->get();
        $orderNo = 1;

        foreach($caseOfficers as $officer):

            $officer->update([
                'order_no' => $orderNo,
                'updated_by' => Auth::id()
            ]);

            $orderNo++;

        endforeach;
    }

    public function generateCode($barangay)
    {
        $count = $barangay->caseOfficers->count();
        $psgcCode = $barangay->barangay->psgc_code;

        return 'BRGY' . $psgcCode . '-CSFFCR-' . leadingZeros($count+1);
    }
}
?>