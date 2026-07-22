<?php

namespace App\Http\Controllers\Admin\InfluencerMail;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Mail\CategoryNotificationMail;
use App\Jobs\InfluencerMailJob;
use App\Models\Influencer;
use App\Models\influencer_entry;
require_once app_path('Helpers/Categorry.php');

class InfluencerMailController extends Controller
{
    // Show form
    public function sendMailIndex()
    {
        $niches = getAllCategories();
        return view('admin/emails/influencerMailIndex', compact('niches'));
    }

    // Handle form submit
    public function send(Request $request)
    {
        $allowed = getAllCategories();

        $validated = $request->validate([
            'niche' => 'required|array',
            'niche.*' => 'string',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);
            $niches = array_map('trim', $validated['niche']);
            $query = influencer_entry::query();
            $conditions = collect($niches)->map(fn () => "niche LIKE ?")->implode(' OR ');

            $bindings = array_map(fn ($niche) => "%{$niche}%", $niches);
            $query->whereRaw("($conditions)", $bindings)
                ->whereNotNull('email');

            $users = $query->pluck('email')->toArray();

            if (empty($users)) {
                return back()->with('error', 'No users found.');
            }

        try {
            InfluencerMailJob::dispatch(
                $users,
                $validated['subject'],
                $validated['message'],
            );
        } catch (\Exception $e) {
            return back()->with('error','An error occurred while sending emails: ' . $e->getMessage());
        }
        return back()->with('success','Mail sent successfully to ' . count($users) . ' users.');
    }
}
