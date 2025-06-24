<?php

namespace App\Http\Controllers\API\Administration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\Activity;
use App\Models\BarangayProfile;
use App\Models\BarangayCaseTemplate;
use App\Models\BarangayOfficial;
use App\Models\BarangayCaseMember;
use App\Models\BarangayCaseOfficer;
use App\Models\CaseType;

use App\Http\Repositories\Administration\CaseTemplateRepository as Repository;

use App\Http\Requests\Administration\CaseTemplate\StoreRequest;
use App\Http\Requests\Administration\CaseTemplate\UpdateRequest;

class CaseTemplateController extends Controller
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
            'admin-case-templates-related' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts)
        ]);

        $model = new BarangayCaseTemplate;

        return $model->build();
    }

    public function show(Request $request, $code)
    {
        $request->merge([
            'admin-case-templates-related' => true,
        ]);

        $model = Slug::findCodeOrDie($code);

        $template = $model->slug;

        return $template->toArrayAdminCaseTemplatesRelated();
    }

    public function edit(Request $request, $code)
    {
        $request->merge([
            'admin-case-templates-related' => true,
        ]);

        $model = Slug::findCodeOrDie($code);

        $template = $model->slug;

        return $template->toArrayEdit();
    }

    public function store(Request $request, StoreRequest $formRequest)
    {
        $request->merge([
            'admin-case-templates-related' => true,
        ]);

        return $this->repository->store($formRequest);
    }

    public function update(Request $request, UpdateRequest $formRequest, $code)
    {
        $request->merge([
            'admin-case-templates-related' => true,
        ]);

        return $this->repository->update($formRequest, $code);
    }

    public function destroy(Request $request, $code)
    {
        $request->merge([
            'admin-case-template-deletion' => true,
        ]);

        return $this->repository->destroy($request, $code);
    }

    public function showActivities(Request $request, $code)
    {
        $module = Slug::findCodeOrDie($code);

        $filters = [
            'activityType' => 'App\\Models\\BarangayCaseTemplate',
            'activityId' => $module->slug_id
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'admin-case-templates-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
        ]);

        $model = new Activity;

        return $model->build();
    }

    public function barangaysOptions(Request $request)
    {
        $sorts = [
            'barangayName' => 'asc'
        ];

        $request->merge([
            'admin-case-template-options' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayProfile;

        return $model->build();
    }

    public function barangaysFilters(Request $request)
    {
        $sorts = [
            'barangayName' => 'asc'
        ];

        $request->merge([
            'admin-case-template-filters' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayProfile;

        return $model->build();
    }

    public function caseTypesOptions(Request $request)
    {
        $sorts = [
            'name' => 'asc'
        ];

        $filters = [
            'enabled' => 1
        ];

        $request->merge([
            'admin-case-template-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new CaseType;

        return $model->build();
    }

    public function accountsOptions(Request $request, $barangayCode)
    {
        $filters = [
            'brgyCode' => $barangayCode
        ];

        $sorts = [
            'name' => 'asc'
        ];

        $request->merge([
            'admin-case-template-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayAccount;

        return $model->build();
    }

    public function officialsOptions(Request $request, $barangayCode)
    {
        $filters = [
            'brgyCode' => $barangayCode
        ];

        $sorts = [
            'name' => 'asc'
        ];

        $request->merge([
            'admin-case-template-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayOfficial;

        return $model->build();
    }

    public function caseMembersOptions(Request $request, $barangayCode)
    {
        $filters = [
            'brgyCode' => $barangayCode,
            'enabled' => 1
        ];

        $sorts = [
            'name' => 'asc'
        ];

        $request->merge([
            'admin-case-template-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayCaseMember;

        return $model->build();
    }

    public function caseOfficersOptions(Request $request, $barangayCode)
    {
        $filters = [
            'brgyCode' => $barangayCode,
            'enabled' => 1
        ];

        $sorts = [
            'name' => 'asc'
        ];

        $request->merge([
            'admin-case-template-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayCaseOfficer;

        return $model->build();
    }
}
