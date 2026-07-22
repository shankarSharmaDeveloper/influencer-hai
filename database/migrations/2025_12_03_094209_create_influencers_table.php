<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInfluencersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('influencers', function (Blueprint $table) {
            $table->id();
            // Basic Info
            $table->string('name');
            $table->string('email');
            $table->string('contact_mobile');
            $table->string('interested_in');
            $table->string('whatsapp');
            // Social Media
            $table->string('instagram')->nullable();
            $table->string('youtube')->nullable();
            $table->string('facebook')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('twitter')->nullable();
            $table->string('other_social')->nullable();
            // Followers
            $table->integer('insta_followers')->nullable();
            $table->integer('yt_subscribers')->nullable();
            $table->integer('fb_followers')->nullable();
            $table->integer('tw_followers')->nullable();
            $table->integer('other_followers')->nullable();
            // Personal Details
            $table->string('niche');
            $table->string(column: 'age');
            $table->string('city');
            $table->string('state')->nullable();
            $table->string('country')->nullable();
            $table->string('language');
            $table->string('gender');
            // Commercials
            $table->string('reel_commercial');
            $table->string('integrated_commercial');
            $table->string('dedicated_commercial');
            $table->string('story_commercial');
            $table->string('static_commercial');
            $table->string('linkedin_commercial')->nullable();
            $table->string('facebook_commercial')->nullable();
            $table->string('twitter_commercial')->nullable();
            // Extra
            $table->text('message')->nullable();
            $table->string('ugc_creator');
            $table->string('video_editing');
            $table->string('managed_by');
            $table->tinyInteger('status')->default(1); // 1 = inProgress, 2 = accept, 3 = cancel

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('influencers');
    }
}
