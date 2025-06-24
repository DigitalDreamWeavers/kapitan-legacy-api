<?php

namespace App\Observers;

use App\Http\Repositories\Base\ActivityRepository;

trait BarangayCaseProceedingObserver
{
    public static function boot()
    {
        parent::boot();

        self::created(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->case->activities()->save(
                $activityRepository->new([
                    'description' => ' added a proceedings ' . '('. $model->case_level . ').',
                    'action' => 1,
                    'data' => [
                        'scheduled_date' => $model->scheduled_date,
                        'scheduled_time' => $model->scheduled_time,
                        'proceeding_no' => $model->proceeding_no,
                        'proceedings' => $model->proceedings,
                        'created_at' => $model->created_at->toDateTimeString()
                    ]
                ])
            );
        });

        self::updated(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->case->activities()->save(
                $activityRepository->new([
                    'description' => ' updated a proceedings ' . '('. $model->case_level . ').',
                    'action' => 2,
                    'data' => $model->getChanges()
                ])
            );
        });

        self::deleted(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->case->activities()->save(
                $activityRepository->new([
                    'description' => ' deleted a case proceedings.',
                    'action' => 3,
                    'data' => null
                ])
            );
        });
    }
}
?>