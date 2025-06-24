<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\BarangayCase;
use App\Models\Slug;
use App\Models\Resident;

use App\Http\Repositories\Base\SlugRepository;
use App\Http\Repositories\Base\ResidentRepository;
use App\Http\Repositories\Base\ResidentCaseRepository;

class BarangayCaseRepository
{
    public function __construct()
    {
        $this->slugRepository = new SlugRepository;
        $this->residentRepository = new ResidentRepository;
        $this->residentCaseRepository = new ResidentCaseRepository;
    }

    public function store($data)
    {
        $barangaySlug = Slug::findCodeOrDie($data['barangayCode']);
        $barangay = $barangaySlug->slug;

        $model = new BarangayCase;
        $model->code = self::generateCode($data['case_filed_date'], $barangay);
        $model->case_no = self::generateCaseNo($data['case_filed_date'], $barangay);
        $model->case_filed_date = $data['case_filed_date'];
        $model->case_type = strtoupper($data['case_type']);
        $model->case_level = strtoupper($data['case_level']);
        $model->nature_of_case = strtoupper($data['nature_of_case']);
        $model->case_status = $data['case_status'];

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

        $model->punong_barangay_name = $data['punong_barangay_name']
            ? $data['punong_barangay_name']
            : 'HON.';
        $model->punong_barangay_position = $data['punong_barangay_position']
            ? $data['punong_barangay_position']
            : 'PUNONG BARANGAY';
        $model->barangay_secretary_name = $data['barangay_secretary_name']
            ? $data['barangay_secretary_name']
            : 'MR./MS.';
        $model->barangay_secretary_position = $data['barangay_secretary_position']
            ? $data['barangay_secretary_position']
            : 'BARANGAY SECRETARY';
        $model->lupon_chairman_name = $data['lupon_chairman_name']
            ? $data['lupon_chairman_name']
            : 'HON.';
        $model->lupon_chairman_position = $data['lupon_chairman_position']
            ? $data['lupon_chairman_position']
            : 'LUPON CHAIRMAN';
        $model->lupon_secretary_name = $data['lupon_secretary_name']
            ? $data['lupon_secretary_name']
            : 'MR./MS.';
        $model->lupon_secretary_position = $data['lupon_secretary_position']
            ? $data['lupon_secretary_position']
            : 'LUPON SECRETARY';
        $model->pangkat_chairman_name = $data['pangkat_chairman_name']
            ? $data['pangkat_chairman_name']
            : 'MR./MS.';
        $model->pangkat_chairman_position = $data['pangkat_chairman_position']
            ? $data['pangkat_chairman_position']
            : 'PANGKAT CHAIRMAN';
        $model->pangkat_secretary_name = $data['pangkat_secretary_name']
            ? $data['pangkat_secretary_name']
            : 'MR./MS.';
        $model->pangkat_secretary_position = $data['pangkat_secretary_position']
            ? $data['pangkat_secretary_position']
            : 'PANGKAT SECRETARY';
        $model->pangkat_member_name = $data['pangkat_member_name']
            ? $data['pangkat_member_name']
            : 'MR./MS.';
        $model->pangkat_member_position = $data['pangkat_member_position']
            ? $data['pangkat_member_position']
            : 'PANGKAT MEMBER';
        $model->warrant_officer_name = $data['warrant_officer_name']
            ? $data['warrant_officer_name']
            : 'MR./MS.';
        $model->warrant_officer_position = $data['warrant_officer_position']
            ? $data['warrant_officer_position']
            : 'WARRANT OFFICER';

        $model->registered_domain = $data['registered_domain'] ?: 1;

        $model->action_taken = null;
        $model->status_of_compliance = null;
        $model->remarks = null;
        $model->initial_confrontation_date = null;
        $model->settlement_or_award_date = null;
        $model->execution_of_settlement_or_award_date = null;
        // $model->nature_of_case = null;
        $model->main_point_of_agreement = null;
        $model->summary_of_proceedings = null;
        $model->amicable_settlement = null;
        $model->pangkat_chairman = null;
        $model->pangkat_secretary = null;
        $model->pangkat_member = null;
        $model->created_by = Auth::id() ?: 1;
        $model->save();

        $model->slug()->save(
            $this->slugRepository->new(
                $model->caseTitle() . ' Barangay Case'
            )
        );

        return $model;
    }

