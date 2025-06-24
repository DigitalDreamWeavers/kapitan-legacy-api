<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\BarangayProfile;
use App\Models\Province;
use App\Models\City;
use App\Models\Barangay;

use App\Http\Repositories\Base\SlugRepository;

use App\Traits\FileStorage;

class BarangayProfileRepository
{
    use FileStorage;
    
    public function __construct()
    {
        $this->slugRepository = new SlugRepository;
    }

    public function store($data)
    {
        $model = new BarangayProfile;

        $barangay = Barangay::find($data['barangay_id']);

        $model->code = self::generateCode($barangay->psgc_code);
        $model->province_id = $data['province_id'];
        $model->city_id = $data['city_id'];
        $model->barangay_id = $data['barangay_id'];
        $model->barangay_name = $data['barangay_name'];
        $model->city_name = $data['city_name'];
        $model->province_name = $data['province_name'];
        $model->start_term = $data['start_term'];
        $model->end_term = $data['end_term'];
        $model->address = $data['address'];
        $model->contact_no = $data['contact_no'];
        $model->tagline = $data['tagline'];
        $model->photo_consumption = 0;
        $model->record_consumption = 0;
        $model->document_consumption = 0;
        $model->external_document_consumption = 0;
        $model->sms_credit = 0.00;
        $model->last_consumption_updated_at = now()->format('Y-m-d');
        $model->status = 1;
        $model->created_by = Auth::id();
        $model->save();

        $model->slug()->save(
            $this->slugRepository->new(
                $model->barangay_name . ' Barangay'
            )
        );

        return $model;
    }

    public function uploadLogo($currentPath, $data, $folderDir)
    {
        if($currentPath):
            $this->deleteFile($currentPath);
        endif;
        
        $photo = $data['photo'];

        $fileName = randomFileName();

        $filePath = randomFilePath($folderDir, $fileName);

        $this->saveFile($filePath, self::base64ToFile($photo), true);
        
        return $filePath;
    }

    public function refreshCreditAmount($barangay)
    {
        $replenish = $barangay->smsCredits()->where('credit_mode', 1)->sum('amount');
        $withdrawal = $barangay->smsCredits()->where('credit_mode', 2)->sum('amount');

        $total = $replenish - $withdrawal;

        $barangay->update([
            'sms_credit' => $total,
            'updated_by' => Auth::id() ?: 1
        ]);
    }

    public function refreshKabataanCreditAmount($barangay)
    {
        $replenish = $barangay->smsCredits()->where('credit_mode', 1)->where('registered_domain', 2)->sum('amount');
        $withdrawal = $barangay->smsCredits()->where('credit_mode', 2)->where('registered_domain', 2)->sum('amount');

        $total = $replenish - $withdrawal;

        $barangay->update([
            'kabataan_sms_credit' => $total,
            'updated_by' => Auth::id() ?: 1
        ]);
    }

    public function residentsTotal($dates, $barangay)
    {
        $user = Auth::user();
        
        $account = $user->account;

        $barangayAccount = $account->barangayAccount;

        $dataSetting = $barangay->dataSetting;

        $barangayId = $barangay->barangay_id;

        $startDate = (new \Carbon\Carbon($dates['from']))->format('Y-m-d');
        $endDate = (new \Carbon\Carbon($dates['to']))->format('Y-m-d');
        
        $sql = "SELECT ";
        $sql .= "COUNT(res.id) AS total, ";
        $sql .= "SUM(CASE ";
        $sql .= "WHEN res.date_registered = '{$startDate}' OR res.date_registered = '{$endDate}' OR res.date_registered BETWEEN '{$startDate}' AND '{$endDate}' THEN 1 ";
        $sql .= "END) AS month ";
        $sql .= "FROM residents res ";
        $sql .= "WHERE res.barangay_id = {$barangayId} ";
        $sql .= "AND res.deleted_at IS NULL ";

        if ($account->account_type_id == 2):
            if ($barangayAccount->barangay_position_id == 6):
                                
                if ($dataSetting->kabataan_merge_residents_kapitan):
                    $sql .= "AND res.registered_domain IN (1,2) ";
                else:
                    $sql .= "AND res.registered_domain = 2 ";
                endif;
    
            else:
    
                if ($dataSetting->kapitan_merge_residents_kabataan):
                    $sql .= "AND res.registered_domain IN (1,2) ";
                else:
                    $sql .= "AND res.registered_domain = 1 ";
                endif;
                
            endif;
        endif;
        

        $data = \DB::select($sql);

        return [
            'total' => $data[0]->total,
            'month' => $data[0]->month,
        ];
    }

