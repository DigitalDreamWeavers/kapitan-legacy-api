<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEstablishmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('establishments', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('code');

            $table->date('date_registered');

            $table->string('province_id');
			$table->string('city_id');
			$table->bigInteger('barangay_id');

            $table->bigInteger('barangay_purok_id')->nullable();
            $table->bigInteger('barangay_street_id')->nullable();
            $table->bigInteger('barangay_business_type_id')->nullable();

            $table->string('name');
            $table->string('type')->nullable();
            $table->string('contact_no');
            $table->string('email')->nullable();
            $table->string('house_number')->nullable();
            $table->string('address')->nullable();

            $table->string('owner_name');
            $table->string('owner_contact_no');
            $table->string('owner_email')->nullable();
            $table->string('owner_address')->nullable();
            $table->longText('owner_photo')->nullable();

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
        Schema::dropIfExists('establishments');
    }
}
