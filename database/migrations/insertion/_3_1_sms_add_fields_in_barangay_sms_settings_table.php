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
            
            $table->string('kabataan_header_name')->nullable();
            $table->string('kabataan_footer_name')->nullable();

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
