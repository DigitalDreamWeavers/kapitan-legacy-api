<?php

namespace App\Models;

use App\Models\Model;

use App\Observers\BarangayCaseObserver as Observer;

class BarangayCase extends Model
{
    use Observer;

    public $searchFields = [
        'caseNo' => ':case_no',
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
        'caseLevel' => ':case_level',
        'registeredDomain' => ':registered_domain'
    ];

    public $sortFields = [
        'caseFiled' => ':case_filed_date',
        'created' => ':created_at',
    ];

    public $rangeFields = [
        'caseFiled' => ':case_filed_date',
        'created' => ':created_at',
    ];

    public $caseStatuses = [
        1 => 'PENDING',
        2 => 'ON-GOING',
        3 => 'SETTLED',
        4 => 'DISMISSED',
        5 => 'FILED TO COURT'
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

    public function caseDocuments()
    {
        return $this->hasMany('App\Models\BarangayCaseDocument');
    }

    public function caseProceedings()
    {
        return $this->hasMany('App\Models\BarangayCaseProceeding');
    }

    public function caseSettlements()
    {
        return $this->hasMany('App\Models\BarangayCaseSettlement');
    }

    public function caseResidents()
    {
        return $this->hasMany('App\Models\ResidentCase');
    }

    public function attachments()
    {
        return $this->morphMany('App\Models\BarangayAttachment', 'module');
    }

    public function activities()
    {
        return $this->morphMany('App\Models\Activity', 'module');
    }

    public function mediatorCaseDocuments()
    {
        return $this->caseDocuments->where('case_level', 'MEDIATOR');
    }

    public function conciliatorCaseDocuments()
    {
        return $this->caseDocuments->where('case_level', 'CONCILIATOR');
    }

    public function pangkatCaseDocuments()
    {
        return $this->caseDocuments->where('case_level', 'PANGKAT');
    }

    public function cfaCaseDocuments()
    {
        return $this->caseDocuments->where('case_level', 'CFA');
    }

    public function caseTitle($format = 'FN MI LN')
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

    public function caseNo($format = 'PREFIX-PROV-DATE-NO')
    {
        $caseNo = $this->case_no;

        if($format == 'PREFIX-NO'):

            $arrCaseNo = explode('-', $caseNo);

            if(count($arrCaseNo) == 4):
                $caseNo = $arrCaseNo[0] . '-' . $arrCaseNo[3];
            else:
                $caseNo = $arrCaseNo[0] . '-' . $arrCaseNo[count($arrCaseNo)-1];
            endif;

        elseif($format == 'PREFIX-DATE-NO'):

            $arrCaseNo = explode('-', $caseNo);

            if(count($arrCaseNo) == 4):
                $caseNo = $arrCaseNo[0] . '-' . $arrCaseNo[2] . '-' . $arrCaseNo[3];
            else:
                $caseNo = $arrCaseNo[0] . '-' . $arrCaseNo[count($arrCaseNo)-2] . '-' . $arrCaseNo[count($arrCaseNo)-1];
            endif;

        endif;

        return $caseNo;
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
            'case_title' => $this->caseTitle('LN, F. M.'),
            'complainant' => $this->complainant_type == 1
                ? $this->complainantFullName('LN, FN M.')
                : $this->complainant_group_name,
            'respondent' => $this->respondent_type == 1
                ? $this->respondentFullName('LN, FN M.')
                : $this->respondent_group_name,
            'case_no' => $this->caseNo('PREFIX-DATE-NO'),
            'case_filed_date' => $this->case_filed_date,
            'case_type' => $this->case_type,
            'case_level' => $this->case_level,
            'nature_of_case' => $this->nature_of_case,
            'case_status' => $this->case_status,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        if(request()->has('cases-related')):
            $arr['barangay'] = $this->profile->toArrayCasesRelated();
            $arr['pangkat_chairman'] = $this->pangkat_chairman;
            $arr['pangkat_secretary'] = $this->pangkat_secretary;
            $arr['pangkat_member'] = $this->pangkat_member;
            $arr['registered_domain'] = [
                'id' => $this->registered_domain,
                'name' => $this->registeredDomainOptions[$this->registered_domain],
            ];
        endif;
        
        return $arr;
    }

    public function toArrayCasesRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'case_title' => $this->caseTitle('LN, F. M.'),
            'complainant' => $this->complainant_type == 1
                ? $this->complainantFullName('LN, FN M.')
                : $this->complainant_group_name,
            'respondent' => $this->respondent_type == 1
                ? $this->respondentFullName('LN, FN M.')
                : $this->respondent_group_name,
            'case_no' => $this->caseNo('PREFIX-DATE-NO'),
            'case_filed_date' => $this->case_filed_date,
            'case_type' => $this->case_type,
            'case_level' => $this->case_level,
            'nature_of_case' => $this->nature_of_case,
            'case_status' => $this->case_status,
            'action_taken' => $this->action_taken,
            'status_of_compliance' => $this->status_of_compliance,
            'remarks' => $this->remarks,
            'initial_confrontation_date' => $this->initial_confrontation_date,
            'settlement_or_award_date' => $this->settlement_or_award_date,
            'execution_of_settlement_or_award_date' => $this->execution_of_settlement_or_award_date,
            // 'nature_of_case' => $this->nature_of_case,
            'main_point_of_agreement' => $this->main_point_of_agreement,
            'summary_of_proceedings' => $this->summary_of_proceedings,
            'amicable_settlement' => $this->amicable_settlement,
            'pangkat_chairman' => $this->pangkat_chairman,
            'pangkat_secretary' => $this->pangkat_secretary,
            'pangkat_member' => $this->pangkat_member,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString(),
            'barangay' => $this->profile->toArrayCasesRelated(),
            'registered_domain' => [
                'id' => $this->registered_domain,
                'name' => $this->registeredDomainOptions[$this->registered_domain]
            ],
        ];
    }

    public function toArrayEdit()
    {
        return [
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
            'case_no' => $this->caseNo('PREFIX-DATE-NO'),
            'case_filed_date' => $this->case_filed_date,
            'case_type' => $this->case_type,
            'case_level' => $this->case_level,
            'nature_of_case' => $this->nature_of_case,
            'case_status' => $this->case_status,
            'action_taken' => $this->action_taken,
            'status_of_compliance' => $this->status_of_compliance,
            'remarks' => $this->remarks,
            'initial_confrontation_date' => $this->initial_confrontation_date,
            'settlement_or_award_date' => $this->settlement_or_award_date,
            'execution_of_settlement_or_award_date' => $this->execution_of_settlement_or_award_date,
            'main_point_of_agreement' => $this->main_point_of_agreement,
            'summary_of_proceedings' => $this->summary_of_proceedings,
            'amicable_settlement' => $this->amicable_settlement,
            'punong_barangay_name' => $this->punong_barangay_name,
            'punong_barangay_position' => $this->punong_barangay_position,
            'barangay_secretary_name' => $this->barangay_secretary_name,
            'barangay_secretary_position' => $this->barangay_secretary_position,
            'lupon_chairman_name' => $this->lupon_chairman_name,
            'lupon_chairman_position' => $this->lupon_chairman_position,
            'lupon_secretary_name' => $this->lupon_secretary_name,
            'lupon_secretary_position' => $this->lupon_secretary_position,
            'pangkat_chairman_name' => $this->pangkat_chairman_name,
            'pangkat_chairman_position' => $this->pangkat_chairman_position,
            'pangkat_secretary_name' => $this->pangkat_secretary_name,
            'pangkat_secretary_position' => $this->pangkat_secretary_position,
            'pangkat_member_name' => $this->pangkat_member_name,
            'pangkat_member_position' => $this->pangkat_member_position,
            'warrant_officer_name' => $this->warrant_officer_name,
            'warrant_officer_position' => $this->warrant_officer_position,
            'barangay' => $this->profile
        ];
    }

    public function toArrayResidentCasesRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'case_no' => $this->caseNo('PREFIX-DATE-NO'),
            'case_type' => $this->case_type,
            'nature_of_case' => $this->nature_of_case,
            'case_filed_date' => $this->case_filed_date
        ];
    }

    public function toArrayCaseForDocumentRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'case_title' => $this->caseTitle('LN, F. M.'),
            'complainant' => $this->complainant_type == 1
                ? $this->complainantFullName('LN, FN M.')
                : $this->complainant_group_name,
            'respondent' => $this->respondent_type == 1
                ? $this->respondentFullName('LN, FN M.')
                : $this->respondent_group_name,
            'case_no' => $this->caseNo('PREFIX-DATE-NO'),
            'case_filed_date' => $this->case_filed_date,
            'case_type' => $this->case_type,
            'case_level' => $this->case_level,
            'nature_of_case' => $this->nature_of_case,
            'punong_barangay_name' => $this->punong_barangay_name,
            'punong_barangay_position' => $this->punong_barangay_position,
            'barangay_secretary_name' => $this->barangay_secretary_name,
            'barangay_secretary_position' => $this->barangay_secretary_position,
            'lupon_chairman_name' => $this->lupon_chairman_name,
            'lupon_chairman_position' => $this->lupon_chairman_position,
            'lupon_secretary_name' => $this->lupon_secretary_name,
            'lupon_secretary_position' => $this->lupon_secretary_position,
            'pangkat_chairman_name' => $this->pangkat_chairman_name,
            'pangkat_chairman_position' => $this->pangkat_chairman_position,
            'pangkat_secretary_name' => $this->pangkat_secretary_name,
            'pangkat_secretary_position' => $this->pangkat_secretary_position,
            'pangkat_member_name' => $this->pangkat_member_name,
            'pangkat_member_position' => $this->pangkat_member_position,
            'warrant_officer_name' => $this->warrant_officer_name,
            'warrant_officer_position' => $this->warrant_officer_position,
            'barangay' => $this->profile->toArrayCasesRelated(),
        ];
    }
}
