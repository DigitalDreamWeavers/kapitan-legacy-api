<?php

namespace App\Http\Repositories\App;

use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\BarangayCase;
use App\Models\BarangayCaseDocument;
use App\Models\BarangayCaseProceeding;
use App\Models\BarangayCaseSettlement;

use App\Http\Repositories\Base\SlugRepository;
use App\Http\Repositories\Base\PDFRepository;
use App\Http\Repositories\Base\BarangayProfileRepository;
use App\Http\Repositories\Base\BarangayCaseRepository;
use App\Http\Repositories\Base\BarangayCaseSettingRepository;
use App\Http\Repositories\Base\BarangayCaseDocumentRepository;
use App\Http\Repositories\Base\BarangayCaseProceedingRepository;
use App\Http\Repositories\Base\BarangayCaseSettlementRepository;

class CaseRepository
{
    public function __construct()
    {
        $this->slugRepository = new SlugRepository;
        $this->pdfRepository = new PDFRepository;
        $this->caseRepository = new BarangayCaseRepository;
        $this->caseSettingRepository = new BarangayCaseSettingRepository;
        $this->caseDocumentRepository = new BarangayCaseDocumentRepository;
        $this->caseProceedingRepository = new BarangayCaseProceedingRepository;
        $this->caseSettlementRepository = new BarangayCaseSettlementRepository;
        $this->profileRepository = new BarangayProfileRepository;
    }

    public function store($request)
    {
        $barangaySlug = Slug::findCodeOrDie($request->input('barangayCode'));
        $barangay = $barangaySlug->slug;

        $newCase = $barangay->cases()->save(
            $this->caseRepository->new($request, $barangay)
        );

        $newCase->slug()->save(
            $this->slugRepository->new(
                $newCase->caseTitle() . ' Barangay Case'
            )
        );

        $this->caseRepository->updateComplainantsCaseCount($newCase);

        $this->caseRepository->updateRespondentsCaseCount($newCase);

        return $newCase;
    }

    public function show($request, $code)
    {
        $model = Slug::findCodeOrDie($code);
        
        $case = $model->slug;

        $this->caseRepository->hasPermission($case);

        return $case->toArrayCasesRelated();
    }

    public function edit($request, $code)
    {
        $model = Slug::findCodeOrDie($code);
        
        $case = $model->slug;

        $this->caseRepository->hasPermission($case);

        return $case->toArrayEdit();
    }

    public function showContact($request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        $case = $model->slug;

        $this->caseRepository->hasPermission($case);

        return [
            'complainant_name' => $case->complainant_type == 1
                ? $case->complainantFullName('FN MN LN')
                : $case->complainant_group_name,
            'complainant_mobile_number' => $case->complainant_mobile_no,
            'respondent_name' => $case->respondent_type == 1
                ? $case->respondentFullName('FN MN LN')
                : $case->respondent_group_name,
            'respondent_mobile_number' => $case->respondent_mobile_no,
        ];
    }

