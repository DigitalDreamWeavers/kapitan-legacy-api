<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBarangayDocumentSchedulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('barangay_document_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('date_requested');
            $table->string('province_id');
            $table->string('city_id');
            $table->string('barangay_id');
            $table->string('barangay_purok_id')->nullable();
            $table->string('barangay_street_id')->nullable();

            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('suffix')->nullable();
            $table->tinyInteger('gender');
            $table->string('contact_no')->nullable();

            $table->date('date_of_birth')->nullable();

            $table->string('email')->nullable();
            $table->string('address')->nullable();

            $table->string('request_document');
            $table->tinyInteger('isAccepted')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('barangay_document_schedules');
    }
}
