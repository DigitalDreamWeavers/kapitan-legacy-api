<?php

namespace App\Observers;

use App\Http\Repositories\Base\ActivityRepository;

trait SmsCreditObserver
{
    public static function boot()
    {
        parent::boot();

        self::deleting(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->profile->activities()->save(
                $activityRepository->new([
                    'description' => ' deleted ' . $model->code . ' SMS credit.',
                    'action' => 3,
                    'data' => null
                ])
            );

            $model->smsTransactions()->delete();
        });

        self::created(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->activities()->save(
                $activityRepository->new([
                    'description' => ' created ' . $model->code  . '.',
                    'action' => 1,
                    'data' => [
                        'transaction_year' => $model->transactionYear->year,
                        'message' => $model->message,
                        'sms_type' => $model->smsTypes[$model->sms_type],
                        'credit_date' => $model->credit_date,
                        'credit_type' => $model->creditTypes[$model->credit_type],
                        'credit_per_sent' => $model->credit_per_sent,
                        'scheduled_date' => $model->scheduled_date,
                        'scheduled_time' => $model->scheduled_time,
                        'status' => $model->statuses[$model->status],
                        'created_at' => $model->created_at->toDateTimeString()
                    ]
                ])
            );

            $model->profile->activities()->save(
                $activityRepository->new([
                    'description' => ' added an SMS credit (' . $model->code . ').',
                    'action' => 1,
                    'data' => [
                        'transaction_year' => $model->transactionYear->year,
                        'sms_type' => $model->smsTypes[$model->sms_type],
                        'credit_date' => $model->credit_date,
                        'credit_type' => $model->creditTypes[$model->credit_type],
                        'credit_per_sent' => $model->credit_per_sent,
                        'scheduled_date' => $model->scheduled_date,
                        'scheduled_time' => $model->scheduled_time,
                        'status' => $model->statuses[$model->status],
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
                    'description' => ' updated an SMS credit (' . $model->code . ').',
                    'action' => 2,
                    'data' => $model->getChanges()
                ])
            );
        });
    }
}
?>