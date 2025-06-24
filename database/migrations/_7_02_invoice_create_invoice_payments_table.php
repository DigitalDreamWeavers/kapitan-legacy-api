<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoicePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoice_payments', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->bigInteger('invoice_id');
            $table->decimal('amount', 10, 2)->default(0);
            $table->tinyInteger('payment_mode'); // 1: Cash; 2: Debit/Credit Card; 3: Cheque; 4: Bank Transfer;
            $table->date('payment_date');
            $table->tinyInteger('status')->default(0); // 0: PENDING; 1: CLEARED

            $table->string('bank_reference_no')->nullable();
            $table->string('bank_name')->nullable();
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
        Schema::dropIfExists('invoice_payments');
    }
}
