<?php

namespace App\Http\Controllers\API\Administration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\Activity;
use App\Models\BarangayProfile;
use App\Models\BarangayTemplate;
use App\Models\BarangayOfficial;
use App\Models\BarangayAccount;
use App\Models\DocumentType;

use App\Http\Repositories\Administration\TemplateRepository as Repository;

use App\Http\Requests\Administration\Template\StoreRequest;
use App\Http\Requests\Administration\Template\UpdateRequest;
use App\Http\Requests\Administration\Template\UpdatePhotoRequest;

class TemplateController extends Controller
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
            'admin-templates-related' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts)
        ]);

        $model = new BarangayTemplate;

        return $model->build();
    }

    public function show(Request $request, $code)
    {
        $request->merge([
            'admin-templates-related' => true,
        ]);

        $model = Slug::findCodeOrDie($code);

        $template = $model->slug;

        return $template->toArrayAdminTemplatesRelated();
    }

    public function edit(Request $request, $code)
    {
        $request->merge([
            'admin-templates-related' => true,
        ]);

        $model = Slug::findCodeOrDie($code);

        $template = $model->slug;

        return $template->toArrayEditAdminTemplatesRelated();
    }

    public function store(Request $request, StoreRequest $formRequest)
    {
        $request->merge([
            'admin-templates-related' => true,
        ]);

        return $this->repository->store($formRequest);
    }

    public function update(Request $request, UpdateRequest $formRequest, $code)
    {
        $request->merge([
            'admin-templates-related' => true,
        ]);

        return $this->repository->update($formRequest, $code);
    }

    public function updateBorder(Request $request, UpdatePhotoRequest $formRequest, $code)
    {
        $request->merge([
            'admin-templates-related' => true,
        ]);

        return $this->repository->updateBorder($formRequest, $code);
    }

    public function updateLeftSignature(Request $request, UpdatePhotoRequest $formRequest, $code)
    {
        $request->merge([
            'admin-templates-related' => true,
        ]);

        return $this->repository->updateLeftSignature($formRequest, $code);
    }

    public function updateRightSignature(Request $request, UpdatePhotoRequest $formRequest, $code)
    {
        $request->merge([
            'admin-templates-related' => true,
        ]);

        return $this->repository->updateRightSignature($formRequest, $code);
    }

    public function destroy(Request $request, $code)
    {
        $request->merge([
            'admin-template-deletion' => true,
        ]);

        return $this->repository->destroy($request, $code);
    }

    public function showActivities(Request $request, $code)
    {
        $module = Slug::findCodeOrDie($code);

        $filters = [
            'activityType' => 'App\\Models\\BarangayTemplate',
            'activityId' => $module->slug_id
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'admin-templates-related' => true,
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
            'admin-template-options' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayProfile;

        return $model->build();
    }

    public function documentTypesOptions(Request $request)
    {
        $sorts = [
            'name' => 'asc'
        ];

        $filters = [
            'enabled' => 1
        ];

        $request->merge([
            'admin-template-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new DocumentType;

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
            'admin-template-options' => true,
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
            'admin-template-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayOfficial;

        return $model->build();
    }
}
