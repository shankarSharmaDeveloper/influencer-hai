<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInfluencerEntrySendMailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('influencer_entry_send_mails', function (Blueprint $table) {
            $table->id();
            $table->integer('day');
            $table->unsignedBigInteger('user_id');
            $table->string('email');
            $table->tinyInteger('mail_send')->default(0)->comment('0=Pending, 1=Sent');
            $table->timestamp('mail_send_date')->nullable();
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
        Schema::dropIfExists('influencer_entry_send_mails');
    }
}
