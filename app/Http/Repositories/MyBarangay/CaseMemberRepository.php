<?php

namespace App\Http\Repositories\MyBarangay;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\Account;
use App\Models\Activity;
use App\Models\BarangayProfile;
use App\Models\BarangayCaseMember;

use App\Http\Repositories\Base\SlugRepository;
use App\Http\Repositories\Base\BarangayCaseMemberRepository;
use App\Http\Repositories\Base\BarangayProfileRepository as Repository;

class CaseMemberRepository
{
    public function __construct()
    {
        $this->mainRepository = new Repository;
        $this->slugRepository = new SlugRepository;
        $this->brgyCaseMemberRepository = new BarangayCaseMemberRepository;
    }

    public function arrange($request)
    {
        $barangay = Auth::user()->barangay();

        $caseMembers = $request->input('members');

        foreach($caseMembers as $row):

            $caseMember = BarangayCaseMember::find($row['id']);

            $caseMember->update([
                'order_no' => $row['order_no'],
                'updated_by' => Auth::id()
            ]);

        endforeach;

        $this->brgyCaseMemberRepository->refreshOrderNo($barangay);

        return response([
            'message' => 'Lupon Members have been re-arranged.'
        ], 200);
    }

    public function show($request, $id)
    {
        $barangay = Auth::user()->barangay();

        $caseMember = $this->mainRepository->isCaseMemberRelated($barangay, $id);

        return $caseMember->toArrayMyBarangayRelated();
    }

    public function store($request)
    {
        $barangay = Auth::user()->barangay();

        $newCaseMember = $barangay->caseMembers()->save(
            $this->brgyCaseMemberRepository->new($request, $barangay)
        );

        return $newCaseMember;
    }

    public function update($request, $id)
    {
        $barangay = Auth::user()->barangay();

        $caseMember = $this->mainRepository->isCaseMemberRelated($barangay, $id);

        $caseMember->update([
            'name' => strtoupper($request->input('name')),
            'updated_by' => Auth::id()
        ]);

        return (BarangayCaseMember::find($caseMember->id))->toArrayMyBarangayRelated();
    }

    public function updateCaseMemberStatus($request, $id)
    {
        $barangay = Auth::user()->barangay();

        $caseMember = $this->mainRepository->isCaseMemberRelated($barangay, $id);

        $caseMember->update([
            'enabled' => !$caseMember->enabled,
            'updated_by' => Auth::id()
        ]);

        return (BarangayCaseMember::find($caseMember->id))->toArrayMyBarangayRelated();
    }

    public function destroy($request, $id)
    {
        $barangay = Auth::user()->barangay();

        $caseMember = $this->mainRepository->isCaseMemberRelated($barangay, $id);

        $caseMember->delete();

        $this->brgyCaseMemberRepository->refreshOrderNo($barangay);

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }
}
?>