<?php

namespace App\Observers;

use App\Http\Repositories\Base\ActivityRepository;

trait SmsContractObserver
{
    public static function boot()
    {
        parent::boot();

        self::deleting(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->profile->activities()->save(
                $activityRepository->new([
                    'description' => ' deleted PHP ' . number_format($model->amount, 2) . ' contract.',
                    'action' => 3,
                    'data' => null
                ])
            );

            $model->smsTransactions()->delete();
        });

        self::created(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->profile->activities()->save(
                $activityRepository->new([
                    'description' => ' added PHP ' . number_format($model->amount, 2) . ' contract.',
                    'action' => 1,
                    'data' => [
                        'contract_date' => $model->contract_date,
                        'amount' => $model->amount,
                        'mode' => $model->modeOptions[$model->mode],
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
                    'description' => ' updated PHP ' . number_format($model->amount, 2) . ' contract.',
                    'action' => 2,
                    'data' => $model->getChanges()
                ])
            );
        });
    }
}
?>