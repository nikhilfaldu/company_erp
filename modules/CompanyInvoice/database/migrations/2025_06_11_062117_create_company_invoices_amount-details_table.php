<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('company_invoices_amount_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('company_invoice_id')->nullable();
            $table->foreign('company_invoice_id')->references('id')->on('company_invoices')->onDelete('cascade');
            $table->decimal('rate_without_gst', 10, 2)->nullable();
            $table->decimal('rate_with_gst', 10, 2)->nullable();
            $table->decimal('discount', 10, 2)->nullable();
            $table->string('hsn_sac_code')->nullable();
            $table->string('hsn_sac_description')->nullable();
            $table->integer('quantity')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('company_invoices_amount_details');
    }
};
