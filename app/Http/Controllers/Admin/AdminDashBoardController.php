<?php

namespace App\Http\Controllers\Admin;

use App\Models\Influencer;
use App\Models\influencer_entry;
use App\Models\CampaignComment;
use App\Models\User;
use App\Models\ModulePermission;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminDashBoardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $count = influencer_entry::where('store_by', auth()->id())->selectRaw('DATE(created_at) as date, COUNT(*) as total')->groupBy('date')->pluck('total', 'date')->toArray();
        $activeEntry = influencer_entry::where('store_by', auth()->id())->where('status', 1)->count();
        $activeInfluencers = Influencer::where('status', 1)->count();
        $totalInfluencers = Influencer::selectRaw('DATE(created_at) as date, COUNT(*) as total')->groupBy('date')->orderBy('date', "desc")->pluck('total', 'date')->toArray();
        $totalInfluencer_Entry = influencer_entry::selectRaw('DATE(created_at) as date, COUNT(*) as total')->groupBy('date')->orderBy('date', "desc")->pluck('total', 'date')->toArray();
        // $reminders = CampaignComment::with('users')->whereNotNull('reminder')->whereDate('reminder', today())->latest()->orderBy('reminder', 'desc')->get();

        $reminders = CampaignComment::with('users')
            ->with('campaign')
            ->with('permission')
            ->whereNotNull('reminder')
            ->whereDate('reminder', today())
            ->latest()
            ->orderBy('reminder', 'desc')
            ->get()
            ->map(function ($reminder) {
                $now = now();
                $reminderTime = \Carbon\Carbon::parse($reminder->reminder);
                $reminder->is_expired = ($reminder->status == 0 && $now->gt($reminderTime));
                return $reminder;
            });
            $assignedToIds = ModulePermission::where('module_id',85)->pluck('user_id');
            $assignedToArray = User::whereIn('id',$assignedToIds)->pluck('name')->toArray();
            $assignedTo = implode(', ',$assignedToArray);
        $totalReminders = $reminders->count();
        return view('admin.dashboard.index', compact('count', 'activeEntry', 'totalInfluencers', 'totalInfluencer_Entry', 'activeInfluencers', 'reminders', 'totalReminders','assignedTo'));
    }

    public function updateReminderStatus($id)
    {
        try {
            $reminder = CampaignComment::findOrFail($id);

            // Toggle status: 0 -> 1, 1 -> 0
            // Note: Agar aapke database mein status 'draft'/'published' hai to:
            // $reminder->status = $reminder->status == 'draft' ? 'published' : 'draft';
            // Agar integer hai to:
            $reminder->status = $reminder->status == 0 ? 1 : 0;
            $reminder->save();

            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully',
                'new_status' => $reminder->status,
                'status_text' => $reminder->status == 0 ? 'Pending' : 'Discuss'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
