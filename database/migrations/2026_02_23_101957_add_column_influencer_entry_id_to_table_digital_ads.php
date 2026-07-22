<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnInfluencerEntryIdToTableDigitalAds extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('digital_ads', function (Blueprint $table) {
            if (!Schema::hasColumn('digital_ads', 'influencer_entry_id')) {
                $table->bigInteger('influencer_entry_id')->after('influencer_id');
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
        Schema::table('digital_ads', function (Blueprint $table) {
            $table->dropColumn('influencer_entry_id');
        });
    }
}
