<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('short_name')->nullable();
            $table->string('image')->nullable();
            $table->string('father_name')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('marital_status')->nullable();
            $table->string('spouse_name')->nullable();
            $table->string('religion')->nullable();
            $table->string('category')->nullable();
            $table->string('gender')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('blood_group')->nullable();
            $table->string('cast')->nullable();
            $table->string('home_town')->nullable();
            $table->string('birth_place')->nullable();
            $table->string('mother_tongue')->nullable();

            $table->string('present_address')->nullable();
            $table->string('permanent_address')->nullable();

            $table->string('school')->nullable();
            $table->string('employee_type')->nullable();
            $table->string('designation')->nullable();
            $table->date('joining_date')->nullable();
            $table->string('current_activity')->nullable();
            $table->string('subjects_taught')->nullable();
            $table->integer('teaching_experience')->nullable();
            $table->integer('other_experience')->nullable();;
            $table->integer('total_experience')->nullable();
            $table->string('staff_code')->nullable();
            $table->string('school_time')->nullable();

            $table->string('bank')->nullable();
            $table->string('bank_branch')->nullable();
            $table->string('bank_ac_number')->nullable();
            $table->string('salary')->nullable();
            $table->string('name_as_per_bank_account')->nullable();
            $table->string('pan_number')->nullable();
            $table->string('aadhar_number')->nullable();
            $table->string('epf_number')->nullable();
            $table->date('epf_join_date')->nullable();
            $table->string('nominee_name')->nullable();
            $table->string('nominee_relation')->nullable();
            $table->date('nominee_dob')->nullable();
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
        Schema::dropIfExists('users_details');
    }
}
