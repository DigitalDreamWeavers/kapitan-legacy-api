<?php

namespace App\Http\Repositories\Administration;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\BarangayProfile;
use App\Models\BarangayOfficial;
use App\Models\BarangayAccount;
use App\Models\BarangayCaseSetting;
use App\Models\BarangaySmsSetting;
use App\Models\BarangayInvoiceSetting;
use App\Models\BarangayLoginSetting;
use App\Models\BarangayDataSetting;
use App\Models\BarangayCaseMember;
use App\Models\BarangaySmsCredit;

use App\Http\Repositories\Base\SlugRepository;
use App\Http\Repositories\Base\UserRepository;
use App\Http\Repositories\Base\AccountRepository;
use App\Http\Repositories\Base\AccountPermissionRepository;
use App\Http\Repositories\Base\BarangayAccountRepository;
use App\Http\Repositories\Base\BarangayOfficialRepository;
use App\Http\Repositories\Base\BarangayCaseSettingRepository;
use App\Http\Repositories\Base\BarangaySmsSettingRepository;
use App\Http\Repositories\Base\BarangayInvoiceSettingRepository;
use App\Http\Repositories\Base\BarangayCaseMemberRepository;
use App\Http\Repositories\Base\BarangaySmsCreditRepository;
use App\Http\Repositories\Base\BarangayCaseTemplateRepository;
use App\Http\Repositories\Base\BarangayLoginSettingRepository;
use App\Http\Repositories\Base\BarangayDataSettingRepository;
use App\Http\Repositories\Base\BarangayProfileRepository as Repository;

class BarangayRepository
{
    public function __construct()
    {
        $this->mainRepository = new Repository;
        $this->slugRepository = new SlugRepository;
        $this->userRepository = new UserRepository;
        $this->accountRepository = new AccountRepository;
        $this->permissionRepository = new AccountPermissionRepository;
        $this->brgyAccountRepository = new BarangayAccountRepository;
        $this->brgyOfficialRepository = new BarangayOfficialRepository;
        $this->brgyCaseSettingRepository = new BarangayCaseSettingRepository;
        $this->brgySmsSettingRepository = new BarangaySmsSettingRepository;
        $this->brgyInvoiceSettingRepository = new BarangayInvoiceSettingRepository;
        $this->brgyCaseMemberRepository = new BarangayCaseMemberRepository;
        $this->brgySmsCreditRepository = new BarangaySmsCreditRepository;
        $this->brgyCaseTemplateRepository = new BarangayCaseTemplateRepository;
        $this->brgyLoginSettingRepository = new BarangayLoginSettingRepository;
        $this->brgyDataSettingRepository = new BarangayDataSettingRepository;
    }

    public function store($request)
	{
        $newBarangay = $this->mainRepository->store($request);

        $newUser = $this->userRepository->store($request);

        $newAccount = $newUser->account()->save(
            $this->accountRepository->new($request)
        );

        $this->accountRepository->setBarangayPermissions($newAccount);

        $newAccount->slug()->save(
            $this->slugRepository->new(
                $request->input('full_name') . ' Account'
            )
        );

        $newBarangay->accounts()->save(
            $this->brgyAccountRepository->new([
                'account_id' => $newAccount->id,
                'barangay_position_id' => $request->input('barangay_position_id'),
                'registered_domain' => $request->input('registered_domain'),
            ])
        );

        $newBarangay->officials()->saveMany(
            $this->brgyOfficialRepository->newMany(
                $request->input('officials'),
                $newBarangay
            )
        );

        $newBarangay->caseSetting()->save(
            $this->brgyCaseSettingRepository->new(
                $this->brgyCaseSettingRepository->defaultData
            )
        );

        $newBarangay->invoiceSetting()->save(
            $this->brgyInvoiceSettingRepository->new(
                $this->brgyInvoiceSettingRepository->defaultData
            )
        );

        $newBarangay->smsSetting()->save(
            $this->brgySmsSettingRepository->new(
                $this->brgySmsSettingRepository->defaultData
            )
        );

        $newBarangay->loginSetting()->save(
            $this->brgyLoginSettingRepository->new(
                $this->brgyLoginSettingRepository->defaultData
            )
        );

        $newBarangay->dataSetting()->save(
            $this->brgyDataSettingRepository->new(
                $this->brgyDataSettingRepository->defaultData
            )
        );

        $this->brgyCaseTemplateRepository->setBarangayCaseTemplates($newBarangay);

        return $newBarangay;
    }

