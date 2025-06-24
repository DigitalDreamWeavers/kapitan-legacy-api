<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\Establishment;
use App\Models\Province;
use App\Models\City;
use App\Models\Barangay;
use App\Models\BarangayBusinessType;

use App\Http\Repositories\Base\SlugRepository;
use App\Http\Repositories\Base\BarangaySmsTransactionRepository;
use App\Http\Repositories\Base\SystemSettingRepository;
use App\Http\Repositories\Base\BarangayProfileRepository;

use App\Traits\FileStorage;

class EstablishmentRepository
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
        $businessType = $data['barangay_business_type_id']
            ? BarangayBusinessType::find($data['barangay_business_type_id'])
            : null;
        
        $model = new Establishment;
        $model->code = self::generateCode($barangay);

        $model->date_registered = $data['date_registered'];

        $model->province_id = $data['province_id'];
        $model->city_id = $data['city_id'];
        $model->barangay_id = $data['barangay_id'];

        $model->barangay_purok_id = $data['barangay_purok_id'];
        $model->barangay_street_id = $data['barangay_street_id'];
        $model->barangay_business_type_id = $data['barangay_business_type_id'];

        $model->name = strtoupper($data['name']);
        $model->type = $businessType
            ? $businessType->name
            : null;
        $model->email = $data['email'] ?: null;
        $model->house_number = $data['house_number'] ?: null;
        $model->address = $data['address'] ?: null;
        $model->contact_no = $data['contact_no'] ?: null;

        $model->owner_name = $data['owner_name'];
        $model->owner_contact_no = $data['owner_contact_no'];
        $model->owner_email = $data['owner_email'] ?: null;
        $model->owner_address = $data['owner_address'] ?: null;

        $model->registered_domain = $data['registered_domain'] ?: 1;

        $model->created_by = Auth::id() ?: 1;
        $model->save();

        $model->slug()->save(
            $this->slugRepository->new(
                $model->name . ' Establishment'
            )
        );

        return $model;
    }

    public function update($data)
    {
        $businessType = $data['barangay_business_type_id']
            ? BarangayBusinessType::find($data['barangay_business_type_id'])
            : null;
        
        return [
            'barangay_purok_id' => $data['barangay_purok_id'],
            'barangay_street_id' => $data['barangay_street_id'],
            'barangay_business_type_id' => $data['barangay_business_type_id'],
            'name' => $data['name'],
            'type' => $businessType
                ? $businessType->name
                : null,
            'email' => $data['email'],
            'house_number' => $data['house_number'],
            'address' => $data['address'],
            'contact_no' => $data['contact_no'],
            'owner_name' => $data['owner_name'],
            'owner_contact_no' => $data['owner_contact_no'],
            'owner_email' => $data['owner_email'],
            'owner_address' => $data['owner_address'],
            'updated_by' => Auth::id()
        ];
    }

    public function uploadOwnerPhoto($currentPath, $data, $folderDir = 'establishment/owner')
    {
        if($currentPath):
            $this->deleteFile($currentPath);
        endif;
        
        $photo = $data['owner_photo'];

        $fileName = randomFileName();

        $filePath = randomFilePath($folderDir, $fileName);

        $this->saveFile($filePath, self::base64ToFile($photo), true);
        
        return [
            'owner_photo' => $filePath,
            'updated_by' => Auth::id()
        ];
    }

    public function updateAddress($establishment)
    {
        $address = $establishment->purok ? $establishment->purok->name . ', ' : '';
        $address .= $establishment->house_number ? $establishment->house_number . ', ' : '';
        $address .= $establishment->street ? $establishment->street->name . ', ' : '';
        $address .= $establishment->barangay ? $establishment->barangay->name . ', ' : '';
        // $address .= $establishment->city ? $establishment->city->name . ', ' : '';
        // $address .= $establishment->province ? $establishment->province->name : '';

        // Customization of address: Determined if Olongapo City located, not include province
        if($establishment->city_id == '037107'):
            $address .= $establishment->city ? $establishment->city->name : '';
        else:
            $address .= $establishment->city ? $establishment->city->name . ', ' : '';
            $address .= $establishment->province ? $establishment->province->name : '';
        endif;

        $establishment->update([
            'address' => strtoupper($address),
            'updated_by' => Auth::id() ?: 1
        ]);
    }

    public function registrationNotification($establishment)
    {
        $user = Auth::user();
        $barangayAccount = $user->account->barangayAccount;

        $barangay = $establishment->barangayProfile;
        $mobileNumber = $establishment->owner_contact_no;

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

        if (!$this->profileRepository->isBarangayEstablishmentRegistrationActive($barangay)) return false;

        $message = 'Hi ' . $establishment->owner_name . ',' . PHP_EOL;
        $message .=  $establishment->name. ' is now registered in our Barangay Database.';

        if (!$this->profileRepository->isCreditBalanceEnough($barangay, 1, $message)) return false;

        $this->smsTransactionRepository->storeAndSend($barangay, $mobileNumber, $message, 'ESTABLISHMENT REGISTRATION', $barangayAccount->barangay_position_id);
    }

    public function generateCode($barangay)
    {
        $count = Establishment::where('barangay_id', $barangay->id)->count();

        return 'EST-' . $barangay->psgc_code . '-' . leadingZeros($count+1);
    }

    public function hasPermission($establishment)
    {
        $user = Auth::user();
        $account = $user->account;

        if($account->account_type_id == 2):

            $barangay = $user->barangay();

            if($establishment->barangay_id != $barangay->barangay_id):

                return abort(403, 'Forbidden: Establishment is not under your barangay.');

            endif;

        endif;
    }

    public function hasRelatedModule($establishment)
    {
        if($establishment->documents->count()):

            return abort(403, 'Forbidden: Establishment contains related documents.');

        endif;
    }

    public function isAttachmentRelated($establishment, $id)
    {
        $checking = $establishment->attachments()->where('id', $id)->first();

        if (!$checking) return abort(404, 'Attachment is not related to establishment.');

        return $checking;
    }
}
?>