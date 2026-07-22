<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropUniqueGenderFromInfluencerEntry extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('influencer_entry', function (Blueprint $table) {
            $table->string('gender')->nullable()->change(); // Make the gender  column nullable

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
        $table->string('title')->nullable(false)->change(); // Revert it back if needed
        });
    }
}