    public function update($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $barangay = $model->slug;

        $barangay->update([
            'province_name' => strtoupper($request->input('province_name')),
            'city_name' => strtoupper($request->input('city_name')),
            'barangay_name' => strtoupper($request->input('barangay_name')),
            'start_term' => $request->input('start_term'),
            'end_term' => $request->input('end_term'),
            'address' => $request->input('address'),
            'contact_no' => $request->input('contact_no'),
            'tagline' => $request->input('tagline'),
            'updated_by' => Auth::id()
        ]);

        return (BarangayProfile::find($barangay->id))->toArrayView();
    }

    public function updateBarangayLogo($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $barangay = $model->slug;

        $filePath = $this->mainRepository->uploadLogo(
            $barangay->barangay_logo,
            $request,
            'logo/barangay'
        );

        $barangay->update([
            'barangay_logo' => $filePath,
            'updated_by' => Auth::id()
        ]);

        return (BarangayProfile::find($barangay->id))->toArrayView();
    }

    public function updateCityLogo($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $barangay = $model->slug;

        $filePath = $this->mainRepository->uploadLogo(
            $barangay->city_logo,
            $request,
            'logo/city'
        );

        $barangay->update([
            'city_logo' => $filePath,
            'updated_by' => Auth::id()
        ]);

        return (BarangayProfile::find($barangay->id))->toArrayView();
    }

    public function updateKabataanLogo($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $barangay = $model->slug;

        $filePath = $this->mainRepository->uploadLogo(
            $barangay->kabataan_logo,
            $request,
            'logo/kabataan'
        );

        $barangay->update([
            'kabataan_logo' => $filePath,
            'updated_by' => Auth::id()
        ]);

        return (BarangayProfile::find($barangay->id))->toArrayView();
    }

    public function updateServerCapacity($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $barangay = $model->slug;

        $barangay->update([
            'server_capacity' => $request->input('capacity') * 1000000,
            'updated_by' => Auth::id()
        ]);

        return (BarangayProfile::find($barangay->id))->toArrayView();
    }

    public function updateStatus($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $barangay = $model->slug;

        $barangay->update([
            'status' => !$barangay->status,
            'updated_by' => Auth::id()
        ]);

        return (BarangayProfile::find($barangay->id))->toArrayView();
    }

    public function destroy($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $barangay = $model->slug;

        $this->mainRepository->isAllowedToDelete($barangay);

        $barangay->delete();

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }

    public function arrangeOfficials($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $barangay = $model->slug;

        $officials = $request->input('officials');

        foreach($officials as $row):

            $official = BarangayOfficial::find($row['id']);

            $official->update([
                'order_no' => $row['order_no'],
                'updated_by' => Auth::id()
            ]);

        endforeach;

        $this->brgyOfficialRepository->refreshOrderNo($barangay);

        return response([
            'message' => 'Officials have been re-arranged.'
        ], 200);
    }

    public function showOfficial($request, $code, $id)
    {
        $model = Slug::findCodeOrDie($code);

        $barangay = $model->slug;

        $official = $this->mainRepository->isOfficialRelated($barangay, $id);

        return $official->toArrayAdminBarangaysRelated();
    }

    public function storeOfficial($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $barangay = $model->slug;

        $newOfficial = $barangay->officials()->save(
            $this->brgyOfficialRepository->new($request, $barangay)
        );

        return $newOfficial;
    }

    public function updateOfficial($request, $code, $id)
    {
        $model = Slug::findCodeOrDie($code);

        $barangay = $model->slug;

        $official = $this->mainRepository->isOfficialRelated($barangay, $id);

        $official->update([
            'position_id' => $request->input('position_id'),
            'order_no' => $request->input('order_no'),
            'name' => $request->input('name'),
            'prefix' => $request->input('prefix'),
            'committees' => count($request->input('committees'))
                ? implode(',', $request->input('committees'))
                : null,
            'registered_domain' => $request->input('registered_domain'),
            'updated_by' => Auth::id()
        ]);

        $this->brgyOfficialRepository->refreshOrderNo($barangay);

        return (BarangayOfficial::find($official->id))->toArrayAdminBarangaysRelated();
    }

    public function updateOfficialPhoto($request, $code, $id)
    {
        $model = Slug::findCodeOrDie($code);

        $barangay = $model->slug;

        $official = $this->mainRepository->isOfficialRelated($barangay, $id);

        $filePath = $this->mainRepository->uploadLogo(
            $official->photo,
            $request,
            'official/photo'
        );

        $official->update([
            'photo' => $filePath,
            'updated_by' => Auth::id()
        ]);

        return (BarangayOfficial::find($official->id))->toArrayAdminBarangaysRelated();
    }

