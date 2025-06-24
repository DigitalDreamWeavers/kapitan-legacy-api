<?php

namespace App\Http\Repositories\MyBarangay;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\Account;
use App\Models\Activity;
use App\Models\BarangayProfile;
use App\Models\BarangayCaseTemplate;

use App\Http\Repositories\Base\SlugRepository;
use App\Http\Repositories\Base\BarangayCaseTemplateRepository;
use App\Http\Repositories\Base\BarangayProfileRepository;

class CaseTemplateRepository
{
    public function __construct()
    {
        $this->profileRepository = new BarangayProfileRepository;
        $this->slugRepository = new SlugRepository;
        $this->brgyCaseTemplateRepository = new BarangayCaseTemplateRepository;
    }

    public function show($request, $code)
    {
        $barangay = Auth::user()->barangay();

        $caseTemplateSlug = Slug::findCodeOrDie($code);
        $caseTemplate = $caseTemplateSlug->slug;

        $caseTemplate = $this->profileRepository->isCaseTemplateRelated($barangay, $caseTemplate->id);

        return $caseTemplate->toArrayMyBarangayCaseTemplatesRelated();
    }

    public function store($request)
    {
        $barangay = Auth::user()->barangay();

        $newCaseTemplate = $barangay->caseMembers()->save(
            $this->brgyCaseTemplateRepository->new($request, $barangay)
        );

        $newCaseTemplate->slug()->save(
            $this->slugRepository->new(
                $newCaseTemplate->code . ' Barangay Case Template'
            )
        );

        return $newCaseTemplate;
    }

    public function edit($request, $code)
    {
        $barangay = Auth::user()->barangay();

        $caseTemplateSlug = Slug::findCodeOrDie($code);
        $caseTemplate = $caseTemplateSlug->slug;

        $caseTemplate = $this->profileRepository->isCaseTemplateRelated($barangay, $caseTemplate->id);

        return $caseTemplate->toArrayEdit();
    }

    public function update($request, $code)
    {
        $barangay = Auth::user()->barangay();

        $caseTemplateSlug = Slug::findCodeOrDie($code);
        $caseTemplate = $caseTemplateSlug->slug;

        $caseTemplate = $this->profileRepository->isCaseTemplateRelated($barangay, $caseTemplate->id);

        $caseTemplate->update(
            $this->brgyCaseTemplateRepository->update($request)
        );

        return (BarangayCaseTemplate::find($caseTemplate->id))->toArrayMyBarangayCaseTemplatesRelated();
    }

    public function destroy($request, $code)
    {
        $barangay = Auth::user()->barangay();

        $caseTemplateSlug = Slug::findCodeOrDie($code);
        $caseTemplate = $caseTemplateSlug->slug;

        $caseTemplate = $this->profileRepository->isCaseTemplateRelated($barangay, $caseTemplate->id);

        $caseLevel = $caseTemplate->case_level;

        $caseTemplate->delete();

        $this->brgyCaseTemplateRepository->refreshOrderNo($barangay, $caseLevel);

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }
}
?>