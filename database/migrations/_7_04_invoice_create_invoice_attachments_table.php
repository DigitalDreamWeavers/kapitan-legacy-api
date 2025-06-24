<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoiceAttachmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoice_attachments', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->bigInteger('invoice_id');
            $table->tinyInteger('attachment_type')->default(1); // 1: OTHER ATTACHMENT; 2: CHEQUE ATTACHMENT;

            $table->string('name');
            $table->string('description')->nullable();

            $table->string('original_name');
            $table->string('new_name');
            $table->string('type');
            $table->integer('size');
            $table->longText('path');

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
        Schema::dropIfExists('invoice_attachments');
    }
}
