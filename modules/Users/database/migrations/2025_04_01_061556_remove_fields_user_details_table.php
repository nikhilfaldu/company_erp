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
        Schema::table('users_details', function (Blueprint $table) {
            $table->dropColumn([
                'religion',
                'category',
                'blood_group',
                'cast',
                'home_town',
                'birth_place',
                'mother_tongue',
                'school',
                'employee_type',
                'subjects_taught',
                'teaching_experience',
                'total_experience',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users_details', function (Blueprint $table) {
            $table->string('religion')->nullable();
            $table->string('category')->nullable();
            $table->string('blood_group')->nullable();
            $table->string('cast')->nullable();
            $table->string('home_town')->nullable();
            $table->string('birth_place')->nullable();
            $table->string('mother_tongue')->nullable();

        
            $table->string('school')->nullable();
            $table->string('employee_type')->nullable();
            $table->string('subjects_taught')->nullable();
            $table->integer('teaching_experience')->nullable();
            $table->integer('total_experience')->nullable();
        });
    }
};
