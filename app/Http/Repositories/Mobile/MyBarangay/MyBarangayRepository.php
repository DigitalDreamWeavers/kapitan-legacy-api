<?php

namespace App\Http\Repositories\Mobile\MyBarangay;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\BarangayProfile;

use App\Http\Repositories\Base\BarangayProfileRepository as Repository;

class MyBarangayRepository
{
    public function __construct()
    {
        $this->mainRepository = new Repository;
    }

    public function showSummaryOfConstituents($request, $dates)
    {
        $barangay = Auth::user()->barangay();

        $from = (new \Carbon\Carbon($dates['from']))->format('Y-m-d');
        $to = (new \Carbon\Carbon($dates['to']))->format('Y-m-d');

        $residents = $this->mainRepository->residentsTotal($dates, $barangay);
        $establishments = $this->mainRepository->establishmentsTotal($dates, $barangay);
        $buildings = $this->mainRepository->buildingsTotal($dates, $barangay);
        $household = $this->mainRepository->householdTotal($dates, $barangay);
        $documents = $this->mainRepository->documentsTotal($dates, $barangay);
        $cases = $this->mainRepository->casesTotal($dates, $barangay);

        return [
            'residents' => $residents,
            'establishments' => $establishments,
            'buildings' => $buildings,
            'household' => $household,
            'documents' => $documents,
            'cases' => $cases,
        ];
    }
}
?>