    public function updateOfficialSignature($request, $code, $id)
    {
        $model = Slug::findCodeOrDie($code);

        $barangay = $model->slug;

        $official = $this->mainRepository->isOfficialRelated($barangay, $id);

        $filePath = $this->mainRepository->uploadLogo(
            $official->signature,
            $request,
            'official/signature'
        );

        $official->update([
            'signature' => $filePath,
            'updated_by' => Auth::id()
        ]);

        return (BarangayOfficial::find($official->id))->toArrayAdminBarangaysRelated();
    }

    public function destroyOfficial($request, $code, $id)
    {
        $model = Slug::findCodeOrDie($code);

        $barangay = $model->slug;

        $official = $this->mainRepository->isOfficialRelated($barangay, $id);

        $official->delete();

        $this->brgyOfficialRepository->refreshOrderNo($barangay);

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }

    public function storeAccount($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $barangay = $model->slug;

        $newUser = $this->userRepository->store($request);

        $newAccount = $newUser->account()->save(
            $this->accountRepository->new($request)
        );

        $newAccount->slug()->save(
            $this->slugRepository->new(
                $request->input('full_name') . ' Account'
            )
        );

        $newBarangayAccount = $barangay->accounts()->save(
            $this->brgyAccountRepository->new([
                'account_id' => $newAccount->id,
                'barangay_position_id' => $request->input('barangay_position_id'),
                'registered_domain' => $request->input('registered_domain')
            ])
        );

        $this->accountRepository->setBarangayPermissions($newBarangayAccount->account);

        return $newBarangayAccount;
    }

    public function updateAccount($request, $code, $id)
    {
        $model = Slug::findCodeOrDie($code);

        $barangay = $model->slug;

        $brgyAccount = $this->mainRepository->isAccountRelated($barangay, $id);
        $account = $brgyAccount->account;
        $user = $account->user;

        $brgyAccount->update([
            'barangay_position_id' => $request->input('barangay_position_id'),
            'registered_domain' => $request->input('registered_domain'),
            'updated_by' => Auth::id()
        ]);

        $account->update([
            'full_name' => $request->input('full_name'),
            'email' => $request->input('email'),
            'mobile_number' => $request->input('mobile_number'),
            'updated_by' => Auth::id()
        ]);

        $user->update([
            'username' => $request->input('username'),
            'updated_by' => Auth::id()
        ]);

        return (BarangayAccount::find($brgyAccount->id))->toArrayAdminBarangaysRelated();
    }

    public function updateAccountPermission($request, $code, $id)
    {
        $model = Slug::findCodeOrDie($code);

        $barangay = $model->slug;

        $brgyAccount = $this->mainRepository->isAccountRelated($barangay, $id);
        $account = $brgyAccount->account;
        $user = $account->user;

        $permission = $account->permissions()->where('module_id', $request->input('module_id'))->first();

        if($permission):

            $permission->update([
                'access' => $request->input('access'),
                'index' => $request->input('index'),
                'store' => $request->input('store'),
                'update' => $request->input('update'),
                'destroy' => $request->input('destroy'),
                'updated_by' => Auth::id()
            ]);

            return $permission;
        else:
            $newPermission = $account->permissions()->save(
                $this->permissionRepository->new([
                    'module_id' => $request->input('module_id'),
                    'access' => $request->input('access'),
                    'index' => $request->input('index'),
                    'store' => $request->input('store'),
                    'update' => $request->input('update'),
                    'destroy' => $request->input('destroy'),
                ])
            );
            
            return $newPermission;
        endif;
    }

    public function destroyAccount($request, $code, $id)
    {
        $model = Slug::findCodeOrDie($code);

        $barangay = $model->slug;

        $brgyAccount = $this->mainRepository->isAccountRelated($barangay, $id);

        // $this->mainRepository->isAccountHasRelatedModule($barangay, $id);

        $account = $brgyAccount->account;

        if ($account):
            $account->update([
                'full_name' => 'DELETED',
                'updated_by' => Auth::id(),
            ]);

            $user = $account->user;

            if ($user):
                $user->update([
                    'username' => 'DELETED',
                    'locked' => 1,
                    'updated_by' => Auth::id()
                ]);
            endif;
        endif;

        $brgyAccount->delete();

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }

