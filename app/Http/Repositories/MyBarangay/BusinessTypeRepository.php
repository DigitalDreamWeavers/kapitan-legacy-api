<?php

namespace App\Http\Repositories\MyBarangay;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\Account;
use App\Models\Activity;
use App\Models\BarangayProfile;
use App\Models\BarangayBusinessType;

use App\Http\Repositories\Base\SlugRepository;
use App\Http\Repositories\Base\BarangayBusinessTypeRepository;
use App\Http\Repositories\Base\BarangayProfileRepository as Repository;

class BusinessTypeRepository
{
    public function __construct()
    {
        $this->mainRepository = new Repository;
        $this->slugRepository = new SlugRepository;
        $this->brgyBusinessTypeRepository = new BarangayBusinessTypeRepository;
    }

    public function arrange($request)
    {
        $barangay = Auth::user()->barangay();

        $businessTypes = $request->input('business_types');

        foreach($businessTypes as $row):

            $businessType = BarangayBusinessType::find($row['id']);

            $businessType->update([
                'order_no' => $row['order_no'],
                'updated_by' => Auth::id()
            ]);

        endforeach;

        $this->brgyBusinessTypeRepository->refreshOrderNo($barangay);

        return response([
            'message' => 'Business types have been re-arranged.'
        ], 200);
    }

    public function show($request, $id)
    {
        $barangay = Auth::user()->barangay();

        $businessType = $this->mainRepository->isBusinessTypeRelated($barangay, $id);

        return $businessType->toArrayMyBarangayRelated();
    }

    public function store($request)
    {
        $barangay = Auth::user()->barangay();

        $newBusinessType = $barangay->businessTypes()->save(
            $this->brgyBusinessTypeRepository->new($request, $barangay)
        );

        return $newBusinessType;
    }

    public function update($request, $id)
    {
        $barangay = Auth::user()->barangay();

        $businessType = $this->mainRepository->isBusinessTypeRelated($barangay, $id);

        $businessType->update([
            'name' => strtoupper($request->input('name')),
            'updated_by' => Auth::id()
        ]);

        return (BarangayBusinessType::find($businessType->id))->toArrayMyBarangayRelated();
    }

    public function updateStatus($request, $id)
    {
        $barangay = Auth::user()->barangay();

        $businessType = $this->mainRepository->isBusinessTypeRelated($barangay, $id);

        $businessType->update([
            'enabled' => !$businessType->enabled,
            'updated_by' => Auth::id()
        ]);

        return (BarangayBusinessType::find($businessType->id))->toArrayMyBarangayRelated();
    }

    public function destroy($request, $id)
    {
        $barangay = Auth::user()->barangay();

        $businessType = $this->mainRepository->isBusinessTypeRelated($barangay, $id);

        $businessType->delete();

        $this->brgyBusinessTypeRepository->refreshOrderNo($barangay);

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }
}
?>