    public function new($data, $barangay)
    {
        return new BarangayCase([
            'code' => self::generateCode($data['case_filed_date'], $barangay),
            'case_no' => self::generateCaseNo($data['case_filed_date'], $barangay),
            'case_filed_date' => $data['case_filed_date'],
            'case_type' => strtoupper($data['case_type']),
            'case_level' => strtoupper($data['case_level']),
            'nature_of_case' => strtoupper($data['nature_of_case']),
            'case_status' => 1,
            'complainant_type' => $data['complainant_type'],
            'complainant_group_name' => $data['complainant_type'] == 2
                ? strtoupper($data['complainant_group_name'])
                : null,
            'complainant_first_name' => $data['complainant_type'] == 1
                ? strtoupper($data['complainant_first_name'])
                : null,
            'complainant_middle_name' => $data['complainant_middle_name']
                ? strtoupper($data['complainant_middle_name'])
                : null,
            'complainant_last_name' => $data['complainant_type'] == 1
                ? strtoupper($data['complainant_last_name'])
                : null,
            'complainant_address' => $data['complainant_address']
                ? strtoupper($data['complainant_address'])
                : null,
            'complainant_mobile_no' => $data['complainant_mobile_no']
                ? $data['complainant_mobile_no']
                : null,
            'respondent_type' => $data['respondent_type'],
            'respondent_group_name' => $data['respondent_type'] == 2
                ? strtoupper($data['respondent_group_name'])
                : null,
            'respondent_first_name' => $data['respondent_first_name']
                ? strtoupper($data['respondent_first_name'])
                : null,
            'respondent_middle_name' => $data['respondent_middle_name']
                ? strtoupper($data['respondent_middle_name'])
                : null,
            'respondent_last_name' => $data['respondent_last_name']
                ? strtoupper($data['respondent_last_name'])
                : null,
            'respondent_address' => $data['respondent_address']
                ? strtoupper($data['respondent_address'])
                : null,
            'respondent_mobile_no' => $data['respondent_mobile_no']
                ? $data['respondent_mobile_no']
                : null,

            'punong_barangay_name' => $data['punong_barangay_name']
                ? $data['punong_barangay_name']
                : 'HON.',
            'punong_barangay_position' => $data['punong_barangay_position']
                ? $data['punong_barangay_position']
                : 'PUNONG BARANGAY',
            'barangay_secretary_name' => $data['barangay_secretary_name']
                ? $data['barangay_secretary_name']
                : 'MR./MS.',
            'barangay_secretary_position' => $data['barangay_secretary_position']
                ? $data['barangay_secretary_position']
                : 'BARANGAY SECRETARY',
            'lupon_chairman_name' => $data['lupon_chairman_name']
                ? $data['lupon_chairman_name']
                : 'HON.',
            'lupon_chairman_position' => $data['lupon_chairman_position']
                ? $data['lupon_chairman_position']
                : 'LUPON CHAIRMAN',
            'lupon_secretary_name' => $data['lupon_secretary_name']
                ? $data['lupon_secretary_name']
                : 'MR./MS.',
            'lupon_secretary_position' => $data['lupon_secretary_position']
                ? $data['lupon_secretary_position']
                : 'LUPON SECRETARY',
            'pangkat_chairman_name' => $data['pangkat_chairman_name']
                ? $data['pangkat_chairman_name']
                : 'MR./MS.',
            'pangkat_chairman_position' => $data['pangkat_chairman_position']
                ? $data['pangkat_chairman_position']
                : 'PANGKAT CHAIRMAN',
            'pangkat_secretary_name' => $data['pangkat_secretary_name']
                ? $data['pangkat_secretary_name']
                : 'MR./MS.',
            'pangkat_secretary_position' => $data['pangkat_secretary_position']
                ? $data['pangkat_secretary_position']
                : 'PANGKAT SECRETARY',
            'pangkat_member_name' => $data['pangkat_member_name']
                ? $data['pangkat_member_name']
                : 'MR./MS.',
            'pangkat_member_position' => $data['pangkat_member_position']
                ? $data['pangkat_member_position']
                : 'PANGKAT MEMBER',
            'warrant_officer_name' => $data['warrant_officer_name']
                ? $data['warrant_officer_name']
                : 'MR./MS.',
            'warrant_officer_position' => $data['warrant_officer_position']
                ? $data['warrant_officer_position']
                : 'WARRANT OFFICER',

            'action_taken' => null,
            'status_of_compliance' => null,
            'remarks' => null,
            'initial_confrontation_date' => null,
            'settlement_or_award_date' => null,
            'execution_of_settlement_or_award_date' => null,
            // 'nature_of_case' => null,
            'main_point_of_agreement' => null,
            'summary_of_proceedings' => null,
            'amicable_settlement' => null,
            'pangkat_chairman' => null,
            'pangkat_secretary' => null,
            'pangkat_member' => null,

            'registered_domain' => $data['registered_domain'] ?: 1,
            'created_by' => Auth::id() ?: 1
        ]);
    }

    public function refreshSummaryOfProceedings($case)
    {
        $proceedings = $case->caseProceedings()->orderBy('scheduled_date', 'desc')->orderBy('created_at', 'desc')->get();

        $summary = '';

        foreach($proceedings as $proceeding):

            $summary .= 'PROCEEDING #' . $proceeding->proceeding_no . PHP_EOL;
            $summary .= '(' . $proceeding->case_level . ') ' . (new \Carbon\Carbon($proceeding->scheduled_date))->format('M d, Y') . ' ' .  (new \Carbon\Carbon($proceeding->scheduled_time))->format('H:iA') . PHP_EOL . PHP_EOL;
            $summary .= $proceeding->proceedings . PHP_EOL . PHP_EOL;

        endforeach;

        $case->update([
            'summary_of_proceedings' => $summary,
            'updated_by' => Auth::id() ?: 1
        ]);
    }

