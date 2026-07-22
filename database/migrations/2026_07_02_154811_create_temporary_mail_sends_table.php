<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTemporaryMailSendsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('temporary_mail_sends', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('influencer_entry_id');
            $table->string('email');
            $table->unsignedBigInteger('temporary_mail_send_template_id');
            $table->dateTime('mailing_date')->nullable()->default(null);
            $table->tinyInteger('mail_send')->nullable()->default(null)->comment('1 = Sent, 0 = Not Sent');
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
        Schema::dropIfExists('temporary_mail_sends');
    }
}
