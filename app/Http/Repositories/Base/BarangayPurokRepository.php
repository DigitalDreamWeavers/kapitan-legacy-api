<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\BarangayPurok;

class BarangayPurokRepository
{
    public function new($data, $barangay)
    {
        $purok = $barangay->puroks()->orderBy('order_no', 'desc')->first();
        $orderNo = 1;

        if($purok) $orderNo = $purok->order_no + 1;
        
        return new BarangayPurok([
            'code' => self::generateCode($barangay),
            'order_no' => $orderNo,
            'name' => strtoupper($data['name']),
            'enabled' => 1,
            'created_by' => Auth::id()
        ]);
    }

    public function refreshOrderNo($barangay)
    {
        $puroks = $barangay->puroks()->orderBy('order_no', 'asc')->get();
        $orderNo = 1;

        foreach($puroks as $purok):

            $purok->update([
                'order_no' => $orderNo,
                'updated_by' => Auth::id()
            ]);

            $orderNo++;

        endforeach;
    }

    public function generateCode($barangay)
    {
        $count = $barangay->puroks->count();
        $psgcCode = $barangay->barangay->psgc_code;

        return 'BRGY' . $psgcCode . '-PRK-' . leadingZeros($count+1);
    }
}
?>