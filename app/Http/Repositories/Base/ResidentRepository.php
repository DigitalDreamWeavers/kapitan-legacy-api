<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\Resident;
use App\Models\Province;
use App\Models\City;
use App\Models\Barangay;

use App\Http\Repositories\Base\SlugRepository;
use App\Http\Repositories\Base\BarangaySmsTransactionRepository;
use App\Http\Repositories\Base\SystemSettingRepository;
use App\Http\Repositories\Base\BarangayProfileRepository;

use App\Traits\FileStorage;

class ResidentRepository
{
    use FileStorage;
    
    public function __construct()
    {
        $this->slugRepository = new SlugRepository;
        $this->smsTransactionRepository = new BarangaySmsTransactionRepository;
        $this->systemSettingRepository = new SystemSettingRepository;
        $this->profileRepository = new BarangayProfileRepository;
    }

    public function store($data)
    {
        $barangay = Barangay::find($data['barangay_id']);
        
        $model = new Resident;
        $model->code = self::generateCode($barangay);

        $model->date_registered = $data['date_registered'];

        $model->province_id = $data['province_id'];
        $model->city_id = $data['city_id'];
        $model->barangay_id = $data['barangay_id'];

        $model->barangay_purok_id = $data['barangay_purok_id'];
        $model->barangay_street_id = $data['barangay_street_id'];

        $model->first_name = strtoupper($data['first_name']);
        $model->middle_name = $data['middle_name']
            ? strtoupper($data['middle_name'])
            : null;
        $model->last_name = strtoupper($data['last_name']);
        $model->suffix = $data['suffix']
            ? strtoupper($data['suffix'])
            : null;
        $model->gender = $data['gender'];
        $model->contact_no = $data['contact_no'] ?: null;
        $model->email = $data['email'] ?: null;
        $model->house_number = $data['house_number'];
        $model->address = $data['address'];

        $model->place_of_birth = $data['place_of_birth'] ?: null;
        $model->date_of_birth = $data['date_of_birth'] ?: null;
        $model->civil_status = $data['civil_status'] ?: null;

        $model->is_household = $data['is_household'] ?: 0;
        $model->resident_type = $data['resident_type'] ?: null;
        $model->precinct_no = $data['precinct_no'] ?: null;
        $model->citizenship = $data['citizenship'] ?: null;
        $model->religion = $data['religion'] ?: null;
        $model->eligibility = $data['eligibility'] ?: null;
        $model->blood_type = $data['blood_type'] ?: null;

        $model->health_history = $data['health_history'] ?: null;
        $model->skills = $data['skills'] ?: null;
        $model->pending = $data['pending'] ?: null;

        $model->gsis_sss_no = $data['gsis_sss_no'] ?: null;
        $model->philhealth_no = $data['philhealth_no'] ?: null;
        $model->pagibig_no = $data['pagibig_no'] ?: null;
        $model->tin_no = $data['tin_no'] ?: null;
        $model->voters_no = $data['voters_no'] ?: null;
        $model->organ_donor = $data['organ_donor'] ?: 'NO';

        $model->primary_school = $data['primary_school'] ?: null;
        $model->primary_year_graduated = $data['primary_year_graduated'] ?: null;

        $model->secondary_school = $data['secondary_school'] ?: null;
        $model->secondary_course = $data['secondary_course'] ?: null;
        $model->secondary_year_graduated = $data['secondary_year_graduated'] ?: null;

        $model->tertiary_school = $data['tertiary_school'] ?: null;
        $model->tertiary_course = $data['tertiary_course'] ?: null;
        $model->tertiary_year_graduated = $data['tertiary_year_graduated'] ?: null;

        $model->other_school = $data['other_school'] ?: null;
        $model->other_course = $data['other_course'] ?: null;
        $model->other_year_graduated = $data['other_year_graduated'] ?: null;
        
        $model->work_status = $data['work_status'] ?: null;

        $model->work_experiences = count($data['work_experiences'])
            ? json_encode($data['work_experiences'])
            : null;

        $model->barangay_position = $data['barangay_position'] ?: null;
        $model->barangay_start_date = $data['barangay_start_date'] ?: null;
        $model->barangay_end_date = $data['barangay_end_date'] ?: null;

        $model->emergency_contact_name = $data['emergency_contact_name'] ?: null;
        $model->emergency_contact_address = $data['emergency_contact_address'] ?: null;
        $model->emergency_contact_no = $data['emergency_contact_no'] ?: null;

        $model->registered_domain = $data['registered_domain'] ?: 1;

        $model->created_by = Auth::id() ?: 1;
        $model->save();

        $model->slug()->save(
            $this->slugRepository->new(
                $model->first_name . ' ' . $model->last_name . ' Resident'
            )
        );

        return $model;
    }