    public function update($request, $code)
    {
        $model = Slug::findCodeOrDie($code);
        
        $case = $model->slug;

        $this->caseRepository->hasPermission($case);

        $currentCaseFiledDate = $case->case_filed_date;

        $case->update([
            'case_filed_date' => $request->input('case_filed_date'),
            'case_type' => $request->input('case_type'),
            'case_level' => $request->input('case_level'),
            'nature_of_case' => $request->input('nature_of_case'),
            'complainant_type' => $request->input('complainant_type'),
            'complainant_group_name' => $request->input('complainant_type') == 2
                ? strtoupper($request->input('complainant_group_name'))
                : null,
            'complainant_first_name' => strtoupper($request->input('complainant_first_name')),
            'complainant_middle_name' => $request->input('complainant_middle_name')
                ? strtoupper($request->input('complainant_middle_name'))
                : null,
            'complainant_last_name' => strtoupper($request->input('complainant_last_name')),
            'complainant_address' => strtoupper($request->input('complainant_address')),
            'complainant_mobile_no' => $request->input('complainant_mobile_no'),
            'respondent_type' => $request->input('respondent_type'),
            'respondent_group_name' => $request->input('respondent_type') == 2
                ? strtoupper($request->input('respondent_group_name'))
                : null,
            'respondent_first_name' => $request->input('respondent_first_name')
                ? strtoupper($request->input('respondent_first_name'))
                : null,
            'respondent_middle_name' => $request->input('respondent_middle_name')
                ? strtoupper($request->input('respondent_middle_name'))
                : null,
            'respondent_last_name' => $request->input('respondent_last_name')
                ? strtoupper($request->input('respondent_last_name'))
                : null,
            'respondent_address' => $request->input('respondent_address')
                ? strtoupper($request->input('respondent_address'))
                : null,
            'respondent_mobile_no' => $request->input('respondent_mobile_no')
                ? $request->input('respondent_mobile_no')
                : null,
            'action_taken' => $request->input('action_taken')
                ? strtoupper($request->input('action_taken'))
                : null,
            'status_of_compliance' => $request->input('status_of_compliance')
                ? strtoupper($request->input('status_of_compliance'))
                : null,
            'remarks' => $request->input('remarks')
                ? strtoupper($request->input('remarks'))
                : null,
            'initial_confrontation_date' => $request->input('initial_confrontation_date')
                ? $request->input('initial_confrontation_date')
                : null,
            'settlement_or_award_date' => $request->input('settlement_or_award_date')
                ? $request->input('settlement_or_award_date')
                : null,
            'execution_of_settlement_or_award_date' => $request->input('execution_of_settlement_or_award_date')
                ? $request->input('execution_of_settlement_or_award_date')
                : null,
            // 'nature_of_case' => $request->input('nature_of_case')
            //     ? strtoupper($request->input('nature_of_case'))
            //     : null,
            'main_point_of_agreement' => $request->input('main_point_of_agreement')
                ? $request->input('main_point_of_agreement')
                : null,
            'summary_of_proceedings' => $request->input('summary_of_proceedings')
                ? $request->input('summary_of_proceedings')
                : null,
            'amicable_settlement' => $request->input('amicable_settlement')
                ? $request->input('amicable_settlement')
                : null,
            'punong_barangay_name' => $request->input('punong_barangay_name')
                ? strtoupper($request->input('punong_barangay_name'))
                : 'HON.',
            'punong_barangay_position' => $request->input('punong_barangay_position')
                ? strtoupper($request->input('punong_barangay_position'))
                : 'PUNONG BARANGAY',
            'barangay_secretary_name' => $request->input('barangay_secretary_name')
                ? strtoupper($request->input('barangay_secretary_name'))
                : 'MR./MS.',
            'barangay_secretary_position' => $request->input('barangay_secretary_position')
                ? strtoupper($request->input('barangay_secretary_position'))
                : 'BARANGAY SECRETARY',
            'lupon_chairman_name' => $request->input('lupon_chairman_name')
                ? strtoupper($request->input('lupon_chairman_name'))
                : 'HON.',
            'lupon_chairman_position' => $request->input('lupon_chairman_position')
                ? strtoupper($request->input('lupon_chairman_position'))
                : 'LUPON CHAIRMAN',
            'lupon_secretary_name' => $request->input('lupon_secretary_name')
                ? strtoupper($request->input('lupon_secretary_name'))
                : 'MR./MS.',
            'lupon_secretary_position' => $request->input('lupon_secretary_position')
                ? strtoupper($request->input('lupon_secretary_position'))
                : 'LUPON SECRETARY',
            'pangkat_chairman_name' => $request->input('pangkat_chairman_name')
                ? strtoupper($request->input('pangkat_chairman_name'))
                : 'MR./MS.',
            'pangkat_chairman_position' => $request->input('pangkat_chairman_position')
                ? strtoupper($request->input('pangkat_chairman_position'))
                : 'PANGKAT CHAIRMAN',
            'pangkat_secretary_name' => $request->input('pangkat_secretary_name')
                ? strtoupper($request->input('pangkat_secretary_name'))
                : 'MR./MS.',
            'pangkat_secretary_position' => $request->input('pangkat_secretary_position')
                ? strtoupper($request->input('pangkat_secretary_position'))
                : 'PANGKAT SECRETARY',
            'pangkat_member_name' => $request->input('pangkat_member_name')
                ? strtoupper($request->input('pangkat_member_name'))
                : 'MR./MS.',
            'pangkat_member_position' => $request->input('pangkat_member_position')
                ? strtoupper($request->input('pangkat_member_position'))
                : 'PANGKAT MEMBER',
            'warrant_officer_name' => $request->input('warrant_officer_name')
                ? strtoupper($request->input('warrant_officer_name'))
                : 'MR./MS.',
            'warrant_officer_position' => $request->input('warrant_officer_position')
                ? strtoupper($request->input('warrant_officer_position'))
                : 'WARRANT OFFICER',
            'updated_by' => Auth::id(),
        ]);

        if ($currentCaseFiledDate != $request->input('case_filed_date')):
            $case->update([
                'case_no' => $this->caseRepository->updateCaseNo($request->input('case_filed_date'), $case->case_no),
                'updated_by' => Auth::id()
            ]);
        endif;

        return (BarangayCase::find($case->id))->toArrayCasesRelated();
    }

