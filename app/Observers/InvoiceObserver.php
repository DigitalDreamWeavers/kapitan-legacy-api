<?php

namespace App\Observers;

use App\Http\Repositories\Base\ActivityRepository;

trait InvoiceObserver
{
    public static function boot()
    {
        parent::boot();

        self::deleting(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->activities()->save(
                $activityRepository->new([
                    'description' => ' deleted ' . $model->invoice_no . '.',
                    'action' => 3,
                    'data' => null
                ])
            );

            if(request()->has('admin-invoice-deletion')):

                $model->slug()->update([
                    'full' => 'DELETED',
                    'code' => 'DELETED',
                    'name' => 'DELETED',
                    'deleted_at' => now(),
                    'updated_by' => 1
                ]);

                $model->update([
                    'code' => 'DELETED',
                    'invoice_no' => 'DELETED',
                    'updated_by' => 1
                ]);

                $model->inclusions()->delete();

                $model->payments()->delete();

                $model->attachments()->delete();
            endif;
        });

        self::created(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->activities()->save(
                $activityRepository->new([
                    'description' => ' created ' . $model->invoice_no . '.',
                    'action' => 1,
                    'data' => [
                        'barangay' => 'BRGY ' . $model->profile->barangay_name,
                        'invoice_no' => $model->invoice_no,
                        'invoice_date' => $model->invoice_date,
                        'invoice_due_date' => $model->invoice_due_date,
                        'amount' => $model->amount,
                        'tax' => $model->tax,
                        'issued_invoice_no' => $model->issued_invoice_no,
                        'issued_or_no' => $model->issued_or_no,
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
                    'description' => ' updated ' . $model->invoice_no . '.',
                    'action' => 2,
                    'data' => $model->getChanges()
                ])
            );
        });
    }
}
?>