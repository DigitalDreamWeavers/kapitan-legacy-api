<?php

namespace App\Observers;

use App\Http\Repositories\Base\ActivityRepository;

trait InvoicePaymentObserver
{
    public static function boot()
    {
        parent::boot();

        self::deleting(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->invoice->activities()->save(
                $activityRepository->new([
                    'description' => ' deleted ' . $model->amount . ' payment.',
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
                    'description' => ' created ' . $model->amount . ' payment.',
                    'action' => 1,
                    'data' => [
                        'amount' => $model->amount,
                        'payment_mode' => $model->paymentModes[$model->payment_mode],
                        'payment_date' => $model->payment_date,
                        'bank_reference_no' => $model->bank_reference_no,
                        'bank_name' => $model->bank_name,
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
                    'description' => ' updated ' . $model->amount . ' payment.',
                    'action' => 2,
                    'data' => $model->getChanges()
                ])
            );
        });
    }
}
?>