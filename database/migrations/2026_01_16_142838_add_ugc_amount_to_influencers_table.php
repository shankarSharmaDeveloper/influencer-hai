<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUgcAmountToInfluencersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('influencers', function (Blueprint $table) {
            if (!Schema::hasColumn('influencers', 'ugc_amount')) {
                $table->string('ugc_amount')->nullable()->after('ugc_duration');
            }

            if (!Schema::hasColumn('influencers', 'ugc_shoot_with')) {
                $table->string('ugc_shoot_with')->nullable()->after('ugc_shoot_type');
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
             if (Schema::hasColumn('influencers', 'ugc_amount')) {
                $table->dropColumn('ugc_amount');
            }

            if (Schema::hasColumn('influencers', 'ugc_shoot_with')) {
                $table->dropColumn('ugc_shoot_with');
            }
        });
    }
}
