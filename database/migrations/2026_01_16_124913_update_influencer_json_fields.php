<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateInfluencerJsonFields extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('influencers', function (Blueprint $table) {
            if (!Schema::hasColumn('influencers', 'ugc_amount_json')) {
                $table->json('ugc_amount_json')->nullable();
            }
            if (!Schema::hasColumn('influencers', 'ugc_duration_json')) {
                $table->json('ugc_duration_json')->nullable();
            }
            if (!Schema::hasColumn('influencers', 'pet_type_json')) {
                $table->json('pet_type_json')->nullable();
            }

            // Add other nullable string columns
            if (!Schema::hasColumn('influencers', 'ugc_shoot_type')) {
                $table->string('ugc_shoot_type')->nullable();
            }
            if (!Schema::hasColumn('influencers', 'ugc_shoot_with')) {
                $table->string('ugc_shoot_with')->nullable();
            }
            if (!Schema::hasColumn('influencers', 'has_pet')) {
                $table->string('has_pet')->nullable();
            }
            if (!Schema::hasColumn('influencers', 'shoot_type')) {
                $table->string('shoot_type')->nullable();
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
            $table->dropColumn([
                'ugc_amount',
                'ugc_duration',
                'pet_type',
                'ugc_shoot_type',
                'ugc_shoot_with',
                'has_pet',
                'shoot_type',
                ]);
        });
    }
}
