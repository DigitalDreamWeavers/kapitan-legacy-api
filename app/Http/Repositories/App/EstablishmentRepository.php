<?php

namespace App\Http\Repositories\App;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\Establishment;
use App\Models\BarangayAttachment;

use App\Http\Repositories\Base\EstablishmentRepository as Repository;
use App\Http\Repositories\Base\BarangayAttachmentRepository;

class EstablishmentRepository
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

        $newEstablishment = $this->mainRepository->store($request);

        $this->mainRepository->updateAddress($newEstablishment);

        if($request->input('owner_photo')):
            $newEstablishment->update(
                $this->mainRepository->uploadOwnerPhoto(
                    $newEstablishment->owner_photo,
                    $request
                )
            );
        endif;

        $this->mainRepository->registrationNotification($newEstablishment);

        return $newEstablishment;
    }

    public function show($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $establishment = $model->slug;

        $this->mainRepository->hasPermission($establishment);

        return $establishment->toArrayEstablishmentsRelated();
    }

    public function showContact($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $establishment = $model->slug;

        $this->mainRepository->hasPermission($establishment);

        return [
            'owner_name' => $establishment->owner_name,
            'owner_mobile_number' => $establishment->owner_contact_no,
        ];
    }

    public function edit($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $establishment = $model->slug;

        $this->mainRepository->hasPermission($establishment);

        return $establishment->toArrayEdit();
    }

    public function update($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $establishment = $model->slug;

        $this->mainRepository->hasPermission($establishment);

        $establishment->update(
            $this->mainRepository->update($request)
        );

        $this->mainRepository->updateAddress($establishment);

        return (Establishment::find($establishment->id))->toArrayEstablishmentsRelated();
    }

    public function updateOwnerPhoto($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $establishment = $model->slug;

        $this->mainRepository->hasPermission($establishment);

        $establishment->update(
            $this->mainRepository->uploadOwnerPhoto(
                $establishment->owner_photo,
                $request
            )
        );

        return (Establishment::find($establishment->id))->toArrayEstablishmentsRelated();
    }

    public function destroy($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $establishment = $model->slug;

        $this->mainRepository->hasPermission($establishment);

        $this->mainRepository->hasRelatedModule($establishment);

        $establishment->delete();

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

        $establishment = $model->slug;

        $barangay = $establishment->barangayProfile;

        $this->mainRepository->hasPermission($establishment);

        $newAttachment = $establishment->attachments()->save(
            $this->attachmentRepository->newUpload(
                $request,
                'attachments/establishments',
                $barangay
            )
        );

        return $newAttachment;
    }

    public function updateAttachment($request, $code, $id)
    {
        $model = Slug::findCodeOrDie($code);

        $establishment = $model->slug;

        $this->mainRepository->hasPermission($establishment);

        $attachment = $this->mainRepository->isAttachmentRelated($establishment, $id);

        $attachment->update([
            'name' => strtoupper($request->input('name')),
            'description' => $request->input('description'),
            'updated_by' => Auth::id()
        ]);

        return (BarangayAttachment::find($attachment->id))->toArrayEstablishmentAttachmentsRelated();
    }

    public function destroyAttachment($request, $code, $id)
    {
        $model = Slug::findCodeOrDie($code);

        $establishment = $model->slug;

        $this->mainRepository->hasPermission($establishment);

        $attachment = $this->mainRepository->isAttachmentRelated($establishment, $id);

        $this->attachmentRepository->destroy($attachment);

        $attachment->delete();

        return response([
            'message' => 'Data deleted successfully.',
        ], 200);
    }
}
?>