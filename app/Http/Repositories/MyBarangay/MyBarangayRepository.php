<?php

namespace App\Http\Repositories\MyBarangay;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\Account;
use App\Models\Activity;
use App\Models\BarangayProfile;
use App\Models\BarangayOfficial;
use App\Models\BarangayAccount;
use App\Models\BarangayTemplate;
use App\Models\BarangayPurok;
use App\Models\BarangayStreet;
use App\Models\Resident;
use App\Models\Establishment;
use App\Models\Building;

use App\Http\Repositories\Base\SlugRepository;
use App\Http\Repositories\Base\UserRepository;
use App\Http\Repositories\Base\AccountRepository;
use App\Http\Repositories\Base\BarangayAccountRepository;
use App\Http\Repositories\Base\AccountPermissionRepository;
use App\Http\Repositories\Base\BarangayOfficialRepository;
use App\Http\Repositories\Base\BarangayTemplateRepository;
use App\Http\Repositories\Base\BarangayDocumentRepository;
use App\Http\Repositories\Base\BarangayPurokRepository;
use App\Http\Repositories\Base\BarangayStreetRepository;
use App\Http\Repositories\Base\BarangayProfileRepository as Repository;

use App\Traits\FileStorage;

class MyBarangayRepository
{
    use FileStorage;

    public function __construct()
    {
        $this->mainRepository = new Repository;
        $this->accountRepository = new AccountRepository;
        $this->userRepository = new UserRepository;
        $this->slugRepository = new SlugRepository;
        $this->brgyAccountRepository = new BarangayAccountRepository;
        $this->brgyOfficialRepository = new BarangayOfficialRepository;
        $this->brgyTemplateRepository = new BarangayTemplateRepository;
        $this->brgyDocumentRepository = new BarangayDocumentRepository;
        $this->brgyPurokRepository = new BarangayPurokRepository;
        $this->brgyStreetRepository = new BarangayStreetRepository;
        $this->permissionRepository = new AccountPermissionRepository;
    }

    public function update($request)
    {
        $barangay = Auth::user()->barangay();

        $barangay->update([
            'province_name' => strtoupper($request->input('province_name')),
            'city_name' => strtoupper($request->input('city_name')),
            'barangay_name' => strtoupper($request->input('barangay_name')),
            'start_term' => $request->input('start_term'),
            'end_term' => $request->input('end_term'),
            'contact_no' => $request->input('contact_no'),
            'address' => $request->input('address'),
            'tagline' => $request->input('tagline'),
            'updated_by' => Auth::id()
        ]);

        return (BarangayProfile::find($barangay->id))->toArrayMyBarangayRelated();
    }

    public function updateBarangayLogo($request)
    {
        $barangay = Auth::user()->barangay();

        $filePath = $this->mainRepository->uploadLogo(
            $barangay->barangay_logo,
            $request,
            'logo/barangay'
        );

        $barangay->update([
            'barangay_logo' => $filePath,
            'updated_by' => Auth::id()
        ]);

        return (BarangayProfile::find($barangay->id))->toArrayMyBarangayRelated();
    }

