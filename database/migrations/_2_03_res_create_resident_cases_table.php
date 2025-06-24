<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResidentCasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('resident_cases', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->bigInteger('resident_id');
            $table->bigInteger('barangay_case_id');
            $table->tinyInteger('role')->default(1); // 1: COMPLAINANT; 2: RESPONDENT
            $table->tinyInteger('is_confirmed')->default(0);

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
        Schema::dropIfExists('resident_cases');
    }
}
