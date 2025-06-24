<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsInBarangaySmsSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('barangay_sms_settings', function (Blueprint $table) {
            
            $table->tinyInteger('kabataan_sms_status')->default(0);
            $table->string('kabataan_api_url')->nullable();
            $table->string('kabataan_api_code')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('barangay_sms_settings', function (Blueprint $table) {
            //
        });
    }
}
