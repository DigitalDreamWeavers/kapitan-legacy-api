<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\BarangayBlotter;
use App\Models\Slug;

use App\Http\Repositories\Base\SlugRepository;

class BarangayBlotterRepository
{
    public function __construct()
    {
        $this->slugRepository = new SlugRepository;
    }

    public function store($data)
    {
        $barangaySlug = Slug::findCodeOrDie($data['barangayCode']);
        $barangay = $barangaySlug->slug;

        $model = new BarangayBlotter;
        $model->barangay_profile_id = $barangay->id;
        $model->code = self::generateCode($data['blotter_date'], $barangay);
        $model->blotter_no = self::generateBlotterNo($data['blotter_date'], $barangay);
        $model->blotter_date = $data['blotter_date'];
        $model->blotter_status = 2;

        $model->complainant_type = $data['complainant_type'];
        $model->complainant_group_name = $data['complainant_type'] == 2
            ? strtoupper($data['complainant_group_name'])
            : null;
        $model->complainant_first_name = $data['complainant_type'] == 1
            ? strtoupper($data['complainant_first_name'])
            : null;
        $model->complainant_middle_name = $data['complainant_middle_name']
                    ? strtoupper($data['complainant_middle_name'])
                    : null;
        $model->complainant_last_name = $data['complainant_type'] == 1
            ? strtoupper($data['complainant_last_name'])
            : null;
        $model->complainant_address = strtoupper($data['complainant_address']);
        $model->complainant_mobile_no = $data['complainant_mobile_no'];

        $model->respondent_type = $data['respondent_type'];
        $model->respondent_group_name = $data['respondent_type'] == 2
            ? strtoupper($data['respondent_group_name'])
            : null;
        $model->respondent_first_name = $data['respondent_first_name']
                    ? strtoupper($data['respondent_first_name'])
                    : null;
        $model->respondent_middle_name = $data['respondent_middle_name']
                    ? strtoupper($data['respondent_middle_name'])
                    : null;
        $model->respondent_last_name = $data['respondent_last_name']
                    ? strtoupper($data['respondent_last_name'])
                    : null;
        $model->respondent_address = $data['respondent_address']
                    ? strtoupper($data['respondent_address'])
                    : null;
        $model->respondent_mobile_no = $data['respondent_mobile_no']
                    ? $data['respondent_mobile_no']
                    : null;

        $model->incident_type = strtoupper($data['incident_type']);
        $model->incident_place = strtoupper($data['incident_place']);
        $model->incident_date = $data['incident_date'];
        $model->incident_time = $data['incident_time'];
        $model->incident_narrative = $data['incident_narrative'];
        $model->incident_resolution = null;

        $model->registered_domain = $data['registered_domain'] ?: 1;
        
        $model->created_by = Auth::id() ?: 1;
        $model->save();

        $model->slug()->save(
            $this->slugRepository->new(
                $model->incident_type . ' Barangay Blotter'
            )
        );

        return $model;
    }

    public function generateCode($date, $barangay)
    {
        $count = $barangay->blotters()->where('blotter_date', $date)->count();

        $psgcCode = $barangay->barangay->psgc_code;

        $code = 'BLO-' . $psgcCode . '-';
        $code .= customDateFormat($date) . '-';
        $code .= leadingZeros($count+1, $strType = 's', $padChar = 0, $padLength = 3);

        return $code;
    }

    public function generateBlotterNo($date, $barangay)
    {
        $count = $barangay->blotters()->where('blotter_date', $date)->count();

        $psgcCode = $barangay->barangay->psgc_code;

        $code = 'BLO-';
        $code .= customDateFormat($date) . '-';
        $code .= leadingZeros($count+1, $strType = 's', $padChar = 0, $padLength = 3);

        return $code;
    }

    public function hasPermission($blotter)
    {
        $user = Auth::user();
        $account = $user->account;

        if($account->account_type_id == 2):

            $barangay = $user->barangay();

            if($blotter->barangay_profile_id != $barangay->id):

                return abort(403, 'Forbidden: You have no permission to access this case.');

            endif;

        endif;
    }
}
?>