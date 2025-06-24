<?php

namespace App\Http\Repositories\App;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\BarangayBlotter;

use App\Http\Repositories\Base\SlugRepository;
use App\Http\Repositories\Base\PDFRepository;
use App\Http\Repositories\Base\BarangayBlotterRepository;

class BlotterRepository
{
    public function __construct()
    {
        $this->slugRepository = new SlugRepository;
        $this->pdfRepository = new PDFRepository;
        $this->blotterRepository = new BarangayBlotterRepository;
    }

    public function store($request)
    {
        $newBlotter = $this->blotterRepository->store($request);

        return $newBlotter;
    }

    public function show($request, $code)
    {
        $model = Slug::findCodeOrDie($code);
        
        $blotter = $model->slug;

        $this->blotterRepository->hasPermission($blotter);

        return $blotter->toArrayBlottersRelated();
    }

    public function edit($request, $code)
    {
        $model = Slug::findCodeOrDie($code);
        
        $blotter = $model->slug;

        $this->blotterRepository->hasPermission($blotter);

        return $blotter->toArrayEdit();
    }

    public function showContact($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $blotter = $model->slug;

        $this->blotterRepository->hasPermission($blotter);

        return [
            'complainant_name' => $blotter->complainant_type == 1
                ? $blotter->complainantFullName('FN MN LN')
                : $blotter->complainant_group_name,
            'complainant_mobile_number' => $blotter->complainant_mobile_no,
            'respondent_name' => $blotter->respondent_type == 1
                ? $blotter->respondentFullName('FN MN LN')
                : $blotter->respondent_group_name,
            'respondent_mobile_number' => $blotter->respondent_mobile_no,
        ];
    }

    public function update($request, $code)
    {
        $model = Slug::findCodeOrDie($code);
        
        $blotter = $model->slug;

        $this->blotterRepository->hasPermission($blotter);

        $currentBlotterDate = $blotter->blotter_date;

        $blotter->update([
            'blotter_date' => $request->input('blotter_date'),
            'complainant_type' => $request->input('complainant_type'),
            'complainant_group_name' => $request->input('complainant_type') == 2
                ? strtoupper($request->input('complainant_group_name'))
                : null,
            'complainant_first_name' => strtoupper($request->input('complainant_first_name')),
            'complainant_middle_name' => $request->input('complainant_middle_name')
                ? strtoupper($request->input('complainant_middle_name'))
                : null,
            'complainant_last_name' => strtoupper($request->input('complainant_last_name')),
            'complainant_address' => strtoupper($request->input('complainant_address')),
            'complainant_mobile_no' => $request->input('complainant_mobile_no'),
            'respondent_type' => $request->input('respondent_type'),
            'respondent_group_name' => $request->input('respondent_type') == 2
                ? strtoupper($request->input('respondent_group_name'))
                : null,
            'respondent_first_name' => $request->input('respondent_first_name')
                ? strtoupper($request->input('respondent_first_name'))
                : null,
            'respondent_middle_name' => $request->input('respondent_middle_name')
                ? strtoupper($request->input('respondent_middle_name'))
                : null,
            'respondent_last_name' => $request->input('respondent_last_name')
                ? strtoupper($request->input('respondent_last_name'))
                : null,
            'respondent_address' => $request->input('respondent_address')
                ? strtoupper($request->input('respondent_address'))
                : null,
            'respondent_mobile_no' => $request->input('respondent_mobile_no')
                ? $request->input('respondent_mobile_no')
                : null,
            'incident_type' => strtoupper($request->input('incident_type')),
            'incident_place' => strtoupper($request->input('incident_place')),
            'incident_time' => $request->input('incident_time'),
            'incident_narrative' => $request->input('incident_narrative'),
            'incident_resolution' => $request->input('incident_resolution'),
            'remarks' => $request->input('remarks'),
            'updated_by' => Auth::id(),
        ]);

        if ($currentBlotterDate != $request->input('blotter_date')):
            $blotter->update([
                'blotter_no' => $this->blotterRepository->generateBlotterNo($blotter, $blotter->profile),
                'updated_by' => Auth::id()
            ]);
        endif;

        return (BarangayBlotter::find($blotter->id))->toArrayBlottersRelated();
    }

    public function destroy($request, $code)
    {
        $blotterSlug = Slug::findCodeOrDie($code);
        $blotter = $blotterSlug->slug;

        $this->blotterRepository->hasPermission($blotter);

        $blotter->delete();

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }

    public function printConsolidatedReport($request, $dates)
    {
        $profile = Auth::user()->barangay();

        $file = 'default';
        
        $blotters = $profile->blotters()->where(function($q) use ($dates)
        {
            $q->whereDate('blotter_date', $dates['from'])
                ->orWhereDate('blotter_date', $dates['to'])
                ->orWhereBetween('blotter_date', [$dates['from'], $dates['to']]);
        })
        ->orderBy('blotter_date', 'desc')
        ->orderBy('created_at', 'desc')
        ->get();

        $filename = $this->pdfRepository->fileName(
            $dates['from'],
            $dates['to'],
            'bmcp-blotters-report',
        );

        $pdf = \PDF::loadView(
            "blotters.report.consolidated.{$file}.index",
            [
                'from' => $dates['from'],
                'to' => $dates['to'],

                'barangay' => $profile,
                'blotters' => $blotters,
            ]
        )
        // ->setOption('margin-bottom', '0mm')
        ->setOption('margin-top', '1mm')
        ->setOption('margin-right', '0mm')
        ->setOption('margin-left', '0mm')
        ->setPaper('a4', 'landscape');

		return response([
            'path' => $this->pdfRepository->export(
                $pdf->output(),
                $filename,
                'report/blotters/consolidated/print/'
            )
        ],
        200);
    }
}
?>