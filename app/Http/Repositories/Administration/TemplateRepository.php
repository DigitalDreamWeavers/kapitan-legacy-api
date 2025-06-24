<?php

namespace App\Http\Repositories\Administration;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\BarangayTemplate;

use App\Http\Repositories\Base\SlugRepository;
use App\Http\Repositories\Base\BarangayTemplateRepository as Repository;

class TemplateRepository
{
    public function __construct()
    {
        $this->brgyTemplateRepository = new Repository;
        $this->slugRepository = new SlugRepository;
    }

    public function store($request)
    {
        $barangaySlug = Slug::findCodeOrDie($request->input('barangayCode'));
        $barangay = $barangaySlug->slug;

        $newTemplate = $barangay->templates()->save(
            $this->brgyTemplateRepository->new($request, $barangay)
        );

        $newTemplate->slug()->save(
            $this->slugRepository->new(
                $newTemplate->code . ' Barangay Template'
            )
        );

        if ($request->input('header_border')):
            $newTemplate->update(
                $this->brgyTemplateRepository->uploadBorder(
                    $newTemplate->header_border,
                    $request->input('header_border')
                )
            );
        endif;

        if ($request->input('options.with_left_approval_signature')):
            $newTemplate->update(
                $this->brgyTemplateRepository->uploadSignature(
                    $newTemplate->left_signature,
                    $request->input('left_signature'),
                    'left_signature'
                )
            );
        endif;

        if ($request->input('options.with_right_approval_signature')):
            $newTemplate->update(
                $this->brgyTemplateRepository->uploadSignature(
                    $newTemplate->right_signature,
                    $request->input('right_signature'),
                    'right_signature'
                )
            );
        endif;

        return $newTemplate;
    }

    public function update($request, $code)
    {
        $templateSlug = Slug::findCodeOrDie($code);

        $template = $templateSlug->slug;

        $template->update(
            $this->brgyTemplateRepository->update($request)
        );

        return (BarangayTemplate::find($template->id))->toArrayAdminTemplatesRelated();
    }

    public function updateBorder($request, $code)
    {
        $templateSlug = Slug::findCodeOrDie($code);

        $template = $templateSlug->slug;

        $template->update(
            $this->brgyTemplateRepository->uploadBorder(
                $template->header_border,
                $request->input('photo')
            )
        );

        return (BarangayTemplate::find($template->id))->toArrayAdminTemplatesRelated();
    }

    public function updateLeftSignature($request, $code)
    {
        $templateSlug = Slug::findCodeOrDie($code);

        $template = $templateSlug->slug;

        $template->update(
            $this->brgyTemplateRepository->uploadSignature(
                $template->left_signature,
                $request->input('photo'),
                'left_signature'
            )
        );

        return (BarangayTemplate::find($template->id))->toArrayAdminTemplatesRelated();
    }

    public function updateRightSignature($request, $code)
    {
        $templateSlug = Slug::findCodeOrDie($code);

        $template = $templateSlug->slug;

        $template->update(
            $this->brgyTemplateRepository->uploadSignature(
                $template->right_signature,
                $request->input('photo'),
                'right_signature'
            )
        );

        return (BarangayTemplate::find($template->id))->toArrayAdminTemplatesRelated();
    }

    public function destroy($request, $code)
    {
        $templateSlug = Slug::findCodeOrDie($code);

        $template = $templateSlug->slug;

        $this->brgyTemplateRepository->isAllowedToDelete($template);

        $template->delete();

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }
}
?>