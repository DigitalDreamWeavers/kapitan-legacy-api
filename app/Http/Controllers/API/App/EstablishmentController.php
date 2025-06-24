<?php

namespace App\Http\Controllers\API\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\City;
use App\Models\Province;
use App\Models\Barangay;
use App\Models\Activity;
use App\Models\Establishment;
use App\Models\Resident;
use App\Models\BarangayTemplate;
use App\Models\BarangayProfile;
use App\Models\BarangayDocument;
use App\Models\BarangayPurok;
use App\Models\BarangayStreet;
use App\Models\BarangayBusinessType;
use App\Models\BarangayAttachment;

use App\Http\Repositories\App\EstablishmentRepository as Repository;

use App\Http\Requests\App\Establishment\StoreRequest;
use App\Http\Requests\App\Establishment\UpdateRequest;
use App\Http\Requests\App\Establishment\UpdatePhotoRequest;
use App\Http\Requests\App\Establishment\StoreAttachmentRequest;
use App\Http\Requests\App\Establishment\UpdateAttachmentRequest;

class EstablishmentController extends Controller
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
                'establishments-related' => true,
            ]);

            $model = new Establishment;

            return $model->where('barangay_id', $barangay->barangay_id)
                        ->where(function($q) use ($request)
                        {
                            if($request->has('search') && $request->get('search')):
                                $q->where('name', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('type', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('owner_name', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('address', 'LIKE', '%'.$request->get('search').'%');
                            endif;
                        })
                        ->where(function($q) use ($request)
                        {
                            if($request->has('range') && $request->get('range')['dateRegistered']):
                                $dates = explode(',', $request->get('range')['dateRegistered']);

                                $q->whereDate('date_registered', $dates[0])
                                    ->orWhereDate('date_registered', $dates[1])
                                    ->orWhereBetween('date_registered', [$dates[0], $dates[1]]);
                            endif;
                        })
                        ->where(function($q) use ($barangayAccount, $dataSetting)
                        {
                            if ($barangayAccount->barangay_position_id == 6):
                                
                                if ($dataSetting->kabataan_merge_establishments_kapitan):
                                    $q->whereIn('registered_domain', [1,2]);
                                else:
                                    $q->where('registered_domain', 2);
                                endif;

                            else:

                                if ($dataSetting->kapitan_merge_establishments_kabataan):
                                    $q->whereIn('registered_domain', [1,2]);
                                else:
                                    $q->where('registered_domain', 1);
                                endif;
                                
                            endif;
                        })
                        ->orderBy('date_registered', 'desc')
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);
        else:

            $request->merge([
                'establishments-related' => true,
            ]);

            $model = new Establishment;

            return $model->where(function($q) use ($request)
                        {
                            if($request->has('search') && $request->get('search')):
                                $q->where('name', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('type', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('owner_name', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('address', 'LIKE', '%'.$request->get('search').'%');
                            endif;
                        })
                        ->where(function($q) use ($request)
                        {
                            if($request->has('filter') && $request->get('filter')['brgyId']):
                                $q->where('barangay_id', $request->get('filter')['brgyId']);
                            endif;
                        })
                        ->where(function($q) use ($request)
                        {
                            if($request->has('range') && $request->get('range')['dateRegistered']):
                                $dates = explode(',', $request->get('range')['dateRegistered']);

                                $q->whereDate('date_registered', $dates[0])
                                    ->orWhereDate('date_registered', $dates[1])
                                    ->orWhereBetween('date_registered', [$dates[0], $dates[1]]);
                            endif;
                        })
                        ->orderBy('date_registered', 'desc')
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);

        endif;
    }

    public function store(Request $request, StoreRequest $formRequest)
    {
        $request->merge([
            'establishments-related' => true
        ]);

        return $this->repository->store($formRequest);
    }

    public function show(Request $request, $code)
    {
        $request->merge([
            'establishments-related' => true
        ]);

        return $this->repository->show($request, $code);
    }

    public function edit(Request $request, $code)
    {
        $request->merge([
            'establishments-related' => true
        ]);

        return $this->repository->edit($request, $code);
    }

    public function showContact(Request $request, $code)
    {
        $request->merge([
            'establishments-sms-related' => true
        ]);

        return $this->repository->showContact($request, $code);
    }

    public function update(Request $request, UpdateRequest $formRequest, $code)
    {
        $request->merge([
            'establishments-related' => true
        ]);

        return $this->repository->update($request, $code);
    }

    public function updateOwnerPhoto(Request $request, UpdatePhotoRequest $formRequest, $code)
    {
        $request->merge([
            'establishments-related' => true
        ]);

        return $this->repository->updateOwnerPhoto($request, $code);
    }

    public function destroy(Request $request, $code)
    {
        $request->merge([
            'establishment-deletion' => true
        ]);

        return $this->repository->destroy($request, $code);
    }

    
    public function showDocuments(Request $request, $code)
    {
        $module = Slug::findCodeOrDie($code);

        $filters = [
            'constituentType' => 'App\\Models\\Establishment',
            'constituentId' => $module->slug_id
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'establishment-documents-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
        ]);

        $model = new BarangayDocument;

        return $model->build();
    }

    public function showAttachments(Request $request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $establishment = $model->slug;

        $filters = [
            'moduleType' => 'App\\Models\\Establishment',
            'moduleId' => $establishment->id
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'establishment-attachments-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
        ]);

        $model = new BarangayAttachment;

        return $model->build();
    }

    public function storeAttachment(Request $request, StoreAttachmentRequest $formRequest, $code)
    {
        $request->merge([
            'establishment-attachments-related' => true
        ]);

        return $this->repository->storeAttachment($formRequest, $code);
    }

    public function updateAttachment(Request $request, UpdateAttachmentRequest $formRequest, $code, $id)
    {
        $request->merge([
            'establishment-attachments-related' => true
        ]);

        return $this->repository->updateAttachment($formRequest, $code, $id);
    }

    public function destroyAttachment(Request $request, $code, $id)
    {
        $request->merge([
            'establishment-attachment-deletion' => true
        ]);

        return $this->repository->destroyAttachment($request, $code, $id);
    }

    public function showActivities(Request $request, $code)
    {
        $module = Slug::findCodeOrDie($code);

        $filters = [
            'activityType' => 'App\\Models\\Establishment',
            'activityId' => $module->slug_id
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'establishments-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
        ]);

        $model = new Activity;

        return $model->build();
    }

    public function provincesOptions(Request $request)
    {
        $sorts = [
            'name' => 'asc'
        ];

        $request->merge([
            'establishment-options' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new Province;

        return $model->build();
    }

    public function citiesOptions(Request $request)
    {
        $sorts = [
            'name' => 'asc'
        ];

        $request->merge([
            'establishment-options' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new City;

        return $model->build();
    }

    public function barangaysOptions(Request $request)
    {
        $sorts = [
            'name' => 'asc'
        ];

        $request->merge([
            'establishment-options' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new Barangay;

        return $model->build();
    }

    public function puroksOptions(Request $request, $barangayCode)
    {
        $barangaySlug = Slug::findCodeOrDie($barangayCode);

        $sorts = [
            'orderNo' => 'asc'
        ];

        $filters = [
            'brgyCode' => $barangayCode
        ];

        $request->merge([
            'establishment-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayPurok;

        return $model->build();
    }

    public function streetsOptions(Request $request, $barangayCode)
    {
        $barangaySlug = Slug::findCodeOrDie($barangayCode);

        $sorts = [
            'orderNo' => 'asc'
        ];

        $filters = [
            'brgyCode' => $barangayCode
        ];

        $request->merge([
            'establishment-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayStreet;

        return $model->build();
    }

    public function businessTypesOptions(Request $request, $barangayCode)
    {
        $barangaySlug = Slug::findCodeOrDie($barangayCode);

        $sorts = [
            'orderNo' => 'asc'
        ];

        $filters = [
            'brgyCode' => $barangayCode
        ];

        $request->merge([
            'establishment-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayBusinessType;

        return $model->build();
    }

    public function residentsOptions(Request $request)
    {
        $sorts = [
            'lastName' => 'asc'
        ];

        $request->merge([
            'establishment-options' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'limit' => 50
        ]);

        $model = new Resident;

        $model->searchByWords = true;

        return $model->build();
    }

    public function templatesOptions(Request $request, $code)
    {
        $establishmentSlug = Slug::findCodeOrDie($code);

        $establishment = $establishmentSlug->slug;

        $barangay = BarangayProfile::where('barangay_id', $establishment->barangay_id)->first();

        if(!$barangay) return response([
            'data' => []
        ], 200);

        $filters = [
            'brgyCode' => $barangay->slug->code,
            'constituentTypeId' => 3
        ];
        
        $sorts = [
            'name' => 'asc'
        ];

        $request->merge([
            'establishment-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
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
            'establishment-barangays-filters' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayProfile;

        return $model->build();
    }
}