    public function update($data)
    {
        return [
            'barangay_purok_id' => $data['barangay_purok_id'],
            'barangay_street_id' => $data['barangay_street_id'],
            'first_name' => $data['first_name'],
            'middle_name' => $data['middle_name'],
            'last_name' => $data['last_name'],
            'gender' => $data['gender'],
            'contact_no' => $data['contact_no'],
            'email' => $data['email'],
            'house_number' => $data['house_number'],
            'address' => $data['address'],
            'place_of_birth' => $data['place_of_birth'],
            'date_of_birth' => $data['date_of_birth'],
            'civil_status' => $data['civil_status'],
            'citizenship' => $data['citizenship'],
            'religion' => $data['religion'],
            'eligibility' => $data['eligibility'],
            'blood_type' => $data['blood_type'],
            'health_history' => $data['health_history'],
            'skills' => $data['skills'],
            'pending' => $data['pending'],
            'emergency_contact_name' => $data['emergency_contact_name'],
            'emergency_contact_address' => $data['emergency_contact_address'],
            'emergency_contact_no' => $data['emergency_contact_no'],
            'precinct_no' => $data['precinct_no'],
            'is_household' => $data['is_household'],
            'resident_type' => $data['resident_type'],
            'gsis_sss_no' => $data['gsis_sss_no'],
            'philhealth_no' => $data['philhealth_no'],
            'pagibig_no' => $data['pagibig_no'],
            'tin_no' => $data['tin_no'],
            'voters_no' => $data['voters_no'],
            'organ_donor' => $data['organ_donor'],
            'primary_school' => $data['primary_school'],
            'primary_year_graduated' => $data['primary_year_graduated'],
            'secondary_school' => $data['secondary_school'],
            'secondary_course' => $data['secondary_course'],
            'secondary_year_graduated' => $data['secondary_year_graduated'],
            'tertiary_school' => $data['tertiary_school'],
            'tertiary_course' => $data['tertiary_course'],
            'tertiary_year_graduated' => $data['tertiary_year_graduated'],
            'other_school' => $data['other_school'],
            'other_course' => $data['other_course'],
            'other_year_graduated' => $data['other_year_graduated'],
            'work_status' => $data['work_status'],
            'work_experiences' => count($data['work_experiences'])
                ? json_encode($data['work_experiences'])
                : null,
            'barangay_position' => $data['barangay_position'],
            'barangay_start_date' => $data['barangay_start_date'],
            'barangay_end_date' => $data['barangay_end_date'],
            'updated_by' => Auth::id()
        ];
    }

    public function uploadPhoto($currentPath, $data, $folderDir = 'resident/photo')
    {
        if($currentPath):
            $this->deleteFile($currentPath);
        endif;

        $photo = $data['photo'];

        $fileName = randomFileName();

        $filePath = randomFilePath($folderDir, $fileName);

        $this->saveFile($filePath, self::base64ToFile($photo), true);
        
        return [
            'photo' => $filePath,
            'updated_by' => Auth::id()
        ];
    }

    public function uploadThumbmark($photo, $input, $folderDir = 'resident/thumbmark')
    {
        $fileName = randomFileName();

        $filePath = randomFilePath($folderDir, $fileName);

        $this->saveFile($filePath, self::base64ToFile($photo), true);
        
        return [
            $input => $filePath,
            'updated_by' => Auth::id()
        ];
    }

    public function updateAddress($resident)
    {
        $address = $resident->purok ? $resident->purok->name . ', ' : '';
        $address .= $resident->house_number ? $resident->house_number . ', ' : '';
        $address .= $resident->street ? $resident->street->name . ', ' : '';
        $address .= $resident->barangay ? $resident->barangay->name . ', ' : '';
        // $address .= $resident->city ? $resident->city->name . ', ' : '';
        // $address .= $resident->province ? $resident->province->name : '';

        // Customization of address: Determined if Olongapo City resident, not include province
        if($resident->city_id == '037107'):
            $address .= $resident->city ? $resident->city->name : '';
        else:
            $address .= $resident->city ? $resident->city->name . ', ' : '';
            $address .= $resident->province ? $resident->province->name : '';
        endif;

        $resident->update([
            'address' => strtoupper($address),
            'updated_by' => Auth::id() ?: 1
        ]);
    }

    public function updateBarangayRecordCount($resident)
    {
        $model = new Resident;

        $checkings = $model->where('first_name', $resident->first_name)
                        ->where('last_name', $resident->last_name)
                        ->where('date_of_birth', $resident->date_of_birth)
                        ->where('barangay_id', '!=', $resident->barangay_id)
                        ->get();

        $resident->update([
            'other_barangay_record_count' => $checkings->count(),
            'updated_by' => 1,
        ]);
    }
    
