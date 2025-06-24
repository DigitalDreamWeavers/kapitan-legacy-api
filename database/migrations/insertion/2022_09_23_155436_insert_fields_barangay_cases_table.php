<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class InsertFieldsBarangayCasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('barangay_cases', function (Blueprint $table) {
            $table->date('mediation_notice_of_hearing_scheduled_date')->nullable();
            $table->time('mediation_notice_of_hearing_scheduled_time')->nullable();

            $table->date('mediation_summons_scheduled_date')->nullable();
            $table->time('mediation_summons_scheduled_time')->nullable();
            $table->text('mediation_summons_warrant_officer')->nullable();

            $table->date('mediation_subpoena_scheduled_date')->nullable();
            $table->time('mediation_subpoena_scheduled_time')->nullable();
            $table->text('mediation_subpoena_persons')->nullable();

            $table->date('mediation_failure_to_appear_complainant_scheduled_date')->nullable();
            $table->time('mediation_failure_to_appear_complainant_scheduled_time')->nullable();

            $table->date('mediation_failure_to_appear_respondent_scheduled_date')->nullable();
            $table->time('mediation_failure_to_appear_respondent_scheduled_time')->nullable();

            $table->date('mediation_concluding_amicable_settlement_scheduled_date')->nullable();
            $table->time('mediation_concluding_amicable_settlement_scheduled_time')->nullable();
            $table->longText('mediation_concluding_amicable_settlement_statement')->nullable();

            $table->date('mediation_concluding_cba_last_hearing_date')->nullable();

            $table->longText('mediation_concluding_arbitration_award_statement')->nullable();

            $table->date('mediation_concluding_repudiation_scheduled_date')->nullable();
            $table->time('mediation_concluding_repudiation_scheduled_time')->nullable();
            $table->longText('mediation_concluding_repudiation_fraud_statement')->nullable();
            $table->longText('mediation_concluding_repudiation_violence_statement')->nullable();
            $table->longText('mediation_concluding_repudiation_intimidation_statement')->nullable();

            $table->date('mediation_concluding_notice_of_execution_last_settlement_date')->nullable();
            $table->longText('mediation_concluding_notice_of_execution_obliged_party')->nullable();
            $table->decimal('mediation_concluding_notice_of_execution_amount', 10,2)->default(0.00);
            $table->longText('mediation_concluding_notice_of_execution_statement')->nullable();

            $table->date('mediation_concluding_mfe_notice_of_hearing_scheduled_date')->nullable();
            $table->time('mediation_concluding_mfe_notice_of_hearing_scheduled_time')->nullable();

            $table->date('mediation_concluding_motion_for_execution_last_settlement_date')->nullable();

            $table->text('mediation_filing_cfa_lupon_secretary_sworn_by')->nullable();
            $table->text('mediation_filing_cfa_lupon_secretary_on_ground_of')->nullable();

            $table->date('conciliation_notice_for_constitution_of_pangkat_scheduled_date')->nullable();
            $table->time('conciliation_notice_for_constitution_of_pangkat_scheduled_time')->nullable();

            $table->longText('conciliation_notice_to_chosen_pangkat_chairman')->nullable();
            $table->longText('conciliation_notice_to_chosen_pangkat_secretary')->nullable();
            $table->longText('conciliation_notice_to_chosen_pangkat_member')->nullable();

            $table->date('conciliation_notice_of_hearing_scheduled_date')->nullable();
            $table->time('conciliation_notice_of_hearing_scheduled_time')->nullable();

            $table->date('conciliation_notice_of_hearing_subpoena_scheduled_date')->nullable();
            $table->time('conciliation_notice_of_hearing_subpoena_scheduled_time')->nullable();
            $table->text('conciliation_notice_of_hearing_subpoena_persons')->nullable();

            $table->date('conciliation_failure_to_appear_complainant_scheduled_date')->nullable();
            $table->time('conciliation_failure_to_appear_complainant_scheduled_time')->nullable();

            $table->date('conciliation_failure_to_appear_respondent_scheduled_date')->nullable();
            $table->time('conciliation_failure_to_appear_respondent_scheduled_time')->nullable();

            $table->date('conciliation_concluding_amicable_settlement_scheduled_date')->nullable();
            $table->time('conciliation_concluding_amicable_settlement_scheduled_time')->nullable();
            $table->longText('conciliation_concluding_amicable_settlement_statement')->nullable();

            $table->date('conciliation_concluding_cba_last_hearing_date')->nullable();

            $table->longText('conciliation_concluding_arbitration_award_statement')->nullable();

            $table->date('conciliation_concluding_repudiation_scheduled_date')->nullable();
            $table->time('conciliation_concluding_repudiation_scheduled_time')->nullable();
            $table->longText('conciliation_concluding_repudiation_fraud_statement')->nullable();
            $table->longText('conciliation_concluding_repudiation_violence_statement')->nullable();
            $table->longText('conciliation_concluding_repudiation_intimidation_statement')->nullable();

            $table->date('conciliation_concluding_notice_of_execution_last_settlement_date')->nullable();
            $table->longText('conciliation_concluding_notice_of_execution_obliged_party')->nullable();
            $table->decimal('conciliation_concluding_notice_of_execution_amount', 10,2)->default(0.00);
            $table->longText('conciliation_concluding_notice_of_execution_statement')->nullable();

            $table->date('conciliation_concluding_mfe_notice_of_hearing_scheduled_date')->nullable();
            $table->time('conciliation_concluding_mfe_notice_of_hearing_scheduled_time')->nullable();

            $table->date('conciliation_concluding_mfe_last_settlement_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('barangay_cases', function (Blueprint $table) {
        
        });
    }
}
