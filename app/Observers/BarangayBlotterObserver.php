<?php

namespace App\Observers;

use App\Http\Repositories\Base\ActivityRepository;

trait BarangayBlotterObserver
{
    public static function boot()
    {
        parent::boot();

        self::deleting(function($model)
        {
            if(request()->has('blotter-deletion')):

                $model->slug()->update([
                    'full' => 'DELETED',
                    'code' => 'DELETED',
                    'name' => 'DELETED',
                    'deleted_at' => now(),
                    'updated_by' => 1
                ]);

                $model->update([
                    'code' => 'DELETED',
                    'blotter_no' => 'DELETED',
                    'updated_by' => 1
                ]);
            endif;
        });

        self::created(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->activities()->save(
                $activityRepository->new([
                    'description' => ' created ' . $model->blotter_no . '.',
                    'action' => 1,
                    'data' => [
                        'barangay' => $model->profile->barangay->name . ', ' . $model->profile->city->name . ', ' . $model->profile->province->name,
                        'blotter_date' => $model->blotter_date,
                        'blotter_status' => $model->blotterStatuses[$model->blotter_status],
                        'complainant_type' => $model->complainantTypes[$model->complainant_type],
                        'complainant_first_name' => $model->complainant_first_name,
                        'complainant_middle_name' => $model->complainant_middle_name,
                        'complainant_last_name' => $model->complainant_last_name,
                        'complainant_group_name' => $model->complainant_group_name,
                        'complainant_address' => $model->complainant_address,
                        'complainant_mobile_no' => $model->complainant_mobile_no,
                        'respondent_type' => $model->respondentTypes[$model->respondent_type],
                        'respondent_first_name' => $model->respondent_first_name,
                        'respondent_middle_name' => $model->respondent_middle_name,
                        'respondent_last_name' => $model->respondent_last_name,
                        'respondent_group_name' => $model->respondent_group_name,
                        'respondent_address' => $model->respondent_address,
                        'respondent_mobile_no' => $model->respondent_mobile_no,
                        'incident_type' => $model->incident_type,
                        'incident_place' => $model->incident_place,
                        'incident_date' => $model->incident_date,
                        'incident_time' => $model->incident_time,
                        'incident_narrative' => $model->incident_narrative,
                        'incident_resolution' => $model->incident_resolution,
                        'remarks' => $model->remarks,
                        'created_at' => $model->created_at->toDateTimeString()
                    ]
                ])
            );

            $model->profile->activities()->save(
                $activityRepository->new([
                    'description' => ' added a blotter ' . $model->blotter_no . '.',
                    'action' => 1,
                    'data' => [
                        'barangay' => $model->profile->barangay->name . ', ' . $model->profile->city->name . ', ' . $model->profile->province->name,
                        'blotter_date' => $model->blotter_date,
                        'blotter_status' => $model->blotterStatuses[$model->blotter_status],
                        'complainant_type' => $model->complainantTypes[$model->complainant_type],
                        'complainant_first_name' => $model->complainant_first_name,
                        'complainant_middle_name' => $model->complainant_middle_name,
                        'complainant_last_name' => $model->complainant_last_name,
                        'complainant_group_name' => $model->complainant_group_name,
                        'complainant_address' => $model->complainant_address,
                        'complainant_mobile_no' => $model->complainant_mobile_no,
                        'respondent_type' => $model->respondentTypes[$model->respondent_type],
                        'respondent_first_name' => $model->respondent_first_name,
                        'respondent_middle_name' => $model->respondent_middle_name,
                        'respondent_last_name' => $model->respondent_last_name,
                        'respondent_group_name' => $model->respondent_group_name,
                        'respondent_address' => $model->respondent_address,
                        'respondent_mobile_no' => $model->respondent_mobile_no,
                        'incident_type' => $model->incident_type,
                        'incident_place' => $model->incident_place,
                        'incident_date' => $model->incident_date,
                        'incident_time' => $model->incident_time,
                        'incident_narrative' => $model->incident_narrative,
                        'incident_resolution' => $model->incident_resolution,
                        'remarks' => $model->remarks,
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
                    'description' => ' updated ' . $model->blotter_no . '.',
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
                    'description' => ' deleted a blotter.',
                    'action' => 3,
                    'data' => null
                ])
            );
        });
    }
}
?>