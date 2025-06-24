<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\BarangayDocument;
use App\Models\BarangayTemplate;

use App\Traits\FileStorage;

class BarangayDocumentRepository
{
    use FileStorage;

    public function new($data)
    {
        $barangaySlug = Slug::findCodeOrDie($data['barangayCode']);
        $barangay = $barangaySlug->slug;

        if($data['constituentCode']):
            $constituentSlug = Slug::findCodeOrDie($data['constituentCode']);
            $constituent = $constituentSlug->slug;
        endif;

        $templateSlug = Slug::findCodeOrDie($data['templateCode']);
        $template = $templateSlug->slug;

        return new BarangayDocument([
            'code' => self::generateCode($barangay, $template),
            'constituent_type_id' => $data['constituent_type_id'],
            'constituent_type' => $data['constituent_type_id'] != 1 
                ? get_class($constituent)
                : null,
            'constituent_id' =>  $data['constituent_type_id'] != 1 
                ? $constituent->id
                : null,
            'template_type' => get_class($template),
            'template_id' => $template->id,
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
            'left_signature' => !$data['left_signature_for_upload']
                ? $template->left_signature
                : null,
            'right_signature' => !$data['right_signature_for_upload']
                ? $template->right_signature
                : null,
            'registered_domain' => $data['registered_domain'] ?: 1,
            'created_by' => Auth::id()
        ]);
    }

    public function uploadSignature($currentPath, $photo, $input, $folderDir = 'document/signature')
    {
        if($currentPath && str_contains($currentPath, 'document/signature')):
            $this->deleteFile($currentPath);
        endif;

        $fileName = randomFileName();

        $filePath = randomFilePath($folderDir, $fileName);

        $this->saveFile($filePath, self::base64ToFile($photo), true);
        
        return [
            $input => $filePath,
            'updated_by' => Auth::id()
        ];
    }

    public function generateCode($barangay, $template)
    {
        $psgcCode = $barangay->barangay->psgc_code;

        $count = BarangayDocument::where('barangay_profile_id', $barangay->id)
                        ->where('template_type', get_class($template))
                        ->where('template_id', $template->id)
                        ->count();

        return substr($template->name, 0, 3) . '-' . $psgcCode . '-' . leadingZeros($count+1);
    }

    public function hasPermission($document)
    {
        $user = Auth::user();
        $account = $user->account;

        if($account->account_type_id == 2):

            $barangay = $user->barangay();

            if($document->barangay_profile_id != $barangay->id):

                return abort(403, 'Forbidden: You have no permission to access this document.');

            endif;

        endif;
    }

    public function summary($profile, $template)
    {
        $templateType = addslashes('App\Models\BarangayTemplate');

        $sql = "SELECT ";
        $sql .= "COUNT(brgyDoc.id) AS total, ";
        $sql .= "brgyTemp.name AS name ";
        $sql .= "FROM barangay_documents brgyDoc ";
        $sql .= "LEFT JOIN barangay_templates brgyTemp ON brgyTemp.id = brgyDoc.template_id ";
        $sql .= "WHERE brgyDoc.barangay_profile_id = {$profile->id} ";
        $sql .= "AND brgyDoc.template_type = '{$templateType}' ";
        $sql .= "AND brgyDoc.deleted_at IS NULL ";
        $sql .= "GROUP BY brgyDoc.template_id ";

        $data = \DB::select($sql);

        return $data;
    }

