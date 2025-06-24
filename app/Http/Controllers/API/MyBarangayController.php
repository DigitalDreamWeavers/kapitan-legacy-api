<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\Activity;
use App\Models\BarangayProfile;
use App\Models\BarangayOfficial;
use App\Models\BarangayAccount;
use App\Models\BarangayPurok;
use App\Models\BarangayStreet;
use App\Models\BarangayBusinessType;
use App\Models\BarangayCaseMember;
use App\Models\BarangayCaseOfficer;
use App\Models\Resident;
use App\Models\Establishment;
use App\Models\Building;
use App\Models\Province;
use App\Models\City;
use App\Models\Barangay;
use App\Models\BarangayPosition;
use App\Models\BarangayTemplate;
use App\Models\DocumentType;
use App\Models\CaseType;
use App\Models\Module;
use App\Models\Invoice;
use App\Models\InvoiceInclusion;
use App\Models\InvoiceAttachment;
use App\Models\BarangaySmsTransaction;
use App\Models\BarangaySmsRecipient;
use App\Models\BarangayCaseTemplate;

use App\Http\Repositories\MyBarangay\MyBarangayRepository as Repository;
use App\Http\Repositories\MyBarangay\BusinessTypeRepository;
use App\Http\Repositories\MyBarangay\CaseSettingRepository;
use App\Http\Repositories\MyBarangay\BillingRepository;
use App\Http\Repositories\MyBarangay\SmsRepository;
use App\Http\Repositories\MyBarangay\CaseMemberRepository;
use App\Http\Repositories\MyBarangay\CaseOfficerRepository;
use App\Http\Repositories\MyBarangay\CaseTemplateRepository;

use App\Http\Requests\MyBarangay\UpdateRequest;
use App\Http\Requests\MyBarangay\UpdatePhotoRequest;
use App\Http\Requests\MyBarangay\StoreOfficialRequest;
use App\Http\Requests\MyBarangay\UpdateOfficialRequest;
use App\Http\Requests\MyBarangay\ArrangeOfficialsRequest;
use App\Http\Requests\MyBarangay\StoreAccountRequest;
use App\Http\Requests\MyBarangay\UpdateAccountRequest;
use App\Http\Requests\MyBarangay\StoreTemplateRequest;
use App\Http\Requests\MyBarangay\UpdateTemplateRequest;
use App\Http\Requests\MyBarangay\ArrangePuroksRequest;
use App\Http\Requests\MyBarangay\StorePurokRequest;
use App\Http\Requests\MyBarangay\UpdatePurokRequest;
use App\Http\Requests\MyBarangay\ArrangeStreetsRequest;
use App\Http\Requests\MyBarangay\StoreStreetRequest;
use App\Http\Requests\MyBarangay\UpdateStreetRequest;
use App\Http\Requests\MyBarangay\ArrangeBusinessTypesRequest;
use App\Http\Requests\MyBarangay\StoreBusinessTypeRequest;
use App\Http\Requests\MyBarangay\UpdateBusinessTypeRequest;
use App\Http\Requests\MyBarangay\UpdateCaseSettingMediatorRequest;
use App\Http\Requests\MyBarangay\UpdateCaseSettingConciliatorRequest;
use App\Http\Requests\MyBarangay\UpdateCaseSettingCbaRequest;
use App\Http\Requests\MyBarangay\UpdateCaseSettingReportRequest;
use App\Http\Requests\MyBarangay\UpdateCaseSettingPrefixRequest;
use App\Http\Requests\MyBarangay\StoreBillingAttachmentRequest;
use App\Http\Requests\MyBarangay\StoreCaseMemberRequest;
use App\Http\Requests\MyBarangay\UpdateCaseMemberRequest;
use App\Http\Requests\MyBarangay\ArrangeCaseMembersRequest;
use App\Http\Requests\MyBarangay\StoreSmsTransactionRequest;
use App\Http\Requests\MyBarangay\UpdateSmsRecipientRequest;
use App\Http\Requests\MyBarangay\UpdateSmsTransactionMessageRequest;
use App\Http\Requests\MyBarangay\StoreCaseOfficerRequest;
use App\Http\Requests\MyBarangay\UpdateCaseOfficerRequest;
use App\Http\Requests\MyBarangay\ArrangeCaseOfficersRequest;
use App\Http\Requests\MyBarangay\UpdateCaseSettingRequest;
use App\Http\Requests\MyBarangay\StoreCaseTemplateRequest;
use App\Http\Requests\MyBarangay\UpdateCaseTemplateRequest;

