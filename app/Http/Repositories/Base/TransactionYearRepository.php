<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\TransactionYear;

use App\Http\Repositories\Base\SlugRepository;

class TransactionYearRepository
{
    public function __construct()
    {
        $this->slugRepository = new SlugRepository;
    }

    public function store($data)
    {
        $model = new TransactionYear;
        $model->year = $data['year'];
        $model->is_default = $data['is_default'];
        $model->created_by = Auth::id() ?: 1;
        $model->save();

        $model->slug()->save(
            $this->slugRepository->new(
                $model->year . ' Transaction Year'
            )
        );

        return $model;
    }

    public function update($data)
    {
        return [
            'year' => $data['year'],
            'updated_by' => Auth::id()
        ];
    }
}
?>