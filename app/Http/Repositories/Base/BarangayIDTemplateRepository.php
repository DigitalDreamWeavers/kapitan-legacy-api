<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\BarangayIdentificationTemplate;

use App\Traits\FileStorage;

class BarangayIDTemplateRepository
{
    use FileStorage;

    public function new($data, $barangay)
    {
        return new BarangayIdentificationTemplate([
            'code' => self::generateCode($barangay),
            'constituent_type_id' => $data['constituent_type_id'],
            'name' => strtoupper($data['name']),
            'description' => $data['description'],
            'view' => $data['view']
                ? json_encode($data['view'])
                : null,
            'options' => $data['options']
                ? json_encode($data['options'])
                : null,
            'content' => $data['content']
                ? json_encode($data['content'])
                : null,
            'approvals' => $data['approvals']
                ? json_encode($data['approvals'])
                : null,
            'registered_domain' => $data['registered_domain'],
            'created_by' => Auth::id()
        ]);
    }

    public function update($data)
    {
        return [
            'constituent_type_id' => $data['constituent_type_id'],
            'name' => strtoupper($data['name']),
            'description' => $data['description'],
            'view' => $data['view']
                ? json_encode($data['view'])
                : null,
            'options' => $data['options']
                ? json_encode($data['options'])
                : null,
            'content' => $data['content']
                ? json_encode($data['content'])
                : null,
            'approvals' => $data['approvals']
                ? json_encode($data['approvals'])
                : null,
            'registered_domain' => $data['registered_domain'],
            'updated_by' => Auth::id()
        ];
    }

    public function uploadSignature($currentPath, $photo, $input, $folderDir = 'id-template/signature')
    {
        // if($currentPath):
        //     $this->deleteFile($currentPath);
        // endif;

        $fileName = randomFileName();

        $filePath = randomFilePath($folderDir, $fileName);

        $this->saveFile($filePath, self::base64ToFile($photo), true);
        
        return [
            $input => $filePath,
            'updated_by' => Auth::id()
        ];
    }

    public function generateCode($barangay)
    {
        $psgcCode = $barangay->barangay->psgc_code;

        $count = BarangayIdentificationTemplate::where('barangay_profile_id', $barangay->id)->count();

        return 'BRGY' . $psgcCode. '-ID' . leadingZeros($count+1);
    }

    public function isRelatedTemplate($barangay, $id)
    {
        $checking = $barangay->templates()->where('id', $id)->first();

        if(!$checking) return abort(404, 'ID Template is not related to barangay.');

        return $checking;
    }

    public function isAllowedToDelete($template)
    {
        if($template->documents->count())
            return abort(403, 'Forbidden: ID Template has related documents.');
    }

    public function isAlreadyExists($barangay)
    {
        if($barangay->identificationTemplates->count())
            return abort(403, 'Forbidden: ID Template already created related to barangay.');
    }
}
?>