    public function summaryByConstituentType($profile, $request, $dates)
    {

        $from  = (new \Carbon\Carbon($dates['from']))->format('Y-m-d');
        $to  = (new \Carbon\Carbon($dates['to']))->format('Y-m-d');

        $sql = "SELECT ";
        $sql .= "COUNT(brgyDoc.id) AS total, ";
        $sql .= "COUNT(CASE WHEN brgyDoc.constituent_type_id = 1 THEN 1 END) AS notConstituentTotal, ";
        $sql .= "COUNT(CASE WHEN brgyDoc.constituent_type_id = 2 THEN 1 END) AS residentTotal, ";
        $sql .= "COUNT(CASE WHEN brgyDoc.constituent_type_id = 3 THEN 1 END) AS establishmentTotal, ";
        $sql .= "COUNT(CASE WHEN brgyDoc.constituent_type_id = 4 THEN 1 END) AS buildingTotal ";
        $sql .= "FROM barangay_documents brgyDoc ";
        $sql .= "WHERE brgyDoc.barangay_profile_id = {$profile->id} ";
        $sql .= "AND (DATE(brgyDoc.created_at) = '{$from}' OR DATE(brgyDoc.created_at) = '{$to}' OR DATE(brgyDoc.created_at) BETWEEN '{$from}' AND '{$to}') ";
        $sql .= "AND brgyDoc.deleted_at IS NULL ";

        $data = \DB::select($sql);

        return $data[0];
    }

    public function summaryByTemplate($profile, $request, $dates)
    {
        $from  = (new \Carbon\Carbon($dates['from']))->format('Y-m-d');
        $to  = (new \Carbon\Carbon($dates['to']))->format('Y-m-d');

        $templateType = addslashes('App\Models\BarangayTemplate');

        $sql = "SELECT ";
        $sql .= "brgyTemp.name AS name, ";
        $sql .= "CASE ";
        $sql .= "WHEN brgyTemp.constituent_type_id = 1 THEN 'NOT CONSTITUENT' ";
        $sql .= "WHEN brgyTemp.constituent_type_id = 2 THEN 'RESIDENT' ";
        $sql .= "WHEN brgyTemp.constituent_type_id = 3 THEN 'ESTABLISHMENT' ";
        $sql .= "WHEN brgyTemp.constituent_type_id = 4 THEN 'LOT/BUILDING' ";
        $sql .= "END AS constituentType, ";
        $sql .= "COUNT(brgyDoc.id) AS total ";
        $sql .= "FROM barangay_templates brgyTemp ";
        $sql .= "LEFT JOIN barangay_documents brgyDoc ON brgyDoc.template_type = '{$templateType}' AND brgyDoc.template_id = brgyTemp.id AND brgyDoc.barangay_profile_id = {$profile->id} AND (DATE(brgyDoc.created_at) = '{$from}' OR DATE(brgyDoc.created_at) = '{$to}' OR DATE(brgyDoc.created_at) BETWEEN '{$from}' AND '{$to}') AND brgyDoc.deleted_at IS NULL ";
        $sql .= "WHERE brgyTemp.deleted_at IS NULL ";
        $sql .= "GROUP BY brgyTemp.id ";
        $sql .= "ORDER BY brgyTemp.name ASC ";

        $data = \DB::select($sql);

        return $data;
    }

    public function documentsList($profile, $request, $dates)
    {
        $from = (new \Carbon\Carbon($dates['from']))->format('Y-m-d');
        $to = (new \Carbon\Carbon($dates['to']))->format('Y-m-d');

        $documentCodes = $request->query('documents')
            ? explode(',', $request->query('documents'))
            : [];


        $documentIds = [];

        if (count($documentCodes)):
            foreach($documentCodes as $code):

                $model = Slug::findCodeOrDie($code);

                $document = $model->slug;

                $documentIds[] = $document->id;

            endforeach;
        endif;

        $documents = BarangayDocument::where(function($q) use ($dates)
                                        {
                                            $q->whereDate('created_at', $dates['from'])
                                                ->orWhereDate('created_at', $dates['to'])
                                                ->orWhereBetween('created_at', [$dates['from'], $dates['to']]);
                                        })
                                        ->where('barangay_profile_id', $profile->id)
                                        ->where(function($q) use ($documentIds)
                                        {
                                            if (count($documentIds)):
                                                $q->whereIn('template_id', $documentIds);
                                            endif;
                                        })
                                        ->orderBy('created_at', 'desc')
                                        ->get();

        return $documents;
    }
}
?>