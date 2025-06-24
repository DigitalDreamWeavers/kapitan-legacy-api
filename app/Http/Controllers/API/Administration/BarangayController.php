<?php

namespace App\Http\Controllers\API\Administration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\Module;
use App\Models\Activity;
use App\Models\BarangayProfile;
use App\Models\BarangayOfficial;
use App\Models\BarangayAccount;
use App\Models\Province;
use App\Models\City;
use App\Models\Barangay;
use App\Models\BarangayPosition;
use App\Models\BarangayCaseSetting;
use App\Models\BarangaySmsSetting;
use App\Models\BarangayInvoiceSetting;
use App\Models\BarangayLoginSetting;
use App\Models\BarangaySmsCredit;
use App\Models\BarangayCaseMember;
use App\Models\BarangayCaseOfficer;

use App\Http\Requests\Administration\Barangay\StoreRequest;
use App\Http\Requests\Administration\Barangay\UpdateRequest;
use App\Http\Requests\Administration\Barangay\UpdatePhotoRequest;
use App\Http\Requests\Administration\Barangay\StoreOfficialRequest;
use App\Http\Requests\Administration\Barangay\UpdateOfficialRequest;
use App\Http\Requests\Administration\Barangay\ArrangeOfficialsRequest;
use App\Http\Requests\Administration\Barangay\StoreAccountRequest;
use App\Http\Requests\Administration\Barangay\UpdateAccountRequest;
use App\Http\Requests\Administration\Barangay\UpdateServerCapacityRequest;
use App\Http\Requests\Administration\Barangay\UpdateCaseSettingRequest;
use App\Http\Requests\Administration\Barangay\UpdateCaseSettingMediatorRequest;
use App\Http\Requests\Administration\Barangay\UpdateCaseSettingConciliatorRequest;
use App\Http\Requests\Administration\Barangay\UpdateCaseSettingCbaRequest;
use App\Http\Requests\Administration\Barangay\UpdateCaseSettingReportRequest;
use App\Http\Requests\Administration\Barangay\UpdateCaseSettingPrefixRequest;
use App\Http\Requests\Administration\Barangay\UpdateSmsSettingRequest;
use App\Http\Requests\Administration\Barangay\UpdateInvoiceSettingRequest;
use App\Http\Requests\Administration\Barangay\UpdateLoginSettingRequest;
use App\Http\Requests\Administration\Barangay\ArrangeCaseMembersRequest;
use App\Http\Requests\Administration\Barangay\StoreSmsCreditRequest;
use App\Http\Requests\Administration\Barangay\UpdateSmsCreditRequest;

use App\Http\Repositories\Administration\BarangayRepository as Repository;

