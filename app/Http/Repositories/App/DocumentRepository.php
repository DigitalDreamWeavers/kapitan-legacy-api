<?php

namespace App\Http\Repositories\App;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\BarangayDocument;

use App\Http\Repositories\Base\SlugRepository;
use App\Http\Repositories\Base\PDFRepository;
use App\Http\Repositories\Base\BarangayDocumentRepository;
use App\Http\Repositories\Base\ResidentRepository;

class DocumentRepository
{
    public function __construct()
    {
        $this->slugRepository = new SlugRepository;
        $this->pdfRepository = new PDFRepository;
        $this->documentRepository = new BarangayDocumentRepository;
        $this->residentRepository = new ResidentRepository;
    }

    public function store($request)
    {
        $barangaySlug = Slug::findCodeOrDie($request->input('barangayCode'));
        $barangay = $barangaySlug->slug;

        $newDocument = $barangay->documents()->save(
            $this->documentRepository->new($request)
        );

        $newDocument->slug()->save(
            $this->slugRepository->new(
                $newDocument->code . ' Barangay Document'
            )
        );

        if ($request->input('left_signature_for_upload') && $request->input('left_signature')):

            $newDocument->update(
                $this->documentRepository->uploadSignature(
                    $newDocument->left_signature,
                    $request->input('left_signature'),
                    'left_signature'
                )
            );

        endif;

        if ($request->input('right_signature_for_upload') && $request->input('right_signature')):

            $newDocument->update(
                $this->documentRepository->uploadSignature(
                    $newDocument->right_signature,
                    $request->input('right_signature'),
                    'right_signature'
                )
            );

        endif;

        if ($request->input('left_signature_substitute_for_upload') && $request->input('left_signature_substitute')):

            $newDocument->update(
                $this->documentRepository->uploadSignature(
                    $newDocument->left_signature_substitute,
                    $request->input('left_signature_substitute'),
                    'left_signature_substitute'
                )
            );

        endif;

        if ($request->input('right_signature_substitute_for_upload') && $request->input('right_signature_substitute')):

            $newDocument->update(
                $this->documentRepository->uploadSignature(
                    $newDocument->right_signature_substitute,
                    $request->input('right_signature_substitute'),
                    'right_signature_substitute'
                )
            );

        endif;

        if ($newDocument->constituent_type_id == 2):

            $this->residentRepository->updateLatestDocument($newDocument->constituent);

        endif;

        return $newDocument;
    }

    public function show($request, $code)
    {
        $model = Slug::findCodeOrDie($code);
        
        $document = $model->slug;

        $this->documentRepository->hasPermission($document);

        return $document->toArrayDocumentViewRelated();
    }

    public function edit($request, $code)
    {
        $model = Slug::findCodeOrDie($code);
        
        $document = $model->slug;

        $this->documentRepository->hasPermission($document);

        return $document->toArrayEdit();
    }

    public function update($request, $code)
    {
        $model = Slug::findCodeOrDie($code);
        
        $document = $model->slug;

        $this->documentRepository->hasPermission($document);

        $document->update([
            'view' => $request->input('view')
                ? json_encode($request->input('view'))
                : null,
            'options' => $request->input('options')
                ? json_encode($request->input('options'))
                : null,
            'content' => $request->input('content')
                ? json_encode($request->input('content'))
                : null,
            'inputs' => $request->input('inputs')
                ? json_encode($request->input('inputs'))
                : null,
            'tables' => $request->input('tables')
                ? json_encode($request->input('tables'))
                : null,
            'approvals' => $request->input('approvals')
                ? json_encode($request->input('approvals'))
                : null,
            'updated_by' => Auth::id()
        ]);

        return (BarangayDocument::find($document->id))->toArrayDocumentViewRelated();
    }

    public function updateLeftSignature($request, $code)
    {
        $model = Slug::findCodeOrDie($code);
        
        $document = $model->slug;

        $this->documentRepository->hasPermission($document);

        $document->update(
            $this->documentRepository->uploadSignature(
                $document->left_signature,
                $request->input('photo'),
                'left_signature',
            )
        );

        return (BarangayDocument::find($document->id))->toArrayDocumentViewRelated();
    }

    public function updateRightSignature($request, $code)
    {
        $model = Slug::findCodeOrDie($code);
        
        $document = $model->slug;

        $this->documentRepository->hasPermission($document);

        $document->update(
            $this->documentRepository->uploadSignature(
                $document->right_signature,
                $request->input('photo'),
                'right_signature',
            )
        );

        return (BarangayDocument::find($document->id))->toArrayDocumentViewRelated();
    }

    public function updateLeftSignatureSubstitute($request, $code)
    {
        $model = Slug::findCodeOrDie($code);
        
        $document = $model->slug;

        $this->documentRepository->hasPermission($document);

        $document->update(
            $this->documentRepository->uploadSignature(
                $document->left_signature_substitute,
                $request->input('photo'),
                'left_signature_substitute',
            )
        );

        return (BarangayDocument::find($document->id))->toArrayDocumentViewRelated();
    }

    public function updateRightSignatureSubstitute($request, $code)
    {
        $model = Slug::findCodeOrDie($code);
        
        $document = $model->slug;

        $this->documentRepository->hasPermission($document);

        $document->update(
            $this->documentRepository->uploadSignature(
                $document->right_signature_substitute,
                $request->input('photo'),
                'right_signature_substitute',
            )
        );

        return (BarangayDocument::find($document->id))->toArrayDocumentViewRelated();
    }

    public function destroy($request, $code)
    {
        $model = Slug::findCodeOrDie($code);
        
        $document = $model->slug;

        $this->documentRepository->hasPermission($document);

        $document->delete();

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }

    public function download($request, $code)
    {
        $documentSlug = Slug::findCodeOrDie($code);
        $document = $documentSlug->slug;

        $constituent = $document->constituent;
        $barangay = $document->profile;
        $template = $document->template;
        $view = $document->view
                ? json_decode($document->view)
                : null;
        $file = property_exists($view, 'index') ? $view->index : 'default';

        $now = now()->format('Y-m-d');

        $filename = $this->pdfRepository->fileName(
            $now,
            $now,
            'bcmp-' . $document->code,
            '.pdf');

        $pdf = \PDF::loadView(
            "documents.{$file}.index",
            [
                'document' => $document,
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
                'pdf/documents/'
            )
        ],
        200);
    }

    public function print($request, $dates)
    {
        $profile = Auth::user()->barangay();
        
        $summaryByConstituentType = $this->documentRepository->summaryByConstituentType($profile, $request, $dates);

        $summaryByTemplate = $this->documentRepository->summaryByTemplate($profile, $request, $dates);

        $documentsList = $this->documentRepository->documentsList($profile, $request, $dates);

        $filename = $this->pdfRepository->fileName(
            $dates['from'],
            $dates['to'],
            'bcmp-documents-report',
        );

        $header = \View::make('layouts.header');
        $footer = \View::make('layouts.footer');
        $pdf = \PDF::loadView(
            'print.documents.index',
            [
                'from' => $dates['from'],
                'to' => $dates['to'],

                'summaryByConstituentType' => $summaryByConstituentType,
                'summaryByTemplate' => $summaryByTemplate,
                'documentsList' => $documentsList,
                'barangay' => $profile,
            ]
        )
        ->setOption('header-html', $header)
        ->setOption('footer-html', $footer);

		return response([
            'path' => $this->pdfRepository->export(
                $pdf->output(),
                $filename,
                'report/documents/print/'
            )
        ],
        200);
    }

}
?>