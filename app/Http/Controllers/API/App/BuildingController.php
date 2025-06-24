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
use App\Models\Building;
use App\Models\Resident;
use App\Models\BarangayTemplate;
use App\Models\BarangayDocument;
use App\Models\BarangayPurok;
use App\Models\BarangayProfile;
use App\Models\BarangayStreet;
use App\Models\BarangayAttachment;

use App\Http\Repositories\App\BuildingRepository as Repository;

use App\Http\Requests\App\Building\StoreRequest;
use App\Http\Requests\App\Building\UpdateRequest;
use App\Http\Requests\App\Building\UpdatePhotoRequest;
use App\Http\Requests\App\Building\StoreAttachmentRequest;
use App\Http\Requests\App\Building\UpdateAttachmentRequest;

class BuildingController extends Controller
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
                'buildings-related' => true,
            ]);

            $model = new Building;

            return $model->where('barangay_id', $barangay->barangay_id)
                        ->where(function($q) use ($request)
                        {
                            if($request->has('search') && $request->get('search')):
                                $q->where('ownerName', 'LIKE', '%'.$request->get('search').'%');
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
                                
                                if ($dataSetting->kabataan_merge_buildings_kapitan):
                                    $q->whereIn('registered_domain', [1,2]);
                                else:
                                    $q->where('registered_domain', 2);
                                endif;

                            else:

                                if ($dataSetting->kapitan_merge_buildings_kabataan):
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
                'buildings-related' => true,
            ]);

            $model = new Building;

            return $model->where(function($q) use ($request)
                        {
                            if($request->has('search') && $request->get('search')):
                                $q->where('ownerName', 'LIKE', '%'.$request->get('search').'%');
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
            'buildings-related' => true
        ]);

        return $this->repository->store($formRequest);
    }

    public function show(Request $request, $code)
    {
        $request->merge([
            'buildings-related' => true
        ]);

        return $this->repository->show($request, $code);
    }

    public function showContact(Request $request, $code)
    {
        $request->merge([
            'buildings-sms-related' => true
        ]);

        return $this->repository->showContact($request, $code);
    }

    public function edit(Request $request, $code)
    {
        $request->merge([
            'buildings-related' => true
        ]);

        return $this->repository->edit($request, $code);
    }

    public function update(Request $request, UpdateRequest $formRequest, $code)
    {
        $request->merge([
            'buildings-related' => true
        ]);

        return $this->repository->update($request, $code);
    }

    public function updateOwnerPhoto(Request $request, UpdatePhotoRequest $formRequest, $code)
    {
        $request->merge([
            'buildings-related' => true
        ]);

        return $this->repository->updateOwnerPhoto($request, $code);
    }

    public function destroy(Request $request, $code)
    {
        $request->merge([
            'building-deletion' => true
        ]);

        return $this->repository->destroy($request, $code);
    }

    public function showDocuments(Request $request, $code)
    {
        $module = Slug::findCodeOrDie($code);

        $filters = [
            'constituentType' => 'App\\Models\\Building',
            'constituentId' => $module->slug_id
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'building-documents-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
        ]);

        $model = new BarangayDocument;

        return $model->build();
    }

    public function showAttachments(Request $request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $building = $model->slug;

        $filters = [
            'moduleType' => 'App\\Models\\Building',
            'moduleId' => $building->id
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'building-attachments-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
        ]);

        $model = new BarangayAttachment;

        return $model->build();
    }

    public function storeAttachment(Request $request, StoreAttachmentRequest $formRequest, $code)
    {
        $request->merge([
            'building-attachments-related' => true
        ]);

        return $this->repository->storeAttachment($formRequest, $code);
    }

    public function updateAttachment(Request $request, UpdateAttachmentRequest $formRequest, $code, $id)
    {
        $request->merge([
            'building-attachments-related' => true
        ]);

        return $this->repository->updateAttachment($formRequest, $code, $id);
    }

    public function destroyAttachment(Request $request, $code, $id)
    {
        $request->merge([
            'building-attachment-deletion' => true
        ]);

        return $this->repository->destroyAttachment($request, $code, $id);
    }

    public function showActivities(Request $request, $code)
    {
        $module = Slug::findCodeOrDie($code);

        $filters = [
            'activityType' => 'App\\Models\\Building',
            'activityId' => $module->slug_id
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'buildings-related' => true,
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
            'building-options' => true,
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
            'building-options' => true,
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
            'building-options' => true,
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
            'building-options' => true,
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
            'building-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayStreet;

        return $model->build();
    }

    public function residentsOptions(Request $request)
    {
        $sorts = [
            'lastName' => 'asc'
        ];

        $request->merge([
            'building-options' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'limit' => 50
        ]);

        $model = new Resident;

        $model->searchByWords = true;

        return $model->build();
    }

    public function templatesOptions(Request $request, $code)
    {
        $buildingSlug = Slug::findCodeOrDie($code);

        $building = $buildingSlug->slug;

        $barangay = BarangayProfile::where('barangay_id', $building->barangay_id)->first();

        if(!$barangay) return response([
            'data' => []
        ], 200);

        $filters = [
            'brgyCode' => $barangay->slug->code,
            'constituentTypeId' => 4
        ];
        
        $sorts = [
            'name' => 'asc'
        ];

        $request->merge([
            'building-options' => true,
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
            'building-barangays-filters' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayProfile;

        return $model->build();
    }
}
