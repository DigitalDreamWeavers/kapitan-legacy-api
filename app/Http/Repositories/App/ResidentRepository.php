<?php

namespace App\Http\Repositories\App;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

use App\Models\Slug;
use App\Models\Resident;
use App\Models\ResidentRelative;
use App\Models\BarangayProfile;
use App\Models\BarangayAttachment;

use App\Http\Repositories\Base\ResidentRepository as Repository;
use App\Http\Repositories\Base\SlugRepository;
use App\Http\Repositories\Base\PDFRepository;
use App\Http\Repositories\Base\BarangayIdentificationRepository;
use App\Http\Repositories\Base\ResidentRelativeRepository;
use App\Http\Repositories\Base\SmsCreditRepository;
use App\Http\Repositories\Base\SmsTransactionRepository;
use App\Http\Repositories\Base\BarangayAttachmentRepository;

class ResidentRepository
{
    public function __construct()
    {
        $this->mainRepository = new Repository;
        $this->pdfRepository = new PDFRepository;
        $this->slugRepository = new SlugRepository;
        $this->identificationRepository = new BarangayIdentificationRepository;
        $this->relativeRepository = new ResidentRelativeRepository;
        $this->smsCreditRepository = new SmsCreditRepository;
        $this->smsTransactionRepository = new SmsTransactionRepository;
        $this->attachmentRepository = new BarangayAttachmentRepository;
    }

    public function store($request)
	{
        $request->merge([
            'date_registered' => now()->format('Y-m-d')
        ]);

        if ($request->input('registered_domain') == 2):
            
            $age = \Carbon\Carbon::parse($request->input('date_of_birth'))->age;

            if ($age <= 15 || $age > 30):
                return abort(403, 'Age does not qualify the Age Criteria of a Kabataan (15 - 30 yrs old).');
            endif;
        endif;

        $newResident = $this->mainRepository->store($request);

        $this->mainRepository->updateAddress($newResident);

        if($request->input('photo')):
            $newResident->update(
                $this->mainRepository->uploadPhoto(
                    $newResident->photo,
                    $request
                )
            );
        endif;
        
        if($request->input('left_thumbmark')):
            $newResident->update(
                $this->mainRepository->uploadThumbmark(
                    $newResident->left_thumbmark,
                    $request->input('left_thumbmark'),
                    'left_thumbmark'
                )
            );
        endif;

        if($request->input('right_thumbmark')):
            $newResident->update(
                $this->mainRepository->uploadThumbmark(
                    $newResident->right_thumbmark,
                    $request->input('right_thumbmark'),
                    'right_thumbmark'
                )
            );
        endif;

        $this->mainRepository->registrationNotification($newResident);

        $this->mainRepository->updateBarangayRecordCount($newResident);

        return $newResident;
    }

    public function check($request)
    {
        $model = new Resident;

        $resident = $model->where('barangay_id', $request->input('barangay_id'))
                        ->where('first_name', $request->input('first_name'))
                        ->where('last_name', $request->input('last_name'))
                        ->where('gender', $request->input('gender'))
                        ->where('date_of_birth', $request->input('date_of_birth'))
                        ->first();

        if($resident) return $resident->toArrayResidentCheckingRelated();

        return $resident;
    }

    public function show($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $resident = $model->slug;

        $this->mainRepository->hasPermission($resident);

        return $resident->toArrayResidentsRelated();
    }

    public function edit($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $resident = $model->slug;

        $this->mainRepository->hasPermission($resident);

        return $resident->toArrayEdit();
    }

    public function update($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $resident = $model->slug;

        $this->mainRepository->hasPermission($resident);

        $resident->update(
            $this->mainRepository->update($request)
        );

        if($request->has('photo_for_upload') && $request->input('photo_for_upload')):
            $resident->update(
                $this->mainRepository->uploadPhoto(
                    $resident->photo,
                    [
                        'photo' => $request->input('photo_for_upload')
                    ]
                )
            );
        endif;

        $this->mainRepository->updateAddress($resident);

        $this->mainRepository->updateBarangayRecordCount($resident);

        return (Resident::find($resident->id))->toArrayResidentsRelated();
    }

