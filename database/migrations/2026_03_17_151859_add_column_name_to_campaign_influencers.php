<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnNameToCampaignInfluencers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('campaign_influencers', function (Blueprint $table) {
            $table->tinyInteger('status')->after('our_quote')->default(0)->comment('0 = pending, 1 = confirmed');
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
            $table->dropColumn('status');
        });
    }
}
