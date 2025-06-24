<?php

namespace App\Http\Repositories\Administration;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\BarangayIdentificationTemplate;

use App\Http\Repositories\Base\SlugRepository;
use App\Http\Repositories\Base\BarangayIDTemplateRepository as Repository;

class IDTemplateRepository
{
    public function __construct()
    {
        $this->mainRepository = new Repository;
        $this->slugRepository = new SlugRepository;
    }

    public function store($request)
	{
        $barangaySlug = Slug::findCodeOrDie($request->input('barangayCode'));
        $barangay = $barangaySlug->slug;

        // $this->mainRepository->isAlreadyExists($barangay);

        $newIDTemplate = $barangay->identificationTemplates()->save(
            $this->mainRepository->new($request, $barangay)
        );

        $newIDTemplate->slug()->save(
            $this->slugRepository->new(
                $newIDTemplate->code . ' Barangay ID Template'
            )
        );

        if ($request->input('options.with_left_approval_signature')):
            $newIDTemplate->update(
                $this->mainRepository->uploadSignature(
                    $newIDTemplate->left_signature,
                    $request->input('left_signature'),
                    'left_signature'
                )
            );
        endif;

        if ($request->input('options.with_right_approval_signature')):
            $newIDTemplate->update(
                $this->mainRepository->uploadSignature(
                    $newIDTemplate->right_signature,
                    $request->input('right_signature'),
                    'right_signature'
                )
            );
        endif;

        return $newIDTemplate;
    }

    public function update($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $idTemplate = $model->slug;

        $idTemplate->update([
            'constituent_type_id' => $request->input('constituent_type_id'),
            'name' => strtoupper($request->input('name')),
            'description' => $request->input('description'),
            'view' => $request->input('view')
                ? json_encode($request->input('view'))
                : null,
            'options' => $request->input('options')
                ? json_encode($request->input('options'))
                : null,
            'content' => $request->input('content')
                ? json_encode($request->input('content'))
                : null,
            'approvals' => $request->input('approvals')
                ? json_encode($request->input('approvals'))
                : null,
            'registered_domain' => $request->input('registered_domain'),
            'updated_by' => Auth::id()
        ]);

        return (BarangayIdentificationTemplate::find($idTemplate->id))->toArrayAdminIDTemplatesRelated();
    }

    public function updateStatus($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $idTemplate = $model->slug;

        $idTemplate->update([
            'enabled' => !$idTemplate->enabled,
            'updated_by' => Auth::id()
        ]);

        return (BarangayIdentificationTemplate::find($idTemplate->id))->toArrayAdminIDTemplatesRelated();
    }

    public function updateLeftSignature($request, $code)
    {
        $idTemplateSlug = Slug::findCodeOrDie($code);

        $idTemplate = $idTemplateSlug->slug;

        $idTemplate->update(
            $this->mainRepository->uploadSignature(
                $idTemplate->left_signature,
                $request->input('photo'),
                'left_signature'
            )
        );

        return (BarangayIdentificationTemplate::find($idTemplate->id))->toArrayAdminIDTemplatesRelated();
    }

    public function updateRightSignature($request, $code)
    {
        $idTemplateSlug = Slug::findCodeOrDie($code);

        $idTemplate = $idTemplateSlug->slug;

        $idTemplate->update(
            $this->mainRepository->uploadSignature(
                $idTemplate->right_signature,
                $request->input('photo'),
                'right_signature'
            )
        );

        return (BarangayIdentificationTemplate::find($idTemplate->id))->toArrayAdminIDTemplatesRelated();
    }

    public function destroy($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $idTemplate = $model->slug;

        $this->mainRepository->hasRelatedModule($idTemplate);

        $idTemplate->delete();

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }
}
?>