<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExpenseSupplierTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('expense_supplier', function (Blueprint $table) {
            $table->id();
            $table->string('supplier_name');
            $table->BigInteger('contact_no_1')->nullable();
            $table->BigInteger('contact_no_2')->nullable();
            $table->string('address')->nullable();;
            $table->string('email')->nullable();;
            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users')->onDelete('restrict');
            $table->string('remarks')->nullable();
            $table->string('supply_items')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('expense_supplier');
    }
}
