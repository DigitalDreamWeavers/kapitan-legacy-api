<?php

namespace App\Http\Controllers\API\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\Activity;
use App\Models\BarangayCase;
use App\Models\BarangayProfile;
use App\Models\BarangayCaseDocument;
use App\Models\BarangayCaseProceeding;
use App\Models\BarangayCaseSettlement;
use App\Models\BarangayCaseMember;
use App\Models\BarangayCaseOfficer;
use App\Models\BarangayOfficial;
use App\Models\BarangayCaseTemplate;

use App\Http\Repositories\App\CaseRepository as Repository;

use App\Http\Requests\App\LuponCase\StoreRequest;
use App\Http\Requests\App\LuponCase\UpdateRequest;
use App\Http\Requests\App\LuponCase\UpdatePangkatRequest;
use App\Http\Requests\App\LuponCase\StoreCaseProceedingRequest;
use App\Http\Requests\App\LuponCase\UpdateCaseProceedingRequest;
use App\Http\Requests\App\LuponCase\StoreCaseSettlementRequest;
use App\Http\Requests\App\LuponCase\UpdateCaseSettlementRequest;
use App\Http\Requests\App\LuponCase\StoreCaseDocumentRequest;
use App\Http\Requests\App\LuponCase\UpdateCaseDocumentRequest;

