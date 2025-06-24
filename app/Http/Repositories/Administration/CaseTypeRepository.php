<?php

namespace App\Http\Repositories\Administration;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\CaseType;

use App\Http\Repositories\Base\SlugRepository;
use App\Http\Repositories\Base\CaseTypeRepository as Repository;

class CaseTypeRepository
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

        $caseType = $model->slug;

        $caseType->update([
            'case_level' => $request->input('case_level'),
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

        return (CaseType::find($caseType->id))->toArrayAdminCaseTypesRelated();
    }

    public function updateStatus($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $caseType = $model->slug;

        $caseType->update([
            'enabled' => !$caseType->enabled,
            'updated_by' => Auth::id()
        ]);

        return (CaseType::find($caseType->id))->toArrayAdminCaseTypesRelated();
    }

    public function destroy($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $caseType = $model->slug;

        $caseType->delete();

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }
}
?>