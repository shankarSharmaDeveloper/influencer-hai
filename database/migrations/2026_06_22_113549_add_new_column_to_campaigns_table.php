<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewColumnToCampaignsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('campaigns', function (Blueprint $table) {
            if (!Schema::hasColumn('campaigns', 'niche')){
                $table->string('niche')->nullable()->after('platform_type');
            }
            if (!Schema::hasColumn('campaigns', 'gender')){
                $table->string('gender')->nullable()->after('niche');
            }
            if (!Schema::hasColumn('campaigns', 'city')) {
                $table->string('city')->nullable()->after('gender');
            }
            if (!Schema::hasColumn('campaigns', 'state')) {
                $table->string('state')->nullable()->after('city');
            }
            if (!Schema::hasColumn('campaigns', 'language')) {
                $table->string('language')->nullable()->after('state');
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
        Schema::table('campaigns', function (Blueprint $table) {
            //
        });
    }
}
