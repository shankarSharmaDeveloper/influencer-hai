<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCampaignRequirementsDeliverablesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('campaign_requirements_deliverables', function (Blueprint $table) {
            if (! Schema::hasTable('campaign_requirements_deliverables')) {
                $table->id();
                $table->string('campaign_id',255);
                $table->string('deliverable_id',255);
                $table->string('value',255);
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
        Schema::dropIfExists('campaign_requirements_deliverables');
    }
}