    public function showCaseSetting($request, $code)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        $caseSetting = $barangay->caseSetting;

        if ($caseSetting) return $caseSetting->toArrayAdminBarangaysRelated();

        $newCaseSetting = $barangay->caseSetting()->save(
            $this->brgyCaseSettingRepository->new(
                $this->brgyCaseSettingRepository->defaultData
            )
        );

        return $newCaseSetting->toArrayAdminBarangaysRelated();
    }

    public function updateCaseSetting($request, $code)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        $caseSetting = $barangay->caseSetting;

        $caseSetting->update([
            'case_prefix' => strtoupper($request->input('case_prefix')),
            'punong_barangay_name' => strtoupper($request->input('punong_barangay_name')),
            'punong_barangay_position' => strtoupper($request->input('punong_barangay_position')),
            'barangay_secretary_name' => strtoupper($request->input('barangay_secretary_name')),
            'barangay_secretary_position' => strtoupper($request->input('barangay_secretary_position')),
            'lupon_chairman_name' => strtoupper($request->input('lupon_chairman_name')),
            'lupon_chairman_position' => strtoupper($request->input('lupon_chairman_position')),
            'lupon_secretary_name' => strtoupper($request->input('lupon_secretary_name')),
            'lupon_secretary_position' => strtoupper($request->input('lupon_secretary_position')),
            'pangkat_chairman_name' => strtoupper($request->input('pangkat_chairman_name')),
            'pangkat_chairman_position' => strtoupper($request->input('pangkat_chairman_position')),
            'pangkat_secretary_name' => strtoupper($request->input('pangkat_secretary_name')),
            'pangkat_secretary_position' => strtoupper($request->input('pangkat_secretary_position')),
            'pangkat_member_name' => strtoupper($request->input('pangkat_member_name')),
            'pangkat_member_position' => strtoupper($request->input('pangkat_member_position')),
            'warrant_officer_name' => strtoupper($request->input('warrant_officer_name')),
            'warrant_officer_position' => strtoupper($request->input('warrant_officer_position')),
            'updated_by' => Auth::id()
        ]);

        return (BarangayCaseSetting::find($caseSetting->id))->toArrayAdminBarangaysRelated();
    }

    public function updateCaseSettingPrefix($request, $code)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        $caseSetting = $barangay->caseSetting;

        $caseSetting->update([
            'case_prefix' => strtoupper($request->input('case_prefix')),
            'updated_by' => Auth::id()
        ]);

        return (BarangayCaseSetting::find($caseSetting->id))->toArrayAdminBarangaysRelated();
    }

    public function updateCaseSettingBorder($request, $code)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        $caseSetting = $barangay->caseSetting;

        $caseSetting->update(
            $this->brgyCaseSettingRepository->uploadBorder(
                $caseSetting->header_border,
                $request->input('photo')
            )
        );

        return (BarangayCaseSetting::find($caseSetting->id))->toArrayAdminBarangaysRelated();
    }

    public function updateCaseSettingMediator($request, $code)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        $caseSetting = $barangay->caseSetting;

        $caseSetting->update([
            'mediator_documents' => json_encode($request->input('mediator')),
            'updated_by' => Auth::id()
        ]);

        return (BarangayCaseSetting::find($caseSetting->id))->toArrayAdminBarangaysRelated();
    }

    public function updateCaseSettingConciliator($request, $code)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        $caseSetting = $barangay->caseSetting;

        $caseSetting->update([
            'conciliator_documents' => json_encode($request->input('conciliator')),
            'updated_by' => Auth::id()
        ]);

        return (BarangayCaseSetting::find($caseSetting->id))->toArrayAdminBarangaysRelated();
    }

    public function updateCaseSettingCba($request, $code)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        $caseSetting = $barangay->caseSetting;

        $caseSetting->update([
            'cba_documents' => json_encode($request->input('cba')),
            'updated_by' => Auth::id()
        ]);

        return (BarangayCaseSetting::find($caseSetting->id))->toArrayAdminBarangaysRelated();
    }

    public function updateCaseSettingReport($request, $code)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        $caseSetting = $barangay->caseSetting;

        $caseSetting->update([
            'report_documents' => json_encode($request->input('report')),
            'updated_by' => Auth::id()
        ]);

        return (BarangayCaseSetting::find($caseSetting->id))->toArrayAdminBarangaysRelated();
    }

    public function showSmsSetting($request, $code)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        $smsSetting = $barangay->smsSetting;

        if ($smsSetting) return $smsSetting->toArrayAdminBarangaysRelated();

        $newSmsSetting = $barangay->smsSetting()->save(
            $this->brgySmsSettingRepository->new(
                $this->brgySmsSettingRepository->defaultData
            )
        );

        return $newSmsSetting->toArrayAdminBarangaysRelated();
    }

    public function updateSmsSetting($request, $code)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        $smsSetting = $barangay->smsSetting;

        $smsSetting->update([
            'sms_status' => $request->input('sms_status'),
            'otp_status' => $request->input('otp_status'),
            'resident_registration_status' => $request->input('resident_registration_status'),
            'establishment_registration_status' => $request->input('establishment_registration_status'),
            'building_registration_status' => $request->input('building_registration_status'),
            'header_name' => strtoupper($request->input('header_name')),
            'footer_name' => $request->input('footer_name'),
            'branding_api_url' => $request->input('branding_api_url'),
            'branding_api_code' => $request->input('branding_api_code'),
            'max_char_per_sms' => $request->input('max_char_per_sms'),
            'credit_per_branding_sms' => $request->input('credit_per_branding_sms'),
            'credit_per_regular_sms' => $request->input('credit_per_regular_sms'),
            'credit_threshold' => $request->input('credit_threshold'),
            'kabataan_sms_status' => $request->input('kabataan_sms_status'),
            'kabataan_api_url' => $request->input('kabataan_api_url'),
            'kabataan_api_code' => $request->input('kabataan_api_code'),
            'kabataan_api_url' => $request->input('kabataan_api_url'),
            'kabataan_header_name' => $request->input('kabataan_header_name'),
            'kabataan_footer_name' => $request->input('kabataan_footer_name'),
            'updated_by' => Auth::id()
        ]);

        return (BarangaySmsSetting::find($smsSetting->id))->toArrayAdminBarangaysRelated();
    }

    public function showInvoiceSetting($request, $code)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        $invoiceSetting = $barangay->invoiceSetting;

        if ($invoiceSetting) return $invoiceSetting->toArrayAdminBarangaysRelated();

        $newInvoiceSetting = $barangay->invoiceSetting()->save(
            $this->brgyInvoiceSettingRepository->new(
                $this->brgyInvoiceSettingRepository->defaultData
            )
        );

        return $newInvoiceSetting->toArrayAdminBarangaysRelated();
    }

    public function updateInvoiceSetting($request, $code)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        $invoiceSetting = $barangay->invoiceSetting;

        $invoiceSetting->update([
            'domain_hosting' => $request->input('domain_hosting'),
            'branding_sms' => $request->input('branding_sms'),
            'regular_sms' => $request->input('regular_sms'),
            'virtual_storage' => $request->input('virtual_storage'),
            'show_left_representative' => $request->input('show_left_representative'),
            'left_representative_name' => $request->input('left_representative_name'),
            'left_representative_position' => $request->input('left_representative_position'),
            'show_right_representative' => $request->input('show_right_representative'),
            'right_representative_name' => $request->input('right_representative_name'),
            'right_representative_position' => $request->input('right_representative_position'),
            'updated_by' => Auth::id()
        ]);

        return (BarangayInvoiceSetting::find($invoiceSetting->id))->toArrayAdminBarangaysRelated();
    }

    public function showLoginSetting($request, $code)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        $loginSetting = $barangay->loginSetting;

        if ($loginSetting) return $loginSetting->toArrayAdminBarangaysRelated();

        $newLoginSetting = $barangay->loginSetting()->save(
            $this->brgyLoginSettingRepository->new(
                $this->brgyLoginSettingRepository->defaultData
            )
        );

        return $newLoginSetting->toArrayAdminBarangaysRelated();
    }

    public function updateLoginSetting($request, $code)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        $loginSetting = $barangay->loginSetting;

        $loginSetting->update([
            'otp_status' => $request->input('otp_status'),
            'updated_by' => Auth::id()
        ]);

        return (BarangayLoginSetting::find($loginSetting->id))->toArrayAdminBarangaysRelated();
    }

    public function showDataSetting($request, $code)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        $dataSetting = $barangay->dataSetting;

        if ($dataSetting) return $dataSetting->toArrayAdminBarangaysRelated();

        $dataSetting = $barangay->dataSetting()->save(
            $this->brgyDataSettingRepository->new(
                $this->brgyDataSettingRepository->defaultData
            )
        );

        return $dataSetting->toArrayAdminBarangaysRelated();
    }

    public function updateDataSetting($request, $code)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        $dataSetting = $barangay->dataSetting;

        $dataSetting->update([
            $request->input('field') => $request->input('value'),
            'updated_by' => Auth::id()
        ]);

        return (BarangayDataSetting::find($dataSetting->id))->toArrayAdminBarangaysRelated();
    }

    public function storeSmsCredit($request, $code)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        $newCredit = $barangay->smsCredits()->save(
            $this->brgySmsCreditRepository->new($request, $barangay)
        );

        $this->mainRepository->refreshCreditAmount($barangay);

        return $newCredit;
    }

    public function updateSmsCredit($request, $code, $id)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        $smsCredit = $this->mainRepository->isSmsCreditRelated($barangay, $id);

        $smsCredit->update([
            'credit_date' => $request->input('credit_date'),
            'credit_mode' => $request->input('credit_mode'),
            'amount' => $request->input('amount'),
            'remarks' => $request->input('remarks'),
        ]);

        $this->mainRepository->refreshCreditAmount($barangay);

        return (BarangaySmsCredit::find($smsCredit->id))->toArrayAdminBarangaySmsCreditsRelated();
    }

    public function destroySmsCredit($request, $code, $id)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        $smsCredit = $this->mainRepository->isSmsCreditRelated($barangay, $id);

        $smsCredit->delete();

        $this->mainRepository->refreshCreditAmount($barangay);

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }

    public function storeKabataanSmsCredit($request, $code)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        $newCredit = $barangay->smsCredits()->save(
            $this->brgySmsCreditRepository->new($request, $barangay)
        );

        $this->mainRepository->refreshKabataanCreditAmount($barangay);

        return $newCredit;
    }

    public function updateKabataanSmsCredit($request, $code, $id)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        $smsCredit = $this->mainRepository->isSmsCreditRelated($barangay, $id);

        $smsCredit->update([
            'credit_date' => $request->input('credit_date'),
            'credit_mode' => $request->input('credit_mode'),
            'amount' => $request->input('amount'),
            'remarks' => $request->input('remarks'),
        ]);

        $this->mainRepository->refreshCreditAmount($barangay);

        return (BarangaySmsCredit::find($smsCredit->id))->toArrayAdminBarangaySmsCreditsRelated();
    }

    public function destroyKabataanSmsCredit($request, $code, $id)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        $smsCredit = $this->mainRepository->isSmsCreditRelated($barangay, $id);

        $smsCredit->delete();

        $this->mainRepository->refreshKabataanCreditAmount($barangay);

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }

    public function showSummaryOfConstituents($request, $dates, $code)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        $residents = $this->mainRepository->residentsTotal($dates, $barangay);
        $establishments = $this->mainRepository->establishmentsTotal($dates, $barangay);
        $buildings = $this->mainRepository->buildingsTotal($dates, $barangay);
        $household = $this->mainRepository->householdTotal($dates, $barangay);
        $documents = $this->mainRepository->documentsTotal($dates, $barangay);
        $cases = $this->mainRepository->casesTotal($dates, $barangay);

        return [
            'residents' => $residents,
            'establishments' => $establishments,
            'buildings' => $buildings,
            'household' => $household,
            'documents' => $documents,
            'cases' => $cases,
        ];
    }

    public function showSummaryOfServer($request, $code)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        return $this->mainRepository->serverCapacityTotal($request, $barangay);
    }

    public function showSummaryOfBilling($request, $dates, $code)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        return $this->mainRepository->invoicesTotal($dates, $barangay);
    }

    public function showSummaryOfSmsCredits($request, $dates, $code)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        return [
            'sms_credit' => $barangay->sms_credit,
            'last_replenish_sms_credit_record' => $barangay->lastReplenishSmsCreditRecord(),
            'last_sms_transaction_record' => $barangay->lastSmsTransactionRecord()
        ];
    }

    public function showSummaryOfKabataanSmsCredits($request, $dates, $code)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        return [
            'kabataan_sms_credit' => $barangay->kabataan_sms_credit,
            'last_replenish_sms_credit_record' => $barangay->lastReplenishKabataanSmsCreditRecord(),
            'last_sms_transaction_record' => $barangay->lastKabataanSmsTransactionRecord()
        ];
    }

    public function importMambogResidents($request, $code)
    {
        $barangaySlug = Slug::findCodeOrDie($code);
        $barangay = $barangaySlug->slug;

        \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\Resident\MambogResidentsImport, $request->file('file'));

        return response([
            'message' => 'Data import successfully.'
        ], 200);
    }
}
?>