<?php

namespace App\Observers;

use App\Http\Repositories\Base\ActivityRepository;

trait ResidentRelativeObserver
{
    public static function boot()
    {
        parent::boot();

        self::created(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->resident->activities()->save(
                $activityRepository->new([
                    'description' => ' added a ' . $model->relationship . ' as a relative.',
                    'action' => 1,
                    'data' => [
                        'relative' => $model->relative->fullName(),
                        'relationship' => $model->relationship,
                        'order_no' => $model->order_no,
                        'created_at' => $model->created_at->toDateTimeString()
                    ]
                ])
            );
        });

        self::updated(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->resident->activities()->save(
                $activityRepository->new([
                    'description' => ' updated a relative.',
                    'action' => 2,
                    'data' => $model->getChanges()
                ])
            );
        });

        self::deleted(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->resident->activities()->save(
                $activityRepository->new([
                    'description' => ' deleted a relative.',
                    'action' => 3,
                    'data' => null
                ])
            );
        });
    }
}
?>