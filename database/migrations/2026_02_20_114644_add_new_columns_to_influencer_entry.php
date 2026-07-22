<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewColumnsToInfluencerEntry extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('influencer_entry', function (Blueprint $table) {
            if (!Schema::hasColumn('influencer_entry', 'interested_in')) {
                $table->string('interested_in')->nullable()->after('contact_mobile');
            }

            if (!Schema::hasColumn('influencer_entry', 'whatsapp')) {
                $table->string('whatsapp')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'contact_country_code')) {
                $table->string('contact_country_code', 5)->nullable()->after('contact_mobile');
            }

            if (!Schema::hasColumn('influencer_entry', 'whatsapp_country_code')) {
                $table->string('whatsapp_country_code', 5)->nullable()->after('whatsapp');
            }

            if (!Schema::hasColumn('influencer_entry', 'other_social')) {
                $table->string('other_social')->nullable();
            }

            // Followers → BIGINT
            if (!Schema::hasColumn('influencer_entry', 'insta_followers')) {
                $table->bigInteger('insta_followers')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'yt_subscribers')) {
                $table->bigInteger('yt_subscribers')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'fb_followers')) {
                $table->bigInteger('fb_followers')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'tw_followers')) {
                $table->bigInteger('tw_followers')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'other_followers')) {
                $table->bigInteger('other_followers')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'age')) {
                $table->string('age')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'city')) {
                $table->string('city')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'state')) {
                $table->string('state')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'country')) {
                $table->string('country')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'language')) {
                $table->string('language')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'currency')) {
                $table->string('currency', 20)->default('INR')->after('gender');
            }

            if (!Schema::hasColumn('influencer_entry', 'reel_commercial')) {
                $table->string('reel_commercial')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'integrated_commercial')) {
                $table->string('integrated_commercial')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'dedicated_commercial')) {
                $table->string('dedicated_commercial')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'story_commercial')) {
                $table->string('story_commercial')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'static_commercial')) {
                $table->string('static_commercial')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'linkedin_commercial')) {
                $table->string('linkedin_commercial')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'facebook_commercial')) {
                $table->string('facebook_commercial')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'twitter_commercial')) {
                $table->string('twitter_commercial')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'message')) {
                $table->text('message')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'ugc_creator')) {
                $table->string('ugc_creator')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'video_editing')) {
                $table->string('video_editing')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'managed_by')) {
                $table->string('managed_by')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'manager_name')) {
                $table->string('manager_name')->nullable()->after('managed_by');
            }

            if (!Schema::hasColumn('influencer_entry', 'manager_mobile')) {
                $table->string('manager_mobile')->nullable()->after('manager_name');
            }

            if (!Schema::hasColumn('influencer_entry', 'manager_website')) {
                $table->string('manager_website')->nullable()->after('manager_mobile');
            }

            if (!Schema::hasColumn('influencer_entry', 'has_pet')) {
                $table->string('has_pet')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'pet_type')) {
                $table->string('pet_type')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'shoot_type')) {
                $table->string('shoot_type')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'tools')) {
                $table->string('tools')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'ugc_shoot_type')) {
                $table->string('ugc_shoot_type')->nullable();
            }

            if (!Schema::hasColumn('influencer_entry', 'status')) {
                $table->tinyInteger('status')->default(1)
                    ->comment('1=inProgress,2=accept,3=cancel');
            }

            if (!Schema::hasColumn('influencer_entry', 'type')) {
                $table->tinyInteger('type')->default(1)
                    ->comment('1=manual, 2=google sheet')
                    ->after('status');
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
        Schema::table('influencer_entry', function (Blueprint $table) {
            //
        });
    }
}
