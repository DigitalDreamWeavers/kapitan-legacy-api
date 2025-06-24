<?php

namespace App\Http\Controllers\API\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\City;
use App\Models\Resident;
use App\Models\Province;
use App\Models\Barangay;
use App\Models\Activity;
use App\Models\BarangayTemplate;
use App\Models\BarangayPurok;
use App\Models\BarangayProfile;
use App\Models\BarangayStreet;
use App\Models\BarangayDocument;
use App\Models\BarangayIdentificationTemplate;
use App\Models\ResidentRelative;
use App\Models\ResidentCase;
use App\Models\BarangayAttachment;

use App\Http\Repositories\App\ResidentRepository as Repository;

use App\Http\Requests\App\Resident\CheckRequest;
use App\Http\Requests\App\Resident\StoreRequest;
use App\Http\Requests\App\Resident\UpdateRequest;
use App\Http\Requests\App\Resident\UpdatePhotoRequest;
use App\Http\Requests\App\Resident\UpdateThumbmarkRequest;
use App\Http\Requests\App\Resident\ArrangeRelativesRequest;
use App\Http\Requests\App\Resident\StoreRelativeRequest;
use App\Http\Requests\App\Resident\StoreAttachmentRequest;
use App\Http\Requests\App\Resident\UpdateAttachmentRequest;

