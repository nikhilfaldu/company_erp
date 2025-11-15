<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEmailSentToRanndassEnquiriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ranndass_enquiries', function (Blueprint $table) {
            $table->boolean('email_sent')->default(false)->after('about');
        });
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ranndass_enquiries', function (Blueprint $table) {
            $table->dropColumn('email_sent');
        });
    }
};
