<?php

namespace App\Models;

use App\Models\Model;

use App\Observers\BarangayBlotterObserver as Observer;

class BarangayBlotter extends Model
{
    use Observer;

    public $searchFields = [
        'blotterNo' => ':blotter_no',
        'complainantLastName' => ':complainant_last_name',
        'complainantFirstName' => ':complainant_first_name',
        'complainantGroupName' => ':complainant_group_name',
        'respondentLastName' => ':respondent_last_name',
        'respondentFirstName' => ':respondent_first_name',
        'respondentGroupName' => ':respondent_group_name',
    ];

    public $filterFields = [
        'brgyCode' => 'slug:barangay_profile_id',
        'brgyId' => ':barangay_profile_id',
        'registeredDomain' => ':registered_domain',
    ];

    public $sortFields = [
        'blotterDate' => ':blotter_date',
        'created' => ':created_at',
    ];

    public $rangeFields = [
        'blotterDate' => ':blotter_date',
        'created' => ':created_at',
    ];

    public $blotterStatuses = [
        1 => 'PENDING',
        2 => 'ON-GOING',
        3 => 'SETTLED',
        4 => 'DISMISSED',
        5 => 'FILED TO CASE'
    ];

    public $complainantTypes = [
        1 => 'INDIVIDUAL',
        2 => 'GROUP'
    ];

    public $respondentTypes = [
        1 => 'INDIVIDUAL',
        2 => 'GROUP'
    ];

    public $registeredDomainOptions = [
        1 => 'KAPITAN.PH',
        2 => 'KABATAAN.PH'
    ];

    public function slug()
    {
        return $this->morphOne('App\Models\Slug', 'slug');
    }

    public function profile()
    {
        return $this->belongsTo('App\Models\BarangayProfile', 'barangay_profile_id');
    }

    public function attachments()
    {
        return $this->morphMany('App\Models\BarangayAttachment', 'module');
    }

    public function activities()
    {
        return $this->morphMany('App\Models\Activity', 'module');
    }

    public function blotterTitle($format = 'FN MI LN')
    {
        $title = $this->complainant_type == 1
            ? $this->complainantFullName($format)
            : $this->complainant_group_name;
        $title .= ' vs ';
        $title .= $this->respondent_type == 1
            ? $this->respondentFullName($format)
            : $this->respondent_group_name;

        return $title;
    }

    public function complainantFullName($format = 'LN, FN MI')
    {
        $fullName = '';

        switch($format):

            case 'LN, F. M.':

                $fullName = strtoupper($this->complainant_last_name) . ', ';
                $fullName .= strtoupper($this->complainant_first_name[0]) . '.';
                $fullName .= $this->complainant_middle_name
                    ? ' ' . strtoupper($this->complainant_middle_name[0]) . '.'
                    : '';

                break;

            case 'FN MI LN':

                $fullName = strtoupper($this->complainant_first_name) . ' ';
                $fullName .= $this->complainant_middle_name
                    ? strtoupper($this->complainant_middle_name[0]) . '. '
                    : '';
                $fullName .= strtoupper($this->complainant_last_name);

                break;

            case 'FN MN LN':

                $fullName = strtoupper($this->complainant_first_name) . ' ';
                $fullName .= $this->complainant_middle_name
                    ? strtoupper($this->complainant_middle_name) . ' '
                    : '';
                $fullName .= strtoupper($this->complainant_last_name);

                break;

            case 'LN, FN MN':

                $fullName = strtoupper($this->complainant_last_name) . ', ';
                $fullName .= strtoupper($this->complainant_first_name);
                $fullName .= $this->complainant_middle_name
                    ? ' ' . strtoupper($this->complainant_middle_name)
                    : '';

                break;

            case 'LN, FN MI':

                $fullName = strtoupper($this->complainant_last_name) . ', ';
                $fullName .= strtoupper($this->complainant_first_name);
                $fullName .= $this->complainant_middle_name
                    ? ' ' . strtoupper($this->complainant_middle_name[0]) . '.'
                    : '';

                break;

            default:
            
                $fullName = strtoupper($this->complainant_last_name) . ', ';
                $fullName .= strtoupper($this->complainant_first_name);
                $fullName .= $this->complainant_middle_name
                    ? ' ' . strtoupper($this->complainant_middle_name)
                    : '';
                break;

        endswitch;
        
        return $fullName;
    }

