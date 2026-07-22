<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameUgcColumnsInDigitalAdsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('digital_ads', function (Blueprint $table) {
            $table->renameColumn('ugc_duration', 'name');
            $table->renameColumn('ugc_amount', 'amount');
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
            $table->renameColumn('name', 'ugc_duration');
            $table->renameColumn('amount', 'ugc_amount');
        });
    }
}
