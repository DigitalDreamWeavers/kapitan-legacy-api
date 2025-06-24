<?php

namespace App\Observers;

use App\Http\Repositories\Base\ActivityRepository;

trait BarangayCaseObserver
{
    public static function boot()
    {
        parent::boot();

        self::deleting(function($model)
        {
            if(request()->has('case-deletion')):

                $model->slug()->update([
                    'full' => 'DELETED',
                    'code' => 'DELETED',
                    'name' => 'DELETED',
                    'deleted_at' => now(),
                    'updated_by' => 1
                ]);

                $model->update([
                    'code' => 'DELETED',
                    'case_no' => 'DELETED',
                    'updated_by' => 1
                ]);

                $model->caseDocuments()->delete();

                $model->caseResidents()->delete();
            endif;
        });

        self::created(function($model)
        {
            $activityRepository = new ActivityRepository;

            $model->activities()->save(
                $activityRepository->new([
                    'description' => ' created ' . $model->case_no . '.',
                    'action' => 1,
                    'data' => [
                        'barangay' => $model->profile->barangay->name . ', ' . $model->profile->city->name . ', ' . $model->profile->province->name,
                        'case_filed_date' => $model->case_filed_date,
                        'case_type' => $model->case_type,
                        'case_level' => $model->case_level,
                        'case_status' => $model->caseStatuses[$model->case_status],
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
                        'created_at' => $model->created_at->toDateTimeString()
                    ]
                ])
            );

            $model->profile->activities()->save(
                $activityRepository->new([
                    'description' => ' added a case ' . $model->case_no . '.',
                    'action' => 1,
                    'data' => [
                        'barangay' => $model->profile->barangay->name . ', ' . $model->profile->city->name . ', ' . $model->profile->province->name,
                        'case_filed_date' => $model->case_filed_date,
                        'case_type' => $model->case_type,
                        'case_level' => $model->case_level,
                        'case_status' => $model->caseStatuses[$model->case_status],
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
                    'description' => ' updated ' . $model->case_no . '.',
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
                    'description' => ' deleted a case.',
                    'action' => 3,
                    'data' => null
                ])
            );
        });
    }
}
?>