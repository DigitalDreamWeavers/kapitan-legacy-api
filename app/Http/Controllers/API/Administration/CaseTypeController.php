<?php

namespace App\Http\Controllers\API\Administration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\Activity;
use App\Models\CaseType;

use App\Http\Repositories\Administration\CaseTypeRepository as Repository;

use App\Http\Requests\Administration\CaseType\StoreRequest;
use App\Http\Requests\Administration\CaseType\UpdateRequest;

class CaseTypeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.permission');

        $this->repository = new Repository;
    }

    public function index(Request $request)
    {
        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'admin-case-types-related' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts)
        ]);

        $model = new CaseType;

        return $model->build();
    }

    public function show(Request $request, $code)
    {
        $request->merge([
            'admin-case-types-related' => true
        ]);

        $model = Slug::findCodeOrDie($code);

        return $model->slug->toArrayAdminCaseTypesRelated();
    }

    public function edit(Request $request, $code)
    {
        $request->merge([
            'admin-case-types-related' => true
        ]);

        $model = Slug::findCodeOrDie($code);

        return $model->slug->toArrayEdit();
    }

    public function store(Request $request, StoreRequest $formRequest)
    {
        $request->merge([
            'admin-case-types-related' => true
        ]);

        return $this->repository->store($formRequest);
    }

    public function update(Request $request, UpdateRequest $formRequest, $code)
    {
        $request->merge([
            'admin-case-types-related' => true
        ]);

        return $this->repository->update($formRequest, $code);
    }

    public function updateStatus(Request $request, $code)
    {
        $request->merge([
            'admin-case-types-related' => true
        ]);

        return $this->repository->updateStatus($request, $code);
    }

    public function destroy(Request $request, $code)
    {
        $request->merge([
            'admin-case-type-deletion' => true
        ]);

        return $this->repository->destroy($request, $code);
    }
}
