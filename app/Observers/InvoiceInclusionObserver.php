<?php

namespace App\Observers;

use App\Http\Repositories\Base\ActivityRepository;

trait InvoiceInclusionObserver
{
    public static function boot()
    {
        parent::boot();

        self::deleting(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->invoice->activities()->save(
                $activityRepository->new([
                    'description' => ' deleted ' . $model->name . '.',
                    'action' => 3,
                    'data' => null
                ])
            );
        });

        self::created(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->invoice->activities()->save(
                $activityRepository->new([
                    'description' => ' created ' . $model->name . '.',
                    'action' => 1,
                    'data' => [
                        'name' => $model->name,
                        'description' => $model->description,
                        'amount' => $model->amount,
                        'tax' => $model->tax,
                        'remarks' => $model->remarks,
                        'created_at' => $model->created_at->toDateTimeString()
                    ]
                ])
            );
        });

        self::updated(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->invoice->activities()->save(
                $activityRepository->new([
                    'description' => ' updated ' . $model->name . '.',
                    'action' => 2,
                    'data' => $model->getChanges()
                ])
            );
        });
    }
}
?>