    public function establishmentsTotal($dates, $barangay)
    {
        $user = Auth::user();

        $account = $user->account;

        $barangayAccount = $account->barangayAccount;

        $dataSetting = $barangay->dataSetting;

        $barangayId = $barangay->barangay_id;

        $startDate = (new \Carbon\Carbon($dates['from']))->format('Y-m-d');
        $endDate = (new \Carbon\Carbon($dates['to']))->format('Y-m-d');
        
        $sql = "SELECT ";
        $sql .= "COUNT(est.id) AS total, ";
        $sql .= "SUM(CASE ";
        $sql .= "WHEN est.date_registered = '{$startDate}' OR est.date_registered = '{$endDate}' OR est.date_registered BETWEEN '{$startDate}' AND '{$endDate}' THEN 1 ";
        $sql .= "END) AS month ";
        $sql .= "FROM establishments est ";
        $sql .= "WHERE est.barangay_id = {$barangayId} ";
        $sql .= "AND est.deleted_at IS NULL ";


        if ($account->account_type_id == 2):
            if ($barangayAccount->barangay_position_id == 6):
                                    
                if ($dataSetting->kabataan_merge_establishments_kapitan):
                    $sql .= "AND est.registered_domain IN (1,2) ";
                else:
                    $sql .= "AND est.registered_domain = 2 ";
                endif;

            else:

                if ($dataSetting->kapitan_merge_establishments_kabataan):
                    $sql .= "AND est.registered_domain IN (1,2) ";
                else:
                    $sql .= "AND est.registered_domain = 1 ";
                endif;
                
            endif;
        endif;

        $data = \DB::select($sql);

        return [
            'total' => $data[0]->total ?: 0,
            'month' => $data[0]->month ?: 0,
        ];
    }

    public function buildingsTotal($dates, $barangay)
    {
        $user = Auth::user();

        $account = $user->account;

        $barangayAccount = $account->barangayAccount;

        $dataSetting = $barangay->dataSetting;

        $barangayId = $barangay->barangay_id;

        $startDate = (new \Carbon\Carbon($dates['from']))->format('Y-m-d');
        $endDate = (new \Carbon\Carbon($dates['to']))->format('Y-m-d');
        
        $sql = "SELECT ";
        $sql .= "COUNT(build.id) AS total, ";
        $sql .= "SUM(CASE ";
        $sql .= "WHEN build.date_registered = '{$startDate}' OR build.date_registered = '{$endDate}' OR build.date_registered BETWEEN '{$startDate}' AND '{$endDate}' THEN 1 ";
        $sql .= "END) AS month ";
        $sql .= "FROM buildings build ";
        $sql .= "WHERE build.barangay_id = {$barangayId} ";
        $sql .= "AND build.deleted_at IS NULL ";

        if ($account->account_type_id == 2):
            if ($barangayAccount->barangay_position_id == 6):
                                    
                if ($dataSetting->kabataan_merge_buildings_kapitan):
                    $sql .= "AND build.registered_domain IN (1,2) ";
                else:
                    $sql .= "AND build.registered_domain = 2 ";
                endif;

            else:

                if ($dataSetting->kapitan_merge_buildings_kabataan):
                    $sql .= "AND build.registered_domain IN (1,2) ";
                else:
                    $sql .= "AND build.registered_domain = 1 ";
                endif;
                
            endif;
        endif;

        $data = \DB::select($sql);

        return [
            'total' => $data[0]->total ?: 0,
            'month' => $data[0]->month ?: 0,
        ];
    }

