<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStaffLeavesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('staff_leaves', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('created_by');
            $table->string('leave_date');
            $table->string('total_days')->nullable();
            $table->string('reason');
            $table->unsignedBigInteger('leave_type_id');
            $table->string('first_leave_approver_name')->nullable();
            $table->string('first_leave_status');
            $table->string('second_leave_status');
            $table->string('final_status')->nullable();
            $table->foreign('leave_type_id')->references('id')->on('leave_type')->onDelete('restrict');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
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
        Schema::dropIfExists('first_leave_approval');
    }
}