    public function updatePhoto($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $resident = $model->slug;

        $this->mainRepository->hasPermission($resident);

        $resident->update(
            $this->mainRepository->uploadPhoto(
                $resident->photo,
                $request
            )
        );

        return (Resident::find($resident->id))->toArrayResidentsRelated();
    }

    public function updateLeftThumbmark($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $resident = $model->slug;

        $this->mainRepository->hasPermission($resident);

        $resident->update(
            $this->mainRepository->uploadThumbmark(
                $resident->left_thumbmark,
                $request->input('thumbmark'),
                'left_thumbmark'
            )
        );

        return (Resident::find($resident->id))->toArrayResidentsRelated();
    }

    public function updateRightThumbmark($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $resident = $model->slug;

        $this->mainRepository->hasPermission($resident);

        $resident->update(
            $this->mainRepository->uploadThumbmark(
                $resident->right_thumbmark,
                $request->input('thumbmark'),
                'right_thumbmark'
            )
        );

        return (Resident::find($resident->id))->toArrayResidentsRelated();
    }

    public function storeAttachment($request, $code)
    {
        ini_set('upload_max_size' , '64M' );
        ini_set('post_max_size', '64M');
        ini_set('max_execution_time', '300');

        $model = Slug::findCodeOrDie($code);

        $resident = $model->slug;

        $barangay = $resident->barangayProfile;

        $this->mainRepository->hasPermission($resident);

        $newAttachment = $resident->attachments()->save(
            $this->attachmentRepository->newUpload(
                $request,
                'attachments/residents',
                $barangay
            )
        );

        return $newAttachment;
    }

    public function updateAttachment($request, $code, $id)
    {
        $model = Slug::findCodeOrDie($code);

        $resident = $model->slug;

        $this->mainRepository->hasPermission($resident);

        $attachment = $this->mainRepository->isAttachmentRelated($resident, $id);

        $attachment->update([
            'name' => strtoupper($request->input('name')),
            'description' => $request->input('description'),
            'updated_by' => Auth::id()
        ]);

        return (BarangayAttachment::find($attachment->id))->toArrayResidentAttachmentsRelated();
    }

    public function destroyAttachment($request, $code, $id)
    {
        $model = Slug::findCodeOrDie($code);

        $resident = $model->slug;

        $this->mainRepository->hasPermission($resident);

        $attachment = $this->mainRepository->isAttachmentRelated($resident, $id);

        $this->attachmentRepository->destroy($attachment);

        $attachment->delete();

        return response([
            'message' => 'Data deleted successfully.',
        ], 200);
    }

    public function showProfile($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $resident = $model->slug;

        $this->mainRepository->hasPermission($resident);

        return $resident->toArrayResidentProfileRelated();
    }

    public function showContact($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $resident = $model->slug;

        $this->mainRepository->hasPermission($resident);

        return [
            'resident_name' => $resident->fullName('F M L'),
            'resident_mobile_number' => $resident->contact_no,
            'emergency_name' => $resident->emergency_contact_name,
            'emergency_mobile_number' => $resident->emergency_contact_no,
        ];
    }

    public function destroy($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $resident = $model->slug;

        $this->mainRepository->hasPermission($resident);

        $this->mainRepository->hasRelatedModule($resident);

        $resident->delete();

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }

    public function download($request, $residents)
    {
        $now = now()->format('Y-m-d');

        $filename = $this->pdfRepository->fileName(
            $now,
            $now,
            'storage/report/bcmp-app-residents-report',
            '.xlsx'
        );

        \Excel::store(
            new \App\Exports\Resident\ResidentExport($request, $residents),
            $filename, 's3'
        );

        return [
            'path' => env('CDN_URL') . '/' . $filename
        ];
    }