    public function updatePangkat($request, $code)
    {
        $model = Slug::findCodeOrDie($code);
        
        $case = $model->slug;

        $this->caseRepository->hasPermission($case);

        $case->update([
            'pangkat_chairman' => strtoupper($request->input('pangkat_chairman')),
            'pangkat_secretary' => strtoupper($request->input('pangkat_secretary')),
            'pangkat_member' => strtoupper($request->input('pangkat_member')),
            'updated_by' => Auth::id(),
        ]);

        return (BarangayCase::find($case->id))->toArrayCasesRelated();
    }

    public function manageMediator($request, $code)
    {
        $caseSlug = Slug::findCodeOrDie($code);
        $case = $caseSlug->slug;

        $barangay = $case->profile;
        $caseSetting = $barangay->caseSetting;

        $this->caseRepository->hasPermission($case);

        if(!$caseSetting) return abort(403, 'Forbidden: Barangay has no case setting yet.');

        $caseSettingDocuments = json_decode($caseSetting->mediator_documents);
        $caseSettingDocument = null;

        foreach($caseSettingDocuments as $document):

            if ($document->keyword == $request->input('keyword')):
                $caseSettingDocument = $document;
            endif;

        endforeach;

        if (!$caseSettingDocument) return abort(404, 'Case document not found.'); 

        $newCaseDocument = $case->caseDocuments()->save(
            $this->caseDocumentRepository->new([
                'case_level' => $case->case_level,
                'name' => $caseSettingDocument->name,
                'keyword' => $caseSettingDocument->keyword,
                'document' => $caseSettingDocument,
                'inputs' => $request->all(),
                'created_by' => Auth::id()
            ])
        );

        if ($request->input('keyword') == 'mediator_notice_to_constitution_of_pangkat'):
            $case->update([
                'conciliation_notice_for_constitution_of_pangkat_scheduled_date' => $request->input('scheduled_date'),
                'conciliation_notice_for_constitution_of_pangkat_scheduled_time' => $request->input('scheduled_time'),
                'updated_by' => Auth::id(),
            ]);
        endif;

        if ($request->input('keyword') == 'mediator_notice_to_chosen_pangkat_member'):
            $case->update([
                'conciliation_notice_to_chosen_pangkat_chairman' => $request->input('pangkat_chairman'),
                'conciliation_notice_to_chosen_pangkat_secretary' => $request->input('pangkat_secretary'),
                'conciliation_notice_to_chosen_pangkat_member' => $request->input('pangkat_member'),
                'updated_by' => Auth::id(),
            ]);
        endif;

        if ($request->input('keyword') == 'mediator_notice_of_hearing_conciliation'):
            $case->update([
                'conciliation_notice_of_hearing_scheduled_date' => $request->input('scheduled_date'),
                'conciliation_notice_of_hearing_scheduled_time' => $request->input('scheduled_time'),
                'updated_by' => Auth::id(),
            ]);
        endif;

        if ($request->input('keyword') == 'mediator_notice_of_hearing_subpoena'):
            $case->update([
                'conciliation_notice_of_hearing_subpoena_scheduled_date' => $request->input('scheduled_date'),
                'conciliation_notice_of_hearing_subpoena_scheduled_time' => $request->input('scheduled_time'),
                'conciliation_notice_of_hearing_subpoena_persons' => count($request->input('subpoenas'))
                    ? json_encode($request->input('subpoenas'))
                    : null,
                'updated_by' => Auth::id(),
            ]);
        endif;

        if ($request->input('keyword') == 'mediator_failure_to_appear_complainant'):
            $case->update([
                'conciliation_failure_to_appear_complainant_scheduled_date' => $request->input('scheduled_date'),
                'conciliation_failure_to_appear_complainant_scheduled_time' => $request->input('scheduled_time'),
                'updated_by' => Auth::id(),
            ]);
        endif;

        if ($request->input('keyword') == 'mediator_failure_to_appear_respondent'):
            $case->update([
                'conciliation_failure_to_appear_respondent_scheduled_date' => $request->input('scheduled_date'),
                'conciliation_failure_to_appear_respondent_scheduled_time' => $request->input('scheduled_time'),
                'updated_by' => Auth::id(),
            ]);
        endif;

        // ------------------
        if ($request->input('keyword') == 'mediator_concluding_amicable_settlement'):
            $case->update([
                'conciliation_concluding_amicable_settlement_scheduled_date' => $request->input('scheduled_date'),
                'conciliation_concluding_amicable_settlement_scheduled_time' => $request->input('scheduled_time'),
                'conciliation_concluding_amicable_settlement_statement' => $request->input('statement'),
                'updated_by' => Auth::id(),
            ]);
        endif;

        if ($request->input('keyword') == 'mediator_concluding_certification_to_bar_action'):
            $case->update([
                'conciliation_concluding_cba_last_hearing_date' => $request->input('last_hearing_date'),
                'updated_by' => Auth::id(),
            ]);
        endif;

        if ($request->input('keyword') == 'mediator_concluding_arbitration_award'):
            $case->update([
                'conciliation_concluding_arbitration_award_statement' => $request->input('statement'),
                'updated_by' => Auth::id(),
            ]);
        endif;

        if ($request->input('keyword') == 'mediator_concluding_repudiation'):
            $case->update([
                'conciliation_concluding_repudiation_scheduled_date' => $request->input('scheduled_date'),
                'conciliation_concluding_repudiation_scheduled_time' => $request->input('scheduled_time'),
                'conciliation_concluding_repudiation_fraud_statement' => $request->input('fraud_statement'),
                'conciliation_concluding_repudiation_violence_statement' => $request->input('violence_statement'),
                'conciliation_concluding_repudiation_intimidation_statement' => $request->input('intimidation_statement'),
                'updated_by' => Auth::id(),
            ]);
        endif;

        if ($request->input('keyword') == 'mediator_concluding_notice_of_execution'):
            $case->update([
                'conciliation_concluding_notice_of_execution_last_settlement_date' => $request->input('last_settlement_date'),
                'conciliation_concluding_notice_of_execution_obliged_party' => $request->input('obliged_party'),
                'conciliation_concluding_notice_of_execution_amount' => $request->input('amount'),
                'conciliation_concluding_notice_of_execution_statement' => $request->input('statement'),
                'updated_by' => Auth::id(),
            ]);
        endif;

        if ($request->input('keyword') == 'mediator_concluding_mfe_notice_of_hearing'):
            $case->update([
                'conciliation_concluding_mfe_notice_of_hearing_scheduled_date' => $request->input('scheduled_date'),
                'conciliation_concluding_mfe_notice_of_hearing_scheduled_time' => $request->input('scheduled_time'),
                'updated_by' => Auth::id(),
            ]);
        endif;

        if ($request->input('keyword') == 'mediator_concluding_motion_for_execution'):
            $case->update([
                'conciliation_concluding_mfe_last_settlement_date' => $request->input('last_settlement_date'),
                'updated_by' => Auth::id(),
            ]);
        endif;

        if ($request->input('keyword') == 'mediator_filing_to_court_cfa_lupon_secretary'):
            $case->update([
                'mediation_filing_cfa_lupon_secretary_sworn_by' => $request->input('sworn_by'),
                'mediation_filing_cfa_lupon_secretary_on_ground_of' => $request->input('on_ground_of'),
                'updated_by' => Auth::id(),
            ]);
        endif;

        // DOWNLOAD SCRIPT HERE
        $file = $this->caseDocumentRepository->download($newCaseDocument);

        return [
            'path' => $file,
            'case' => (BarangayCase::find($case->id))->toArrayCasesRelated()
        ];
    }

