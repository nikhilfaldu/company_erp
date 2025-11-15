<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalaryGenerateTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('salary_generate', function (Blueprint $table) {
            $table->increments('id');
            $table->string('base_pay')->nullable();
            $table->string('grade_pay')->nullable();
            $table->string('DA')->nullable();
            $table->string('HRA')->nullable();
            $table->string('medical')->nullable();
            $table->string('TA')->nullable();
            $table->string('special_pay')->nullable();
            $table->string('arrears')->nullable();
            $table->string('epf')->nullable();
            $table->string('professional_tax')->nullable();
            $table->string('it')->nullable();
            $table->string('leave_days_lwp')->nullable();
            $table->string('net_total');
            $table->unsignedBigInteger('user_id');
            $table->string('created_by');
            $table->string('for_month')->nullable();
            $table->string('payment_status')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->string('bond_amount')->nullable()->default(0);
            $table->string('lwp_deduction')->nullable();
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
        Schema::dropIfExists('salary_generate');
    }
}
