<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\BarangayProfile;
use App\Models\BarangayIdentification;
use App\Models\BarangayIdentificationTemplate;

use App\Http\Repositories\Base\PDFRepository;

use App\Traits\FileStorage;

class BarangayIdentificationRepository
{
    use FileStorage;

    public function __construct()
    {
        $this->pdfRepository = new PDFRepository;
    }

    public function new($data)
    {
        $barangaySlug = Slug::findCodeOrDie($data['barangayCode']);
        $barangay = $barangaySlug->slug;

        $constituentSlug = Slug::findCodeOrDie($data['constituentCode']);
        $constituent = $constituentSlug->slug;

        $templateSlug = Slug::findCodeOrDie($data['templateCode']);
        $template = $templateSlug->slug;

        return new BarangayIdentification([
            'code' => self::generateCode($barangay, $template),
            'constituent_type_id' => $data['constituent_type_id'],
            'constituent_type' => get_class($constituent),
            'constituent_id' => $constituent->id,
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
            'approvals' => $data['approvals']
                ? json_encode($data['approvals'])
                : null,
            'left_signature' => !$data['left_signature_for_upload']
                ? $template->left_signature
                : null,
            'right_signature' => !$data['right_signature_for_upload']
                ? $template->right_signature
                : null,
            'created_by' => Auth::id()
        ]);
    }

    public function newResident($resident, $data)
    {
        $templateSlug = Slug::findCodeOrDie($data['templateCode']);
        $template = $templateSlug->slug;

        $barangay = BarangayProfile::where('barangay_id', $resident->barangay_id)->first();

        return new BarangayIdentification([
            'code' => self::generateCode($barangay, $template),
            'barangay_profile_id' => $barangay->id,
            'constituent_type_id' => $template->constituent_type_id,
            'template_type' => get_class($template),
            'template_id' => $template->id,
            'view' => $template->view,
            'options' => $template->options,
            'content' => $template->content,
            'approvals' => $template->approvals,
            'left_signature' => $template->left_signature,
            'right_signature' => $template->right_signature,
            'created_by' => Auth::id() ?: 1
        ]);
    }

    public function generateCode($barangay, $template)
    {
        $psgcCode = $barangay->barangay->psgc_code;

        $count = BarangayIdentification::where('barangay_profile_id', $barangay->id)
                        ->where('template_type', get_class($template))
                        ->where('template_id', $template->id)
                        ->count();

        return 'ID-' . $psgcCode . '-' . leadingZeros($count+1);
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

    public function download($identification)
    {
        $constituent = $identification->constituent;
        $barangay = $identification->profile;
        $template = $identification->template;
        $view = $identification->view
                ? json_decode($identification->view)
                : null;
        $file = property_exists($view, 'index') ? $view->index : 'default';

        $now = now()->format('Y-m-d');

        $filename = $this->pdfRepository->fileName(
            $now,
            $now,
            'kapitan-ph-' . $identification->code,
            '.pdf');

        $pdf = \PDF::loadView(
            "identifications.{$file}.index",
            [
                'identification' => $identification
            ]
        )
        ->setOption('margin-bottom', '0mm')
        ->setOption('margin-top', '0mm')
        ->setOption('margin-right', '0mm')
        ->setOption('margin-left', '0mm');

        return response([
            'path' => $this->pdfRepository->export(
                $pdf->output(),
                $filename,
                'pdf/identifications/'
            )
        ],
        200);
    }
}
?>