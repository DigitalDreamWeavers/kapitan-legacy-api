<?php

namespace App\Observers;

use App\Http\Repositories\Base\ActivityRepository;

trait BarangayCaseSettlementObserver
{
    public static function boot()
    {
        parent::boot();

        self::created(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->case->activities()->save(
                $activityRepository->new([
                    'description' => ' added a settlement ' . '('. $model->case_level . ').',
                    'action' => 1,
                    'data' => [
                        'scheduled_date' => $model->scheduled_date,
                        'scheduled_time' => $model->scheduled_time,
                        'settlement_no' => $model->settlement_no,
                        'settlements' => $model->settlements,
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
                    'description' => ' updated a settlement ' . '('. $model->case_level . ').',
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
                    'description' => ' deleted a case settlement.',
                    'action' => 3,
                    'data' => null
                ])
            );
        });
    }
}
?>