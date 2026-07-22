<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameAndMakeColumnNullableInCampaignPriceLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('campaign_price_logs', function (Blueprint $table) {
            $table->renameColumn('user_id', 'influencer_id');
        });

        Schema::table('campaign_price_logs', function (Blueprint $table) {
            $table->integer('influencer_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('campaign_price_logs', function (Blueprint $table) {
            $table->integer('influencer_id')->nullable(false)->change();
            $table->renameColumn('influencer_id', 'user_id');
        });
    }
}