    public function manageConciliator($request, $code)
    {
        $caseSlug = Slug::findCodeOrDie($code);
        $case = $caseSlug->slug;

        $barangay = $case->profile;
        $caseSetting = $barangay->caseSetting;

        $this->caseRepository->hasPermission($case);

        if(!$caseSetting) return abort(403, 'Forbidden: Barangay has no case setting yet.');

        $caseSettingDocuments = json_decode($caseSetting->conciliator_documents);
        $caseSettingDocument = null;

        foreach($caseSettingDocuments as $document):

            if ($document->keyword == $request->input('keyword')):
                $caseSettingDocument = $document;
            endif;

        endforeach;

        if (!$caseSettingDocument) return abort(404, 'Case document not found.'); 

        $newCaseDocument = $case->caseDocuments()->save(
            $this->caseDocumentRepository->new([
                'case_level' => $case->case_level,
                'name' => $caseSettingDocument->name,
                'keyword' => $caseSettingDocument->keyword,
                'document' => $caseSettingDocument,
                'inputs' => $request->all(),
                'created_by' => Auth::id()
            ])
        );

        if ($request->input('keyword') == 'conciliator_notice_to_constitution_of_pangkat'):
            $case->update([
                'conciliation_notice_for_constitution_of_pangkat_scheduled_date' => $request->input('scheduled_date'),
                'conciliation_notice_for_constitution_of_pangkat_scheduled_time' => $request->input('scheduled_time'),
                'updated_by' => Auth::id(),
            ]);
        endif;

        if ($request->input('keyword') == 'conciliator_notice_to_chosen_pangkat_member'):
            $case->update([
                'conciliation_notice_to_chosen_pangkat_chairman' => $request->input('pangkat_chairman'),
                'conciliation_notice_to_chosen_pangkat_secretary' => $request->input('pangkat_secretary'),
                'conciliation_notice_to_chosen_pangkat_member' => $request->input('pangkat_member'),
                'updated_by' => Auth::id(),
            ]);
        endif;

        if ($request->input('keyword') == 'conciliator_notice_of_hearing_conciliation'):
            $case->update([
                'conciliation_notice_of_hearing_scheduled_date' => $request->input('scheduled_date'),
                'conciliation_notice_of_hearing_scheduled_time' => $request->input('scheduled_time'),
                'updated_by' => Auth::id(),
            ]);
        endif;

        if ($request->input('keyword') == 'conciliator_notice_of_hearing_subpoena'):
            $case->update([
                'conciliation_notice_of_hearing_subpoena_scheduled_date' => $request->input('scheduled_date'),
                'conciliation_notice_of_hearing_subpoena_scheduled_time' => $request->input('scheduled_time'),
                'conciliation_notice_of_hearing_subpoena_persons' => count($request->input('subpoenas'))
                    ? json_encode($request->input('subpoenas'))
                    : null,
                'updated_by' => Auth::id(),
            ]);
        endif;

        if ($request->input('keyword') == 'conciliator_failure_to_appear_complainant'):
            $case->update([
                'conciliation_failure_to_appear_complainant_scheduled_date' => $request->input('scheduled_date'),
                'conciliation_failure_to_appear_complainant_scheduled_time' => $request->input('scheduled_time'),
                'updated_by' => Auth::id(),
            ]);
        endif;

        if ($request->input('keyword') == 'conciliator_failure_to_appear_respondent'):
            $case->update([
                'conciliation_failure_to_appear_respondent_scheduled_date' => $request->input('scheduled_date'),
                'conciliation_failure_to_appear_respondent_scheduled_time' => $request->input('scheduled_time'),
                'updated_by' => Auth::id(),
            ]);
        endif;

        // ------------------
        if ($request->input('keyword') == 'conciliator_concluding_amicable_settlement'):
            $case->update([
                'conciliation_concluding_amicable_settlement_scheduled_date' => $request->input('scheduled_date'),
                'conciliation_concluding_amicable_settlement_scheduled_time' => $request->input('scheduled_time'),
                'conciliation_concluding_amicable_settlement_statement' => $request->input('statement'),
                'updated_by' => Auth::id(),
            ]);
        endif;

        if ($request->input('keyword') == 'conciliator_concluding_certification_to_bar_action'):
            $case->update([
                'conciliation_concluding_cba_last_hearing_date' => $request->input('last_hearing_date'),
                'updated_by' => Auth::id(),
            ]);
        endif;

        if ($request->input('keyword') == 'conciliator_concluding_arbitration_award'):
            $case->update([
                'conciliation_concluding_arbitration_award_statement' => $request->input('statement'),
                'updated_by' => Auth::id(),
            ]);
        endif;

        if ($request->input('keyword') == 'conciliator_concluding_repudiation'):
            $case->update([
                'conciliation_concluding_repudiation_scheduled_date' => $request->input('scheduled_date'),
                'conciliation_concluding_repudiation_scheduled_time' => $request->input('scheduled_time'),
                'conciliation_concluding_repudiation_fraud_statement' => $request->input('fraud_statement'),
                'conciliation_concluding_repudiation_violence_statement' => $request->input('violence_statement'),
                'conciliation_concluding_repudiation_intimidation_statement' => $request->input('intimidation_statement'),
                'updated_by' => Auth::id(),
            ]);
        endif;

        if ($request->input('keyword') == 'conciliator_concluding_notice_of_execution'):
            $case->update([
                'conciliation_concluding_notice_of_execution_last_settlement_date' => $request->input('last_settlement_date'),
                'conciliation_concluding_notice_of_execution_obliged_party' => $request->input('obliged_party'),
                'conciliation_concluding_notice_of_execution_amount' => $request->input('amount'),
                'conciliation_concluding_notice_of_execution_statement' => $request->input('statement'),
                'updated_by' => Auth::id(),
            ]);
        endif;

        if ($request->input('keyword') == 'conciliator_concluding_mfe_notice_of_hearing'):
            $case->update([
                'conciliation_concluding_mfe_notice_of_hearing_scheduled_date' => $request->input('scheduled_date'),
                'conciliation_concluding_mfe_notice_of_hearing_scheduled_time' => $request->input('scheduled_time'),
                'updated_by' => Auth::id(),
            ]);
        endif;

        if ($request->input('keyword') == 'conciliator_concluding_motion_for_execution'):
            $case->update([
                'conciliation_concluding_mfe_last_settlement_date' => $request->input('last_settlement_date'),
                'updated_by' => Auth::id(),
            ]);
        endif;

        // DOWNLOAD SCRIPT HERE
        $file = $this->caseDocumentRepository->download($newCaseDocument);

        return [
            'path' => $file,
            'case' => (BarangayCase::find($case->id))->toArrayCasesRelated()
        ];
    }

