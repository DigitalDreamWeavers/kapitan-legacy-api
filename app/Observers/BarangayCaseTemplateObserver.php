<?php

namespace App\Observers;

use App\Http\Repositories\Base\ActivityRepository;

trait BarangayCaseTemplateObserver
{
    public static function boot()
    {
        parent::boot();

        self::deleting(function($model)
        {
            if(
                request()->has('my-barangay-case-template-deletion') ||
                request()->has('admin-case-template-deletion')
            ):

                $model->slug()->update([
                    'full' => 'DELETED',
                    'code' => 'DELETED',
                    'name' => 'DELETED',
                    'deleted_at' => now(),
                    'updated_by' => 1
                ]);

                $model->update([
                    'code' => 'DELETED',
                    'name' => 'DELETED',
                    'updated_by' => 1
                ]);
            endif;
        });

        self::created(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->activities()->save(
                $activityRepository->new([
                    'description' => ' created ' . strtoupper($model->name) . ' as case template.',
                    'action' => 1,
                    'data' => [
                        'name' => $model->name,
                        'description' => $model->description,
                        'view' => $model->view,
                        'sidebar' => $model->sidebar,
                        'options' => $model->options,
                        'content' => $model->content,
                        'inputs' => $model->inputs,
                        'committees' => $model->committees,
                        'created_at' => $model->created_at->toDateTimeString()
                    ]
                ])
            );

            $model->profile->activities()->save(
                $activityRepository->new([
                    'description' => ' created ' . strtoupper($model->name) . ' as case template.',
                    'action' => 1,
                    'data' => [
                        'name' => $model->name,
                        'description' => $model->description,
                        'view' => $model->view,
                        'sidebar' => $model->sidebar,
                        'options' => $model->options,
                        'content' => $model->content,
                        'inputs' => $model->inputs,
                        'committees' => $model->committees,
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
                    'description' => ' updated ' . strtoupper($model->name) . ' case template.',
                    'action' => 2,
                    'data' => $model->getChanges()
                ])
            );

            $model->profile->activities()->save(
                $activityRepository->new([
                    'description' => ' updated ' . strtoupper($model->name) . ' case template.',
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
                    'description' => ' deleted a case template.',
                    'action' => 3,
                    'data' => null
                ])
            );

            $model->profile->activities()->save(
                $activityRepository->new([
                    'description' => ' deleted a case template.',
                    'action' => 3,
                    'data' => null
                ])
            );
        });
    }
}
?>