<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexToContactMobileOnInfluencerEntry extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('influencer_entry', function (Blueprint $table) {
            //
            $table->index('contact_mobile');
            $table->index('email');
            $table->index('niche');
            $table->index('name');
            $table->index('instagram');
            $table->index('facebook');
            $table->index('linkedin');
            $table->index('youtube');
            $table->index('twitter');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('influencer_entry', function (Blueprint $table) {
            //
            $table->dropIndex(['contact_mobile']);
            $table->dropIndex('contact_mobile');
            $table->dropIndex('email');
            $table->dropIndex('niche');
            $table->dropIndex('name');
            $table->dropIndex('instagram');
            $table->dropIndex('facebook');
            $table->dropIndex('linkedin');
            $table->dropIndex('youtube');
            $table->dropIndex('twitter');
        });
    }
}
