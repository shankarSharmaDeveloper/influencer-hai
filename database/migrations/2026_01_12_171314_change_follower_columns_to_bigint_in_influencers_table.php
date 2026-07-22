<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeFollowerColumnsToBigintInInfluencersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('influencers', function (Blueprint $table) {
            $table->bigInteger('insta_followers')->change();
            $table->bigInteger('yt_subscribers')->change();
            $table->bigInteger('fb_followers')->change();
            $table->bigInteger('tw_followers')->change();
            $table->bigInteger('other_followers')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('influencers', function (Blueprint $table) {
            $table->integer('insta_followers')->change();
            $table->integer('yt_subscribers')->change();
            $table->integer('fb_followers')->change();
            $table->integer('tw_followers')->change();
            $table->integer('other_followers')->change();
        });
    }
}
