<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\BarangayCaseProceeding;


use App\Http\Repositories\Base\PDFRepository;

use App\Traits\FileStorage;

class BarangayCaseProceedingRepository
{
    use FileStorage;

    public function __construct()
    {
        $this->pdfRepository = new PDFRepository;
    }

    public function new($data, $case)
    {
        return new BarangayCaseProceeding([
            'case_level' => $case->case_level,
            'scheduled_date' => $data['scheduled_date'],
            'scheduled_time' => $data['scheduled_time'],
            'proceeding_no' => $data['proceeding_no'],
            'proceedings' => $data['proceedings'],
            'created_by' => Auth::id() ?: 1
        ]);
    }

    public function download($proceeding)
    {
        $case = $proceeding->case;
        $document = json_decode($proceeding->document);

        $path = $document->path;
        $file = $document->view->index;

        $now = now()->format('Y-m-d');

        $filename = $this->pdfRepository->fileName(
            $now,
            $now,
            'bcmp-case-' . $case->case_no . '-' . strtolower($case->case_level) . '-' . strtolower($case->case_type),
            '.pdf');

        $pdf = \PDF::loadView(
            "cases.{$path}.{$file}.index",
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