    public function updateCityLogo($request)
    {
        $barangay = Auth::user()->barangay();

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

    public function updateKabataanLogo($request)
    {
        $barangay = Auth::user()->barangay();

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

    public function arrangeOfficials($request)
    {
        $barangay = Auth::user()->barangay();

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

    public function showOfficial($request, $id)
    {
        $barangay = Auth::user()->barangay();

        $official = $this->mainRepository->isOfficialRelated($barangay, $id);

        return $official->toArrayMyBarangayRelated();
    }

    public function storeOfficial($request)
    {
        $barangay = Auth::user()->barangay();

        $newOfficial = $barangay->officials()->save(
            $this->brgyOfficialRepository->new($request, $barangay)
        );

        return $newOfficial;
    }

    public function updateOfficial($request, $id)
    {
        $barangay = Auth::user()->barangay();

        $official = $this->mainRepository->isOfficialRelated($barangay, $id);

        $official->update([
            'position_id' => $request->input('position_id'),
            'order_no' => $request->input('order_no'),
            'name' => $request->input('name'),
            'prefix' => $request->input('prefix'),
            'committees' => count($request->input('committees'))
                ? implode('~', $request->input('committees'))
                : null,
            'show_certificate' => $request->input('show_certificate'),
            'show_certificate_photo' => $request->input('show_certificate_photo'),
            'show_certificate_position' => $request->input('show_certificate_position'),
            'show_certificate_committees' => $request->input('show_certificate_committees'),
            'updated_by' => Auth::id()
        ]);

        return (BarangayOfficial::find($official->id))->toArrayMyBarangayRelated();
    }

    public function updateOfficialPhoto($request, $id)
    {
        $barangay = Auth::user()->barangay();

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

        return (BarangayOfficial::find($official->id))->toArrayMyBarangayRelated();
    }

    public function updateOfficialSignature($request, $id)
    {
        $barangay = Auth::user()->barangay();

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

        return (BarangayOfficial::find($official->id))->toArrayMyBarangayRelated();
    }

    public function destroyOfficial($request, $id)
    {
        $barangay = Auth::user()->barangay();

        $official = $this->mainRepository->isOfficialRelated($barangay, $id);

        $official->delete();

        $this->brgyOfficialRepository->refreshOrderNo($barangay);

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }

    public function storeAccount($request)
    {
        $barangay = Auth::user()->barangay();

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
                'registered_domain' => $request->input('registered_domain'),
            ])
        );

        $this->accountRepository->setBarangayPermissions($newBarangayAccount->account);

        return $newBarangayAccount;
    }

    public function updateAccount($request, $id)
    {
        $barangay = Auth::user()->barangay();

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

        return (BarangayAccount::find($brgyAccount->id))->toArrayMyBarangayRelated();
    }

    
    public function updateAccountPhoto($request, $id)
    {
        $barangay = Auth::user()->barangay();

        $brgyAccount = $this->mainRepository->isAccountRelated($barangay, $id);
        $account = $brgyAccount->account;

        $filePath = $this->mainRepository->uploadLogo(
            $account->photo,
            $request, 'account/photo'
        );

        $account->update([
            'photo' => $filePath,
            'updated_by' => Auth::id()
        ]);

        return (BarangayAccount::find($brgyAccount->id))->toArrayMyBarangayRelated();
    }
    