class ResidentController extends Controller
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
                'residents-related' => true
            ]);

            $model = new Resident;

            return $model->where('barangay_id', $barangay->barangay_id)
                        ->where(function($q) use ($request)
                        {
                            if($request->has('firstName') && $request->get('firstName')):
                                $q->where('first_name', 'LIKE', '%'.$request->get('firstName').'%');
                            endif;

                            if($request->has('middleName') && $request->get('middleName')):
                                $q->where('middle_name', 'LIKE', '%'.$request->get('middleName').'%');
                            endif;

                            if($request->has('lastName') && $request->get('lastName')):
                                $q->where('last_name', 'LIKE', '%'.$request->get('lastName').'%');
                            endif;

                            if($request->has('filter')):
                                
                                if(isset($request->get('filter')['isHousehold'])):
                                    $q->where('is_household', $request->get('filter')['isHousehold']);
                                endif;
                                
                                if(isset($request->get('filter')['gender'])):
                                    $q->where('gender', $request->get('filter')['gender']);
                                endif;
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
                                
                                if ($dataSetting->kabataan_merge_residents_kapitan):
                                    $q->whereIn('registered_domain', [1,2]);
                                else:
                                    $q->where('registered_domain', 2);
                                endif;

                            else:

                                if ($dataSetting->kapitan_merge_residents_kabataan):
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
                'residents-related' => true
            ]);

            $model = new Resident;

            return $model->where(function($q) use ($request)
                        {
                            if($request->has('firstName') && $request->get('firstName')):
                                $q->where('first_name', 'LIKE', '%'.$request->get('firstName').'%');
                            endif;

                            if($request->has('middleName') && $request->get('middleName')):
                                $q->where('middle_name', 'LIKE', '%'.$request->get('middleName').'%');
                            endif;

                            if($request->has('lastName') && $request->get('lastName')):
                                $q->where('last_name', 'LIKE', '%'.$request->get('lastName').'%');
                            endif;

                            if($request->has('filter')):
                                
                                if(isset($request->get('filter')['isHousehold'])):
                                    $q->where('is_household', $request->get('filter')['isHousehold']);
                                endif;
                                
                                if(isset($request->get('filter')['gender'])):
                                    $q->where('gender', $request->get('filter')['gender']);
                                endif;
                                
                                if(isset($request->get('filter')['brgyId'])):
                                    $q->where('barangay_id', $request->get('filter')['brgyId']);
                                endif;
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

    public function check(Request $request, CheckRequest $formRequest)
    {
        $request->merge([
            'resident-checking-related' => true
        ]);

        return $this->repository->check($formRequest);
    }

    public function store(Request $request, StoreRequest $formRequest)
    {
        $request->merge([
            'residents-related' => true
        ]);

        return $this->repository->store($formRequest);
    }

    public function show(Request $request, $code)
    {
        $request->merge([
            'residents-related' => true
        ]);

        return $this->repository->show($request, $code);
    }

    public function edit(Request $request, $code)
    {
        $request->merge([
            'residents-related' => true
        ]);

        return $this->repository->edit($request, $code);
    }

    public function update(Request $request, UpdateRequest $formRequest, $code)
    {
        $request->merge([
            'residents-related' => true
        ]);

        return $this->repository->update($request, $code);
    }

    public function updatePhoto(Request $request, UpdatePhotoRequest $formRequest, $code)
    {
        $request->merge([
            'residents-related' => true
        ]);

        return $this->repository->updatePhoto($request, $code);
    }

    public function updateLeftThumbmark(Request $request, UpdateThumbmarkRequest $formRequest, $code)
    {
        $request->merge([
            'residents-related' => true
        ]);

        return $this->repository->updateLeftThumbmark($request, $code);
    }

    public function updateRightThumbmark(Request $request, UpdateThumbmarkRequest $formRequest, $code)
    {
        $request->merge([
            'residents-related' => true
        ]);

        return $this->repository->updateRightThumbmark($request, $code);
    }

    public function showProfile(Request $request, $code)
    {
        $request->merge([
            'residents-profile-related' => true
        ]);

        return $this->repository->showProfile($request, $code);
    }

    public function showContact(Request $request, $code)
    {
        $request->merge([
            'residents-sms-related' => true
        ]);

        return $this->repository->showContact($request, $code);
    }

    public function download(Request $request)
    {
        $accountTypeId = Auth::user()->account->account_type_id;

        if ($accountTypeId == 2):

            $user = Auth::user();

            $barangay = $user->barangay();

            $barangayAccount = $user->account->barangayAccount;

            $dataSetting = $barangay->dataSetting;

            $registeredDomain = '1';

            if ($barangayAccount->barangay_position_id == 6):
                            
                if ($dataSetting->kabataan_merge_residents_kapitan):
                    $registeredDomain = '1,2';
                else:
                    $registeredDomain = '2';
                endif;

            else:

                if ($dataSetting->kapitan_merge_residents_kabataan):
                    $registeredDomain = '1,2';
                else:
                    $registeredDomain = '1';
                endif;
                
            endif;

            $filters = [
                'brgyId' => $barangay->barangay_id,
                'registeredDomain' => $registeredDomain
            ];
            
            $sorts = [
                'dateRegistered' => 'asc',
                'created' => 'desc'
            ];

            $request->merge([
                'residents-related' => true,
                'filter' => $this->handleQueries('filter', $request, $filters),
                'sort' => $this->handleQueries('sort', $request, $sorts),
                'all' => true
            ]);

            $model = new Resident;

            $residents = $model->build()['data'];

        else:

            $sorts = [
                'dateRegistered' => 'asc',
                'created' => 'desc'
            ];

            $request->merge([
                'residents-related' => true,
                'sort' => $this->handleQueries('sort', $request, $sorts),
                'all' => true
            ]);

            $model = new Resident;

            $residents = $model->build()['data'];

        endif;

        return $this->repository->download($request, $residents);
    }

    public function destroy(Request $request, $code)
    {
        $request->merge([
            'resident-deletion' => true
        ]);

        return $this->repository->destroy($request, $code);
    }

    public function storeIdentification(Request $request, $code)
    {
        $request->merge([
            'residents-related' => true,
        ]);

        return $this->repository->storeIdentification($request, $code);
    }

    public function downloadIdentification(Request $request, $code, $idCode)
    {
        $request->merge([
            'residents-related' => true,
        ]);

        return $this->repository->downloadIdentification($request, $code, $idCode);
    }

    
    public function showActivities(Request $request, $code)
    {
        $module = Slug::findCodeOrDie($code);

        $filters = [
            'activityType' => 'App\\Models\\Resident',
            'activityId' => $module->slug_id
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'residents-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
        ]);

        $model = new Activity;

        return $model->build();
    }

    public function showDocuments(Request $request, $code)
    {
        $module = Slug::findCodeOrDie($code);

        $filters = [
            'constituentType' => 'App\\Models\\Resident',
            'constituentId' => $module->slug_id
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'resident-documents-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
        ]);

        $model = new BarangayDocument;

        return $model->build();
    }

    public function showRelatives(Request $request, $code)
    {
        $filters = [
            'residentCode' => $code
        ];

        $sorts = [
            'orderNo' => 'asc'
        ];

        $request->merge([
            'resident-relatives-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new ResidentRelative;

        return $model->build();
    }

    public function arrangeRelatives(Request $request, ArrangeRelativesRequest $formRequest, $code)
    {
        $request->merge([
            'resident-relatives-related' => true
        ]);

        return $this->repository->arrangeRelatives($formRequest, $code);
    }

    public function storeRelative(Request $request, StoreRelativeRequest $formRequest, $code)
    {
        $request->merge([
            'resident-relatives-related' => true
        ]);

        return $this->repository->storeRelative($formRequest, $code);
    }

    public function destroyRelative(Request $request, $code, $id)
    {
        $request->merge([
            'resident-relative-deletion' => true
        ]);

        return $this->repository->destroyRelative($request, $code, $id);
    }

    public function showCases(Request $request, $code)
    {
        $filters = [
            'residentCode' => $code
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'resident-cases-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
        ]);

        $model = new ResidentCase;

        return $model->build();
    }

    public function updatePendingCase(Request $request, $code, $caseId)
    {
        $request->merge([
            'resident-cases-related' => true
        ]);

        return $this->repository->updatePendingCase($request, $code, $caseId);
    }

    public function updateConfirmCase(Request $request, $code, $caseId)
    {
        $request->merge([
            'resident-cases-related' => true
        ]);

        return $this->repository->updateConfirmCase($request, $code, $caseId);
    }

    public function destroyCase(Request $request, $code, $caseId)
    {
        $request->merge([
            'resident-case-deletion' => true
        ]);

        return $this->repository->destroyCase($request, $code, $caseId);
    }

    public function showAttachments(Request $request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $resident = $model->slug;

        $filters = [
            'moduleType' => 'App\\Models\\Resident',
            'moduleId' => $resident->id
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'resident-attachments-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
        ]);

        $model = new BarangayAttachment;

        return $model->build();
    }

    public function storeAttachment(Request $request, StoreAttachmentRequest $formRequest, $code)
    {
        $request->merge([
            'resident-attachments-related' => true
        ]);

        return $this->repository->storeAttachment($formRequest, $code);
    }

    public function updateAttachment(Request $request, UpdateAttachmentRequest $formRequest, $code, $id)
    {
        $request->merge([
            'resident-attachments-related' => true
        ]);

        return $this->repository->updateAttachment($formRequest, $code, $id);
    }

    public function destroyAttachment(Request $request, $code, $id)
    {
        $request->merge([
            'resident-attachment-deletion' => true
        ]);

        return $this->repository->destroyAttachment($request, $code, $id);
    }

    public function provincesOptions(Request $request)
    {
        $sorts = [
            'name' => 'asc'
        ];

        $request->merge([
            'resident-options' => true,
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
            'resident-options' => true,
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
            'resident-options' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new Barangay;

        return $model->build();
    }

    public function puroksOptions(Request $request)
    {
        $barangay = BarangayProfile::where('barangay_id', $request->input('barangayId'))->first();

        if(!$barangay) return response([
            'data' => []
        ], 200);

        $sorts = [
            'orderNo' => 'asc'
        ];

        $filters = [
            'brgyCode' => $barangay->slug->code
        ];

        $request->merge([
            'resident-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayPurok;

        return $model->build();
    }

    public function purokOptions(Request $request)
    {
        $model = Slug::findCodeOrDie($request->input('brgyCode'));

        $barangay = $model->slug;

        $sorts = [
            'orderNo' => 'asc'
        ];

        $filters = [
            'brgyCode' => $barangay->slug->code
        ];

        $request->merge([
            'resident-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayPurok;

        return $model->build();
    }

    public function streetsOptions(Request $request)
    {
        $barangay = BarangayProfile::where('barangay_id', $request->input('barangayId'))->first();

        if(!$barangay) return response([
            'data' => []
        ], 200);

        $sorts = [
            'orderNo' => 'asc'
        ];

        $filters = [
            'brgyCode' => $barangay->slug->code
        ];

        $request->merge([
            'resident-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayStreet;

        return $model->build();
    }

    public function streetOptions(Request $request)
    {
        $model = Slug::findCodeOrDie($request->input('brgyCode'));

        $barangay = $model->slug;

        $sorts = [
            'orderNo' => 'asc'
        ];

        $filters = [
            'brgyCode' => $barangay->slug->code
        ];

        $request->merge([
            'resident-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayStreet;

        return $model->build();
    }

    public function reportFieldOptions(Request $request)
    {
        $model = new Resident;

        return [
            'data' => $model->reportFieldOptions
        ];
    }

    public function templatesOptions(Request $request, $code)
    {
        $residentSlug = Slug::findCodeOrDie($code);

        $resident = $residentSlug->slug;

        $barangay = BarangayProfile::where('barangay_id', $resident->barangay_id)->first();

        if(!$barangay) return response([
            'data' => []
        ], 200);

        $filters = [
            'brgyCode' => $barangay->slug->code,
            'constituentTypeId' => 2
        ];
        
        $sorts = [
            'name' => 'asc'
        ];

        $request->merge([
            'resident-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayTemplate;

        return $model->build();
    }

    public function idTemplatesOptions(Request $request, $code)
    {
        $residentSlug = Slug::findCodeOrDie($code);

        $resident = $residentSlug->slug;

        $barangay = BarangayProfile::where('barangay_id', $resident->barangay_id)->first();

        if(!$barangay) return response([
            'data' => []
        ], 200);

        $filters = [
            'brgyCode' => $barangay->slug->code
        ];
        
        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'resident-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayIdentificationTemplate;

        return $model->build();
    }

    public function residentsOptions(Request $request, $code)
    {
        $request->merge([
            'resident-relative-options' => true,
        ]);

        $residentSlug = Slug::findCodeOrDie($code);
        $resident = $residentSlug->slug;

        $barangay = BarangayProfile::where('barangay_id', $resident->barangay_id)->first();

        if(!$barangay) return response([
            'data' => []
        ], 200);

        $model = new Resident;

        return $model->where('barangay_id', $barangay->barangay_id)
                    ->where(function($q) use ($request)
                    {
                        if($request->has('firstName') && $request->get('firstName')):
                            $q->where('first_name', 'LIKE', '%'.$request->get('firstName').'%');
                        endif;

                        if($request->has('middleName') && $request->get('middleName')):
                            $q->where('middle_name', 'LIKE', '%'.$request->get('middleName').'%');
                        endif;

                        if($request->has('lastName') && $request->get('lastName')):
                            $q->where('last_name', 'LIKE', '%'.$request->get('lastName').'%');
                        endif;
                    })
                    ->orderBy('first_name', 'asc')
                    ->get();
    }

    public function relationshipsOptions(Request $request)
    {
        $model = new ResidentRelative;

        return $model->relationships;
    }

    public function barangayProfilesFilters(Request $request)
    {
        $sorts = [
            'barangayName' => 'asc'
        ];

        $request->merge([
            'resident-barangays-filters' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayProfile;

        return $model->build();
    }
}
