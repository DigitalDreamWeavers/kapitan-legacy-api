<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBarangayDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('barangay_documents', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');

            $table->bigInteger('barangay_profile_id');
            $table->bigInteger('constituent_type_id');
            $table->nullableMorphs('constituent');
            $table->morphs('template');
            
            $table->longText('view');
            $table->longText('options');
            $table->longText('content');
            $table->longText('inputs')->nullable();
            $table->longText('tables')->nullable();
            $table->longText('approvals');

            $table->longText('left_signature')->nullable();
            $table->longText('right_signature')->nullable();
            $table->longText('left_signature_substitute')->nullable();
            $table->longText('right_signature_substitute')->nullable();
            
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
        Schema::dropIfExists('barangay_documents');
    }
}
