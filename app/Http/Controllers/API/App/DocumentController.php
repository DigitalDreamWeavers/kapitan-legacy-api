<?php

namespace App\Http\Controllers\API\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\Activity;
use App\Models\Resident;
use App\Models\Establishment;
use App\Models\Building;
use App\Models\BarangayProfile;
use App\Models\BarangayOfficial;
use App\Models\BarangayAccount;
use App\Models\BarangayDocument;
use App\Models\BarangayTemplate;

use App\Http\Repositories\App\DocumentRepository as Repository;

use App\Http\Requests\App\Document\StoreRequest;
use App\Http\Requests\App\Document\UpdateRequest;
use App\Http\Requests\App\Document\UpdatePhotoRequest;

class DocumentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.permission');

        $this->repository = new Repository;
    }

    public function index(Request $request)
    {
        $accountTypeId = Auth::user()->account->account_type_id;
        
        if($accountTypeId == 2):

            $user = Auth::user();

            $barangay = $user->barangay();

            $barangayAccount = $user->account->barangayAccount;

            $dataSetting = $barangay->dataSetting;

            $request->merge([
                'documents-related' => true,
            ]);

            $model = new BarangayDocument;

            return $model->where('barangay_profile_id', $barangay->id)
                        ->where(function($q) use ($request)
                        {
                            if($request->has('search') && $request->get('search')):
                                $q->where('code', 'LIKE', '%'.$request->get('search').'%');
                            endif;
                        })
                        ->where(function($q) use ($barangayAccount, $dataSetting)
                        {
                            
                            if ($barangayAccount->barangay_position_id == 6):
                                
                                if ($dataSetting->kabataan_merge_documents_kapitan):
                                    $q->whereIn('registered_domain', [1,2]);
                                else:
                                    $q->where('registered_domain', 2);
                                endif;

                            else:

                                if ($dataSetting->kapitan_merge_documents_kabataan):
                                    $q->whereIn('registered_domain', [1,2]);
                                else:
                                    $q->where('registered_domain', 1);
                                endif;
                                
                            endif;
                        })
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);

        else:

            $request->merge([
                'documents-related' => true,
            ]);

            $model = new BarangayDocument;

            return $model->where(function($q) use ($request)
                        {
                            if($request->has('search') && $request->get('search')):
                                $q->where('code', 'LIKE', '%'.$request->get('search').'%');
                            endif;
                        })
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);

        endif;
    }

    public function store(Request $request, StoreRequest $formRequest)
    {
        $request->merge([
            'documents-related' => true,
        ]);

        return $this->repository->store($formRequest);
    }

    public function show(Request $request, $code)
    {
        $request->merge([
            'documents-related' => true,
        ]);

        return $this->repository->show($request, $code);
    }

    public function edit(Request $request, $code)
    {
        $request->merge([
            'documents-related' => true,
        ]);

        return $this->repository->edit($request, $code);
    }

    public function update(Request $request, UpdateRequest $formRequest, $code)
    {
        $request->merge([
            'documents-related' => true,
        ]);

        return $this->repository->update($formRequest, $code);
    }

    public function updateLeftSignature(Request $request, UpdatePhotoRequest $formRequest, $code)
    {
        $request->merge([
            'documents-related' => true,
        ]);

        return $this->repository->updateLeftSignature($formRequest, $code);
    }

    public function updateRightSignature(Request $request, UpdatePhotoRequest $formRequest, $code)
    {
        $request->merge([
            'documents-related' => true,
        ]);

        return $this->repository->updateRightSignature($formRequest, $code);
    }

    public function updateLeftSignatureSubstitute(Request $request, UpdatePhotoRequest $formRequest, $code)
    {
        $request->merge([
            'documents-related' => true,
        ]);

        return $this->repository->updateLeftSignatureSubstitute($formRequest, $code);
    }

    public function updateRightSignatureSubstitute(Request $request, UpdatePhotoRequest $formRequest, $code)
    {
        $request->merge([
            'documents-related' => true,
        ]);

        return $this->repository->updateRightSignatureSubstitute($formRequest, $code);
    }

    public function destroy(Request $request, $code)
    {
        $request->merge([
            'document-deletion' => true,
        ]);

        return $this->repository->destroy($request, $code);
    }

    public function download(Request $request, $code)
    {
        $request->merge([
            'documents-related' => true,
        ]);

        return $this->repository->download($request, $code);
    }

    public function showActivities(Request $request, $code)
    {
        $module = Slug::findCodeOrDie($code);

        $filters = [
            'activityType' => 'App\\Models\\BarangayDocument',
            'activityId' => $module->slug_id
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'documents-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
        ]);

        $model = new Activity;

        return $model->build();
    }

    public function print(Request $request)
    {
        ini_set('max_execution_time', 500);

        $dates = $this->queryDates($request);

        return $this->repository->print($request, $dates);
    }

    public function showBarangayResidents(Request $request, $barangayCode)
    {
        $profileSlug = Slug::findCodeOrDie($barangayCode);
        $profile = $profileSlug->slug;

        $sorts = [
            'lastName' => 'asc'
        ];

        $filters = [
            'brgyId' => $profile->barangay_id
        ];

        $request->merge([
            'document-options' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'filter' => $this->handleQueries('filter', $request, $filters),
            'limit' => 50,
            'all' => true,
            'searchFields' => [
                'firstName' => ':first_name',
                'lastName' => ':last_name',
                'middleName' => ':last_name',
            ]
        ]);

        $model = new Resident;

        $model->searchByRequestFields = true;

        return $model->build();
    }

    public function showBarangayEstablishments(Request $request, $barangayCode)
    {
        $profileSlug = Slug::findCodeOrDie($barangayCode);
        $profile = $profileSlug->slug;

        $sorts = [
            'ownerName' => 'asc'
        ];

        $filters = [
            'brgyId' => $profile->barangay_id
        ];

        $request->merge([
            'document-options' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'filter' => $this->handleQueries('filter', $request, $filters),
            'limit' => 50,
            'all' => true,
        ]);

        $model = new Establishment;

        return $model->build();
    }

    public function showBarangayBuildings(Request $request, $barangayCode)
    {
        $profileSlug = Slug::findCodeOrDie($barangayCode);
        $profile = $profileSlug->slug;

        $sorts = [
            'ownerName' => 'asc'
        ];

        $filters = [
            'brgyId' => $profile->barangay_id
        ];

        $request->merge([
            'document-options' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'filter' => $this->handleQueries('filter', $request, $filters),
            'limit' => 50,
            'all' => true,
        ]);

        $model = new Building;

        return $model->build();
    }

    public function residentsOptions(Request $request)
    {
        $sorts = [
            'lastName' => 'asc'
        ];

        $request->merge([
            'document-options' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'limit' => 50,
            'all' => true,
            'searchFields' => [
                'firstName' => ':first_name',
                'lastName' => ':last_name',
                'middleName' => ':last_name',
            ]
        ]);

        $model = new Resident;

        $model->searchByRequestFields = true;

        return $model->build();
    }

    public function showResident(Request $request, $residentCode)
    {
        $residentSlug = Slug::findCodeOrDie($residentCode);

        $resident = $residentSlug->slug;

        return $resident->toArrayDocumentOptions();
    }

    public function establishmentsOptions(Request $request)
    {
        $sorts = [
            'ownerName' => 'asc'
        ];

        $request->merge([
            'document-options' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'limit' => 50,
            'all' => true
        ]);

        $model = new Establishment;

        return $model->build();
    }

    public function showEstablishment(Request $request, $establishmentCode)
    {
        $establishmentSlug = Slug::findCodeOrDie($establishmentCode);

        $establishment = $establishmentSlug->slug;

        return $establishment->toArrayDocumentOptions();
    }

    public function buildingsOptions(Request $request)
    {
        $sorts = [
            'ownerName' => 'asc'
        ];

        $request->merge([
            'document-options' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'limit' => 50,
            'all' => true
        ]);

        $model = new Building;

        return $model->build();
    }

    public function showBuilding(Request $request, $buildingCode)
    {
        $buildingSlug = Slug::findCodeOrDie($buildingCode);

        $building = $buildingSlug->slug;

        return $building->toArrayDocumentOptions();
    }

    public function barangaysOptions(Request $request)
    {
        $sorts = [
            'barangayName' => 'asc'
        ];

        $request->merge([
            'document-options' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayProfile;

        return $model->build();
    }

    public function showBarangay(Request $request, $barangayCode)
    {
        $barangaySlug = Slug::findCodeOrDie($barangayCode);

        $barangay = $barangaySlug->slug;

        return $barangay->toArrayDocumentOptions();
    }

    public function showBarangayOfficials(Request $request, $barangayCode)
    {
        $barangaySlug = Slug::findCodeOrDie($barangayCode);

        $sorts = [
            'orderNo' => 'asc'
        ];

        $filters = [
            'brgyCode' => $barangayCode,
            'registeredDomain' => 1
        ];

        $request->merge([
            'document-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayOfficial;

        return $model->build();
    }

    public function showBarangayAccounts(Request $request, $barangayCode)
    {
        $barangaySlug = Slug::findCodeOrDie($barangayCode);

        $sorts = [
            'orderNo' => 'asc'
        ];

        $filters = [
            'brgyCode' => $barangayCode
        ];

        $request->merge([
            'document-options' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'filter' => $this->handleQueries('filter', $request, $filters),
            'all' => true
        ]);

        $model = new BarangayAccount;

        return $model->build();
    }

    public function showBarangayTemplates(Request $request, $barangayCode)
    {
        $barangaySlug = Slug::findCodeOrDie($barangayCode);

        $sorts = [
            'name' => 'asc'
        ];

        $filters = [
            'brgyCode' => $barangayCode
        ];

        $request->merge([
            'document-options' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'filter' => $this->handleQueries('filter', $request, $filters),
            'all' => true
        ]);

        $model = new BarangayTemplate;

        return $model->build();
    }

    public function showBarangayTemplate(Request $request, $barangayCode, $templateCode)
    {
        $barangaySlug = Slug::findCodeOrDie($barangayCode);
        $barangay = $barangaySlug->slug;

        $templateSlug = Slug::findCodeOrDie($templateCode);
        $template = $templateSlug->slug;

        $template = $barangay->templates()->where('id', $template->id)->first();

        if(!$template) return abort(404, 'Template not found.');

        return $template->toArrayDocumentOptions();
    }

    public function templatesOptions(Request $request, $code)
    {
        $documentSlug = Slug::findCodeOrDie($code);

        $document = $documentSlug->slug;

        $barangay = $document->profile;

        $filters = [
            'brgyCode' => $barangay->slug->code,
            'constituentTypeId' => $document->constituent_type_id
        ];
        
        $sorts = [
            'name' => 'asc'
        ];

        $request->merge([
            'document-view-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayTemplate;

        return $model->build();
    }

    public function templatesFilters(Request $request)
    {
        $barangay = Auth::user()->barangay();

        $sorts = [
            'name' => 'asc'
        ];

        $filters = [
            'brgyCode' => $barangay->slug->code
        ];

        $request->merge([
            'document-template-filters' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'filter' => $this->handleQueries('filter', $request, $filters),
            'all' => true
        ]);

        $model = new BarangayTemplate;

        return $model->build();
    }

    public function barangayProfilesFilters(Request $request)
    {
        $sorts = [
            'barangayName' => 'asc'
        ];

        $request->merge([
            'document-barangays-filters' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayProfile;

        return $model->build();
    }
}