    public function householdTotal($dates, $barangay)
    {
        $user = Auth::user();

        $account = $user->account;

        $barangayAccount = $account->barangayAccount;

        $dataSetting = $barangay->dataSetting;

        $barangayId = $barangay->barangay_id;

        $startDate = (new \Carbon\Carbon($dates['from']))->format('Y-m-d');
        $endDate = (new \Carbon\Carbon($dates['to']))->format('Y-m-d');
        
        $sql = "SELECT ";
        $sql .= "COUNT(res.id) AS total, ";
        $sql .= "SUM(CASE ";
        $sql .= "WHEN res.date_registered = '{$startDate}' OR res.date_registered = '{$endDate}' OR res.date_registered BETWEEN '{$startDate}' AND '{$endDate}' THEN 1 ";
        $sql .= "END) AS month ";
        $sql .= "FROM residents res ";
        $sql .= "WHERE res.barangay_id = {$barangayId} ";
        $sql .= "AND res.is_household = 1 ";
        $sql .= "AND res.deleted_at IS NULL ";

        if ($account->account_type_id == 2):
            if ($barangayAccount->barangay_position_id == 6):
                                    
                if ($dataSetting->kabataan_merge_residents_kapitan):
                    $sql .= "AND res.registered_domain IN (1,2) ";
                else:
                    $sql .= "AND res.registered_domain = 2 ";
                endif;

            else:

                if ($dataSetting->kapitan_merge_residents_kabataan):
                    $sql .= "AND res.registered_domain IN (1,2) ";
                else:
                    $sql .= "AND res.registered_domain = 1 ";
                endif;
                
            endif;
        endif;

        $data = \DB::select($sql);

        return [
            'total' => $data[0]->total ?: 0,
            'month' => $data[0]->month ?: 0,
        ];
    }

    public function casesTotal($dates, $profile)
    {
        $user = Auth::user();

        $account = $user->account;

        $barangayAccount = $account->barangayAccount;

        $dataSetting = $profile->dataSetting;

        $profileId = $profile->id;

        $startDate = (new \Carbon\Carbon($dates['from']))->format('Y-m-d');
        $endDate = (new \Carbon\Carbon($dates['to']))->format('Y-m-d');
        
        $sql = "SELECT ";
        $sql .= "COUNT(brgyCase.id) AS total, ";
        $sql .= "SUM(CASE ";
        $sql .= "WHEN brgyCase.case_filed_date = '{$startDate}' OR brgyCase.case_filed_date = '{$endDate}' OR brgyCase.case_filed_date BETWEEN '{$startDate}' AND '{$endDate}' THEN 1 ";
        $sql .= "END) AS month ";
        $sql .= "FROM barangay_cases brgyCase ";
        $sql .= "WHERE brgyCase.barangay_profile_id = {$profileId} ";
        $sql .= "AND brgyCase.deleted_at IS NULL ";

        if ($account->account_type_id == 2):
            if ($barangayAccount->barangay_position_id == 6):
                                    
                if ($dataSetting->kabataan_merge_cases_kapitan):
                    $sql .= "AND brgyCase.registered_domain IN (1,2) ";
                else:
                    $sql .= "AND brgyCase.registered_domain = 2 ";
                endif;

            else:

                if ($dataSetting->kapitan_merge_cases_kabataan):
                    $sql .= "AND brgyCase.registered_domain IN (1,2) ";
                else:
                    $sql .= "AND brgyCase.registered_domain = 1 ";
                endif;
                
            endif;
        endif;

        $data = \DB::select($sql);

        return [
            'total' => $data[0]->total ?: 0,
            'month' => $data[0]->month ?: 0,
        ];
    }

    public function documentsTotal($dates, $profile)
    {
        $user = Auth::user();

        $account = $user->account;

        $barangayAccount = $account->barangayAccount;

        $dataSetting = $profile->dataSetting;

        $profileId = $profile->id;

        $startDate = (new \Carbon\Carbon($dates['from']))->format('Y-m-d');
        $endDate = (new \Carbon\Carbon($dates['to']))->format('Y-m-d');
        
        $sql = "SELECT ";
        $sql .= "COUNT(document.id) AS total, ";
        $sql .= "SUM(CASE ";
        $sql .= "WHEN document.created_at = '{$startDate}' OR document.created_at = '{$endDate}' OR document.created_at BETWEEN '{$startDate}' AND '{$endDate}' THEN 1 ";
        $sql .= "END) AS month ";
        $sql .= "FROM barangay_documents document ";
        $sql .= "WHERE document.barangay_profile_id = {$profileId} ";
        $sql .= "AND document.deleted_at IS NULL ";

        if ($account->account_type_id == 2):
            if ($barangayAccount->barangay_position_id == 6):
                                    
                if ($dataSetting->kabataan_merge_documents_kapitan):
                    $sql .= "AND document.registered_domain IN (1,2) ";
                else:
                    $sql .= "AND document.registered_domain = 2 ";
                endif;

            else:

                if ($dataSetting->kapitan_merge_documents_kabataan):
                    $sql .= "AND document.registered_domain IN (1,2) ";
                else:
                    $sql .= "AND document.registered_domain = 1 ";
                endif;
                
            endif;
        endif;

        $data = \DB::select($sql);

        return [
            'total' => $data[0]->total ?: 0,
            'month' => $data[0]->month ?: 0,
        ];
    }

