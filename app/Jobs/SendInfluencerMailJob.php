<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\CategoryNotificationMail;

class SendInfluencerMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // protected array $name;
    protected array $emails;
    protected string $subject;
    protected string $message;

    public function __construct(array $emails, string $subject, string $message)
    {
        $this->emails = $emails;
        $this->subject = $subject;
        $this->message = $message;
    }
    public function handle()
    {
        Log::info('SendInfluencerMailJob started', [
            'emails_count' => count($this->emails),
            'emails'       => $this->emails,
            'subject'      => $this->subject,
        ]);

        if (empty($this->emails)) {
            Log::warning('SendInfluencerMailJob stopped — no emails');
            return;
        }
        // foreach($this->emails as $detail){
        //     $message = str_replace('{user}',$detail['name'],$this->message);
        //     Mail::bcc($detail['email'])->send(new CategoryNotificationMail(
        //             $this->subject,
        //             $message));
        // }
        foreach ($this->emails as $chunk) {
            foreach ($chunk as $detail) {
                $message = str_replace('{user}', $detail['name'], $this->message);
                Mail::bcc($detail['email'])->send(
                    new CategoryNotificationMail(
                        $this->subject,
                        $message
                    )
                );
            }
        }
        Log::info('SendInfluencerMailJob completed successfully');
    }
}