    public function respondentFullName($format = 'LN, FN MI')
    {
        $fullName = '';

        switch($format):

            case 'LN, F. M.':

                $fullName = strtoupper($this->respondent_last_name) . ', ';
                $fullName .= strtoupper($this->respondent_first_name[0]) . '.';
                $fullName .= $this->respondent_middle_name
                    ? ' ' . strtoupper($this->respondent_middle_name[0]) . '.'
                    : '';

                break;

            case 'FN MI LN':

                $fullName = strtoupper($this->respondent_first_name) . ' ';
                $fullName .= $this->respondent_middle_name
                    ? strtoupper($this->respondent_middle_name[0]) . '. '
                    : '';
                $fullName .= strtoupper($this->respondent_last_name);

                break;

            case 'FN MN LN':

                $fullName = strtoupper($this->respondent_first_name) . ' ';
                $fullName .= $this->respondent_middle_name
                    ? strtoupper($this->respondent_middle_name) . ' '
                    : '';
                $fullName .= strtoupper($this->respondent_last_name);

                break;

            case 'LN, FN MN':

                $fullName = strtoupper($this->respondent_last_name) . ', ';
                $fullName .= strtoupper($this->respondent_first_name);
                $fullName .= $this->respondent_middle_name
                    ? ' ' . strtoupper($this->respondent_middle_name)
                    : '';

                break;

            case 'LN, FN MI':

                $fullName = strtoupper($this->respondent_last_name) . ', ';
                $fullName .= strtoupper($this->respondent_first_name);
                $fullName .= $this->respondent_middle_name
                    ? ' ' . strtoupper($this->respondent_middle_name[0]) . '.'
                    : '';

                break;

            default:

                $fullName = strtoupper($this->respondent_last_name) . ', ';
                $fullName .= strtoupper($this->respondent_first_name);
                $fullName .= $this->respondent_middle_name
                    ? ' ' . strtoupper($this->respondent_middle_name)
                    : '';

                break;

        endswitch;
        
        return $fullName;
    }

    public function toArray()
    {
        $arr = [
            'slug' => $this->slug,
            'code' => $this->code,
            'blotter_title' => $this->blotterTitle('LN, F. M'),
            'complainant' => $this->complainant_type == 1
                ? $this->complainantFullName('LN, FN M.')
                : $this->complainant_group_name,
            'respondent' => $this->respondent_type == 1
                ? $this->respondentFullName('LN, FN M.')
                : $this->respondent_group_name,
            'blotter_no' => $this->blotter_no,
            'blotter_date' => $this->blotter_date,
            'incident_type' => $this->incident_type,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        if(request()->has('blotters-related')):
            $arr['barangay'] = $this->profile->toArrayBlottersRelated();
            $arr['registered_domain'] = [
                'id' => $this->registered_domain,
                'name' => $this->registeredDomainOptions[$this->registered_domain],
            ];
        endif;
        
        return $arr;
    }

    public function toArrayEdit()
    {
        return [
            'blotter_no' => $this->blotter_no,
            'blotter_date' => $this->blotter_date,
            'blotter_status' => $this->blotter_status,
            'complainant_type' => $this->complainant_type,
            'complainant_first_name' => $this->complainant_first_name,
            'complainant_middle_name' => $this->complainant_middle_name,
            'complainant_last_name' => $this->complainant_last_name,
            'complainant_group_name' => $this->complainant_group_name,
            'complainant_address' => $this->complainant_address,
            'complainant_mobile_no' => $this->complainant_mobile_no,
            'respondent_type' => $this->respondent_type,
            'respondent_first_name' => $this->respondent_first_name,
            'respondent_middle_name' => $this->respondent_middle_name,
            'respondent_last_name' => $this->respondent_last_name,
            'respondent_group_name' => $this->respondent_group_name,
            'respondent_address' => $this->respondent_address,
            'respondent_mobile_no' => $this->respondent_mobile_no,
            'incident_type' => $this->incident_type,
            'incident_place' => $this->incident_place,
            'incident_date' => $this->incident_date,
            'incident_time' => (new \Carbon\Carbon($this->incident_time))->format('H:i'),
            'incident_narrative' => $this->incident_narrative,
            'incident_resolution' => $this->incident_resolution,
            'remarks' => $this->remarks,
        ];
    }

    public function toArrayBlottersRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'blotter_title' => $this->blotterTitle('LN, F. M'),
            'complainant' => $this->complainant_type == 1
                ? $this->complainantFullName('LN, FN M.')
                : $this->complainant_group_name,
            'respondent' => $this->respondent_type == 1
                ? $this->respondentFullName('LN, FN M.')
                : $this->respondent_group_name,
            'blotter_no' => $this->blotter_no,
            'blotter_date' => $this->blotter_date,
            'blotter_status' => [
                'id' => $this->blotter_status,
                'name' => $this->blotterStatuses[$this->blotter_status]
            ],
            'incident_type' => $this->incident_type,
            'incident_place' => $this->incident_place,
            'incident_date' => $this->incident_date,
            'incident_time' => $this->incident_time,
            'incident_narrative' => $this->incident_narrative,
            'incident_resolution' => $this->incident_resolution,
            'remarks' => $this->remarks,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString(),
            'barangay' => $this->profile->toArrayBlottersRelated(),
            'registered_domain' => [
                'id' => $this->registered_domain,
                'name' => $this->registeredDomainOptions[$this->registered_domain]
            ],
        ];
    }
}