    public function serverCapacityTotal($request, $barangay)
    {
        $photos = 0;
        $records = 0;
        $documents = 0;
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

        $documentsSql = "SELECT ";
        $documentsSql .= "COUNT(document.id) AS total ";
        $documentsSql .= "FROM barangay_documents document ";
        $documentsSql .= "WHERE document.barangay_profile_id = {$barangay->id} ";
        $documentsSql .= "AND document.deleted_at IS NULL ";

        $documentsData = \DB::select($documentsSql);

        $identificationsSql = "SELECT ";
        $identificationsSql .= "COUNT(identification.id) AS total ";
        $identificationsSql .= "FROM barangay_identifications identification ";
        $identificationsSql .= "WHERE identification.barangay_profile_id = {$barangay->id} ";
        $identificationsSql .= "AND identification.deleted_at IS NULL ";

        $identificationsData = \DB::select($identificationsSql);

        $casesSql = "SELECT ";
        $casesSql .= "COUNT(brgyCase.id) AS total ";
        $casesSql .= "FROM barangay_cases brgyCase ";
        $casesSql .= "WHERE brgyCase.barangay_profile_id = {$barangay->id} ";
        $casesSql .= "AND brgyCase.deleted_at IS NULL ";

        $casesData = \DB::select($casesSql);

        $blottersSql = "SELECT ";
        $blottersSql .= "COUNT(blotter.id) AS total ";
        $blottersSql .= "FROM barangay_blotters blotter ";
        $blottersSql .= "WHERE blotter.barangay_profile_id = {$barangay->id} ";
        $blottersSql .= "AND blotter.deleted_at IS NULL ";

        $blottersData = \DB::select($blottersSql);

        $attachmentsSql = "SELECT ";
        $attachmentsSql .= "COUNT(attachment.id) AS total, ";
        $attachmentsSql .= "SUM(attachment.size) AS size ";
        $attachmentsSql .= "FROM barangay_attachments attachment ";
        $attachmentsSql .= "WHERE attachment.barangay_profile_id = {$barangay->id} ";
        $attachmentsSql .= "AND attachment.deleted_at IS NULL ";

        $attachmentsData = \DB::select($attachmentsSql);

        $photos = $residentsData[0]->photo + $residentsData[0]->leftThumbmark + $residentsData[0]->rightThumbmark + $establishmentsData[0]->ownerPhoto + $buildingsData[0]->ownerPhoto;

        $records = $residentsData[0]->total + $establishmentsData[0]->total + $buildingsData[0]->total + $casesData[0]->total + $blottersData[0]->total + $documentsData[0]->total;

        $documents = $documentsData[0]->total + $identificationsData[0]->total;

        $externalDocs = $attachmentsData[0];

        return [
            'server_capacity' => $barangay->server_capacity,
            'photos' => [
                'files' => $photos,
                'size' => $photos * 102.50
            ],
            'records' => [
                'files' => $records,
                'size' => $records * 52.62
            ],
            'documents' => [
                'files' => $documents,
                'size' => $documents * 204,
            ],
            'externalDocs' => [
                'files' => $externalDocs->total ?: 0,
                'size' => $externalDocs->size ?: 0
            ]
        ];
    }

    public function checkAdditionalServerCapacity($barangay)
    {
        $consumptions = $this->serverCapacityTotal(null, $barangay);

        $totalConsumptions = $consumptions['photos']['size'];
        $totalConsumptions += $consumptions['records']['size'];
        $totalConsumptions += $consumptions['documents']['size'];
        $totalConsumptions += $consumptions['externalDocs']['size'];

        if ($totalConsumptions >= $barangay->server_capacity):

            $additionalServerCapacity = $barangay->server_capacity + 1000000;

            if ($totalConsumptions < $additionalServerCapacity):

                return [
                    'has_additional' => true,
                    'additional_quantity' => 1,
                    'additional_capacity' => readableFileSize(1000000),
                    'total_consumptions' => readableFileSize($totalConsumptions),
                ];

            else:

                return [
                    'has_additional' => true,
                    'additional_quantity' => 2,
                    'additional_capacity' => readableFileSize(2000000),
                    'total_consumptions' => readableFileSize($totalConsumptions),
                ];

            endif;

        else:
            return [
                'has_additional' => false,
                'additional_quantity' => 0,
                'additional_capacity' => 0,
                'total_consumptions' => readableFileSize($totalConsumptions),
            ];
        endif;
    }