    public function updateBarangayCaseCount($resident)
    {
        $resident->update([
            'cases_count' => $resident->cases->count(),
            'updated_by' => 1,
        ]);
    }

    public function updateLatestDocument($resident)
    {
        $document = $resident->documents()->latest()->first();

        if ($document):

            $content = json_decode($document->content);

            $resident->update([
                'latest_document_template_name' => $document->template->name,
                'latest_document_issuance_date' => $content->issuance_date,
                'updated_by' => 1,
            ]);
        endif;
    }

    public function generateCode($barangay)
    {
        $count = Resident::where('barangay_id', $barangay->id)->count();

        return 'RES-' . $barangay->psgc_code . '-' . leadingZeros($count+1);
    }

    public function registrationNotification($resident)
    {
        $user = Auth::user();
        $barangayAccount = $user->account->barangayAccount;
        
        $barangay = $resident->barangayProfile;
        $mobileNumber = $resident->contact_no;
        $registeredDomain = $resident->registered_domain;

        if (!mobileNumberValidator($mobileNumber)) return false;

        if (!$this->systemSettingRepository->isSmsServiceActive()) return false;

        if ($barangayAccount->barangay_position_id == 6):
            if (!$this->profileRepository->isKabataanSmsServiceActive($barangay)):
                return false;
            endif;
        else:
            if (!$this->profileRepository->isBarangaySmsServiceActive($barangay)):
                return false;
            endif;
        endif;
        
        if (!$this->profileRepository->isBarangayResidentRegistrationActive($barangay)) return false;

        $message = 'Hi ' . $resident->fullName('F M L') . ',' . PHP_EOL;
        $message .= 'You are now registered in our Barangay Database.';

        if (!$this->profileRepository->isCreditBalanceEnough($barangay, 1, $message)) return false;

        $this->smsTransactionRepository->storeAndSend($barangay, $mobileNumber, $message, 'RESIDENT REGISTRATION', $barangayAccount->barangay_position_id);
    }

    public function hasPermission($resident)
    {
        $user = Auth::user();
        $account = $user->account;

        if($account->account_type_id == 2):

            $barangay = $user->barangay();

            if($resident->barangay_id != $barangay->barangay_id):

                return abort(403, 'Forbidden: Resident is not under your barangay.');

            endif;

        endif;
    }

    public function hasRelatedModule($resident)
    {
        if($resident->documents->count()):
            return abort(403, 'Forbidden: Resident contains related documents.');
        endif;

        if($resident->identifications->count()):
            return abort(403, 'Forbidden: Resident contains related IDs.');
        endif;

        if($resident->relatives->count() || $resident->relatedRelatives->count()):
            return abort(403, 'Forbidden: Resident contains related family/relative.');
        endif;
    }

    public function hasBarangayIDTemplate($resident)
    {
        $profile = $resident->barangayProfile;

        $idTemplate = $profile->identificationTemplates()->latest()->first();

        if(!$idTemplate)
            return abort(404, 'Barangay has no ID template yet.');

        return $idTemplate;
    }

    public function hasValidContactNo($resident)
    {
        if (!$resident->contact_no)
            return abort(403, 'Forbidden: Resident has no contact number.');

        if ($resident->contact_no[0] == '0' && $resident->contact_no[1] == '9' && strlen($resident->contact_no) != 11)
            return abort(403, 'Forbidden: Resident has invalid contact number.');
    }

    public function isRelativeAlreadyExists($resident, $relativeId)
    {
        $checking = $resident->relatives()->where('related_resident_id', $relativeId)->first();

        if ($checking) return abort(403, 'Selected relative already exists.');
    }

    public function isRelativeRelated($resident, $id)
    {
        $checking = $resident->relatives()->where('id', $id)->first();

        if (!$checking) return abort(404, 'Relative is not related to resident.');

        return $checking;
    }

    public function isValidRelative($resident, $id)
    {
        if ($resident->id == $id)
            return abort(403, 'Selected relative is the same with resident.');
    }

    public function isCaseRelated($resident, $id)
    {
        $checking = $resident->cases()->where('id', $id)->first();

        if (!$checking) return abort(404, 'Case is not related to resident.');

        return $checking;
    }

    public function isAttachmentRelated($resident, $id)
    {
        $checking = $resident->attachments()->where('id', $id)->first();

        if (!$checking) return abort(404, 'Attachment is not related to resident.');

        return $checking;
    }
}
?>