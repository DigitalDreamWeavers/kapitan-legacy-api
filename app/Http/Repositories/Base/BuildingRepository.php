<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\Building;
use App\Models\Province;
use App\Models\City;
use App\Models\Barangay;

use App\Http\Repositories\Base\SlugRepository;
use App\Http\Repositories\Base\BarangaySmsTransactionRepository;
use App\Http\Repositories\Base\SystemSettingRepository;
use App\Http\Repositories\Base\BarangayProfileRepository;

use App\Traits\FileStorage;

class BuildingRepository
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
        
        $model = new Building;
        $model->code = self::generateCode($barangay);

        $model->date_registered = $data['date_registered'];

        $model->province_id = $data['province_id'];
        $model->city_id = $data['city_id'];
        $model->barangay_id = $data['barangay_id'];

        $model->barangay_purok_id = $data['barangay_purok_id'];
        $model->barangay_street_id = $data['barangay_street_id'];

        $model->classification = $data['classification'];
        $model->house_number = $data['house_number'] ?: null;
        $model->address = $data['address'] ?: null;
        $model->north = $data['north'] ?: null;
        $model->south = $data['south'] ?: null;
        $model->east = $data['east'] ?: null;
        $model->west = $data['west'] ?: null;
        $model->size = $data['size']  ?: null;

        $model->owner_name = $data['owner_name'];
        $model->owner_contact_no = $data['owner_contact_no'];
        $model->owner_email = $data['owner_email'] ?: null;
        $model->owner_address = $data['owner_address'] ?: null;

        $model->registered_domain = $data['registered_domain'] ?: 1;

        $model->created_by = Auth::id() ?: 1;
        $model->save();

        $model->slug()->save(
            $this->slugRepository->new(
                $model->owner_name . ' Lot or Building'
            )
        );

        return $model;
    }

    public function update($data)
    {
        return [
            'barangay_purok_id' => $data['barangay_purok_id'],
            'barangay_street_id' => $data['barangay_street_id'],
            'classification' => $data['classification'],
            'house_number' => $data['house_number'],
            'address' => $data['address'],
            'north' => $data['north'],
            'south' => $data['south'],
            'east' => $data['east'],
            'west' => $data['west'],
            'size' => $data['size'],
            'owner_name' => $data['owner_name'],
            'owner_contact_no' => $data['owner_contact_no'],
            'owner_email' => $data['owner_email'],
            'owner_address' => $data['owner_address'],
            'updated_by' => Auth::id()
        ];
    }

    public function uploadOwnerPhoto($currentPath, $data, $folderDir = 'building/owner')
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

    public function updateAddress($building)
    {
        $address = $building->purok ? $building->purok->name . ', ' : '';
        $address .= $building->house_number ? $building->house_number . ', ' : '';
        $address .= $building->street ? $building->street->name . ', ' : '';
        $address .= $building->barangay ? $building->barangay->name . ', ' : '';
        // $address .= $building->city ? $building->city->name . ', ' : '';
        // $address .= $building->province ? $building->province->name : '';

        // Customization of address: Determined if Olongapo City located, not include province
        if($building->city_id == '037107'):
            $address .= $building->city ? $building->city->name : '';
        else:
            $address .= $building->city ? $building->city->name . ', ' : '';
            $address .= $building->province ? $building->province->name : '';
        endif;

        $building->update([
            'address' => strtoupper($address),
            'updated_by' => Auth::id() ?: 1
        ]);
    }

    public function registrationNotification($building)
    {
        $user = Auth::user();
        $barangayAccount = $user->account->barangayAccount;

        $barangay = $building->barangayProfile;
        $mobileNumber = $building->owner_contact_no;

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

        if (!$this->profileRepository->isBarangayBuildingRegistrationActive($barangay)) return false;

        $message = 'Hi ' . $building->owner_name . ',' . PHP_EOL;
        $message .=  $building->classifications[$building->classification] . ' (' . $building->size . ') is now registered in our Barangay Database.';

        if (!$this->profileRepository->isCreditBalanceEnough($barangay, 1, $message)) return false;

        $this->smsTransactionRepository->storeAndSend($barangay, $mobileNumber, $message, 'LOT/BUILDING REGISTRATION', $barangayAccount->barangay_position_id);
    }

    public function generateCode($barangay)
    {
        $count = Building::where('barangay_id', $barangay->id)->count();

        return 'BUI-' . $barangay->psgc_code . '-' . leadingZeros($count+1);
    }

    public function hasPermission($building)
    {
        $user = Auth::user();
        $account = $user->account;

        if($account->account_type_id == 2):

            $barangay = $user->barangay();

            if($building->barangay_id != $barangay->barangay_id):

                return abort(403, 'Forbidden: Building is not under your barangay.');

            endif;

        endif;
    }

    public function hasRelatedModule($building)
    {
        if($building->documents->count()):
            return abort(403, 'Forbidden: Lot/Building contains related documents.');
        endif;
    }

    public function isAttachmentRelated($building, $id)
    {
        $checking = $building->attachments()->where('id', $id)->first();

        if (!$checking) return abort(404, 'Attachment is not related to lot/building.');

        return $checking;
    }
}
?>