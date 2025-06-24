<?php

namespace App\Observers;

use App\Http\Repositories\Base\ActivityRepository;

trait BarangayTemplateObserver
{
    public static function boot()
    {
        parent::boot();

        self::deleting(function($model)
        {
            if(
                request()->has('my-barangay-template-deletion') ||
                request()->has('admin-template-deletion')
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
                    'description' => ' created ' . strtoupper($model->name) . ' as template.',
                    'action' => 1,
                    'data' => [
                        'name' => $model->name,
                        'description' => $model->description,
                        'view' => $model->view,
                        'sidebar' => $model->sidebar,
                        'options' => $model->options,
                        'content' => $model->content,
                        'inputs' => $model->inputs,
                        'approvals' => $model->approvals,
                        'created_at' => $model->created_at->toDateTimeString()
                    ]
                ])
            );

            $model->profile->activities()->save(
                $activityRepository->new([
                    'description' => ' created ' . strtoupper($model->name) . ' as template.',
                    'action' => 1,
                    'data' => [
                        'name' => $model->name,
                        'description' => $model->description,
                        'view' => $model->view,
                        'sidebar' => $model->sidebar,
                        'options' => $model->options,
                        'content' => $model->content,
                        'inputs' => $model->inputs,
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
                    'description' => ' updated ' . strtoupper($model->name) . ' template.',
                    'action' => 2,
                    'data' => $model->getChanges()
                ])
            );

            $model->profile->activities()->save(
                $activityRepository->new([
                    'description' => ' updated ' . strtoupper($model->name) . ' template.',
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
                    'description' => ' deleted a template.',
                    'action' => 3,
                    'data' => null
                ])
            );

            $model->profile->activities()->save(
                $activityRepository->new([
                    'description' => ' deleted a template.',
                    'action' => 3,
                    'data' => null
                ])
            );
        });
    }
}
?>