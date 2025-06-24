<?php

namespace App\Http\Repositories\App;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\Building;
use App\Models\BarangayAttachment;

use App\Http\Repositories\Base\BuildingRepository as Repository;
use App\Http\Repositories\Base\BarangayAttachmentRepository;

class BuildingRepository
{
    public function __construct()
    {
        $this->mainRepository = new Repository;
        $this->attachmentRepository = new BarangayAttachmentRepository;
    }

    public function store($request)
	{
        $request->merge([
            'date_registered' => now()->format('Y-m-d')
        ]);

        $newBuilding = $this->mainRepository->store($request);

        $this->mainRepository->updateAddress($newBuilding);

        if($request->input('owner_photo')):
            $newBuilding->update(
                $this->mainRepository->uploadOwnerPhoto(
                    $newBuilding->owner_photo,
                    $request
                )
            );
        endif;

        $this->mainRepository->registrationNotification($newBuilding);

        return $newBuilding;
    }

    public function show($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $building = $model->slug;

        $this->mainRepository->hasPermission($building);

        return $building->toArrayBuildingsRelated();
    }

    public function showContact($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $building = $model->slug;

        $this->mainRepository->hasPermission($building);

        return [
            'owner_name' => $building->owner_name,
            'owner_mobile_number' => $building->owner_contact_no,
        ];
    }

    public function edit($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $building = $model->slug;

        $this->mainRepository->hasPermission($building);

        return $building->toArrayEdit();
    }

    public function update($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $building = $model->slug;

        $this->mainRepository->hasPermission($building);

        $building->update(
            $this->mainRepository->update($request)
        );

        $this->mainRepository->updateAddress($building);

        return (Building::find($building->id))->toArrayBuildingsRelated();
    }

    public function updateOwnerPhoto($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $building = $model->slug;

        $this->mainRepository->hasPermission($building);

        $building->update(
            $this->mainRepository->uploadOwnerPhoto(
                $building->owner_photo,
                $request
            )
        );

        return (Building::find($building->id))->toArrayBuildingsRelated();
    }

    public function destroy($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $building = $model->slug;

        $this->mainRepository->hasPermission($building);

        $this->mainRepository->hasRelatedModule($building);

        $building->delete();

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }

    public function storeAttachment($request, $code)
    {
        ini_set('upload_max_size' , '64M' );
        ini_set('post_max_size', '64M');
        ini_set('max_execution_time', '300');

        $model = Slug::findCodeOrDie($code);

        $building = $model->slug;

        $barangay = $building->barangayProfile;

        $this->mainRepository->hasPermission($building);

        $newAttachment = $building->attachments()->save(
            $this->attachmentRepository->newUpload(
                $request,
                'attachments/buildings',
                $barangay
            )
        );

        return $newAttachment;
    }

    public function updateAttachment($request, $code, $id)
    {
        $model = Slug::findCodeOrDie($code);

        $building = $model->slug;

        $this->mainRepository->hasPermission($building);

        $attachment = $this->mainRepository->isAttachmentRelated($building, $id);

        $attachment->update([
            'name' => strtoupper($request->input('name')),
            'description' => $request->input('description'),
            'updated_by' => Auth::id()
        ]);

        return (BarangayAttachment::find($attachment->id))->toArrayBuildingAttachmentsRelated();
    }

    public function destroyAttachment($request, $code, $id)
    {
        $model = Slug::findCodeOrDie($code);

        $building = $model->slug;

        $this->mainRepository->hasPermission($building);

        $attachment = $this->mainRepository->isAttachmentRelated($building, $id);

        $this->attachmentRepository->destroy($attachment);

        $attachment->delete();

        return response([
            'message' => 'Data deleted successfully.',
        ], 200);
    }
}
?>