    public function invoicesTotal($dates, $barangay)
    {
        $startDate = (new \Carbon\Carbon($dates['from']))->format('Y-m-d');
        $endDate = (new \Carbon\Carbon($dates['to']))->format('Y-m-d');
        $today = now()->format('Y-m-d');

        $sql = "SELECT ";
        $sql .= "COUNT(invoice.id) AS total, ";
        $sql .= "SUM(invoice.amount - invoice.discount) as totalAmount, ";
        $sql .= "COUNT(CASE ";
        $sql .= "WHEN invoice.status = 1 THEN 1 ";
        $sql .= "END) AS unpaid, ";
        $sql .= "SUM(CASE ";
        $sql .= "WHEN invoice.status = 1 THEN (invoice.amount - invoice.discount) ";
        $sql .= "END) AS unpaidAmount, ";
        $sql .= "COUNT(CASE ";
        $sql .= "WHEN invoice.is_delivered = 0 THEN 1 ";
        $sql .= "END) AS notDelivered, ";
        $sql .= "SUM(CASE ";
        $sql .= "WHEN invoice.is_delivered = 0 THEN (invoice.amount - invoice.discount) ";
        $sql .= "END) AS notDeliveredAmount, ";
        $sql .= "COUNT(CASE ";
        $sql .= "WHEN invoice.invoice_due_date > '{$today}' THEN 1 ";
        $sql .= "END) AS dueDate, ";
        $sql .= "SUM(CASE ";
        $sql .= "WHEN invoice.invoice_due_date > '{$today}' THEN (invoice.amount - invoice.discount) ";
        $sql .= "END) AS dueDateAmount ";
        $sql .= "FROM invoices invoice ";
        $sql .= "WHERE invoice.barangay_profile_id = {$barangay->id} ";
        $sql .= "AND invoice.deleted_at IS NULL ";

        $data = \DB::select($sql);

        return [
            'total' => $data[0]->total ?: 0,
            'totalAmount' => $data[0]->totalAmount ?: 0,
            'unpaid' => $data[0]->unpaid ?: 0,
            'unpaidAmount' => $data[0]->unpaidAmount ?: 0,
            'notDelivered' => $data[0]->notDelivered ?: 0,
            'notDeliveredAmount' => $data[0]->notDeliveredAmount ?: 0,
            'dueDate' => $data[0]->dueDate ?: 0,
            'dueDateAmount' => $data[0]->dueDateAmount ?: 0,
        ];
    }

    public function generateCode($psgcCode)
    {
        return 'BRGY-' . $psgcCode;
    }

    public function isAllowedToDelete($barangay)
    {
        if($barangay->residents->count()) return abort(403, 'Barangay has related residents records.');

        if($barangay->establishments->count()) return abort(403, 'Barangay has related establishments records.');

        if($barangay->buildings->count()) return abort(403, 'Barangay has related buildings records.');

        if($barangay->documents->count()) return abort(403, 'Barangay has related documents records.');

        if($barangay->cases->count()) return abort(403, 'Barangay has related cases records.');

        if($barangay->blotters->count()) return abort(403, 'Barangay has related blotter records.');

        if($barangay->invoices->count()) return abort(403, 'Barangay has related invoice records.');

        if($barangay->smsTransactions->count()) return abort(403, 'Barangay has related sms transaction records.');
    }

    public function isOfficialRelated($barangay, $officialId)
    {
        $checking = $barangay->officials()->where('id', $officialId)->first();

        if(!$checking) return abort(404, 'Barangay official is not related record.');

        return $checking;
    }

    public function isPurokRelated($barangay, $purokId)
    {
        $checking = $barangay->puroks()->where('id', $purokId)->first();

        if(!$checking) return abort(404, 'Purok/Sitio is not related record.');

        return $checking;
    }

    public function isStreetRelated($barangay, $streetId)
    {
        $checking = $barangay->streets()->where('id', $streetId)->first();

        if(!$checking) return abort(404, 'Street is not related record.');

        return $checking;
    }

    public function isBusinessTypeRelated($barangay, $businessTypeId)
    {
        $checking = $barangay->businessTypes()->where('id', $businessTypeId)->first();

        if(!$checking) return abort(404, 'Business type is not related record.');

        return $checking;
    }

    public function isAccountRelated($barangay, $brgyAccountId)
    {
        $checking = $barangay->accounts()->where('id', $brgyAccountId)->first();

        if(!$checking) return abort(404, 'Barangay account is not related record.');

        return $checking;
    }