    public function manageCba($request, $code)
    {
        $caseSlug = Slug::findCodeOrDie($code);
        $case = $caseSlug->slug;

        $barangay = $case->profile;
        $caseSetting = $barangay->caseSetting;

        $this->caseRepository->hasPermission($case);

        if(!$caseSetting) return abort(403, 'Forbidden: Barangay has no case setting yet.');

        $caseSettingDocuments = json_decode($caseSetting->cba_documents);
        $caseSettingDocument = null;

        foreach($caseSettingDocuments as $document):

            if ($document->keyword == $request->input('keyword')):
                $caseSettingDocument = $document;
            endif;

        endforeach;

        if (!$caseSettingDocument) return abort(404, 'Case document not found.'); 

        $newCaseDocument = $case->caseDocuments()->save(
            $this->caseDocumentRepository->new([
                'case_level' => $case->case_level,
                'name' => $caseSettingDocument->name,
                'keyword' => $caseSettingDocument->keyword,
                'document' => $caseSettingDocument,
                'inputs' => $request->all(),
                'created_by' => Auth::id()
            ])
        );

        // DOWNLOAD SCRIPT HERE
        $file = $this->caseDocumentRepository->download($newCaseDocument);

        return [
            'path' => $file,
            'case' => (BarangayCase::find($case->id))->toArrayCasesRelated()
        ];
    }

