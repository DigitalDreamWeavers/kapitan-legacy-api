<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\CaseType;

use App\Http\Repositories\Base\SlugRepository;

class CaseTypeRepository
{
    public function __construct()
    {
        $this->slugRepository = new SlugRepository;
    }

    public function store($data)
    {
        $model = new CaseType;
        $model->code = self::generateCode();
        $model->name = strtoupper($data['name']);
        $model->case_level = $data['case_level'];
        $model->description = $data['description'];
        $model->enabled = 1;
        $model->view = $data['view']
            ? json_encode($data['view'])
            : null;
        $model->options = $data['options']
            ? json_encode($data['options'])
            : null;
        $model->content = $data['content']
            ? json_encode($data['content'])
            : null;
        $model->inputs = $data['inputs']
            ? json_encode($data['inputs'])
            : null;
        $model->tables = $data['tables']
            ? json_encode($data['tables'])
            : null;
        $model->created_by = Auth::id();
        $model->save();

        $model->slug()->save(
            $this->slugRepository->new(
                $model->name . ' Case Type'
            )
        );

        return $model;
    }

    public function generateCode()
    {
        $count = CaseType::get()->count();

        return 'CASETYPE-' . leadingZeros($count+1);
    }
}
?>