    public function storeIdentification($request, $code)
    {
        $residentSlug = Slug::findCodeOrDie($code);

        $resident = $residentSlug->slug;

        $this->mainRepository->hasPermission($resident);

        $newIdentification = $resident->identifications()->save(
            $this->identificationRepository->newResident($resident, $request)
        );

        $newIdentification->slug()->save(
            $this->slugRepository->new(
                $newIdentification->code . ' Barangay Identification'
            )
        );

        return $newIdentification;
    }

    public function downloadIdentification($request, $code, $idCode)
    {
        $residentSlug = Slug::findCodeOrDie($code);

        $resident = $residentSlug->slug;

        $this->mainRepository->hasPermission($resident);

        $identificationSlug = Slug::findCodeOrDie($idCode);

        $identification = $identificationSlug->slug;

        return $this->identificationRepository->download($identification);
    }

    public function arrangeRelatives($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $resident = $model->slug;

        $relatives = $request->input('relatives');

        foreach($relatives as $row):

            $relative = ResidentRelative::find($row['id']);

            $relative->update([
                'order_no' => $row['order_no'],
                'updated_by' => Auth::id()
            ]);

        endforeach;

        $this->relativeRepository->refreshOrderNo($resident);

        return response([
            'message' => 'Family/relatives have been re-arranged.'
        ], 200);
    }

    public function storeRelative($request, $code)
    {
        $residentSlug = Slug::findCodeOrDie($code);
        $resident = $residentSlug->slug;

        $relativeSlug = Slug::findCodeOrDie($request->input('relativeCode'));
        $relative = $relativeSlug->slug;

        $residentRelativeModel = new ResidentRelative;

        $relationships = $residentRelativeModel->relationships;

        $this->mainRepository->isValidRelative($resident, $relative->id);

        $this->mainRepository->isRelativeAlreadyExists($resident, $relative->id);

        $newRelative = $resident->relatives()->save(
            $this->relativeRepository->new(
                $resident,
                $relative,
                $request->input('relationship')
            )
        );

        $relative->relatives()->save(
            $this->relativeRepository->new(
                $relative,
                $resident,
                $relationships[$request->input('relationship')][$resident->gender]
            )
        );

        return $newRelative;
    }

    public function destroyRelative($request, $code, $id)
    {
        $residentSlug = Slug::findCodeOrDie($code);
        $resident = $residentSlug->slug;

        $record = $this->mainRepository->isRelativeRelated($resident, $id);

        $relative = $record->relative;

        $viceVersaRelative = $relative->relatives('related_resident_id', $resident->id)->first();

        if($viceVersaRelative) $viceVersaRelative->delete();

        $record->delete();

        $this->relativeRepository->refreshOrderNo($resident);

        $this->relativeRepository->refreshOrderNo($relative);

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }

    public function updatePendingCase($request, $code, $id)
    {
        $residentSlug = Slug::findCodeOrDie($code);
        $resident = $residentSlug->slug;

        $case = $this->mainRepository->isCaseRelated($resident, $id);

        $case->update([
            'is_confirmed' => 0,
            'updated_by' => Auth::id()
        ]);

        $this->mainRepository->updateBarangayCaseCount($resident);

        return $case->toArrayResidentCasesRelated();
    }

    public function updateConfirmCase($request, $code, $id)
    {
        $residentSlug = Slug::findCodeOrDie($code);
        $resident = $residentSlug->slug;

        $case = $this->mainRepository->isCaseRelated($resident, $id);

        $case->update([
            'is_confirmed' => 1,
            'updated_by' => Auth::id()
        ]);

        $this->mainRepository->updateBarangayCaseCount($resident);

        return $case->toArrayResidentCasesRelated();
    }

    public function destroyCase($request, $code, $id)
    {
        $residentSlug = Slug::findCodeOrDie($code);
        $resident = $residentSlug->slug;

        $case = $this->mainRepository->isCaseRelated($resident, $id);

        $case->delete();

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }
}
?>