    public function destroy($request, $code)
    {
        $caseSlug = Slug::findCodeOrDie($code);
        $case = $caseSlug->slug;

        $this->caseRepository->hasPermission($case);

        return abort(403, 'Forbidden: Case cannot be deleted. Kindly update for future case only.');

        $case->delete();

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }

    public function showCaseForDocument($request, $code)
    {
        $model = Slug::findCodeOrDie($code);
        
        $case = $model->slug;

        $this->caseRepository->hasPermission($case);

        return $case->toArrayCaseForDocumentRelated();
    }

    public function storeCaseDocument($request, $code)
    {
        $model = Slug::findCodeOrDie($code);
        
        $case = $model->slug;

        $this->caseRepository->hasPermission($case);

        $newDocument = $case->caseDocuments()->save(
            $this->caseDocumentRepository->new($request)
        );

        return $newDocument;
    }

    public function editCaseDocument($request, $code, $id)
    {
        $model = Slug::findCodeOrDie($code);
        
        $case = $model->slug;

        $this->caseRepository->hasPermission($case);

        $caseDocument = $this->caseRepository->hasCaseDocumentRelated($case, $id);

        return $caseDocument->toArrayEdit();
    }

    public function updateCaseDocument($request, $code, $id)
    {
        $model = Slug::findCodeOrDie($code);
        
        $case = $model->slug;

        $this->caseRepository->hasPermission($case);

        $caseDocument = $this->caseRepository->hasCaseDocumentRelated($case, $id);

        $caseDocument->update([
            'case_level' => $request->input('case_level'),
            'name' => $request->input('name'),
            'view' => $request->input('view')
                ? json_encode($request->input('view'))
                : null,
            'inputs' => $request->input('inputs')
                ? json_encode($request->input('inputs'))
                : null,
            'tables' => $request->input('tables')
                ? json_encode($request->input('tables'))
                : null,
            'options' => $request->input('options')
                ? json_encode($request->input('options'))
                : null,
            'content' => $request->input('content')
                ? json_encode($request->input('content'))
                : null,
            'committees' => $request->input('committees')
                ? json_encode($request->input('committees'))
                : null,
            'updated_by' => Auth::id()
        ]);
        
        return (BarangayCaseDocument::find($caseDocument->id))->toArrayCaseDocumentsRelated();
    }

