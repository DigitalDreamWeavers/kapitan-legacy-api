<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBarangayDataSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('barangay_data_settings', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->bigInteger('barangay_profile_id');

            $table->tinyInteger('kapitan_merge_residents_kabataan')->default(1);
            $table->tinyInteger('kapitan_merge_establishments_kabataan')->default(1);
            $table->tinyInteger('kapitan_merge_buildings_kabataan')->default(1);
            $table->tinyInteger('kapitan_merge_documents_kabataan')->default(1);
            $table->tinyInteger('kapitan_merge_cases_kabataan')->default(1);
            $table->tinyInteger('kapitan_merge_blotters_kabataan')->default(1);

            $table->tinyInteger('kabataan_merge_residents_kapitan')->default(0);
            $table->tinyInteger('kabataan_merge_establishments_kapitan')->default(0);
            $table->tinyInteger('kabataan_merge_buildings_kapitan')->default(0);
            $table->tinyInteger('kabataan_merge_documents_kapitan')->default(0);
            $table->tinyInteger('kabataan_merge_cases_kapitan')->default(0);
            $table->tinyInteger('kabataan_merge_blotters_kapitan')->default(0);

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
        Schema::dropIfExists('barangay_data_settings');
    }
}
