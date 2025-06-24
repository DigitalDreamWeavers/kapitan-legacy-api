<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');

            $table->bigInteger('transaction_year_id');
            $table->bigInteger('barangay_profile_id');

            $table->string('invoice_no'); // BCMP-ID-MMYYYY-COUNT BCMP-001-012022-001
            $table->date('invoice_date');
            $table->date('invoice_due_date');

            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            $table->decimal('amount', 10, 2)->default(0);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('tax', 10, 2)->default(0);

            $table->string('issued_invoice_no')->nullable();
            $table->string('issued_or_no')->nullable();

            $table->tinyInteger('status')->default(1); // 1: PENDING FOR PAYMENT; 2: PAID; 3: CANCELED

            $table->tinyInteger('is_delivered')->default(0);

            $table->longText('remarks')->nullable();

            $table->tinyInteger('show_left_representative')->default(1);
            $table->longText('left_representative_name')->nullable();
            $table->longText('left_representative_position')->nullable();

            $table->tinyInteger('show_right_representative')->default(0);
            $table->longText('right_representative_name')->nullable();
            $table->longText('right_representative_position')->nullable();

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
        Schema::dropIfExists('invoices');
    }
}
