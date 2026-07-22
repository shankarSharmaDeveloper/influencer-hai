<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CleanupDuplicateUgcAndPetColumns extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('influencers', function (Blueprint $table) {
            if (Schema::hasColumn('influencers', 'ugc_duration_json')) {
                $table->dropColumn('ugc_duration_json');
            }

            if (Schema::hasColumn('influencers', 'ugc_amount_json')) {
                $table->dropColumn('ugc_amount_json');
            }

            if (Schema::hasColumn('influencers', 'pet_type_json')) {
                $table->dropColumn('pet_type_json');
            }

            if (Schema::hasColumn('influencers', 'ugc_amount_old')) {
                $table->dropColumn('ugc_amount_old');
            }

            if (Schema::hasColumn('influencers', 'ugc_duration_old')) {
                $table->dropColumn('ugc_duration_old');
            }

            if (Schema::hasColumn('influencers', 'pet_type_old')) {
                $table->dropColumn('pet_type_old');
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
            //
        });
    }
}
