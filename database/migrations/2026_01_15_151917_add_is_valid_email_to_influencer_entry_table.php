<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsValidEmailToInfluencerEntryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('influencer_entry', function (Blueprint $table) {
            $table->integer('is_valid_email')
                ->nullable()
                ->comment('0 = Invalid Email, 1 = Valid Email')
                ->after('email'); // optional
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('influencer_entry', function (Blueprint $table) {
            $table->dropColumn('is_valid_email');
        });
    }
}