class MyBarangayController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.permission');

        $this->repository = new Repository;
        $this->businessTypeRepository = new BusinessTypeRepository;
        $this->caseSettingRepository = new CaseSettingRepository;
        $this->billingRepository = new BillingRepository;
        $this->smsRepository = new SmsRepository;
        $this->caseMemberRepository = new CaseMemberRepository;
        $this->caseOfficerRepository = new CaseOfficerRepository;
        $this->caseTemplateRepository = new CaseTemplateRepository;
    }

    public function index(Request $request)
    {
        $request->merge([
            'my-barangay-related' => true,
        ]);

        $barangay = Auth::user()->barangay();

        return $barangay->toArrayMyBarangayRelated();
    }

    public function update(Request $request, UpdateRequest $formRequest)
    {
        $request->merge([
            'barangay-related' => true
        ]);

        return $this->repository->update($formRequest);
    }

    public function updateBarangayLogo(Request $request, UpdatePhotoRequest $formRequest)
    {
        $request->merge([
            'barangay-related' => true
        ]);

        return $this->repository->updateBarangayLogo($formRequest);
    }

    public function updateCityLogo(Request $request, UpdatePhotoRequest $formRequest)
    {
        $request->merge([
            'barangay-related' => true
        ]);

        return $this->repository->updateCityLogo($formRequest);
    }

    public function updateKabataanLogo(Request $request, UpdatePhotoRequest $formRequest)
    {
        $request->merge([
            'barangay-related' => true
        ]);

        return $this->repository->updateKabataanLogo($formRequest);
    }

    public function showAddress(Request $request)
    {
        $request->merge([
            'barangay-related' => true
        ]);

        $barangay = Auth::user()->barangay();

        return [
            'barangay' => $barangay->barangay->toArrayMyBarangayRelated(),
            'city' => $barangay->city,
            'province' => $barangay->province
        ];
    }

    public function showOfficials(Request $request)
    {
        $user = Auth::user();

        $account = $user->account;

        $barangay = $user->barangay();

        $barangayAccount = $account->barangayAccount;

        $filters = [
            'brgyCode' => $barangay->slug->code,
            'registeredDomain' => $barangayAccount->registered_domain
        ];

        $sorts = [
            'orderNo' => 'asc'
        ];

        $request->merge([
            'my-barangay-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayOfficial;

        return $model->build();
    }

    public function arrangeOfficials(Request $request, ArrangeOfficialsRequest $formRequest)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->repository->arrangeOfficials($formRequest);
    }

    public function showOfficial(Request $request, $id)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->repository->showOfficial($request, $id);
    }

    public function storeOfficial(Request $request, StoreOfficialRequest $formRequest)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->repository->storeOfficial($formRequest);
    }

    public function updateOfficial(Request $request, UpdateOfficialRequest $formRequest, $id)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->repository->updateOfficial($formRequest, $id);
    }

    public function updateOfficialPhoto(Request $request, UpdatePhotoRequest $formRequest, $id)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->repository->updateOfficialPhoto($formRequest, $id);
    }

    public function updateOfficialSignature(Request $request, UpdatePhotoRequest $formRequest, $id)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->repository->updateOfficialSignature($formRequest, $id);
    }

    public function destroyOfficial(Request $request, $id)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->repository->destroyOfficial($request, $id);
    }

    public function showAccounts(Request $request)
    {
        $user = Auth::user();

        $account = $user->account;

        $barangay = $user->barangay();

        $barangayAccount = $account->barangayAccount;

        $filters = [
            'brgyCode' => $barangay->slug->code,
            'registeredDomain' => $barangayAccount->registered_domain
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'my-barangay-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayAccount;

        return $model->build();
    }

    public function storeAccount(Request $request, StoreAccountRequest $formRequest)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->repository->storeAccount($formRequest);
    }

    public function updateAccount(Request $request, UpdateAccountRequest $formRequest, $id)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->repository->updateAccount($formRequest, $id);
    }

    public function updateAccountPhoto(Request $request, UpdatePhotoRequest $formRequest, $id)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->repository->updateAccountPhoto($formRequest, $id);
    }

    public function updateAccountPermission(Request $request, $id)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);
        
        return $this->repository->updateAccountPermission($request, $id);
    }

    public function destroyAccount(Request $request, $id)
    {
        $request->merge([
            'my-barangay-account-deletion' => true
        ]);

        return $this->repository->destroyAccount($request, $id);
    }

    public function showTemplates(Request $request)
    {
        $barangay = Auth::user()->barangay();

        $filters = [
            'brgyCode' => $barangay->slug->code
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'my-barangay-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayTemplate;

        return $model->build();
    }

    public function showTemplate(Request $request, $code)
    {
        $request->merge([
            'my-barangay-related' => true,
        ]);

        return $this->repository->showTemplate($request, $code);
    }

    public function editTemplate(Request $request, $code)
    {
        $request->merge([
            'my-barangay-related' => true,
        ]);

        return $this->repository->editTemplate($request, $code);
    }

    public function storeTemplate(Request $request, StoreTemplateRequest $formRequest)
    {
        $request->merge([
            'my-barangay-related' => true,
        ]);

        return $this->repository->storeTemplate($formRequest);
    }

    public function updateTemplate(Request $request, UpdateTemplateRequest $formRequest, $code)
    {
        $request->merge([
            'my-barangay-related' => true,
        ]);

        return $this->repository->updateTemplate($formRequest, $code);
    }

    public function updateTemplateBorder(Request $request, UpdatePhotoRequest $formRequest, $code)
    {
        $request->merge([
            'my-barangay-related' => true,
        ]);

        return $this->repository->updateTemplateBorder($formRequest, $code);
    }

    public function updateTemplateLeftSignature(Request $request, UpdatePhotoRequest $formRequest, $code)
    {
        $request->merge([
            'my-barangay-related' => true,
        ]);

        return $this->repository->updateTemplateLeftSignature($formRequest, $code);
    }

    public function updateTemplateRightSignature(Request $request, UpdatePhotoRequest $formRequest, $code)
    {
        $request->merge([
            'my-barangay-related' => true,
        ]);

        return $this->repository->updateTemplateRightSignature($formRequest, $code);
    }

    public function destroyTemplate(Request $request, $code)
    {
        $request->merge([
            'my-barangay-template-deletion' => true,
        ]);

        return $this->repository->destroyTemplate($request, $code);
    }

    public function showTemplateActivities(Request $request, $code)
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
            'my-barangay-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
        ]);

        $model = new Activity;

        return $model->build();
    }

    public function showCaseTemplates(Request $request)
    {
        $barangay = Auth::user()->barangay();

        $filters = [
            'brgyCode' => $barangay->slug->code
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'my-barangay-case-templates-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayCaseTemplate;

        return $model->build();
    }

    public function showCaseTemplate(Request $request, $code)
    {
        $request->merge([
            'my-barangay-case-templates-related' => true,
        ]);

        return $this->caseTemplateRepository->show($request, $code);
    }

    public function editCaseTemplate(Request $request, $code)
    {
        $request->merge([
            'my-barangay-case-templates-related' => true,
        ]);

        return $this->caseTemplateRepository->edit($request, $code);
    }

    public function storeCaseTemplate(Request $request, StoreCaseTemplateRequest $formRequest)
    {
        $request->merge([
            'my-barangay-case-templates-related' => true,
        ]);

        return $this->caseTemplateRepository->store($formRequest);
    }

    public function updateCaseTemplate(Request $request, UpdateCaseTemplateRequest $formRequest, $code)
    {
        $request->merge([
            'my-barangay-case-templates-related' => true,
        ]);

        return $this->caseTemplateRepository->update($formRequest, $code);
    }

    public function destroyCaseTemplate(Request $request, $code)
    {
        $request->merge([
            'my-barangay-case-template-deletion' => true,
        ]);

        return $this->caseTemplateRepository->destroy($request, $code);
    }

    public function showCaseTemplateActivities(Request $request, $code)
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
            'my-barangay-case-templates-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
        ]);

        $model = new Activity;

        return $model->build();
    }

    public function showPuroks(Request $request)
    {
        $barangay = Auth::user()->barangay();

        $filters = [
            'brgyCode' => $barangay->slug->code
        ];

        $sorts = [
            'orderNo' => 'asc'
        ];

        $request->merge([
            'my-barangay-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayPurok;

        return $model->build();
    }

    public function arrangePuroks(Request $request, ArrangePuroksRequest $formRequest)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->repository->arrangePuroks($formRequest);
    }

    public function showPurok(Request $request, $id)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->repository->showPurok($request, $id);
    }

    public function storePurok(Request $request, StorePurokRequest $formRequest)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->repository->storePurok($formRequest);
    }

    public function updatePurok(Request $request, UpdatePurokRequest $formRequest, $id)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->repository->updatePurok($formRequest, $id);
    }

    public function updatePurokStatus(Request $request, $id)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->repository->updatePurokStatus($request, $id);
    }

    public function destroyPurok(Request $request, $id)
    {
        $request->merge([
            'my-barangay-purok-deletion' => true
        ]);

        return $this->repository->destroyPurok($request, $id);
    }

    public function showStreets(Request $request)
    {
        $barangay = Auth::user()->barangay();

        $filters = [
            'brgyCode' => $barangay->slug->code
        ];

        $sorts = [
            'orderNo' => 'asc'
        ];

        $request->merge([
            'my-barangay-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayStreet;

        return $model->build();
    }

    public function arrangeStreets(Request $request, ArrangeStreetsRequest $formRequest)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->repository->arrangeStreets($formRequest);
    }

    public function showStreet(Request $request, $id)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->repository->showStreet($request, $id);
    }

    public function storeStreet(Request $request, StoreStreetRequest $formRequest)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->repository->storeStreet($formRequest);
    }

    public function updateStreet(Request $request, UpdateStreetRequest $formRequest, $id)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->repository->updateStreet($formRequest, $id);
    }

    public function updateStreetStatus(Request $request, $id)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->repository->updateStreetStatus($request, $id);
    }

    public function destroyStreet(Request $request, $id)
    {
        $request->merge([
            'my-barangay-street-deletion' => true
        ]);

        return $this->repository->destroyStreet($request, $id);
    }

    public function showBusinessTypes(Request $request)
    {
        $barangay = Auth::user()->barangay();

        $filters = [
            'brgyCode' => $barangay->slug->code
        ];

        $sorts = [
            'orderNo' => 'asc'
        ];

        $request->merge([
            'my-barangay-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayBusinessType;

        return $model->build();
    }

    public function arrangeBusinessTypes(Request $request, ArrangeBusinessTypesRequest $formRequest)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->businessTypeRepository->arrange($formRequest);
    }

    public function showBusinessType(Request $request, $id)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->businessTypeRepository->show($request, $id);
    }

    public function storeBusinessType(Request $request, StoreBusinessTypeRequest $formRequest)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->businessTypeRepository->store($formRequest);
    }

    public function updateBusinessType(Request $request, UpdateBusinessTypeRequest $formRequest, $id)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->businessTypeRepository->update($formRequest, $id);
    }

    public function updateBusinessTypeStatus(Request $request, $id)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->businessTypeRepository->updateStatus($request, $id);
    }

    public function destroyBusinessType(Request $request, $id)
    {
        $request->merge([
            'my-barangay-business-type-deletion' => true
        ]);

        return $this->businessTypeRepository->destroy($request, $id);
    }

    public function showCaseMembers(Request $request)
    {
        $barangay = Auth::user()->barangay();

        $filters = [
            'brgyCode' => $barangay->slug->code
        ];

        $sorts = [
            'orderNo' => 'asc'
        ];

        $request->merge([
            'my-barangay-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayCaseMember;

        return $model->build();
    }

    public function arrangeCaseMembers(Request $request, ArrangeCaseMembersRequest $formRequest)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->caseMemberRepository->arrange($formRequest);
    }

    public function showCaseMember(Request $request, $id)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->caseMemberRepository->show($request, $id);
    }

    public function storeCaseMember(Request $request, StoreCaseMemberRequest $formRequest)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->caseMemberRepository->store($formRequest);
    }

    public function updateCaseMember(Request $request, UpdateCaseMemberRequest $formRequest, $id)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->caseMemberRepository->update($formRequest, $id);
    }

    public function updateCaseMemberStatus(Request $request, $id)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->caseMemberRepository->updateCaseMemberStatus($request, $id);
    }

    public function destroyCaseMember(Request $request, $id)
    {
        $request->merge([
            'my-barangay-case-member-deletion' => true
        ]);

        return $this->caseMemberRepository->destroy($request, $id);
    }

    public function showCaseOfficers(Request $request)
    {
        $barangay = Auth::user()->barangay();

        $filters = [
            'brgyCode' => $barangay->slug->code
        ];

        $sorts = [
            'orderNo' => 'asc'
        ];

        $request->merge([
            'my-barangay-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayCaseOfficer;

        return $model->build();
    }

    public function arrangeCaseOfficers(Request $request, ArrangeCaseOfficersRequest $formRequest)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->caseOfficerRepository->arrange($formRequest);
    }

    public function showCaseOfficer(Request $request, $id)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->caseOfficerRepository->show($request, $id);
    }

    public function storeCaseOfficer(Request $request, StoreCaseOfficerRequest $formRequest)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->caseOfficerRepository->store($formRequest);
    }

    public function updateCaseOfficer(Request $request, UpdateCaseOfficerRequest $formRequest, $id)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->caseOfficerRepository->update($formRequest, $id);
    }

    public function updateCaseOfficerStatus(Request $request, $id)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->caseOfficerRepository->updateStatus($request, $id);
    }

    public function destroyCaseOfficer(Request $request, $id)
    {
        $request->merge([
            'my-barangay-case-member-deletion' => true
        ]);

        return $this->caseOfficerRepository->destroy($request, $id);
    }

    public function showCaseSetting(Request $request)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->caseSettingRepository->showCaseSetting($request);
    }

    public function updateCaseSetting(Request $request, UpdateCaseSettingRequest $formRequest)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->caseSettingRepository->updateCaseSetting($formRequest);
    }

    public function updateCaseSettingPrefix(Request $request, UpdateCaseSettingPrefixRequest $formRequest)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->caseSettingRepository->updateCaseSettingPrefix($formRequest);
    }

    public function updateCaseSettingBorder(Request $request, UpdatePhotoRequest $formRequest)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->caseSettingRepository->updateCaseSettingBorder($formRequest);
    }

    public function updateCaseSettingMediator(Request $request, UpdateCaseSettingMediatorRequest $formRequest)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->caseSettingRepository->updateCaseSettingMediator($formRequest);
    }

    public function updateCaseSettingConciliator(Request $request, UpdateCaseSettingConciliatorRequest $formRequest)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->caseSettingRepository->updateCaseSettingConciliator($formRequest);
    }

    public function updateCaseSettingCba(Request $request, UpdateCaseSettingCbaRequest $formRequest)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->caseSettingRepository->updateCaseSettingCba($formRequest);
    }

    public function updateCaseSettingReport(Request $request, UpdateCaseSettingReportRequest $formRequest)
    {
        $request->merge([
            'my-barangay-related' => true
        ]);

        return $this->caseSettingRepository->updateCaseSettingReport($formRequest);
    }

    public function showBillings(Request $request)
    {
        $barangay = Auth::user()->barangay();

        $filters = [
            'brgyCode' => $barangay->slug->code,
            'isDelivered' => 1
        ];

        $sorts = [
            'invoiceDate' => 'asc',
            'status' => 'asc'
        ];

        $request->merge([
            'my-barangay-billings-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts)
        ]);

        $model = new Invoice;

        return $model->build();
    }

    public function showUnpaidBillings(Request $request)
    {
        $barangay = Auth::user()->barangay();

        return $barangay->invoices()->where('status', 1)->where('is_delivered', 1)->count();
    }

    public function showBillingInclusions(Request $request, $code)
    {
        $barangay = Auth::user()->barangay();

        $filters = [
            'invoiceCode' => $code
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'my-barangay-inclusions-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        return $this->billingRepository->showBillingInclusions($request, $code);
    }

    public function showBillingAttachments(Request $request, $code)
    {
        $barangay = Auth::user()->barangay();

        $filters = [
            'invoiceCode' => $code,
            'attachmentType' => 2
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'my-barangay-attachments-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        return $this->billingRepository->showBillingAttachments($request, $code);
    }

    public function storeBillingAttachment(Request $request, StoreBillingAttachmentRequest $formRequest, $code)
    {
        $request->merge([
            'my-barangay-attachments-related' => true,
        ]);

        return $this->billingRepository->storeBillingAttachment($formRequest, $code);
    }

    public function destroyBillingAttachment(Request $request, $code, $id)
    {
        $request->merge([
            'my-barangay-attachment-deletion' => true,
        ]);

        return $this->billingRepository->destroyBillingAttachment($request, $code, $id);
    }

    public function downloadBilling(Request $request, $code)
    {
        $request->merge([
            'my-barangay-billings-related' => true,
        ]);

        return $this->billingRepository->downloadBilling($request, $code);
    }

    public function showSmsTransactions(Request $request)
    {
        $barangay = Auth::user()->barangay();

        $filters = [
            'brgyCode' => $barangay->slug->code,
        ];

        $sorts = [
            'created' => 'desc',
        ];

        $request->merge([
            'my-barangay-sms-transactions-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts)
        ]);

        $model = new BarangaySmsTransaction;

        return $model->build();
    }

    public function showSmsTransaction(Request $request, $code)
    {
        $request->merge([
            'my-barangay-sms-transactions-related' => true
        ]);

        return $this->smsRepository->showSmsTransaction($request, $code);
    }

    public function updateSmsTransactionMessage(Request $request, UpdateSmsTransactionMessageRequest $formRequest, $code)
    {
        $request->merge([
            'my-barangay-sms-transactions-related' => true
        ]);

        return $this->smsRepository->updateSmsTransactionMessage($formRequest, $code);
    }

    public function cancelSmsTransaction(Request $request, $code)
    {
        $request->merge([
            'my-barangay-sms-transactions-related' => true
        ]);

        return $this->smsRepository->cancelSmsTransaction($request, $code);
    }

    public function destroySmsTransaction(Request $request, $code)
    {
        $request->merge([
            'my-barangay-sms-transaction-deletion' => true
        ]);

        return $this->smsRepository->destroySmsTransaction($request, $code);
    }

    public function showSmsRecipients(Request $request, $code)
    {
        $filters = [
            'smsTransactionCode' => $code,
        ];

        $sorts = [
            'status' => 'asc',
            'created' => 'desc',
        ];

        $request->merge([
            'my-barangay-sms-transaction-recipients-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
        ]);
        
        return $this->smsRepository->showSmsRecipients($request, $code);
    }

    public function updateSmsRecipient(Request $request, UpdateSmsRecipientRequest $formRequest, $code, $recipientId)
    {
        $request->merge([
            'my-barangay-sms-transaction-recipients-related' => true
        ]);

        return $this->smsRepository->updateSmsRecipient($formRequest, $code, $recipientId);
    }

    public function sendSmsRecipient(Request $request, $code, $recipientId)
    {
        $request->merge([
            'my-barangay-sms-transaction-recipients-related' => true
        ]);

        return $this->smsRepository->sendSmsRecipient($request, $code, $recipientId);
    }

    public function destroySmsRecipient(Request $request, $code, $recipientId)
    {
        $request->merge([
            'my-barangay-sms-transaction-recipient-deletion' => true
        ]);

        return $this->smsRepository->destroySmsRecipient($request, $code, $recipientId);
    }

    public function storeSmsTransaction(Request $request, StoreSmsTransactionRequest $formRequest)
    {
        $request->merge([
            'my-barangay-sms-transactions-related' => true
        ]);

        return $this->smsRepository->storeSmsTransaction($formRequest);
    }

    public function showSummaryOfConstituents(Request $request)
    {
        $dates = $this->queryDates($request);

        return $this->repository->showSummaryOfConstituents($request, $dates);
    }

    public function showSummaryOfDocuments(Request $request)
    {
        $dates = $this->queryDates($request);

        return $this->repository->showSummaryOfDocuments($request, $dates);
    }

    public function showSummaryOfStorage(Request $request)
    {
        return $this->repository->showSummaryOfStorage($request);
    }

    public function showSummaryOfServer(Request $request)
    {
        return $this->repository->showSummaryOfServer($request);
    }

    public function positionsOptions(Request $request)
    {
        $request->merge([
            'my-barangay-options' => true,
            'all' => true
        ]);

        $model = new BarangayPosition;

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
            'my-barangay-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new DocumentType;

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
            'my-barangay-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new CaseType;

        return $model->build();
    }

    public function accountsOptions(Request $request)
    {
        $barangay = Auth::user()->barangay();

        $filters = [
            'brgyCode' => $barangay->slug->code
        ];

        $sorts = [
            'name' => 'asc'
        ];

        $request->merge([
            'my-barangay-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayAccount;

        return $model->build();
    }

    public function officialsOptions(Request $request)
    {
        $barangay = Auth::user()->barangay();

        $filters = [
            'brgyCode' => $barangay->slug->code
        ];

        $sorts = [
            'name' => 'asc'
        ];

        $request->merge([
            'my-barangay-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayOfficial;

        return $model->build();
    }

    public function modulesOptions(Request $request)
    {
        $barangay = Auth::user()->barangay();

        $filters = [
            'isAdmin' => 0
        ];

        $sorts = [
            'name' => 'asc'
        ];

        $request->merge([
            'my-barangay-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new Module;

        return $model->build();
    }

    public function streetsOptions(Request $request)
    {
        $barangay = Auth::user()->barangay();

        $filters = [
            'brgyCode' => $barangay->slug->code
        ];

        $sorts = [
            'orderNo' => 'asc'
        ];

        $request->merge([
            'my-barangay-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayStreet;

        return $model->build();
    }

    public function puroksOptions(Request $request)
    {
        $barangay = Auth::user()->barangay();

        $filters = [
            'brgyCode' => $barangay->slug->code
        ];

        $sorts = [
            'orderNo' => 'asc'
        ];

        $request->merge([
            'my-barangay-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayPurok;

        return $model->build();
    }

}
