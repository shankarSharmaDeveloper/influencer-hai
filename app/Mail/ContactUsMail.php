<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactUsMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {


        return $this->subject('New Contact Us Request')
                    ->view('emails.contact_us');
        // return $this->subject($data['name'])
        //             ->view('emails.contact_us');
    }
}
