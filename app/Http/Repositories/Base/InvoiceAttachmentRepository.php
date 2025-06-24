<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\InvoiceAttachment;

use App\Traits\FileStorage;

class InvoiceAttachmentRepository
{
    use FileStorage;

    public function upload($request, $folder)
    {
        $rawFile = $request->file('file');

        $uploadedFile = self::manageImage($rawFile, $folder);

        return new InvoiceAttachment([
            'attachment_type' => $request->input('attachment_type'),
            'name' => strtoupper($request->input('name')),
            'description' => $request->input('description'),
            'original_name' => $rawFile->getClientOriginalName(),
            'new_name' => $uploadedFile['new_name'],
            'type' => $rawFile->getMimeType(),
            'size' => $rawFile->getSize(),
            'path' => json_encode([
                'thumbnail' => $uploadedFile['thumbnail_path'],
                'compress' => $uploadedFile['compress_path']
            ]),
            'created_by' => Auth::id() ?: 1
        ]);
    }

    public function destroy($document)
    {
        $decodedPath = json_decode($document->path);

		$thumbnail = $decodedPath->thumbnail;
        $compress = $decodedPath->compress;
        
        $this->deleteFile($thumbnail);
        $this->deleteFile($compress);
    }
}
?>