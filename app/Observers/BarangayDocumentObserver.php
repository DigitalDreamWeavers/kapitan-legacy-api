<?php

namespace App\Observers;

use App\Http\Repositories\Base\ActivityRepository;

trait BarangayDocumentObserver
{
    public static function boot()
    {
        parent::boot();

        self::deleting(function($model)
        {
            if(request()->has('document-deletion')):

                $model->slug()->update([
                    'full' => 'DELETED',
                    'code' => 'DELETED',
                    'name' => 'DELETED',
                    'deleted_at' => now(),
                    'updated_by' => 1
                ]);

                $model->update([
                    'code' => 'DELETED',
                    'updated_by' => 1
                ]);
            endif;
        });

        self::created(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->activities()->save(
                $activityRepository->new([
                    'description' => ' created ' . $model->code . '.',
                    'action' => 1,
                    'data' => [
                        'barangay' => $model->profile->barangay->name . ', ' . $model->profile->city->name . ', ' . $model->profile->province->name,
                        'constituent' => $model->constituent_type == 'App\\Models\\Resident'
                            ? $model->constituent->fullName()
                            : 'NOT CONSTITUENT',
                        'template' => $model->template->name,
                        'template_code' => $model->template->code,
                        'view' => $model->view,
                        'options' => $model->options,
                        'content' => $model->content,
                        'inputs' => $model->inputs,
                        'tables' => $model->tables,
                        'approvals' => $model->approvals,
                        'created_at' => $model->created_at->toDateTimeString()
                    ]
                ])
            );
        });

        self::updated(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->activities()->save(
                $activityRepository->new([
                    'description' => ' updated ' . $model->code . '.',
                    'action' => 2,
                    'data' => $model->getChanges()
                ])
            );
        });

        self::deleted(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->activities()->save(
                $activityRepository->new([
                    'description' => ' deleted a document.',
                    'action' => 3,
                    'data' => null
                ])
            );
        });
    }
}
?>