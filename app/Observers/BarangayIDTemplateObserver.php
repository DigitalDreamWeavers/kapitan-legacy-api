<?php

namespace App\Observers;

use App\Http\Repositories\Base\ActivityRepository;

trait BarangayIDTemplateObserver
{
    public static function boot()
    {
        parent::boot();

        self::deleting(function($model)
        {
            if(
                request()->has('my-barangay-id-template-deletion') ||
                request()->has('admin-id-template-deletion')
            ):

                $model->update([
                    'code' => 'DELETED',
                    'updated_by' => 1
                ]);
            endif;
        });

        self::created(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->profile->activities()->save(
                $activityRepository->new([
                    'description' => ' created an ID template.',
                    'action' => 1,
                    'data' => [
                        'barangay' => $model->profile->barangay->name,
                        'view' => $model->view,
                        'options' => $model->options,
                        'content' => $model->content,
                        'approvals' => $model->approvals,
                        'created_at' => $model->created_at->toDateTimeString()
                    ]
                ])
            );
        });

        self::updated(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->profile->activities()->save(
                $activityRepository->new([
                    'description' => ' updated an ID template.',
                    'action' => 2,
                    'data' => $model->getChanges()
                ])
            );
        });

        self::deleted(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->profile->activities()->save(
                $activityRepository->new([
                    'description' => ' deleted an ID template.',
                    'action' => 3,
                    'data' => null
                ])
            );
        });
    }
}
?>