    public function isCaseMemberRelated($barangay, $memberId)
    {
        $checking = $barangay->caseMembers()->where('id', $memberId)->first();

        if(!$checking) return abort(404, 'Case member is not related record.');

        return $checking;
    }

    public function isCaseOfficerRelated($barangay, $officerId)
    {
        $checking = $barangay->caseOfficers()->where('id', $officerId)->first();

        if(!$checking) return abort(404, 'Case officer is not related record.');

        return $checking;
    }

    public function isCaseTemplateRelated($barangay, $templateId)
    {
        $checking = $barangay->caseTemplates()->where('id', $templateId)->first();

        if(!$checking) return abort(404, 'Case template is not related record.');

        return $checking;
    }

    public function isAccountHasRelatedModule($barangay, $brgyAccountId)
    {
        $checking = $this->isAccountRelated($barangay, $brgyAccountId);

        $user = $checking->account->user;

        if(
            $user->barangayAccountsCreator->count() ||
            $user->barangayOfficialsCreator->count() ||
            $user->residentsCreator->count() ||
            $user->establishmentsCreator->count() ||
            $user->buildingsCreator->count()
        )
            return abort(403, 'Forbidden: You cannot delete this account because it has related records.');
    }

    public function isBillingRelated($barangay, $billingId)
    {
        $checking = $barangay->invoices()->where('id', $billingId)->first();

        if(!$checking) return abort(404, 'Billing is not related record.');

        return $checking;
    }

    public function isSmsTransactionRelated($barangay, $transactionId)
    {
        $checking = $barangay->smsTransactions()->where('id', $transactionId)->first();

        if(!$checking) return abort(404, 'SMS transaction is not related record.');

        return $checking;
    }

    public function barangaySmsServiceStatus($barangay)
    {
        $smsSetting = $barangay->smsSetting;

        if (!$smsSetting || !$smsSetting->sms_status)
            return abort(403, 'SMS service is not available on your account. Kindly contact your System Provider to inquire.');
    }

    public function kabataanSmsServiceStatus($barangay)
    {
        $smsSetting = $barangay->smsSetting;

        if (!$smsSetting || !$smsSetting->kabataan_sms_status)
            return abort(403, 'SMS service is not available on your account. Kindly contact your System Provider to inquire.');
    }

    public function isBarangaySmsServiceActive($barangay)
    {
        $smsSetting = $barangay->smsSetting;

        return $smsSetting && $smsSetting->sms_status;
    }

    public function isKabataanSmsServiceActive($barangay)
    {
        $smsSetting = $barangay->smsSetting;

        return $smsSetting && $smsSetting->kabataan_sms_status;
    }

    public function checkCreditBalance($barangay, $noOfSms, $message)
    {
        $smsSetting = $barangay->smsSetting;

        $loadAmount = $barangay->sms_credit + $smsSetting->credit_threshold;

        $forSendingAmount = $smsSetting->credit_per_branding_sms * $noOfSms;

        if ($loadAmount <= $forSendingAmount):
            return abort(403, 'SMS credit balance is insufficient. Kindly contact your System Provider to reload your account.');
        endif;
    }

    public function isCreditBalanceEnough($barangay, $noOfSms, $message)
    {
        $smsSetting = $barangay->smsSetting;

        $loadAmount = $barangay->sms_credit + $smsSetting->credit_threshold;

        $forSendingAmount = $smsSetting->credit_per_branding_sms * $noOfSms;

        if ($loadAmount <= $forSendingAmount) return false;

        return true;
    }

    public function isKabataanCreditBalanceEnough($barangay, $noOfSms, $message)
    {
        $smsSetting = $barangay->smsSetting;

        $loadAmount = $barangay->kabataan_sms_credit + $smsSetting->credit_threshold;

        $forSendingAmount = $smsSetting->credit_per_branding_sms * $noOfSms;

        if ($loadAmount <= $forSendingAmount) return false;

        return true;
    }

    public function isBarangayResidentRegistrationActive($barangay)
    {
        $smsSetting = $barangay->smsSetting;

        return $smsSetting && $smsSetting->resident_registration_status;
    }

    public function isBarangayEstablishmentRegistrationActive($barangay)
    {
        $smsSetting = $barangay->smsSetting;

        return $smsSetting && $smsSetting->establishment_registration_status;
    }

    public function isBarangayBuildingRegistrationActive($barangay)
    {
        $smsSetting = $barangay->smsSetting;

        return $smsSetting && $smsSetting->building_registration_status;
    }
}
?>