<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBarangayProfilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('barangay_profiles', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('code');

            $table->string('province_id');
            $table->string('city_id');
            $table->bigInteger('barangay_id');

            $table->string('barangay_name')->nullable();
            $table->string('city_name')->nullable();
            $table->string('province_name')->nullable();

            $table->year('start_term')->nullable();
            $table->year('end_term')->nullable();

            $table->longText('address')->nullable();
            $table->string('contact_no')->nullable();
            $table->longText('tagline')->nullable();

            $table->longText('barangay_logo')->nullable();
            $table->longText('city_logo')->nullable();

            $table->bigInteger('server_capacity')->default(1000000);

            $table->bigInteger('photo_consumption')->default(0);
            $table->bigInteger('record_consumption')->default(0);
            $table->bigInteger('document_consumption')->default(0);
            $table->bigInteger('external_document_consumption')->default(0);
            $table->date('last_consumption_updated_at')->nullable();

            $table->decimal('sms_credit', 10, 2)->default(0.00);

            $table->tinyInteger('status')->default(1);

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
        Schema::dropIfExists('barangay_profiles');
    }
}
