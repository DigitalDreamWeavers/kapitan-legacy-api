<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\DocumentType;

use App\Http\Repositories\Base\SlugRepository;

class DocumentTypeRepository
{
    public function __construct()
    {
        $this->slugRepository = new SlugRepository;
    }

    public function store($data)
    {
        $model = new DocumentType;
        $model->code = self::generateCode();
        $model->name = strtoupper($data['name']);
        $model->constituent_type_id = $data['constituent_type_id'];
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
                $model->name . ' Document Type'
            )
        );

        return $model;
    }

    public function generateCode()
    {
        $count = DocumentType::get()->count();

        return 'DOC-' . leadingZeros($count+1);
    }

    public function hasRelatedModule($documentType)
    {
        if($documentType->barangayDocuments->count())
            return abort(403, 'Forbidden: Document type contains related records.');
    }
}
?>