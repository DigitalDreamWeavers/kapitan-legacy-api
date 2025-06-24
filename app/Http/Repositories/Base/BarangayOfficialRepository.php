<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\BarangayOfficial;

class BarangayOfficialRepository
{
    public function new($data, $barangay)
    {
        $official = $barangay->officials()->orderBy('order_no', 'desc')->first();
        $orderNo = 1;

        if($official) $orderNo = $official->order_no + 1;
        
        return new BarangayOfficial([
            'code' => self::generateCode($barangay),
            'position_id' => $data['position_id'],
            'order_no' => $orderNo,
            'name' => $data['name'],
            'prefix' => $data['prefix'],
            'committees' => count($data['committees'])
                ? implode('~', $data['committees'])
                : null,
            'show_certificate' => $data['show_certificate'],
            'show_certificate_photo' => $data['show_certificate_photo'],
            'show_certificate_position' => $data['show_certificate_position'],
            'show_certificate_committees' => $data['show_certificate_committees'],
            'registered_domain' => $data['registered_domain'],
            'created_by' => Auth::id()
        ]);
    }

    public function newMany($officials, $barangay)
    {
        $arr = [];

        foreach($officials as $row):
            $arr[] = self::new($row, $barangay);
        endforeach;

        return $arr;
    }

    public function refreshOrderNo($barangay)
    {
        $officials = $barangay->officials()->orderBy('order_no', 'asc')->get();
        $orderNo = 1;

        foreach($officials as $official):

            $official->update([
                'order_no' => $orderNo,
                'updated_by' => Auth::id()
            ]);

            $orderNo++;

        endforeach;
    }

    public function generateCode($barangay)
    {
        $count = $barangay->officials->count();
        $psgcCode = $barangay->barangay->psgc_code;

        return 'BRGY' . $psgcCode . '-OFF-' . leadingZeros($count+1);
    }

    public function isAllowedToDelete($barangay)
    {
        if($barangay->officials->count()) return abort(403, 'Barangay has related official records.');

        if($barangay->residents->count()) return abort(403, 'Barangay has related residents records.');

        if($barangay->establishments->count()) return abort(403, 'Barangay has related establishments records.');

        if($barangay->buildings->count()) return abort(403, 'Barangay has related buildings records.');
    }
}
?>