    public function printCaseDocument($request, $code, $id)
    {
        $caseSlug = Slug::findCodeOrDie($code);
        $case = $caseSlug->slug;

        $this->caseRepository->hasPermission($case);

        $caseDocument = $this->caseRepository->hasCaseDocumentRelated($case, $id);

        $file = $this->caseDocumentRepository->download($caseDocument);

        return response([
            'path' => $file
        ], 200);
    }

    public function destroyCaseDocument($request, $code, $id)
    {
        $caseSlug = Slug::findCodeOrDie($code);
        $case = $caseSlug->slug;

        $this->caseRepository->hasPermission($case);

        $caseDocument = $this->caseRepository->hasCaseDocumentRelated($case, $id);

        $caseDocument->delete();

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }

    public function editCaseProceeding($request, $code, $id)
    {
        $caseSlug = Slug::findCodeOrDie($code);
        $case = $caseSlug->slug;

        $this->caseRepository->hasPermission($case);

        $proceeding = $this->caseRepository->isRelatedProceeding($case, $id);

        return $proceeding->toArrayCaseProceedingEdit();
    }

    public function storeCaseProceeding($request, $code)
    {
        $caseSlug = Slug::findCodeOrDie($code);
        $case = $caseSlug->slug;

        $barangay = $case->profile;
        $caseSetting = $barangay->caseSetting;

        $this->caseRepository->hasPermission($case);

        // CREATE CASE PROCEEDING FIRST
        $newProceeding = $case->caseProceedings()->save(
            $this->caseProceedingRepository->new($request, $case)
        );

        $this->caseRepository->refreshSummaryOfProceedings($case);

        // CREATE AS CASE DOCUMENT
        if(!$caseSetting) return abort(403, 'Forbidden: Barangay has no case setting yet.');

        $caseSettingDocument = null;

        if ($case->case_level == 'MEDIATION'):

            $caseSettingDocuments = json_decode($caseSetting->mediator_documents);

            foreach($caseSettingDocuments as $document):

                if ($document->keyword == 'mediator_concluding_summary_of_proceedings'):
                    $caseSettingDocument = $document;
                endif;
    
            endforeach;

        elseif ($case->case_level == 'CONCILIATION'):

            $caseSettingDocuments = json_decode($caseSetting->conciliator_documents);

            foreach($caseSettingDocuments as $document):

                if ($document->keyword == 'conciliator_concluding_summary_of_proceedings'):
                    $caseSettingDocument = $document;
                endif;
    
            endforeach;

        endif;

        if (!$caseSettingDocument) return abort(404, 'Case document not found.'); 

        $newCaseDocument = $case->caseDocuments()->save(
            $this->caseDocumentRepository->new([
                'case_level' => $case->case_level,
                'name' => $caseSettingDocument->name,
                'keyword' => $caseSettingDocument->keyword,
                'document' => $caseSettingDocument,
                'inputs' => $request->all(),
                'created_by' => Auth::id()
            ])
        );

        // DOWNLOAD SCRIPT HERE
        $file = $this->caseDocumentRepository->download($newCaseDocument);

        return [
            'path' => $file,
            'case' => (BarangayCase::find($case->id))->toArrayCasesRelated()
        ];

        // return $newProceeding;
    }

    public function updateCaseProceeding($request, $code, $id)
    {
        $caseSlug = Slug::findCodeOrDie($code);
        $case = $caseSlug->slug;

        $this->caseRepository->hasPermission($case);

        $proceeding = $this->caseRepository->isRelatedProceeding($case, $id);

        $proceeding->update([
            'scheduled_date' => $request->input('scheduled_date'),
            'scheduled_time' => $request->input('scheduled_time'),
            'proceeding_no' => $request->input('proceeding_no'),
            'proceedings' => $request->input('proceedings'),
            'updated_by' => Auth::id(),
        ]);

        $this->caseRepository->refreshSummaryOfProceedings($case);

        return (BarangayCaseProceeding::find($proceeding->id))->toArrayCasesRelated();
    }

