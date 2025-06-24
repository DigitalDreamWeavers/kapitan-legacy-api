<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBarangayOfficialsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('barangay_officials', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('code');

            $table->bigInteger('barangay_profile_id');
            
            $table->bigInteger('position_id'); // 1: Punong Barangay; 2: Kagawad; 3: SK Chairman; 4: Secretary; 5: Administrator;
            
            $table->tinyInteger('order_no');

            $table->string('name');
            $table->string('prefix');
            $table->longText('committees')->nullable();

            $table->longText('photo')->nullable();
            $table->longText('signature')->nullable();

            $table->tinyInteger('show_certificate')->default(1);
            $table->tinyInteger('show_certificate_photo')->default(1);
            $table->tinyInteger('show_certificate_position')->default(1);
            $table->tinyInteger('show_certificate_committees')->default(1);
            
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
        Schema::dropIfExists('barangay_officials');
    }
}
