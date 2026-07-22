<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CronMailer extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public string $name)
    {}

    public function build()
    {
        return $this->from(
                config('mail.from.address'),
                config('mail.from.name')
            )
            ->subject('Paid Brand Collaboration Opportunity | Influencer')
            ->view('admin.emails.influencerMailNotification')
            ->with(['name' => $this->name]);
    }
}

