<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\BarangayCaseTemplate;
use App\Models\CaseType;

use App\Http\Repositories\Base\SlugRepository;

class BarangayCaseTemplateRepository
{
    public function __construct()
    {
        $this->slugRepository = new SlugRepository;
    }
    
    public function new($data, $barangay)
    {
        $template = $barangay->caseTemplates()
                        ->where('case_level', $data['case_level'])
                        ->orderBy('order_no', 'desc')
                        ->first();
        $orderNo = 1;

        if($template) $orderNo = $template->order_no + 1;

        return new BarangayCaseTemplate([
            'code' => self::generateCode($barangay),
            'order_no' => $orderNo,
            'case_level' => $data['case_level'],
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
            'created_by' => Auth::id() ?: 1
        ]);
    }

    public function update($data)
    {
        return [
            'order_no' => $data['order_no'],
            'case_level' => $data['case_level'],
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
            'updated_by' => Auth::id()
        ];
    }

    public function generateCode($barangay)
    {
        $psgcCode = $barangay->barangay->psgc_code;

        $count = BarangayCaseTemplate::where('barangay_profile_id', $barangay->id)->count();

        return 'BRGY' . $psgcCode. '-CSTMP' . leadingZeros($count+1);
    }

    public function refreshOrderNo($barangay, $caseLevel)
    {
        $caseTemplates = $barangay->caseTemplates()
                            ->where('case_level', $caseLevel)
                            ->orderBy('order_no', 'asc')
                            ->get();
        $orderNo = 1;

        foreach($caseTemplates as $template):

            $template->update([
                'order_no' => $orderNo,
                'updated_by' => Auth::id() ?: 1
            ]);

            $orderNo++;

        endforeach;
    }

    public function setBarangayCaseTemplates($barangay)
    {
        $caseTypes = CaseType::get();

        foreach($caseTypes as $caseType):
            $newTemplate = $barangay->caseTemplates()->save(
                $this->new([
                    'case_level' => $caseType->case_level,
                    'name' => $caseType->name,
                    'description' => $caseType->description,
                    'view' => json_decode($caseType->view),
                    'options' => json_decode($caseType->options),
                    'content' => json_decode($caseType->content),
                    'inputs' => json_decode($caseType->inputs),
                    'tables' => json_decode($caseType->tables),
                ], $barangay)
            );

            $newTemplate->slug()->save(
                $this->slugRepository->new(
                    $newTemplate->code . ' Barangay Case Template'
                )
            );

        endforeach;
    }

    public function isRelatedTemplate($barangay, $id)
    {
        $checking = $barangay->caseTemplates()->where('id', $id)->first();

        if(!$checking) return abort(404, 'Case template is not related to barangay.');

        return $checking;
    }

    public function isAllowedToDelete($template)
    {
        // if($template->documents->count())
        //     return abort(403, 'Forbidden: Case template has related documents.');
    }
}
?>