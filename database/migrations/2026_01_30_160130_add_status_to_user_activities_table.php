<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusToUserActivitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('user_acitvities', function (Blueprint $table) {
            $table->string('influencer_id')->nullable();
            $table->string('influencer_entry_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('user_acitvities', function (Blueprint $table) {
            $table->dropColumn('influencer_entry_id');
        });
    }
}
