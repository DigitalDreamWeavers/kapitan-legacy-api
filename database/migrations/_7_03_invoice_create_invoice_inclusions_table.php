<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoiceInclusionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoice_inclusions', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->bigInteger('invoice_id');
            $table->tinyInteger('inclusion_type')->default(1); // 1: OTHER INCLUSION; 2: DOMAIN & HOSTING; 3: BRANDING SMS; 4: REGULAR SMS; 5: VIRTUAL STORAGE;

            $table->date('start_date');
            $table->date('end_date');

            $table->integer('quantity')->default(1);
            $table->string('name');
            $table->longText('description')->nullable();

            $table->decimal('unit_price', 10, 2)->default(0);
            $table->decimal('amount', 10, 2)->default(0);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('tax', 10, 2)->default(0);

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
        Schema::dropIfExists('invoice_inclusions');
    }
}
