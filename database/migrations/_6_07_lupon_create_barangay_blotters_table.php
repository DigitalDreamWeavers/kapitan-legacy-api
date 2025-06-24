<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBarangayBlottersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('barangay_blotters', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');

            $table->bigInteger('barangay_profile_id');

            $table->string('blotter_no');
            $table->date('blotter_date');
            $table->tinyInteger('blotter_status')->default(1); // 1: PENDING; 2: ON-GOING; 3: SETTLED; 4: DISMISSED; 5: FILED TO COURT;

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

            $table->longText('incident_type');
            $table->longText('incident_place');
            $table->date('incident_date');
            $table->time('incident_time');
            $table->longText('incident_narrative');
            $table->longText('incident_resolution')->nullable();

            $table->longText('remarks')->nullable();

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
        Schema::dropIfExists('barangay_blotters');
    }
}
