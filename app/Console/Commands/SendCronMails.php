<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\CronMailerJob;


class SendCronMails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cronMail:send-influencers';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send fixed influencer outreach emails';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        CronMailerJob::dispatch();

        $this->info('Influencer mails scheduled');
    }
}
