<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\BarangayCaseDocument;

use App\Http\Repositories\Base\PDFRepository;

use App\Traits\FileStorage;

class BarangayCaseDocumentRepository
{
    use FileStorage;

    public function __construct()
    {
        $this->pdfRepository = new PDFRepository;
    }

    public function new($data)
    {
        return new BarangayCaseDocument([
            'case_level' => $data['case_level'],
            'name' => $data['name'],
            'view' => $data['view']
                ? json_encode($data['view'])
                : null,
            'inputs' => $data['inputs']
                ? json_encode($data['inputs'])
                : null,
            'options' => $data['options']
                ? json_encode($data['options'])
                : null,
            'content' => $data['content']
                ? json_encode($data['content'])
                : null,
            'tables' => $data['tables']
                ? json_encode($data['tables'])
                : null,
            'committees' => $data['committees']
                ? json_encode($data['committees'])
                : null,
            'created_by' => Auth::id() ?: 1
        ]);
    }

    public function download($caseDocument)
    {
        $case = $caseDocument->case;
        $view = json_decode($caseDocument->view);

        $file = $view->index;

        $now = now()->format('Y-m-d');

        $filename = $this->pdfRepository->fileName(
            $now,
            $now,
            'bcmp-case-' . $case->case_no . '-' . strtolower($case->case_level) . '-' . strtolower($case->case_type),
            '.pdf');

        $pdf = \PDF::loadView(
            "cases.{$file}.index",
            [
                'case' => $case,
                'caseDocument' => $caseDocument
            ]
        )
        ->setOption('margin-bottom', '0mm')
        ->setOption('margin-top', '0mm')
        ->setOption('margin-right', '0mm')
        ->setOption('margin-left', '0mm');

        return $this->pdfRepository->export(
            $pdf->output(),
            $filename,
            'pdf/cases/'
        );
    }
}
?>