<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\BarangayAttachment;

use App\Traits\FileStorage;

class BarangayAttachmentRepository
{
    use FileStorage;

    public function newUpload($request, $folder, $barangay)
    {
        $rawFile = $request->file('file');

        $uploadedFile = self::manageAttachment($rawFile, $folder);

        return new BarangayAttachment([
            'barangay_profile_id' => $barangay->id,
            'name' => strtoupper($request->input('name')),
            'description' => $request->input('description'),
            'original_name' => $rawFile->getClientOriginalName(),
            'new_name' => $uploadedFile['new_name'],
            'type' => $rawFile->getMimeType(),
            'size' => $rawFile->getSize(),
            'path' => $uploadedFile['path'],
            'created_by' => Auth::id() ?: 1
        ]);
    }

    public function destroy($attachment)
    {
        $this->deleteFile($attachment->path);
    }
}
?>