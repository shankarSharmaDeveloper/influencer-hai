<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropUgcShootWithFromInfluencersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('influencers', function (Blueprint $table) {
            if (Schema::hasColumn('influencers', 'ugc_shoot_with')) {
                $table->dropColumn('ugc_shoot_with');
            }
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
            if (!Schema::hasColumn('influencers', 'ugc_shoot_with')) {
                $table->string('ugc_shoot_with')->nullable();
            }
        });
    }
}