    public function destroyCaseProceeding($request, $code, $id)
    {
        $caseSlug = Slug::findCodeOrDie($code);
        $case = $caseSlug->slug;

        $this->caseRepository->hasPermission($case);

        $proceeding = $this->caseRepository->isRelatedProceeding($case, $id);

        $proceeding->delete();

        $this->caseRepository->refreshSummaryOfProceedings($case);

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }

    public function editCaseSettlement($request, $code, $id)
    {
        $caseSlug = Slug::findCodeOrDie($code);
        $case = $caseSlug->slug;

        $this->caseRepository->hasPermission($case);

        $settlement = $this->caseRepository->isRelatedSettlement($case, $id);

        return $settlement->toArrayCaseSettlementEdit();
    }

    public function storeCaseSettlement($request, $code)
    {
        $caseSlug = Slug::findCodeOrDie($code);
        $case = $caseSlug->slug;

        $this->caseRepository->hasPermission($case);

        $newSettlement = $case->caseSettlements()->save(
            $this->caseSettlementRepository->new($request, $case)
        );

        return $newSettlement;
    }

    public function updateCaseSettlement($request, $code, $id)
    {
        $caseSlug = Slug::findCodeOrDie($code);
        $case = $caseSlug->slug;

        $this->caseRepository->hasPermission($case);

        $settlement = $this->caseRepository->isRelatedSettlement($case, $id);

        $settlement->update([
            'scheduled_date' => $request->input('scheduled_date'),
            'scheduled_time' => $request->input('scheduled_time'),
            'settlement_no' => $request->input('settlement_no'),
            'settlements' => $request->input('settlements'),
            'updated_by' => Auth::id(),
        ]);

        return (BarangayCaseSettlement::find($settlement->id))->toArrayCasesRelated();
    }

    public function destroyCaseSettlement($request, $code, $id)
    {
        $caseSlug = Slug::findCodeOrDie($code);
        $case = $caseSlug->slug;

        $this->caseRepository->hasPermission($case);

        $proceeding = $this->caseRepository->isRelatedSettlement($case, $id);

        $proceeding->delete();

        return response([
            'message' => 'Data deleted successfully.'
        ], 200);
    }

    public function printConsolidatedReport($request, $dates)
    {
        $profile = Auth::user()->barangay();

        $caseSetting = $profile->caseSetting;
        
        $cases = $profile->cases()->where(function($q) use ($dates)
        {
            $q->whereDate('case_filed_date', $dates['from'])
                ->orWhereDate('case_filed_date', $dates['to'])
                ->orWhereBetween('case_filed_date', [$dates['from'], $dates['to']]);
        })
        ->orderBy('case_filed_date', 'desc')
        ->orderBy('created_at', 'desc')
        ->get();

        $filename = $this->pdfRepository->fileName(
            $dates['from'],
            $dates['to'],
            'bmcp-cases-consolidated-report',
        );

        $pdf = \PDF::loadView(
            "cases.report.consolidated.default.index",
            [
                'from' => $dates['from'],
                'to' => $dates['to'],

                'barangay' => $profile,
                'caseSetting' => $caseSetting,
                'cases' => $cases,
            ]
        )
        // ->setOption('margin-bottom', '0mm')
        ->setOption('margin-top', '1mm')
        ->setOption('margin-right', '0mm')
        ->setOption('margin-left', '0mm')
        ->setPaper('a4', 'landscape');

		return response([
            'path' => $this->pdfRepository->export(
                $pdf->output(),
                $filename,
                'report/cases/consolidated/print/'
            )
        ],
        200);
    }

    public function showCaseTemplate($request, $code, $templateCode)
    {
        $caseSlug = Slug::findCodeOrDie($code);
        $case = $caseSlug->slug;
        $barangay = $case->profile;

        $this->caseRepository->hasPermission($case);

        $templateSlug = Slug::findCodeOrDie($templateCode);
        $template = $templateSlug->slug;

        $this->profileRepository->isCaseTemplateRelated($barangay, $template->id);

        if ($case->case_level != $template->case_level)
            return abort(403, 'Case level does not matched to generating template assigned case level.');

        return $template->toArrayCaseTemplateRelated();
    }
}
?>