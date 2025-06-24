<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBarangayCasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('barangay_cases', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');

            $table->bigInteger('barangay_profile_id');

            $table->string('case_no');
            $table->date('case_filed_date');
            $table->longText('case_type'); // LIST: See lupon table -> caseType
            $table->string('case_level'); // LIST: MEDIATOR; CONCILIATOR; PANGKAT; CFA
            $table->tinyInteger('case_status'); // 1: PENDING; 2: ON-GOING; 3: SETTLED; 4: DISMISSED; 5: FILED TO COURT;
            
            $table->tinyInteger('complainant_type')->default(1); // 1: INDIVIDUAL; 2: GROUP;
            $table->string('complainant_group_name')->nullable(); 
            $table->string('complainant_first_name')->nullable();
            $table->string('complainant_middle_name')->nullable();
            $table->string('complainant_last_name')->nullable();
            $table->string('complainant_address');
            $table->string('complainant_mobile_no');

            $table->tinyInteger('respondent_type')->default(1); // 1: INDIVIDUAL; 2: GROUP;
            $table->string('respondent_group_name')->nullable();
            $table->string('respondent_first_name')->nullable();
            $table->string('respondent_middle_name')->nullable();
            $table->string('respondent_last_name')->nullable();
            $table->string('respondent_address')->nullable();
            $table->string('respondent_mobile_no')->nullable();

            // OTHER DETAILS
            $table->string('action_taken')->nullable(); // LIST: BLANK; MEDIATION; CONCILIATION;
            $table->string('status_of_compliance')->nullable();
            $table->longText('remarks')->nullable(); // See Lupon table -> remarks
            $table->date('initial_confrontation_date')->nullable();
            $table->date('settlement_or_award_date')->nullable();
            $table->date('execution_of_settlement_or_award_date')->nullable();
            $table->string('nature_of_case')->nullable(); // LIST: See lupon table -> civilCriminal
            $table->longText('main_point_of_agreement')->nullable();

            //TEXT INPUT
            $table->longText('summary_of_proceedings')->nullable();
            $table->longText('amicable_settlement')->nullable();

            //PANGKAT ORGANIZATION
            $table->longText('pangkat_chairman')->nullable();
            $table->longText('pangkat_secretary')->nullable();
            $table->longText('pangkat_member')->nullable();

            $table->string('punong_barangay_name', 255)->nullable();
            $table->string('punong_barangay_position', 255)->nullable();
            $table->string('barangay_secretary_name', 255)->nullable();
            $table->string('barangay_secretary_position', 255)->nullable();
            $table->string('lupon_chairman_name', 255)->nullable();
            $table->string('lupon_chairman_position', 255)->nullable();
            $table->string('lupon_secretary_name', 255)->nullable();
            $table->string('lupon_secretary_position', 255)->nullable();
            $table->string('pangkat_chairman_name', 255)->nullable();
            $table->string('pangkat_chairman_position', 255)->nullable();
            $table->string('pangkat_secretary_name', 255)->nullable();
            $table->string('pangkat_secretary_position', 255)->nullable();
            $table->string('pangkat_member_name', 255)->nullable();
            $table->string('pangkat_member_position', 255)->nullable();
            $table->string('warrant_officer_name', 255)->nullable();
            $table->string('warrant_officer_position', 255)->nullable();

            // New fields in migrations/insertion/2022_09_23_155436_insert_fields_barangay_cases_table.php
            
			// Default fields
            $table->dateTime('created_at');
            $table->bigInteger('created_by');
            $table->dateTime('updated_at')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->dateTime('deleted_at')->nullable();
            $table->bigInteger('deleted_by')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('barangay_cases');
    }
}
