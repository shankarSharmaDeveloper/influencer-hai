<?php


namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use App\Mail\CategoryNotificationMail;
use App\Models\influencer_entry;

class InfluencerMailJob implements ShouldQueue
{
   use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected array $emails;
    protected string $subject;
    protected string $message;
    // protected array $niches;

    public function __construct(array $emails, string $subject, string $message)
    {
        $this->emails  = $emails;
        $this->subject = $subject;
        $this->message = $message;
        // $this->niches  = $niches;
    }

    public function handle()
    {
        if (empty($this->emails)) {
            return;
        }
        Mail::bcc($this->emails)
                ->send(new CategoryNotificationMail(
                    // $this->niches,
                    null,
                    $this->subject,
                    $this->message
                ));
        influencer_entry::whereIn('email', $this->emails)
            ->update([
                'mail_send'    => \DB::raw('mail_send + 1'),
                'mailing_date' => now(),
            ]);
            Log::info('InfluencerMailJob payload', [
                'emails_count' => count($this->emails),
                'emails' => $this->emails,
            ]);
        // $userName = influencer_entry::whereIn('email' , $this->emails)->select('name')->get();
        // if(empty($userName)){
        //     Mail::bcc($this->emails)
        //         ->send(new CategoryNotificationMail(
        //             // $this->niches,
        //             $userName->name,
        //             $this->subject,
        //             $this->message
        //         ));
        // }else{
        //     Mail::bcc($this->emails)
        //         ->send(new CategoryNotificationMail(
        //             // $this->niches,
        //             null,
        //             $this->subject,
        //             $this->message
        //         ));
        // }

    }
}