    public function updateComplainantsCaseCount($case)
    {
        $barangayId = $case->profile->barangay_id;

        if ($case->complainant_type == 1):
            $complainantFirstName = $case->complainant_first_name;
            $complainantMiddleName = $case->complainant_middle_name;
            $complainantLastName = $case->complainant_last_name;

            $complainants = Resident::where(function($q) use ($complainantFirstName, $complainantMiddleName, $complainantLastName, $barangayId)
            {
                $q->where('barangay_id', $barangayId)
                    ->where('first_name', $complainantFirstName)
                    ->where('last_name', $complainantLastName);
                
                if($complainantMiddleName):
                    $q->where('middle_name', $complainantMiddleName);
                endif;
            })
            ->get();

            foreach($complainants as $complainant):

                $checkComplainant = $complainant->cases()->where('barangay_case_id', $case->id)->where('role', 1)->first();

                if(!$checkComplainant):
                    $complainant->cases()->save(
                        $this->residentCaseRepository->new([
                            'barangay_case_id' => $case->id,
                            'role' => 1
                        ])
                    );

                    $this->residentRepository->updateBarangayCaseCount($complainant);
                endif;

            endforeach;
        endif;
    }

    public function updateRespondentsCaseCount($case)
    {
        $barangayId = $case->profile->barangay_id;

        if ($case->respondent_type == 1):
            $respondentFirstName = $case->respondent_first_name;
            $respondentMiddleName = $case->respondent_middle_name;
            $respondentLastName = $case->respondent_last_name;

            $respondents = Resident::where(function($q) use ($respondentFirstName, $respondentMiddleName, $respondentLastName, $barangayId)
            {
                $q->where('barangay_id', $barangayId)
                    ->where('first_name', $respondentFirstName)
                    ->where('last_name', $respondentLastName);
                
                if($respondentMiddleName):
                    $q->where('middle_name', $respondentMiddleName);
                endif;
            })
            ->get();

            foreach($respondents as $respondent):

                $checkingRespondent = $respondent->cases()->where('barangay_case_id', $case->id)->where('role', 2)->first();

                if(!$checkingRespondent):
                    $respondent->cases()->save(
                        $this->residentCaseRepository->new([
                            'barangay_case_id' => $case->id,
                            'role' => 2
                        ])
                    );

                    $this->residentRepository->updateBarangayCaseCount($respondent);
                endif;

            endforeach;
        endif;
    }

    public function generateCode($date, $barangay)
    {
        $count = $barangay->cases()->where('case_filed_date', $date)->count();

        $psgcCode = $barangay->barangay->psgc_code;

        $code = 'CASE-' . $psgcCode . '-';
        $code .= customDateFormat($date) . '-';
        $code .= leadingZeros($count+1, $strType = 's', $padChar = 0, $padLength = 3);

        return $code;
    }

    public function generateCaseNo($date, $barangay)
    {
        $caseSetting = $barangay->caseSetting;
        $casePrefix = $caseSetting ? $caseSetting->case_prefix : 'CASE';

        $psgcCode = $barangay->barangay->psgc_code;

        $case = $barangay->cases()->whereYear('case_filed_date', $date)->latest()->first();

        $code = $casePrefix . '-' . $psgcCode . '-';
        $code .= customDateFormat($date) . '-';
        $code .= self::formCaseNo($case);

        return $code;
    }

    public function updateCaseNo($date, $caseNo)
    {
        $arrCaseNo = explode('-', $caseNo);

        return $arrCaseNo[0].'-'.$arrCaseNo[1].'-'.customDateFormat($date).'-'.$arrCaseNo[3];
    }

    public function formCaseNo($case) 
    {
        if (!$case) return leadingZeros(1, $strType = 's', $padChar = 0, $padLength = 3);

        $caseNo = $case->case_no;

        $arrCaseNo = explode('-', $caseNo);

        $currentCaseNo = (int) $arrCaseNo[3];

        return leadingZeros($currentCaseNo+1, $strType = 's', $padChar = 0, $padLength = 3);
    }

    public function hasPermission($case)
    {
        $user = Auth::user();
        $account = $user->account;

        if($account->account_type_id == 2):

            $barangay = $user->barangay();

            if($case->barangay_profile_id != $barangay->id):

                return abort(403, 'Forbidden: You have no permission to access this case.');

            endif;

        endif;
    }

    public function isRelatedProceeding($case, $id)
    {
        $checking = $case->caseProceedings()->where('id', $id)->first();

        if (!$checking) return abort(404, 'Case proceeding is not related to the case.');

        return $checking;
    }

    public function isRelatedSettlement($case, $id)
    {
        $checking = $case->caseSettlements()->where('id', $id)->first();

        if (!$checking) return abort(404, 'Case settlement is not related to the case.');

        return $checking;
    }

    public function hasCaseDocumentRelated($case, $id)
    {
        $caseDocument = $case->caseDocuments()->where('id', $id)->first();

        if(!$caseDocument)
            return abort(404, 'Case document is not related to the case.');

        return $caseDocument;
    }
}
?>