<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBarangayCaseSettlementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('barangay_case_settlements', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->bigInteger('barangay_case_id');
            $table->string('case_level');
            
            $table->date('scheduled_date');
            $table->time('scheduled_time');

            $table->integer('settlement_no');
            $table->longText('settlements');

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
        Schema::dropIfExists('barangay_case_settlements');
    }
}
