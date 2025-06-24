<?php

namespace App\Http\Repositories\Administration;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\DocumentType;

use App\Http\Repositories\Base\SlugRepository;
use App\Http\Repositories\Base\DocumentTypeRepository as Repository;

class DocumentTypeRepository
{
    public function __construct()
    {
        $this->mainRepository = new Repository;
        $this->slugRepository = new SlugRepository;
    }

    public function store($request)
	{
        return $this->mainRepository->store($request);
    }

    public function update($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $documentType = $model->slug;

        $documentType->update([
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
            'inputs' => $request->input('inputs')
                ? json_encode($request->input('inputs'))
                : null,
            'tables' => $request->input('tables')
                ? json_encode($request->input('tables'))
                : null,
            'updated_by' => Auth::id()
        ]);

        return (DocumentType::find($documentType->id))->toArrayView();
    }

    public function updateStatus($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $documentType = $model->slug;

        $documentType->update([
            'enabled' => !$documentType->enabled,
            'updated_by' => Auth::id()
        ]);

        return (DocumentType::find($documentType->id))->toArrayView();
    }

    public function destroy($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $documentType = $model->slug;

        $this->mainRepository->hasRelatedModule($documentType);

        $documentType->delete();

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }
}
?>