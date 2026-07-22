<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToCampaignInfluencers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('campaign_influencers', function (Blueprint $table) {
            $table->integer("influencer_quote")->after("influencer_entry_id")->nullable();
            $table->integer("brand_budget")->after("influencer_quote")->nullable();
            $table->integer("our_quote")->after("brand_budget")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('campaign_influencers', function (Blueprint $table) {
            $table->dropColumn('influencer_quote');
            $table->dropColumn('brand_budget');
            $table->dropColumn('our_quote');
        });
    }
}
