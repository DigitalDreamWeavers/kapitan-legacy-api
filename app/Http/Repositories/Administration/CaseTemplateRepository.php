<?php

namespace App\Http\Repositories\Administration;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\BarangayCaseTemplate;

use App\Http\Repositories\Base\SlugRepository;
use App\Http\Repositories\Base\BarangayCaseTemplateRepository as Repository;

class CaseTemplateRepository
{
    public function __construct()
    {
        $this->brgyCaseTemplateRepository = new Repository;
        $this->slugRepository = new SlugRepository;
    }

    public function store($request)
    {
        $barangaySlug = Slug::findCodeOrDie($request->input('barangayCode'));
        $barangay = $barangaySlug->slug;

        $newTemplate = $barangay->caseTemplates()->save(
            $this->brgyCaseTemplateRepository->new($request, $barangay)
        );

        $newTemplate->slug()->save(
            $this->slugRepository->new(
                $newTemplate->code . ' Barangay Case Template'
            )
        );

        return $newTemplate;
    }

    public function update($request, $code)
    {
        $templateSlug = Slug::findCodeOrDie($code);

        $template = $templateSlug->slug;

        $template->update(
            $this->brgyCaseTemplateRepository->update($request)
        );

        return (BarangayCaseTemplate::find($template->id))->toArrayAdminCaseTemplatesRelated();
    }

    public function destroy($request, $code)
    {
        $templateSlug = Slug::findCodeOrDie($code);

        $template = $templateSlug->slug;

        $barangay = $template->profile;

        $this->brgyCaseTemplateRepository->isAllowedToDelete($template);

        $caseLevel = $template->case_level;

        $template->delete();

        $this->brgyCaseTemplateRepository->refreshOrderNo($barangay, $caseLevel);

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }
}
?>