class BarangayController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.permission');

        $this->repository = new Repository;
    }

    public function index(Request $request)
    {
        $sorts = [
            'status' => 'desc',
            'created' => 'desc',
        ];

        $request->merge([
            'admin-barangays-list-related' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts)
        ]);

        $model = new BarangayProfile;

        return $model->build();
    }

    public function show(Request $request, $code)
    {
        $request->merge([
            'admin-barangays-view-related' => true
        ]);

        $model = Slug::findCodeOrDie($code);

        return $model->slug->toArrayView();
    }

    public function edit(Request $request, $code)
    {
        $request->merge([
            'admin-barangays-view-related' => true
        ]);

        $model = Slug::findCodeOrDie($code);

        return $model->slug->toArrayEdit();
    }

    public function store(Request $request, StoreRequest $formRequest)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->store($formRequest);
    }

    public function update(Request $request, UpdateRequest $formRequest, $code)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->update($formRequest, $code);
    }

    public function updateBarangayLogo(Request $request, UpdatePhotoRequest $formRequest, $code)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->updateBarangayLogo($formRequest, $code);
    }

    public function updateCityLogo(Request $request, UpdatePhotoRequest $formRequest, $code)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->updateCityLogo($formRequest, $code);
    }

    public function updateKabataanLogo(Request $request, UpdatePhotoRequest $formRequest, $code)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->updateKabataanLogo($formRequest, $code);
    }

    public function updateServerCapacity(Request $request, UpdateServerCapacityRequest $formRequest, $code)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->updateServerCapacity($formRequest, $code);
    }

    public function updateStatus(Request $request, $code)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->updateStatus($request, $code);
    }

    public function destroy(Request $request, $code)
    {
        $request->merge([
            'admin-barangay-deletion' => true
        ]);

        return $this->repository->destroy($request, $code);
    }

    public function showOfficials(Request $request, $code)
    {
        $module = Slug::findCodeOrDie($code);

        $filters = [
            'brgyCode' => $code
        ];

        $sorts = [
            'orderNo' => 'asc'
        ];

        $request->merge([
            'admin-barangays-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayOfficial;

        return $model->build();
    }

    public function arrangeOfficials(Request $request, ArrangeOfficialsRequest $formRequest, $code)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->arrangeOfficials($formRequest, $code);
    }

    public function showOfficial(Request $request, $code, $id)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->showOfficial($request, $code, $id);
    }

    public function storeOfficial(Request $request, StoreOfficialRequest $formRequest, $code)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->storeOfficial($formRequest, $code);
    }

    public function updateOfficial(Request $request, UpdateOfficialRequest $formRequest, $code, $id)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->updateOfficial($formRequest, $code, $id);
    }

    public function updateOfficialPhoto(Request $request, UpdatePhotoRequest $formRequest, $code, $id)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->updateOfficialPhoto($formRequest, $code, $id);
    }

    public function updateOfficialSignature(Request $request, UpdatePhotoRequest $formRequest, $code, $id)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->updateOfficialSignature($formRequest, $code, $id);
    }

    public function destroyOfficial(Request $request, $code, $id)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->destroyOfficial($request, $code, $id);
    }

    public function showAccounts(Request $request, $code)
    {
        $module = Slug::findCodeOrDie($code);

        $filters = [
            'brgyCode' => $code
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'admin-barangays-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayAccount;

        return $model->build();
    }

    public function storeAccount(Request $request, StoreAccountRequest $formRequest, $code)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->storeAccount($formRequest, $code);
    }

    public function updateAccount(Request $request, UpdateAccountRequest $formRequest, $code, $id)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->updateAccount($formRequest, $code, $id);
    }

    public function updateAccountPermission(Request $request, $code, $id)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);
        
        return $this->repository->updateAccountPermission($request, $code, $id);
    }

    public function destroyAccount(Request $request, $code, $id)
    {
        $request->merge([
            'admin-barangay-account-deletion' => true
        ]);

        return $this->repository->destroyAccount($request, $code, $id);
    }

    public function showCaseSetting(Request $request, $code)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->showCaseSetting($request, $code);
    }

    public function updateCaseSetting(Request $request, UpdateCaseSettingRequest $formRequest, $code)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->updateCaseSetting($formRequest, $code);
    }

    public function updateCaseSettingPrefix(Request $request, UpdateCaseSettingPrefixRequest $formRequest, $code)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->updateCaseSettingPrefix($formRequest, $code);
    }

    public function updateCaseSettingBorder(Request $request, UpdatePhotoRequest $formRequest, $code)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->updateCaseSettingBorder($formRequest, $code);
    }

    public function updateCaseSettingMediator(Request $request, UpdateCaseSettingMediatorRequest $formRequest, $code)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->updateCaseSettingMediator($formRequest, $code);
    }

    public function updateCaseSettingConciliator(Request $request, UpdateCaseSettingConciliatorRequest $formRequest, $code)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->updateCaseSettingConciliator($formRequest, $code);
    }

    public function updateCaseSettingCba(Request $request, UpdateCaseSettingCbaRequest $formRequest, $code)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->updateCaseSettingCba($formRequest, $code);
    }

    public function updateCaseSettingReport(Request $request, UpdateCaseSettingReportRequest $formRequest, $code)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->updateCaseSettingReport($formRequest, $code);
    }

    public function showSmsSetting(Request $request, $code)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->showSmsSetting($request, $code);
    }

    public function updateSmsSetting(Request $request, UpdateSmsSettingRequest $formRequest, $code)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->updateSmsSetting($formRequest, $code);
    }

    public function showInvoiceSetting(Request $request, $code)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->showInvoiceSetting($request, $code);
    }

    public function updateInvoiceSetting(Request $request, UpdateInvoiceSettingRequest $formRequest, $code)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->updateInvoiceSetting($formRequest, $code);
    }

    public function showLoginSetting(Request $request, $code)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->showLoginSetting($request, $code);
    }

    public function updateLoginSetting(Request $request, UpdateLoginSettingRequest $formRequest, $code)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->updateLoginSetting($formRequest, $code);
    }

    public function showDataSetting(Request $request, $code)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->showDataSetting($request, $code);
    }

    public function updateDataSetting(Request $request, $code)
    {
        $request->merge([
            'admin-barangays-related' => true
        ]);

        return $this->repository->updateDataSetting($request, $code);
    }

    public function showSmsCredits(Request $request, $code)
    {
        $module = Slug::findCodeOrDie($code);

        $filters = [
            'brgyCode' => $code
        ];

        $sorts = [
            'creditDate' => 'desc',
            'created' => 'desc'
        ];

        $request->merge([
            'admin-barangay-sms-credits-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
        ]);

        $model = new BarangaySmsCredit;

        return $model->build();
    }

    public function storeSmsCredit(Request $request, StoreSmsCreditRequest $formRequest, $code)
    {
        $request->merge([
            'admin-barangay-sms-credits-related' => true
        ]);

        return $this->repository->storeSmsCredit($formRequest, $code);
    }

    public function updateSmsCredit(Request $request, UpdateSmsCreditRequest $formRequest, $code, $id)
    {
        $request->merge([
            'admin-barangay-sms-credits-related' => true
        ]);

        return $this->repository->updateSmsCredit($formRequest, $code, $id);
    }

    public function destroySmsCredit(Request $request, $code, $id)
    {
        $request->merge([
            'admin-barangay-sms-credit-deletion' => true
        ]);

        return $this->repository->destroySmsCredit($formRequest, $code, $id);
    }


    public function showKabataanSmsCredits(Request $request, $code)
    {
        $module = Slug::findCodeOrDie($code);

        $filters = [
            'brgyCode' => $code,
            'registeredDomain' => 2,
        ];

        $sorts = [
            'creditDate' => 'desc',
            'created' => 'desc'
        ];

        $request->merge([
            'admin-barangay-sms-credits-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
        ]);

        $model = new BarangaySmsCredit;

        return $model->build();
    }

    public function storeKabataanSmsCredit(Request $request, StoreSmsCreditRequest $formRequest, $code)
    {
        $request->merge([
            'admin-barangay-sms-credits-related' => true
        ]);

        return $this->repository->storeKabataanSmsCredit($formRequest, $code);
    }

    public function updateKabataanSmsCredit(Request $request, UpdateSmsCreditRequest $formRequest, $code, $id)
    {
        $request->merge([
            'admin-barangay-sms-credits-related' => true
        ]);

        return $this->repository->updateKabataanSmsCredit($formRequest, $code, $id);
    }

    public function destroyKabataanSmsCredit(Request $request, $code, $id)
    {
        $request->merge([
            'admin-barangay-sms-credit-deletion' => true
        ]);

        return $this->repository->destroyKabataanSmsCredit($formRequest, $code, $id);
    }

    public function showActivities(Request $request, $code)
    {
        $module = Slug::findCodeOrDie($code);

        $filters = [
            'activityType' => 'App\\Models\\BarangayProfile',
            'activityId' => $module->slug_id
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'admin-barangays-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
        ]);

        $model = new Activity;

        return $model->build();
    }

    public function showSummaryOfConstituents(Request $request, $code)
    {
        $dates = $this->queryDates($request);

        return $this->repository->showSummaryOfConstituents($request, $dates, $code);
    }

    public function showSummaryOfServer(Request $request, $code)
    {
        return $this->repository->showSummaryOfServer($request, $code);
    }

    public function showSummaryOfBilling(Request $request, $code)
    {
        $dates = $this->queryDates($request);
        
        return $this->repository->showSummaryOfBilling($request, $dates, $code);
    }

    public function showSummaryOfSmsCredits(Request $request, $code)
    {
        $dates = $this->queryDates($request);
        
        return $this->repository->showSummaryOfSmsCredits($request, $dates, $code);
    }

    public function showSummaryOfKabataanSmsCredits(Request $request, $code)
    {
        $dates = $this->queryDates($request);
        
        return $this->repository->showSummaryOfKabataanSmsCredits($request, $dates, $code);
    }

    public function importMambogResidents(Request $request, $code)
    {
        return $this->repository->importMambogResidents($request, $code);
    }

    public function provincesOptions(Request $request)
    {
        $sorts = [
            'name' => 'asc'
        ];

        $request->merge([
            'admin-barangay-options' => true,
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
            'admin-barangay-options' => true,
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
            'admin-barangay-options' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new Barangay;

        return $model->build();
    }

    public function positionsOptions(Request $request)
    {
        $request->merge([
            'admin-barangay-options' => true,
            'all' => true
        ]);

        $model = new BarangayPosition;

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
            'admin-barangay-options' => true,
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
            'admin-barangay-options' => true,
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
            'brgyCode' => $barangayCode
        ];

        $sorts = [
            'name' => 'asc'
        ];

        $request->merge([
            'admin-barangay-options' => true,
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
            'brgyCode' => $barangayCode
        ];

        $sorts = [
            'name' => 'asc'
        ];

        $request->merge([
            'admin-barangay-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayCaseOfficer;

        return $model->build();
    }

    public function modulesOptions(Request $request)
    {
        $filters = [
            'isAdmin' => 0
        ];

        $sorts = [
            'name' => 'asc'
        ];

        $request->merge([
            'admin-barangay-options' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new Module;

        return $model->build();
    }
}
