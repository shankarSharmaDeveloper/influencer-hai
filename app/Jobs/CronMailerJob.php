<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\influencer_entry;

class CronMailerJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {

        $limit = 5;

        $total = influencer_entry::query()
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->count();

        if ($total === 0) {
            return;
        }

        // rotate every minute
        $offset = ((int) (now()->timestamp / 60) * $limit) % $total;

        $users = influencer_entry::query()
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->where(function ($q) {
                $q->where('form_submited', '!=', 1)
                  ->orWhereNull('form_submited');
            })
            ->select('id', 'email', 'name')
            ->orderBy('id')          // 🔑 REQUIRED
            ->offset($offset)
            ->limit($limit)
            ->get();

        if ($users->isEmpty()) {
            return;
        }

        SendInfluencerMailChunkJob::dispatch(
            $users->toArray()
        );
    }
}
