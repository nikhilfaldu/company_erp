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
        Schema::create('career_experience_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('career_id')->nullable();
            $table->foreign('career_id')->references('id')->on('career')->onDelete('cascade');
            $table->string('work_experience')->nullable();
            $table->string('previous_company')->nullable();
            $table->date('start_duration')->nullable();
            $table->date('end_duration')->nullable();
            $table->string('designation')->nullable();        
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
        Schema::dropIfExists('career_experience_details');
    }
};
