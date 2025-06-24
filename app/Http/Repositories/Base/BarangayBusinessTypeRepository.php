<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\BarangayBusinessType;

class BarangayBusinessTypeRepository
{
    public function new($data, $barangay)
    {
        $businessType = $barangay->businessTypes()->orderBy('order_no', 'desc')->first();
        $orderNo = 1;

        if($businessType) $orderNo = $businessType->order_no + 1;
        
        return new BarangayBusinessType([
            'code' => self::generateCode($barangay),
            'order_no' => $orderNo,
            'name' => strtoupper($data['name']),
            'enabled' => 1,
            'created_by' => Auth::id()
        ]);
    }

    public function refreshOrderNo($barangay)
    {
        $businessTypes = $barangay->businessTypes()->orderBy('order_no', 'asc')->get();
        $orderNo = 1;

        foreach($businessTypes as $businessType):

            $businessType->update([
                'order_no' => $orderNo,
                'updated_by' => Auth::id()
            ]);

            $orderNo++;

        endforeach;
    }

    public function generateCode($barangay)
    {
        $count = $barangay->businessTypes->count();
        $psgcCode = $barangay->barangay->psgc_code;

        return 'BRGY' . $psgcCode . '-BTYPE-' . leadingZeros($count+1);
    }
}
?>