<?php

namespace App\Http\Controllers\API\Administration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\BarangayProfile;
use App\Models\BarangayIdentificationTemplate;
use App\Models\BarangayOfficial;
use App\Models\BarangayAccount;

use App\Http\Repositories\Administration\IDTemplateRepository as Repository;

use App\Http\Requests\Administration\IDTemplate\StoreRequest;
use App\Http\Requests\Administration\IDTemplate\UpdateRequest;
use App\Http\Requests\Administration\IDTemplate\UpdatePhotoRequest;

class IDTemplateController extends Controller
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
            'admin-id-templates-related' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts)
        ]);

        $model = new BarangayIdentificationTemplate;

        return $model->build();
    }

    public function store(Request $request, StoreRequest $formRequest)
    {
        $request->merge([
            'admin-id-templates-related' => true,
        ]);

        return $this->repository->store($formRequest);
    }

    public function show(Request $request, $code)
    {
        $request->merge([
            'admin-id-templates-related' => true,
        ]);

        $model = Slug::findCodeOrDie($code);

        $idTemplate = $model->slug;

        return $idTemplate->toArrayAdminIDTemplatesRelated();
    }

    public function edit(Request $request, $code)
    {
        $request->merge([
            'admin-templates-related' => true,
        ]);

        $model = Slug::findCodeOrDie($code);

        $template = $model->slug;

        return $template->toArrayAdminIDTemplatesEdit();
    }

    public function update(Request $request, UpdateRequest $formRequest, $code)
    {
        $request->merge([
            'admin-id-templates-related' => true,
        ]);

        return $this->repository->update($formRequest, $code);
    }

    public function updateLeftSignature(Request $request, UpdatePhotoRequest $formRequest, $code)
    {
        $request->merge([
            'admin-id-templates-related' => true,
        ]);

        return $this->repository->updateLeftSignature($formRequest, $code);
    }

    public function updateRightSignature(Request $request, UpdatePhotoRequest $formRequest, $code)
    {
        $request->merge([
            'admin-id-templates-related' => true,
        ]);

        return $this->repository->updateRightSignature($formRequest, $code);
    }

    public function destroy(Request $request, $code)
    {
        $request->merge([
            'admin-id-template-deletion' => true,
        ]);

        return $this->repository->destroy($request, $code);
    }

    public function barangaysOptions(Request $request)
    {
        $sorts = [
            'barangayName' => 'asc'
        ];

        $request->merge([
            'admin-id-template-options' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayProfile;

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
            'admin-id-template-options' => true,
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
            'admin-id-template-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayOfficial;

        return $model->build();
    }
}
