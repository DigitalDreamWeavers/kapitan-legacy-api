<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\BarangayCaseSettlement;

class BarangayCaseSettlementRepository
{
    public function new($data, $case)
    {
        return new BarangayCaseSettlement([
            'case_level' => $case->case_level,
            'scheduled_date' => $data['scheduled_date'],
            'scheduled_time' => $data['scheduled_time'],
            'settlement_no' => $data['settlement_no'],
            'settlements' => $data['settlements'],
            'created_by' => Auth::id() ?: 1
        ]);
    }
}
?>