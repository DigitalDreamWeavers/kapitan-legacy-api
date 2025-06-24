<?php

namespace App\Observers;

use App\Http\Repositories\Base\ActivityRepository;

trait BarangayProfileObserver
{
    public static function boot()
    {
        parent::boot();

        self::deleting(function($model)
        {
            if(request()->has('admin-barangay-deletion')):

                $model->slug()->update([
                    'full' => 'DELETED',
                    'code' => 'DELETED',
                    'name' => 'DELETED',
                    'deleted_at' => now(),
                    'updated_by' => 1
                ]);

                $brgyAccounts = $model->accounts;

                foreach($brgyAccounts as $brgyAccount):

                    $account = $brgyAccount->account;
                    $user = $account->user;

                    $user->update([
                        'username'=> 'DELETED',
                        'code' => 'DELETED',
                        'deleted_at' => now(),
                        'updated_by' => 1
                    ]);

                    $account->update([
                        'full_name' => 'DELETED',
                        'deleted_at' => now(),
                        'updated_by' => 1
                    ]);

                    $brgyAccount->delete();
                endforeach;

                $model->update([
                    'code' => 'DELETED',
                    'updated_by' => 1
                ]);

                if($model->templates->count()):

                    $model->templates->delete();
                    
                endif;

                if($model->caseTemplates->count()):

                    $model->caseTemplates->delete();

                endif;

                if($model->identificationTemplates->count()):

                    $model->identificationTemplates->delete();

                endif;

                if($model->puroks->count()):

                    $model->puroks->delete();

                endif;

                if($model->officials->count()):

                    $model->officials->delete();

                endif;

                if($model->caseOfficers->count()):

                    $model->caseOfficers->delete();

                endif;

                // $model->smsSetting->delete();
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
                        'province' => $model->province->name,
                        'city' => $model->city->name,
                        'barangay' => $model->barangay->name,
                        'start_term' => $model->start_term,
                        'end_term' => $model->end_term,
                        'address' => $model->address,
                        'contact_no' => $model->contact_no,
                        'tagline' => $model->tagline,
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