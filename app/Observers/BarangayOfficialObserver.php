<?php

namespace App\Observers;

use App\Http\Repositories\Base\ActivityRepository;

trait BarangayOfficialObserver
{
    public static function boot()
    {
        parent::boot();

        self::created(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->profile->activities()->save(
                $activityRepository->new([
                    'description' => ' added new official ' . $model->code . '.',
                    'action' => 1,
                    'data' => [
                        'name' => $model->name,
                        'position' => $model->positionOptions[$model->position_id],
                        'committees' => $model->committees,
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
                    'description' => ' updated official ' . $model->code . '.',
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
                    'description' => ' deleted official ' . $model->code . '.',
                    'action' => 3,
                    'data' => null
                ])
            );
        });
    }
}
?>