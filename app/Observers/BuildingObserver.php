<?php

namespace App\Observers;

use App\Http\Repositories\Base\ActivityRepository;

trait BuildingObserver
{
    public static function boot()
    {
        parent::boot();

        self::deleting(function($model)
        {
            if(request()->has('building-deletion')):

                $model->slug()->update([
                    'full' => 'DELETED',
                    'code' => 'DELETED',
                    'name' => 'DELETED',
                    'deleted_at' => now(),
                    'updated_by' => 1
                ]);

                $model->update([
                    'code' => 'DELETED',
                    'updated_by' => 1
                ]);
            endif;
        });

        self::created(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->activities()->save(
                $activityRepository->new([
                    'description' => ' created ' . $model->code . '.',
                    'action' => 1,
                    'data' => [
                        'date_registered' => $model->date_registered,
                        'province' => $model->province->name,
                        'city' => $model->city->name,
                        'barangay' => $model->barangay->name,
                        'purok' => $model->barangay_purok_id
                            ? $model->purok->name
                            : 'NOT INDICATED',
                        'street' => $model->barangay_street_id
                            ? $model->street->name
                            : 'NOT INDICATED',
                        'classification' => $model->classifications[$model->classification],
                        'address' => $model->address,
                        'north' => $model->north,
                        'south' => $model->south,
                        'east' => $model->east,
                        'west' => $model->west,
                        'size' => $model->size,
                        'owner_name' => $model->owner_name,
                        'owner_contact_no' => $model->owner_contact_no,
                        'owner_email' => $model->owner_email,
                        'owner_address' => $model->owner_address,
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
                    'description' => ' updated ' . $model->code . '.',
                    'action' => 2,
                    'data' => $model->getChanges()
                ])
            );
        });

        self::deleted(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->activities()->save(
                $activityRepository->new([
                    'description' => ' deleted ' . $model->code . '.',
                    'action' => 3,
                    'data' => null
                ])
            );
        });
    }
}
?>