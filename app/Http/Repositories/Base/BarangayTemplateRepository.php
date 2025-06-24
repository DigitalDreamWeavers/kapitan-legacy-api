<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\BarangayTemplate;

use App\Traits\FileStorage;

class BarangayTemplateRepository
{
    use FileStorage;

    public function new($data, $barangay)
    {
        return new BarangayTemplate([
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
            'inputs' => $data['inputs']
                ? json_encode($data['inputs'])
                : null,
            'tables' => $data['tables']
                ? json_encode($data['tables'])
                : null,
            'approvals' => $data['approvals']
                ? json_encode($data['approvals'])
                : null,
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
            'inputs' => $data['inputs']
                ? json_encode($data['inputs'])
                : null,
            'tables' => $data['tables']
                ? json_encode($data['tables'])
                : null,
            'approvals' => $data['approvals']
                ? json_encode($data['approvals'])
                : null,
            'updated_by' => Auth::id()
        ];
    }

    public function uploadSignature($currentPath, $photo, $input, $folderDir = 'template/signature')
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

    public function uploadBorder($currentPath, $photo, $folderDir = 'template/border')
    {
        // if($currentPath):
        //     $this->deleteFile($currentPath);
        // endif;

        $fileName = randomFileName();

        $filePath = randomFilePath($folderDir, $fileName);

        $this->saveFile($filePath, self::base64ToFile($photo), true);
        
        return [
            'header_border' => $filePath,
            'updated_by' => Auth::id()
        ];
    }

    public function generateCode($barangay)
    {
        $psgcCode = $barangay->barangay->psgc_code;

        $count = BarangayTemplate::where('barangay_profile_id', $barangay->id)->count();

        return 'BRGY' . $psgcCode. '-TMP' . leadingZeros($count+1);
    }

    public function isRelatedTemplate($barangay, $id)
    {
        $checking = $barangay->templates()->where('id', $id)->first();

        if(!$checking) return abort(404, 'Template is not related to barangay.');

        return $checking;
    }

    public function isAllowedToDelete($template)
    {
        if($template->documents->count())
            return abort(403, 'Forbidden: Template has related documents.');
    }
}
?>