    public function updateAccountPermission($request, $id)
    {
        $barangay = Auth::user()->barangay();

        $brgyAccount = $this->mainRepository->isAccountRelated($barangay, $id);
        $account = $brgyAccount->account;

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

    public function destroyAccount($request, $id)
    {
        $barangay = Auth::user()->barangay();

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

    public function showTemplate($request, $code)
    {
        $barangay = Auth::user()->barangay();

        $model = Slug::findCodeOrDie($code);

        $template = $model->slug;

        $this->brgyTemplateRepository->isRelatedTemplate($barangay, $template->id);

        return $template->toArrayMyBarangayRelated();
    }

    public function editTemplate($request, $code)
    {
        $barangay = Auth::user()->barangay();

        $model = Slug::findCodeOrDie($code);

        $template = $model->slug;

        $this->brgyTemplateRepository->isRelatedTemplate($barangay, $template->id);

        return $template->toArrayEdit();
    }

    public function storeTemplate($request)
    {
        $barangay = Auth::user()->barangay();

        $newTemplate = $barangay->templates()->save(
            $this->brgyTemplateRepository->new($request, $barangay)
        );

        $newTemplate->slug()->save(
            $this->slugRepository->new(
                $newTemplate->code . ' Barangay Template'
            )
        );

        if ($request->input('header_border')):
            $newTemplate->update(
                $this->brgyTemplateRepository->uploadBorder(
                    $newTemplate->header_border,
                    $request->input('header_border')
                )
            );
        endif;

        if ($request->input('options.with_left_approval_signature')):
            $newTemplate->update(
                $this->brgyTemplateRepository->uploadSignature(
                    $newTemplate->left_signature,
                    $request->input('left_signature'),
                    'left_signature'
                )
            );
        endif;

        if ($request->input('options.with_right_approval_signature')):
            $newTemplate->update(
                $this->brgyTemplateRepository->uploadSignature(
                    $newTemplate->right_signature,
                    $request->input('right_signature'),
                    'right_signature'
                )
            );
        endif;

        return $newTemplate;
    }

    public function updateTemplate($request, $code)
    {
        $barangay = Auth::user()->barangay();

        $templateSlug = Slug::findCodeOrDie($code);

        $template = $templateSlug->slug;

        $this->brgyTemplateRepository->isRelatedTemplate($barangay, $template->id);

        $template->update(
            $this->brgyTemplateRepository->update($request)
        );

        return (BarangayTemplate::find($template->id))->toArrayMyBarangayRelated();
    }

    public function updateTemplateBorder($request, $code)
    {
        $barangay = Auth::user()->barangay();

        $templateSlug = Slug::findCodeOrDie($code);

        $template = $templateSlug->slug;

        $this->brgyTemplateRepository->isRelatedTemplate($barangay, $template->id);

        $template->update(
            $this->brgyTemplateRepository->uploadBorder(
                $template->header_border,
                $request->input('photo')
            )
        );

        return (BarangayTemplate::find($template->id))->toArrayMyBarangayRelated();
    }

    public function updateTemplateLeftSignature($request, $code)
    {
        $barangay = Auth::user()->barangay();

        $templateSlug = Slug::findCodeOrDie($code);

        $template = $templateSlug->slug;

        $this->brgyTemplateRepository->isRelatedTemplate($barangay, $template->id);

        $template->update(
            $this->brgyTemplateRepository->uploadSignature(
                $template->left_signature,
                $request->input('photo'),
                'left_signature'
            )
        );

        return (BarangayTemplate::find($template->id))->toArrayMyBarangayRelated();
    }

    public function updateTemplateRightSignature($request, $code)
    {
        $barangay = Auth::user()->barangay();

        $templateSlug = Slug::findCodeOrDie($code);

        $template = $templateSlug->slug;

        $this->brgyTemplateRepository->isRelatedTemplate($barangay, $template->id);

        $template->update(
            $this->brgyTemplateRepository->uploadSignature(
                $template->right_signature,
                $request->input('photo'),
                'right_signature'
            )
        );

        return (BarangayTemplate::find($template->id))->toArrayMyBarangayRelated();
    }

    public function destroyTemplate($request, $code)
    {
        $barangay = Auth::user()->barangay();

        $templateSlug = Slug::findCodeOrDie($code);

        $template = $templateSlug->slug;

        $this->brgyTemplateRepository->isAllowedToDelete($template);

        $this->brgyTemplateRepository->isRelatedTemplate($barangay, $template->id);

        $template->delete();

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }

    public function arrangePuroks($request)
    {
        $barangay = Auth::user()->barangay();

        $puroks = $request->input('puroks');

        foreach($puroks as $row):

            $purok = BarangayPurok::find($row['id']);

            $purok->update([
                'order_no' => $row['order_no'],
                'updated_by' => Auth::id()
            ]);

        endforeach;

        $this->brgyPurokRepository->refreshOrderNo($barangay);

        return response([
            'message' => 'Puroks/Sitios have been re-arranged.'
        ], 200);
    }

    public function showPurok($request, $id)
    {
        $barangay = Auth::user()->barangay();

        $purok = $this->mainRepository->isPurokRelated($barangay, $id);

        return $purok->toArrayMyBarangayRelated();
    }

    public function storePurok($request)
    {
        $barangay = Auth::user()->barangay();

        $newPurok = $barangay->puroks()->save(
            $this->brgyPurokRepository->new($request, $barangay)
        );

        return $newPurok;
    }

    public function updatePurok($request, $id)
    {
        $barangay = Auth::user()->barangay();

        $purok = $this->mainRepository->isPurokRelated($barangay, $id);

        $purok->update([
            'name' => $request->input('name'),
            'updated_by' => Auth::id()
        ]);

        return (BarangayPurok::find($purok->id))->toArrayMyBarangayRelated();
    }

    public function updatePurokStatus($request, $id)
    {
        $barangay = Auth::user()->barangay();

        $purok = $this->mainRepository->isPurokRelated($barangay, $id);

        $purok->update([
            'enabled' => !$purok->enabled,
            'updated_by' => Auth::id()
        ]);

        return (BarangayPurok::find($purok->id))->toArrayMyBarangayRelated();
    }

    public function destroyPurok($request, $id)
    {
        $barangay = Auth::user()->barangay();

        $purok = $this->mainRepository->isPurokRelated($barangay, $id);

        $purok->delete();

        $this->brgyPurokRepository->refreshOrderNo($barangay);

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }

    public function arrangeStreets($request)
    {
        $barangay = Auth::user()->barangay();

        $streets = $request->input('streets');

        foreach($streets as $row):

            $street = BarangayStreet::find($row['id']);

            $street->update([
                'order_no' => $row['order_no'],
                'updated_by' => Auth::id()
            ]);

        endforeach;

        $this->brgyStreetRepository->refreshOrderNo($barangay);

        return response([
            'message' => 'Streets have been re-arranged.'
        ], 200);
    }

    public function showStreet($request, $id)
    {
        $barangay = Auth::user()->barangay();

        $street = $this->mainRepository->isStreetRelated($barangay, $id);

        return $street->toArrayMyBarangayRelated();
    }

    public function storeStreet($request)
    {
        $barangay = Auth::user()->barangay();

        $newStreet = $barangay->streets()->save(
            $this->brgyStreetRepository->new($request, $barangay)
        );

        return $newStreet;
    }

    public function updateStreet($request, $id)
    {
        $barangay = Auth::user()->barangay();

        $street = $this->mainRepository->isStreetRelated($barangay, $id);

        $street->update([
            'name' => $request->input('name'),
            'updated_by' => Auth::id()
        ]);

        return (BarangayStreet::find($street->id))->toArrayMyBarangayRelated();
    }

    public function updateStreetStatus($request, $id)
    {
        $barangay = Auth::user()->barangay();

        $street = $this->mainRepository->isStreetRelated($barangay, $id);

        $street->update([
            'enabled' => !$street->enabled,
            'updated_by' => Auth::id()
        ]);

        return (BarangayStreet::find($street->id))->toArrayMyBarangayRelated();
    }

    public function destroyStreet($request, $id)
    {
        $barangay = Auth::user()->barangay();

        $street = $this->mainRepository->isStreetRelated($barangay, $id);

        $street->delete();

        $this->brgyStreetRepository->refreshOrderNo($barangay);

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }

    public function showSummaryOfConstituents($request, $dates)
    {
        $barangay = Auth::user()->barangay();

        $from = (new \Carbon\Carbon($dates['from']))->format('Y-m-d');
        $to = (new \Carbon\Carbon($dates['to']))->format('Y-m-d');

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

    public function showSummaryOfDocuments($request, $dates)
    {
        $user = Auth::user();

        $barangay = $user->barangay();

        $barangayAccount = $user->account->barangayAccount;

        $dataSetting = $barangay->dataSetting;

        $templateType = addslashes('App\Models\BarangayTemplate');

        $from = (new \Carbon\Carbon($dates['from']))->format('Y-m-d');
        $to = (new \Carbon\Carbon($dates['to']))->format('Y-m-d');

        $sql = "SELECT ";
        $sql .= "brgyTemp.name AS name, ";
        $sql .= "COUNT(brgyDoc.id) AS total, ";
        $sql .= "COUNT(CASE ";
        $sql .= "WHEN brgyDoc.created_at = '{$from}' OR brgyDoc.created_at = '{$to}' OR brgyDoc.created_at BETWEEN '{$from}' AND '$to' THEN 1 ";
        $sql .= "END) AS month ";
        $sql .= "FROM barangay_documents brgyDoc ";
        $sql .= "LEFT JOIN barangay_templates brgyTemp ON brgyTemp.id = brgyDoc.template_id ";
        $sql .= "WHERE brgyDoc.barangay_profile_id = {$barangay->id} ";
        $sql .= "AND brgyDoc.template_type = '{$templateType}' ";
        $sql .= "AND brgyDoc.deleted_at IS NULL ";

        if ($barangayAccount->barangay_position_id == 6):
                                
            if ($dataSetting->kabataan_merge_documents_kapitan):
                $sql .= "AND brgyDoc.registered_domain IN (1,2) ";
            else:
                $sql .= "AND brgyDoc.registered_domain = 2 ";
            endif;

        else:

            if ($dataSetting->kapitan_merge_documents_kabataan):
                $sql .= "AND brgyDoc.registered_domain IN (1,2) ";
            else:
                $sql .= "AND brgyDoc.registered_domain = 1 ";
            endif;
            
        endif;

        $sql .= "GROUP BY brgyDoc.template_id ";

        $data = \DB::select($sql);

        return $data;
    }

    public function showSummaryOfStorage($request)
    {
        $barangay = Auth::user()->barangay();

        $photos = 0;
        $records = 0;
        $externalDocs = 0;

        $residentsSql = "SELECT ";
        $residentsSql .= "COUNT(res.id) AS total, ";
        $residentsSql .= "COUNT(CASE ";
        $residentsSql .= "WHEN res.photo IS NOT NULL THEN 1 ";
        $residentsSql .= "END) AS photo, ";
        $residentsSql .= "COUNT(CASE ";
        $residentsSql .= "WHEN res.left_thumbmark IS NOT NULL THEN 1 ";
        $residentsSql .= "END) AS leftThumbmark, ";
        $residentsSql .= "COUNT(CASE ";
        $residentsSql .= "WHEN res.right_thumbmark IS NOT NULL THEN 1 ";
        $residentsSql .= "END) AS rightThumbmark ";
        $residentsSql .= "FROM residents res ";
        $residentsSql .= "WHERE res.barangay_id = {$barangay->barangay_id} ";
        $residentsSql .= "AND res.deleted_at IS NULL ";

        $residentsData = \DB::select($residentsSql);

        $establishmentsSql = "SELECT ";
        $establishmentsSql .= "COUNT(est.id) AS total, ";
        $establishmentsSql .= "COUNT(CASE ";
        $establishmentsSql .= "WHEN est.owner_photo IS NOT NULL THEN 1 ";
        $establishmentsSql .= "END) AS ownerPhoto ";
        $establishmentsSql .= "FROM establishments est ";
        $establishmentsSql .= "WHERE est.barangay_id = {$barangay->barangay_id} ";
        $establishmentsSql .= "AND est.deleted_at IS NULL ";

        $establishmentsData = \DB::select($establishmentsSql);

        $buildingsSql = "SELECT ";
        $buildingsSql .= "COUNT(build.id) AS total, ";
        $buildingsSql .= "COUNT(CASE ";
        $buildingsSql .= "WHEN build.owner_photo IS NOT NULL THEN 1 ";
        $buildingsSql .= "END) AS ownerPhoto ";
        $buildingsSql .= "FROM buildings build ";
        $buildingsSql .= "WHERE build.barangay_id = {$barangay->barangay_id} ";
        $buildingsSql .= "AND build.deleted_at IS NULL ";

        $buildingsData = \DB::select($buildingsSql);

        $attachmentsSql = "SELECT ";
        $attachmentsSql .= "SUM(attachment.size) AS total ";
        $attachmentsSql .= "FROM barangay_attachments attachment ";
        $attachmentsSql .= "WHERE attachment.barangay_profile_id = {$barangay->barangay_id} ";
        $attachmentsSql .= "AND attachment.deleted_at IS NULL ";

        $attachmentsData = \DB::select($attachmentsSql);

        $photos = $residentsData[0]->photo + $residentsData[0]->leftThumbmark + $residentsData[0]->rightThumbmark + $establishmentsData[0]->ownerPhoto + $buildingsData[0]->ownerPhoto;

        $records = $residentsData[0]->total + $establishmentsData[0]->total + $buildingsData[0]->total;

        $externalDocs = $attachmentsData[0]->total;

        return [
            'photos' => $photos * 102.50,
            'records' => $records * 52.62,
            'externalDocs' => $externalDocs
        ];
    }

    public function showSummaryOfServer($request)
    {
        $barangay = Auth::user()->barangay();

        return $this->mainRepository->serverCapacityTotal($request, $barangay);
    }
}
?>