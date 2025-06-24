<?php

namespace App\Http\Repositories\MyBarangay;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\Account;
use App\Models\Activity;
use App\Models\BarangayProfile;
use App\Models\BarangayCaseOfficer;

use App\Http\Repositories\Base\SlugRepository;
use App\Http\Repositories\Base\BarangayCaseOfficerRepository;
use App\Http\Repositories\Base\BarangayProfileRepository as Repository;

class CaseOfficerRepository
{
    public function __construct()
    {
        $this->mainRepository = new Repository;
        $this->slugRepository = new SlugRepository;
        $this->brgyCaseOfficerRepository = new BarangayCaseOfficerRepository;
    }

    public function arrange($request)
    {
        $barangay = Auth::user()->barangay();

        $caseOfficers = $request->input('officers');

        foreach($caseOfficers as $row):

            $caseOfficer = BarangayCaseOfficer::find($row['id']);

            $caseOfficer->update([
                'order_no' => $row['order_no'],
                'updated_by' => Auth::id()
            ]);

        endforeach;

        $this->brgyCaseOfficerRepository->refreshOrderNo($barangay);

        return response([
            'message' => 'Case officers have been re-arranged.'
        ], 200);
    }

    public function show($request, $id)
    {
        $barangay = Auth::user()->barangay();

        $caseOfficer = $this->mainRepository->isCaseOfficerRelated($barangay, $id);

        return $caseOfficer->toArrayMyBarangayRelated();
    }

    public function store($request)
    {
        $barangay = Auth::user()->barangay();

        $newCaseMember = $barangay->caseMembers()->save(
            $this->brgyCaseOfficerRepository->new($request, $barangay)
        );

        return $newCaseMember;
    }

    public function update($request, $id)
    {
        $barangay = Auth::user()->barangay();

        $caseOfficer = $this->mainRepository->isCaseOfficerRelated($barangay, $id);

        $caseOfficer->update([
            'name' => strtoupper($request->input('name')),
            'updated_by' => Auth::id()
        ]);

        return (BarangayCaseOfficer::find($caseOfficer->id))->toArrayMyBarangayRelated();
    }

    public function updatestatus($request, $id)
    {
        $barangay = Auth::user()->barangay();

        $caseOfficer = $this->mainRepository->isCaseOfficerRelated($barangay, $id);

        $caseOfficer->update([
            'enabled' => !$caseOfficer->enabled,
            'updated_by' => Auth::id()
        ]);

        return (BarangayCaseOfficer::find($caseOfficer->id))->toArrayMyBarangayRelated();
    }

    public function destroy($request, $id)
    {
        $barangay = Auth::user()->barangay();

        $caseOfficer = $this->mainRepository->isCaseOfficerRelated($barangay, $id);

        $caseOfficer->delete();

        $this->brgyCaseOfficerRepository->refreshOrderNo($barangay);

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }
}
?>