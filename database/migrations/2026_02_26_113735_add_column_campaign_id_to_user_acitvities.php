<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnCampaignIdToUserAcitvities extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('user_acitvities', function (Blueprint $table) {
            if (!Schema::hasColumn('user_acitvities', 'campaign_id')) {
                $table->unsignedInteger('campaign_id')->after('influencer_entry_id')->nullable();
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
        Schema::table('user_acitvities', function (Blueprint $table) {
            $table->dropColumn('campaign_id');
        });
    }
}
