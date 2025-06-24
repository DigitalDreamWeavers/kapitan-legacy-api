<?php

namespace App\Http\Repositories\MyBarangay;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\BarangayProfile;
use App\Models\BarangayCaseSetting;

use App\Http\Repositories\Base\SlugRepository;
use App\Http\Repositories\Base\BarangayCaseSettingRepository;
use App\Http\Repositories\Base\BarangayProfileRepository as Repository;

class CaseSettingRepository
{
    public function __construct()
    {
        $this->mainRepository = new Repository;
        $this->slugRepository = new SlugRepository;
        $this->brgyCaseSettingRepository = new BarangayCaseSettingRepository;
    }

    public function showCaseSetting($request)
    {
        $barangay = Auth::user()->barangay();

        $caseSetting = $barangay->caseSetting;

        if ($caseSetting) return $caseSetting->toArrayMyBarangayRelated();

        $newCaseSetting = $barangay->caseSetting()->save(
            $this->brgyCaseSettingRepository->new([
                'case_prefix' => 'CASE',
                'mediator_documents' => $this->brgyCaseSettingRepository->mediatorDocuments,
                'conciliator_documents' => $this->brgyCaseSettingRepository->conciliatorDocuments,
                'cba_documents' => $this->brgyCaseSettingRepository->cbaDocuments,
                'report_documents' => $this->brgyCaseSettingRepository->reportDocuments,
            ])
        );

        return $newCaseSetting->toArrayMyBarangayRelated();
    }

    public function updateCaseSetting($request)
    {
        $barangay = Auth::user()->barangay();

        $caseSetting = $barangay->caseSetting;

        $caseSetting->update([
            'case_prefix' => strtoupper($request->input('case_prefix')),
            'punong_barangay_name' => strtoupper($request->input('punong_barangay_name')),
            'punong_barangay_position' => strtoupper($request->input('punong_barangay_position')),
            'barangay_secretary_name' => strtoupper($request->input('barangay_secretary_name')),
            'barangay_secretary_position' => strtoupper($request->input('barangay_secretary_position')),
            'lupon_chairman_name' => strtoupper($request->input('lupon_chairman_name')),
            'lupon_chairman_position' => strtoupper($request->input('lupon_chairman_position')),
            'lupon_secretary_name' => strtoupper($request->input('lupon_secretary_name')),
            'lupon_secretary_position' => strtoupper($request->input('lupon_secretary_position')),
            'pangkat_chairman_name' => strtoupper($request->input('pangkat_chairman_name')),
            'pangkat_chairman_position' => strtoupper($request->input('pangkat_chairman_position')),
            'pangkat_secretary_name' => strtoupper($request->input('pangkat_secretary_name')),
            'pangkat_secretary_position' => strtoupper($request->input('pangkat_secretary_position')),
            'pangkat_member_name' => strtoupper($request->input('pangkat_member_name')),
            'pangkat_member_position' => strtoupper($request->input('pangkat_member_position')),
            'warrant_officer_name' => strtoupper($request->input('warrant_officer_name')),
            'warrant_officer_position' => strtoupper($request->input('warrant_officer_position')),
            'updated_by' => Auth::id()
        ]);

        return (BarangayCaseSetting::find($caseSetting->id))->toArrayMyBarangayRelated();
    }

    public function updateCaseSettingPrefix($request)
    {
        $barangay = Auth::user()->barangay();

        $caseSetting = $barangay->caseSetting;

        $caseSetting->update([
            'case_prefix' => strtoupper($request->input('case_prefix')),
            'updated_by' => Auth::id()
        ]);

        return (BarangayCaseSetting::find($caseSetting->id))->toArrayMyBarangayRelated();
    }

    public function updateCaseSettingBorder($request)
    {
        $barangay = Auth::user()->barangay();

        $caseSetting = $barangay->caseSetting;

        $caseSetting->update(
            $this->brgyCaseSettingRepository->uploadBorder(
                $caseSetting->header_border,
                $request->input('photo')
            )
        );

        return (BarangayCaseSetting::find($caseSetting->id))->toArrayMyBarangayRelated();
    }

    public function updateCaseSettingMediator($request)
    {
        $barangay = Auth::user()->barangay();

        $caseSetting = $barangay->caseSetting;

        $caseSetting->update([
            'mediator_documents' => json_encode($request->input('mediator')),
            'updated_by' => Auth::id()
        ]);

        return (BarangayCaseSetting::find($caseSetting->id))->toArrayMyBarangayRelated();
    }

    public function updateCaseSettingConciliator($request)
    {
        $barangay = Auth::user()->barangay();

        $caseSetting = $barangay->caseSetting;

        $caseSetting->update([
            'conciliator_documents' => json_encode($request->input('conciliator')),
            'updated_by' => Auth::id()
        ]);

        return (BarangayCaseSetting::find($caseSetting->id))->toArrayMyBarangayRelated();
    }

    public function updateCaseSettingCba($request)
    {
        $barangay = Auth::user()->barangay();

        $caseSetting = $barangay->caseSetting;

        $caseSetting->update([
            'cba_documents' => json_encode($request->input('cba')),
            'updated_by' => Auth::id()
        ]);

        return (BarangayCaseSetting::find($caseSetting->id))->toArrayMyBarangayRelated();
    }

    public function updateCaseSettingReport($request)
    {
        $barangay = Auth::user()->barangay();

        $caseSetting = $barangay->caseSetting;

        $caseSetting->update([
            'report_documents' => json_encode($request->input('report')),
            'updated_by' => Auth::id()
        ]);

        return (BarangayCaseSetting::find($caseSetting->id))->toArrayMyBarangayRelated();
    }
}
?>