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
        Schema::create('user_inactive_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->date('last_working_day');
            $table->enum('notice_period_served', ['yes', 'no']);
            $table->integer('notice_period_days')->nullable();
            $table->string('resignation_reason');
            $table->string('other_reason_text')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->foreign('category_id')->references('id')->on('document_categories')->onDelete('set null');
            $table->string('other_category')->nullable();
            $table->string('termination_reason')->nullable();
            $table->enum('handover_completed', ['yes', 'no']);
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
        Schema::dropIfExists('user_inactive_details');
    }
};
