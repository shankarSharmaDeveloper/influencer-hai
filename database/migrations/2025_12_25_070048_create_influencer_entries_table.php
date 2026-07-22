<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInfluencerEntriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('influencer_entry', function (Blueprint $table) {
            if (!Schema::hasTable('influencer_entry')) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->string('contact_mobile')->unique();
                $table->string('gender');
                $table->string('instagram')->nullable();
                $table->string('facebook')->nullable();
                $table->string('linkedin')->nullable();
                $table->string('youtube')->nullable();
                $table->string('twitter')->nullable();
                $table->string('niche');
                $table->timestamps();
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
        Schema::dropIfExists('influencer_entry');
    }
}
