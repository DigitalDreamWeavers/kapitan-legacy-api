<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsInResidentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('residents', function (Blueprint $table) {
            
            $table->string('work_status')->nullable();

            $table->string('work_position')->nullable();
            $table->string('work_company')->nullable();
            $table->date('work_start_date')->nullable();
            $table->date('work_end_date')->nullable();
            $table->string('work_job_description')->nullable();

            $table->integer('other_barangay_record_count')->default(0);
            $table->integer('cases_count')->default(0);
            $table->string('latest_document_template_name')->nullable();
            $table->string('latest_document_issuance_date')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('residents', function (Blueprint $table) {
            //
        });
    }
}