class CaseController extends Controller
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
                'cases-related' => true,
            ]);

            $model = new BarangayCase;

            return $model->where('barangay_profile_id', $barangay->id)
                        ->where(function($q) use ($request)
                        {
                            if($request->has('search') && $request->get('search')):
                                $q->where('case_no', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('complainant_last_name', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('complainant_first_name', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('complainant_group_name', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('respondent_last_name', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('respondent_first_name', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('respondent_group_name', 'LIKE', '%'.$request->get('search').'%');
                            endif;
                        })
                        ->where(function($q) use ($barangayAccount, $dataSetting)
                        {
                            
                            if ($barangayAccount->barangay_position_id == 6):
                                
                                if ($dataSetting->kabataan_merge_cases_kapitan):
                                    $q->whereIn('registered_domain', [1,2]);
                                else:
                                    $q->where('registered_domain', 2);
                                endif;

                            else:

                                if ($dataSetting->kapitan_merge_cases_kabataan):
                                    $q->whereIn('registered_domain', [1,2]);
                                else:
                                    $q->where('registered_domain', 1);
                                endif;
                                
                            endif;
                        })
                        ->orderBy('case_filed_date', 'desc')
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);

        else:

            $request->merge([
                'cases-related' => true,
            ]);

            $model = new BarangayCase;

            return $model->where(function($q) use ($request)
                        {
                            if($request->has('search') && $request->get('search')):
                                $q->where('case_no', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('complainant_last_name', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('complainant_first_name', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('complainant_group_name', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('respondent_last_name', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('respondent_first_name', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('respondent_group_name', 'LIKE', '%'.$request->get('search').'%');
                            endif;
                        })
                        ->where(function($q) use ($request)
                        {
                            if($request->has('range') && $request->get('range')['caseFiled']):
                                $dates = explode(',', $request->get('range')['caseFiled']);

                                $q->whereDate('case_filed_date', $dates[0])
                                    ->orWhereDate('case_filed_date', $dates[1])
                                    ->orWhereBetween('case_filed_date', [$dates[0], $dates[1]]);
                            endif;
                        })
                        ->orderBy('case_filed_date', 'desc')
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);

        endif;
    }

    public function store(Request $request, StoreRequest $formRequest)
    {
        $request->merge([
            'cases-related' => true,
        ]);

        return $this->repository->store($formRequest);
    }

    public function show(Request $request, $code)
    {
        $request->merge([
            'cases-related' => true,
        ]);

        return $this->repository->show($request, $code);
    }

    public function edit(Request $request, $code)
    {
        $request->merge([
            'cases-related' => true,
        ]);

        return $this->repository->edit($request, $code);
    }

    public function showContact(Request $request, $code)
    {
        $request->merge([
            'cases-sms-related' => true
        ]);

        return $this->repository->showContact($request, $code);
    }

    public function update(Request $request, UpdateRequest $formRequest, $code)
    {
        $request->merge([
            'cases-related' => true,
        ]);

        return $this->repository->update($formRequest, $code);
    }

    public function updatePangkat(Request $request, UpdatePangkatRequest $formRequest, $code)
    {
        $request->merge([
            'cases-related' => true,
        ]);

        return $this->repository->updatePangkat($formRequest, $code);
    }

    public function manageMediator(Request $request, $code)
    {
        $request->merge([
            'cases-related' => true,
        ]);

        return $this->repository->manageMediator($request, $code);
    }

    public function manageConciliator(Request $request, $code)
    {
        $request->merge([
            'cases-related' => true,
        ]);

        return $this->repository->manageConciliator($request, $code);
    }

    public function manageCba(Request $request, $code)
    {
        $request->merge([
            'cases-related' => true,
        ]);

        return $this->repository->manageCba($request, $code);
    }

    public function destroy(Request $request, $code)
    {
        $request->merge([
            'case-deletion' => true,
        ]);

        return $this->repository->destroy($request, $code);
    }

    public function showCaseDocuments(Request $request, $code)
    {
        $module = Slug::findCodeOrDie($code);

        $filters = [
            'caseCode' => $code
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'case-documents-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
        ]);

        $model = new BarangayCaseDocument;

        return $model->build();
    }

    public function storeCaseDocument(Request $request, StoreCaseDocumentRequest $formRequest, $code)
    {
        $request->merge([
            'case-documents-related' => true,
        ]);

        return $this->repository->storeCaseDocument($formRequest, $code);
    }

    public function editCaseDocument(Request $request, $code, $id)
    {
        $request->merge([
            'case-documents-related' => true,
        ]);

        return $this->repository->editCaseDocument($request, $code, $id);
    }

    public function updateCaseDocument(Request $request, UpdateCaseDocumentRequest $formRequest, $code, $id)
    {
        $request->merge([
            'case-documents-related' => true,
        ]);

        return $this->repository->updateCaseDocument($formRequest, $code, $id);
    }

    public function printCaseDocument(Request $request, $code, $id)
    {
        $request->merge([
            'case-documents-related' => true,
        ]);

        return $this->repository->printCaseDocument($request, $code, $id);
    }

    public function destroyCaseDocument(Request $request, $code, $id)
    {
        $request->merge([
            'case-deletion' => true,
        ]);

        return $this->repository->destroyCaseDocument($request, $code, $id);
    }

    public function showCaseProceedings(Request $request, $code)
    {
        $module = Slug::findCodeOrDie($code);

        $filters = [
            'caseCode' => $code
        ];

        $sorts = [
            'scheduledDate' => 'desc',
            'created' => 'desc'
        ];

        $request->merge([
            'cases-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
        ]);

        $model = new BarangayCaseProceeding;

        return $model->build();
    }

    public function editCaseProceeding(Request $request, $code, $id)
    {
        $request->merge([
            'cases-related' => true,
        ]);

        return $this->repository->editCaseProceeding($request, $code, $id);
    }

    public function storeCaseProceeding(Request $request, StoreCaseProceedingRequest $formRequest, $code)
    {
        $request->merge([
            'cases-related' => true,
        ]);

        return $this->repository->storeCaseProceeding($formRequest, $code);
    }

    public function updateCaseProceeding(Request $request, UpdateCaseProceedingRequest $formRequest, $code, $id)
    {
        $request->merge([
            'cases-related' => true,
        ]);

        return $this->repository->updateCaseProceeding($formRequest, $code, $id);
    }

    public function destroyCaseProceeding(Request $request, $code, $id)
    {
        $request->merge([
            'case-proceeding-deletion' => true,
        ]);

        return $this->repository->destroyCaseProceeding($request, $code, $id);
    }

    public function showCaseSettlements(Request $request, $code)
    {
        $module = Slug::findCodeOrDie($code);

        $filters = [
            'caseCode' => $code
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'cases-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
        ]);

        $model = new BarangayCaseSettlement;

        return $model->build();
    }

    public function editCaseSettlement(Request $request, $code, $id)
    {
        $request->merge([
            'cases-related' => true,
        ]);

        return $this->repository->editCaseSettlement($request, $code, $id);
    }

    public function storeCaseSettlement(Request $request, StoreCaseSettlementRequest $formRequest, $code)
    {
        $request->merge([
            'cases-related' => true,
        ]);

        return $this->repository->storeCaseSettlement($formRequest, $code);
    }

    public function updateCaseSettlement(Request $request, UpdateCaseSettlementRequest $formRequest, $code, $id)
    {
        $request->merge([
            'cases-related' => true,
        ]);

        return $this->repository->updateCaseSettlement($formRequest, $code, $id);
    }

    public function destroyCaseSettlement(Request $request, $code, $id)
    {
        $request->merge([
            'case-settlement-deletion' => true,
        ]);

        return $this->repository->destroyCaseSettlement($request, $code, $id);
    }

    public function showCaseTemplate(Request $request, $code, $templateCode)
    {
        $request->merge([
            'case-template-related' => true,
        ]);

        return $this->repository->showCaseTemplate($request, $code, $templateCode);
    }

    public function showCaseForDocument(Request $request, $code)
    {
        $request->merge([
            'case-template-related' => true,
        ]);

        return $this->repository->showCaseForDocument($request, $code);
    }

    public function generateCaseDocument(Request $request, GenerateCaseDocumentRequest $formRequest, $code)
    {
        $request->merge([
            'case-documents-related' => true,
        ]);

        return $this->repository->generateCaseDocument($request, $code);
    }

    public function showActivities(Request $request, $code)
    {
        $module = Slug::findCodeOrDie($code);

        $filters = [
            'activityType' => 'App\\Models\\BarangayCase',
            'activityId' => $module->slug_id
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'cases-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
        ]);

        $model = new Activity;

        return $model->build();
    }

    public function printConsolidatedReport(Request $request)
    {
        ini_set('max_execution_time', 500);

        $dates = $this->queryDates($request);

        return $this->repository->printConsolidatedReport($request, $dates);
    }

    public function barangaysOptions(Request $request)
    {
        $sorts = [
            'barangayName' => 'asc'
        ];

        $request->merge([
            'case-options' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayProfile;

        return $model->build();
    }

    public function showBarangayOption(Request $request, $barangayCode)
    {
        $barangaySlug = Slug::findCodeOrDie($barangayCode);

        $barangay = $barangaySlug->slug;

        return $barangay->toArrayCaseOptions();
    }

    public function barangayProfilesFilters(Request $request)
    {
        $sorts = [
            'barangayName' => 'asc'
        ];

        $request->merge([
            'case-barangays-filters' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayProfile;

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
            'case-options' => true,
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
            'case-options' => true,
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
            'case-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayCaseOfficer;

        return $model->build();
    }

    public function caseTemplatesOptions(Request $request, $barangayCode, $caseLevel)
    {
        $filters = [
            'brgyCode' => $barangayCode,
            'caseLevel' => $caseLevel
        ];

        $sorts = [
            'orderNo' => 'asc',
            'name' => 'asc',
        ];

        $request->merge([
            'case-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayCaseTemplate;

        return $model->build();
    }
}
