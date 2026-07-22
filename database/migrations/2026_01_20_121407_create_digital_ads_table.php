<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDigitalAdsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('digital_ads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('influencer_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('ugc_duration');
            $table->unsignedInteger('ugc_amount');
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
        Schema::dropIfExists('digital_ads');
    }
}
