<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

use App\Models\BarangayCaseSetting;

use App\Traits\FileStorage;

class BarangayCaseSettingRepository
{
    use FileStorage;
    
    public $mediatorDocuments = [
        [
            "name" => "NOTICE OF HEARING - COMPLAINANT",
            "keyword" => "mediator_complainant_notice_of_hearing",
            "path" => "mediator.summons-and-notice.complainant",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "NOTICE OF HEARING",
                "subtitle" => "MEDIATION PROCEEDINGS"
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON CLERK'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'LUPON CHAIRMAN'
                ],
            ],
        ],
        [
            "name" => "SUMMONS - RESPONDENT",
            "keyword" => "mediator_respondent_summons",
            "path" => "mediator.summons-and-notice.respondent",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "SUMMONS",
                "subtitle" => null
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON CLERK'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'LUPON CHAIRMAN'
                ],
            ],
        ],
        [
            "name" => "SUBPOENA",
            "keyword" => "mediator_subpoena",
            "path" => "mediator.summons-and-notice.subpoena",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "SUBPOENA",
                "subtitle" => null,
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON CLERK'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'LUPON CHAIRMAN'
                ],
            ],
        ],
        [
            "name" => "FAILURE TO APPEAR - COMPLAINANT",
            "keyword" => "mediator_failure_to_appear_complainant",
            "path" => "mediator.failure-to-appear.complainant",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "NOTICE OF HEARING",
                "subtitle" => "(RE: FAILURE TO APPEAR)",
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON CLERK'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'LUPON CHAIRMAN'
                ],
            ],
        ],
        [
            "name" => "FAILURE TO APPEAR - RESPONDENT",
            "keyword" => "mediator_failure_to_appear_respondent",
            "path" => "mediator.failure-to-appear.respondent",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "NOTICE OF HEARING",
                "subtitle" => "(RE: FAILURE TO APPEAR)",
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON CLERK'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'LUPON CHAIRMAN'
                ],
            ],
        ],
        [
            "name" => "SUMMARY OF RECORDS OF PROCEEDINGS",
            "keyword" => "mediator_concluding_summary_of_proceedings",
            "path" => "mediator.concluding.summary-of-records-of-proceedings",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "SUMMARY OF RECORDS OF PROCEEDINGS",
                "subtitle" => "MEDIATION",
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON CLERK'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'LUPON CHAIRMAN'
                ],
            ],
        ],
        [
            "name" => "AMICABLE SETTLEMENT",
            "keyword" => "mediator_concluding_amicable_settlement",
            "path" => "mediator.concluding.amicable-settlement",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "AMICABLE SETTLEMENT",
                "subtitle" => "MEDIATION PROCEEDINGS",
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON CLERK'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'LUPON CHAIRMAN'
                ],
            ],
        ],
        [
            "name" => "CERTIFICATION TO BAR ACTION",
            "keyword" => "mediator_concluding_certification_to_bar_action",
            "path" => "mediator.concluding.certification-to-bar-action",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "CERTIFICATION TO BAR ACTION",
                "subtitle" => "",
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON CLERK'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'LUPON CHAIRMAN'
                ],
            ],
        ],
        [
            "name" => "CERTIFICATION TO BAR COUNTERCLAIM",
            "keyword" => "mediator_concluding_certification_to_bar_counterclaim",
            "path" => "mediator.concluding.certification-to-bar-counterclaim",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "CERTIFICATION TO BAR COUNTERCLAIM",
                "subtitle" => "",
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON SECRETARY'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'PUNONG BARANGAY'
                ],
            ],
        ],
        [
            "name" => "AGREEMENT FOR ARBITRATION",
            "keyword" => "mediator_concluding_agreement_for_arbitration",
            "path" => "mediator.concluding.agreement-for-arbitration",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "AGREEMENT FOR ARBITRATION",
                "subtitle" => "",
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON SECRETARY'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'PUNONG BARANGAY'
                ],
            ],
        ],
        [
            "name" => "ARBITRATION AWARD",
            "keyword" => "mediator_concluding_arbitration_award",
            "path" => "mediator.concluding.arbitration-award",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "ARBITRATION AWARD",
                "subtitle" => "",
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON SECRETARY'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'PUNONG BARANGAY'
                ],
            ],
        ],
        [
            "name" => "REPUDIATION",
            "keyword" => "mediator_concluding_repudiation",
            "path" => "mediator.concluding.repudiation",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "REPUDIATION",
                "subtitle" => "",
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON SECRETARY'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'PUNONG BARANGAY'
                ],
            ],
        ],
        [
            "name" => "NOTICE OF EXECUTION",
            "keyword" => "mediator_concluding_notice_of_execution",
            "path" => "mediator.concluding.notice-of-execution",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "NOTICE OF EXECUTION",
                "subtitle" => "",
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON SECRETARY'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'PUNONG BARANGAY'
                ],
            ],
        ],
        [
            "name" => "NOTICE OF HEARING (RE: MOTION FOR EXECUTION)",
            "keyword" => "mediator_concluding_mfe_notice_of_hearing",
            "path" => "mediator.concluding.mfe-notice-of-hearing",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "NOTICE OF HEARING",
                "subtitle" => "(RE: MOTION FOR EXECUTION)",
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON SECRETARY'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'PUNONG BARANGAY'
                ],
            ],
        ],
        [
            "name" => "MOTION FOR EXECUTION",
            "keyword" => "mediator_concluding_motion_for_execution",
            "path" => "mediator.concluding.motion-for-execution",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "MOTION FOR EXECUTION",
                "subtitle" => null,
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON CLERK'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'LUPON CHAIRMAN'
                ],
            ],
        ],
        [
            "name" => "CERTIFICATION TO FILE ACTION (FROM LUPON SECRETARY)",
            "keyword" => "mediator_filing_to_court_cfa_lupon_secretary",
            "path" => "mediator.filing-to-court.cfa-lupon-secretary",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "CERTIFICATION TO FILE ACTION",
                "subtitle" => "",
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON CLERK'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'LUPON CHAIRMAN'
                ],
            ],
        ],
        [
            "name" => "WRIT OF EXECUTION",
            "keyword" => "mediator_concluding_writ_of_execution",
            "path" => "mediator.concluding.writ-of-execution",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "NOTICE OF EXECUTION",
                "subtitle" => "(RE: NOTICE OF HEARING)",
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON CLERK'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'LUPON CHAIRMAN'
                ],
            ],
        ],
    ];

    public $conciliatorDocuments = [
        [
            "name" => "NOTICE TO CONSTITUTION OF PANGKAT",
            "keyword" => "conciliator_notice_to_constitution_of_pangkat",
            "path" => "conciliator.introduction.notice-to-constitution-of-pangkat",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "NOTICE TO CONSTITUTION OF PANGKAT",
                "subtitle" => ""
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON CLERK'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'LUPON CHAIRMAN'
                ],
            ],
        ],
        [
            "name" => "NOTICE TO CHOSEN PANGKAT MEMBER",
            "keyword" => "conciliator_notice_to_chosen_pangkat_member",
            "path" => "conciliator.introduction.notice-to-chosen-pangkat-member",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "NOTICE TO CHOSEN PANGKAT MEMBER",
                "subtitle" => null
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON CLERK'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'LUPON CHAIRMAN'
                ],
            ],
        ],
        [
            "name" => "NOTICE OF HEARING - CONCILIATION",
            "keyword" => "conciliator_notice_of_hearing_conciliation",
            "path" => "conciliator.notice-of-hearing.conciliation",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "NOTICE OF HEARING",
                "subtitle" => "CONCILIATION"
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON CLERK'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'LUPON CHAIRMAN'
                ],
            ],
        ],
        [
            "name" => "NOTICE OF HEARING - SUBPOENA",
            "keyword" => "conciliator_notice_of_hearing_subpoena",
            "path" => "conciliator.notice-of-hearing.subpoena",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "SUBPOENA",
                "subtitle" => ""
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON SECRETARY'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'PUNONG BARANGAY'
                ],
            ],
        ],
        [
            "name" => "FAILURE TO APPEAR - COMPLAINANT",
            "keyword" => "conciliator_failure_to_appear_complainant",
            "path" => "conciliator.failure-to-appear.complainant",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "NOTICE OF HEARING",
                "subtitle" => "(RE: FAILURE TO APPEAR)",
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON SECRETARY'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'PUNONG BARANGAY'
                ],
            ],
        ],
        [
            "name" => "FAILURE TO APPEAR - RESPONDENT",
            "keyword" => "conciliator_failure_to_appear_respondent",
            "path" => "conciliator.failure-to-appear.respondent",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "NOTICE OF HEARING",
                "subtitle" => "(RE: FAILURE TO APPEAR)",
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON CLERK'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'LUPON CHAIRMAN'
                ],
            ],
        ],
        [
            "name" => "AMICABLE SETTLEMENT",
            "keyword" => "conciliator_concluding_amicable_settlement",
            "path" => "conciliator.concluding.amicable-settlement",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "AMICABLE SETTLEMENT",
                "subtitle" => "MEDIATION PROCEEDINGS",
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON CLERK'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'LUPON CHAIRMAN'
                ],
            ],
        ],
        [
            "name" => "CERTIFICATION TO BAR ACTION",
            "keyword" => "conciliator_concluding_certification_to_bar_action",
            "path" => "conciliator.concluding.certification-to-bar-action",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "CERTIFICATION TO BAR ACTION",
                "subtitle" => "",
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON CLERK'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'LUPON CHAIRMAN'
                ],
            ],
        ],
        [
            "name" => "CERTIFICATION TO BAR COUNTERCLAIM",
            "keyword" => "conciliator_concluding_certification_to_bar_counterclaim",
            "path" => "conciliator.concluding.certification-to-bar-counterclaim",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "CERTIFICATION TO BAR COUNTERCLAIM",
                "subtitle" => "",
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON SECRETARY'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'PUNONG BARANGAY'
                ],
            ],
        ],
        [
            "name" => "AGREEMENT FOR ARBITRATION",
            "keyword" => "conciliator_concluding_agreement_for_arbitration",
            "path" => "conciliator.concluding.agreement-for-arbitration",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "AGREEMENT FOR ARBITRATION",
                "subtitle" => "",
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON SECRETARY'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'PUNONG BARANGAY'
                ],
            ],
        ],
        [
            "name" => "ARBITRATION AWARD",
            "keyword" => "conciliator_concluding_arbitration_award",
            "path" => "conciliator.concluding.arbitration-award",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "ARBITRATION AWARD",
                "subtitle" => "",
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON SECRETARY'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'PUNONG BARANGAY'
                ],
            ],
        ],
        [
            "name" => "REPUDIATION",
            "keyword" => "conciliator_concluding_repudiation",
            "path" => "conciliator.concluding.repudiation",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "REPUDIATION",
                "subtitle" => "",
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON SECRETARY'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'PUNONG BARANGAY'
                ],
            ],
        ],
        [
            "name" => "NOTICE OF EXECUTION",
            "keyword" => "conciliator_concluding_notice_of_execution",
            "path" => "conciliator.concluding.notice-of-execution",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "NOTICE OF EXECUTION",
                "subtitle" => "",
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON SECRETARY'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'PUNONG BARANGAY'
                ],
            ],
        ],
        [
            "name" => "NOTICE OF HEARING (RE: MOTION FOR EXECUTION)",
            "keyword" => "conciliator_concluding_mfe_notice_of_hearing",
            "path" => "conciliator.concluding.mfe-notice-of-hearing",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "NOTICE OF HEARING",
                "subtitle" => "(RE: MOTION FOR EXECUTION)",
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON SECRETARY'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'PUNONG BARANGAY'
                ],
            ],
        ],
        [
            "name" => "MOTION FOR EXECUTION",
            "keyword" => "conciliator_concluding_motion_for_execution",
            "path" => "conciliator.concluding.motion-for-execution",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "MOTION FOR EXECUTION",
                "subtitle" => null,
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON CLERK'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'LUPON CHAIRMAN'
                ],
            ],
        ],
        [
            "name" => "CERTIFICATION TO FILE ACTION (FROM PANGKAT SECRETARY)",
            "keyword" => "conciliator_filing_to_court_cfa_pangkat_secretary",
            "path" => "conciliator.filing-to-court.cfa-pangkat-secretary",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "CERTIFICATION TO FILE ACTION",
                "subtitle" => "",
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON CLERK'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'LUPON CHAIRMAN'
                ],
            ],
        ],
        [
            "name" => "CERTIFICATION TO FILE ACTION",
            "keyword" => "conciliator_filing_to_court_cfa",
            "path" => "conciliator.filing-to-court.cfa",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "CERTIFICATION TO FILE ACTION",
                "subtitle" => "",
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON CLERK'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'LUPON CHAIRMAN'
                ],
            ],
        ],
        [
            "name" => "SUMMARY OF RECORDS OF PROCEEDINGS",
            "keyword" => "conciliator_concluding_summary_of_proceedings",
            "path" => "conciliator.concluding.summary-of-records-of-proceedings",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "SUMMARY OF RECORDS OF PROCEEDINGS",
                "subtitle" => "CONCILIATION",
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON CLERK'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'LUPON CHAIRMAN'
                ],
            ],
        ],
    ];

    public $cbaDocuments = [
        [
            "name" => "CERTIFICATION TO BAR ACTION",
            "keyword" => "certification_to_bar_action",
            "path" => "cba.certification-to-bar-action",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "CERTIFICATION TO BAR ACTION",
                "subtitle" => null
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'LUPON CLERK'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'LUPON CHAIRMAN'
                ],
            ],
        ],
    ];

    public $reportDocuments = [
        [
            "name" => "CONSOLIDATED REPORT ON LUPON CASES",
            "keyword" => "consolidated_report_on_lupon_cases",
            "path" => "report.consolidated",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "CONSOLIDATED REPORTS ON CASES FILES, ACTION TAKEN AND OTHER INFORMATIONS ON KP IMPLEMENTATION",
                "subtitle" => null
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'BARANGAY SECRETARY'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'BARANGAY CHAIRMAN'
                ],
            ],
        ],
    ];

    public $defaultData = [
        'case_prefix' => 'CASE',
        'punong_barangay_name' => 'HON.',
        'punong_barangay_position' => 'PUNONG BARANGAY',
        'barangay_secretary_name' => 'MR./MS.',
        'barangay_secretary_position' => 'BARANGAY SECRETARY',
        'lupon_chairman_name' => 'HON.',
        'lupon_chairman_position' => 'LUPON CHAIRMAN',
        'lupon_secretary_name' => 'MR./MS.',
        'lupon_secretary_position' => 'LUPON SECRETARY',
        'pangkat_chairman_name' => 'HON.',
        'pangkat_chairman_position' => 'PANGKAT CHAIRMAN',
        'pangkat_secretary_name' => 'MR./MS.',
        'pangkat_secretary_position' => 'PANGKAT SECRETARY',
        'pangkat_member_name' => 'MR./MS.',
        'pangkat_member_position' => 'PANGKAT MEMBER',
        'warrant_officer_name' => 'MR./MS.',
        'warrant_officer_position' => 'WARRANT OFFICER',
        'mediator_documents' => null,
        'conciliator_documents' => null,
        'cba_documents' => null,
        'report_documents' => [
            "name" => "CONSOLIDATED REPORT ON LUPON CASES",
            "keyword" => "consolidated_report_on_lupon_cases",
            "path" => "report.consolidated",
            "view" => [
                "index" => "default",
                "header" => "default.header",
                "content" => "default.content",
                "footer" => "default.footer"
            ],
            "header" => [
                "title" => "OFFICE OF THE LUPONG TAGAPAMAYAPA",
                "border" => null
            ],
            "content" => [
                "title" => "CONSOLIDATED REPORTS ON CASES FILES, ACTION TAKEN AND OTHER INFORMATIONS ON KP IMPLEMENTATION",
                "subtitle" => null
            ],
            "approval" =>
            [
                "left" => [
                    "label" => null,
                    "name" => 'Mr./Ms.',
                    "position" => 'BARANGAY SECRETARY'
                ],
                "right" => [
                    "label" => null,
                    "name" => 'HON.',
                    "position" => 'BARANGAY CHAIRMAN'
                ],
            ],
        ],
    ];

    public function new($data)
    {
        return new BarangayCaseSetting([
            'case_prefix' => $data['case_prefix']
                ? strtoupper($data['case_prefix'])
                : 'CASE',
            'punong_barangay_name' => $data['punong_barangay_name']
                ? strtoupper($data['punong_barangay_name'])
                : 'HON. ',
            'punong_barangay_position' => $data['punong_barangay_position']
                ? strtoupper($data['punong_barangay_position'])
                : 'PUNONG BARANGAY',
            'barangay_secretary_name' => $data['barangay_secretary_name']
                ? strtoupper($data['barangay_secretary_name'])
                : 'MR./MS. ',
            'barangay_secretary_position' => $data['barangay_secretary_position']
                ? strtoupper($data['barangay_secretary_position'])
                : 'BARANGAY SECRETARY',
            'lupon_chairman_name' => $data['lupon_chairman_name']
                ? strtoupper($data['lupon_chairman_name'])
                : 'HON. ',
            'lupon_chairman_position' => $data['lupon_chairman_position']
                ? strtoupper($data['lupon_chairman_position'])
                : 'LUPON CHAIRMAN',
            'lupon_secretary_name' => $data['lupon_secretary_name']
                ? strtoupper($data['lupon_secretary_name'])
                : 'MR./MS. ',
            'lupon_secretary_position' => $data['lupon_secretary_position']
                ? strtoupper($data['lupon_secretary_position'])
                : 'LUPON SECRETARY',
            'pangkat_chairman_name' => $data['pangkat_chairman_name']
                ? strtoupper($data['pangkat_chairman_name'])
                : 'HON. ',
            'pangkat_chairman_position' => $data['pangkat_chairman_position']
                ? strtoupper($data['pangkat_chairman_position'])
                : 'PANGKAT CHAIRMAN',
            'pangkat_secretary_name' => $data['pangkat_secretary_name']
                ? strtoupper($data['pangkat_secretary_name'])
                : 'MR./MS. ',
            'pangkat_secretary_position' => $data['pangkat_secretary_position']
                ? strtoupper($data['pangkat_secretary_position'])
                : 'PANGKAT SECRETARY',
            'pangkat_member_name' => $data['pangkat_member_name']
                ? strtoupper($data['pangkat_member_name'])
                : 'MR./MS. ',
            'pangkat_member_position' => $data['pangkat_member_position']
                ? strtoupper($data['pangkat_member_position'])
                : 'PANGKAT MEMBER',
            'warrant_officer_name' => $data['warrant_officer_name']
                ? strtoupper($data['warrant_officer_name'])
                : 'MR./MS. ',
            'warrant_officer_position' => $data['warrant_officer_position']
                ? strtoupper($data['warrant_officer_position'])
                : 'WARRANT OFFICER',
            'mediator_documents' => null,
            'conciliator_documents' => null,
            'cba_documents' => null,
            'report_documents' => $data['report_documents']
                ? json_encode($data['report_documents'])
                : null,
            'header_border' => null,
            'created_by' => Auth::id() ?: 1
        ]);
    }

    public function uploadBorder($currentPath, $photo, $folderDir = 'case/border')
    {
        if($currentPath):
            $this->deleteFile($currentPath);
        endif;

        $fileName = randomFileName();

        $filePath = randomFilePath($folderDir, $fileName);

        $this->saveFile($filePath, self::base64ToFile($photo), true);
        
        return [
            'header_border' => $filePath,
            'updated_by' => Auth::id()
        ];
    }

    public function refreshKeywordFromTitle($data)
    {
        foreach($data as $row):

            $title = $row->title;
            
        endforeach;
    }
}
?>