<?php

namespace App\Observers;

use App\Http\Repositories\Base\ActivityRepository;

trait BarangayCaseDocumentObserver
{
    public static function boot()
    {
        parent::boot();

        self::created(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->case->activities()->save(
                $activityRepository->new([
                    'description' => ' added ' . '('. $model->case_level . ') ' . $model->name . '.',
                    'action' => 1,
                    'data' => [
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
                    'description' => ' updated ' . '('. $model->case_level . ') ' . $model->name . '.',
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
                    'description' => ' deleted a case document.',
                    'action' => 3,
                    'data' => null
                ])
            );
        });
    }
}
?>