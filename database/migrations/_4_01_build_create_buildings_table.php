<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBuildingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buildings', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('code');

            $table->date('date_registered');

            $table->string('province_id');
			$table->string('city_id');
			$table->bigInteger('barangay_id');

            $table->bigInteger('barangay_purok_id')->nullable();
            $table->bigInteger('barangay_street_id')->nullable();

            $table->tinyInteger('classification'); // 1: Lot; 2: Building; 3: Lot/Building; 4: Others

            $table->string('house_number')->nullable();
            $table->string('address')->nullable();
            
            $table->string('north')->nullable();
            $table->string('south')->nullable();
            $table->string('east')->nullable();
            $table->string('west')->nullable();

            $table->string('size')->nullable();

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
        Schema::dropIfExists('buildings');
    }
}
