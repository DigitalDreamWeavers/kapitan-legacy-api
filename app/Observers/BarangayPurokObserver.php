<?php

namespace App\Observers;

use App\Http\Repositories\Base\ActivityRepository;

trait BarangayPurokObserver
{
    public static function boot()
    {
        parent::boot();

        self::deleting(function($model)
        {
            if(request()->has('my-barangay-purok-deletion')):

                $model->update([
                    'code' => 'DELETED',
                    'name' => 'DELETED',
                    'updated_by' => 1
                ]);
            endif;
        });

        self::created(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->profile->activities()->save(
                $activityRepository->new([
                    'description' => ' created ' . strtoupper($model->name) . ' as Purok/Sitio.',
                    'action' => 1,
                    'data' => [
                        'code' => $model->code,
                        'name' => $model->name,
                        'order_no' => $model->order_no,
                        'enabled' => $model->enabled
                            ? 'Enabled'
                            : 'Disabled',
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
                    'description' => ' updated ' . strtoupper($model->name) . '.',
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
                    'description' => ' deleted a Purok/Sitio.',
                    'action' => 3,
                    'data' => null
                ])
            );
        });
    }
}
?>