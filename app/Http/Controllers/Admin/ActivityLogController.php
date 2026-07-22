<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Jobs\SendInfluencerMailJob;
use \App\Models\UserActivity as ModelUserActivity;
use App\Models\Influencer;
use App\Models\influencer_entry;
use App\Http\Controllers\Controller;
use App\Exports\UserActivityExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromArray;
use Illuminate\Support\Str;

class ActivityLogController extends Controller
{
    public function index(){
        return view('admin.activitylog.index-DataTables');
    }

    public function list(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['data' => []]);
        }

        $query = User::query()->select('id','name', 'email','created_at');
        return datatables()->of($query)
            ->addColumn('action', function ($row) {
                $btn = '<div class="d-flex gap-2">';
                $btn .= '<a href="'.route('admin.influencers.activityLog', $row->id).'"class="btn btn-primary"><i class="bi bi-eye"></i></a>';
                $btn .= '</div>';
                return $btn;
            })
            ->editColumn('created_at', function ($row) {
                return $row->created_at ? $row->created_at->format('Y-m-d') : '';
            })
            ->rawColumns(['action'])
            ->filter(function ($query) use ($request) {
                    if ($search = $request->get('search')['value']) {
                        $query->where(function ($q) use ($search) {
                            $q->where('name', 'LIKE', "%{$search}%")
                            ->orWhere('email', 'LIKE', "%{$search}%")
                            ->orWhere('created_at', 'LIKE', "%{$search}%");
                        });
                    }
                })
            ->make(true);
    }

    public function activityLog($id)
    {
        $user = $id;
        return view('admin.activitylog.list-DataTables',compact('user'));
    }

    //list
    public function activityLoglList(Request $request, $id)
    {
        $query = ModelUserActivity::query()->where('user_id', $id)->select('id','user_id','title','created_at','influencer_id','influencer_entry_id','campaign_id','subadmin_id');
        // echo("<pre>");
        // echo($query->get());
        // exit;
        $username = User::findOrFail($id)->name;
        $useremail = User::findOrFail($id)->email;
        $search = $request->input('search.value');
        $customSearch = $request->input('custom_search');
        $finalSearch = $customSearch ?: $search;
        $date = $request->input('date');
        if (!empty($finalSearch)) {
            $query->where(function ($q) use ($finalSearch) {
                $q->where('title', 'LIKE', "%{$finalSearch}%")
                ->orWhere('influencer_id', 'LIKE', "%{$finalSearch}%")
                ->orWhere('influencer_entry_id', 'LIKE', "%{$finalSearch}%")
                ->orWhere('campaign_id', 'LIKE', "%{$finalSearch}%")
                ->orWhere('subadmin_id', 'LIKE', "%{$finalSearch}%");
            });
        }
        if (!empty($date)) {
            $query->where('created_at','LIKE' ,"%{$date}%");
        }
        $getUserIds =  $this->activityLogGetUserIdQuery($request);
        return datatables()->of($query)
            // ->addColumn('action', function ($row) {
            //     return '<div class="d-flex gap-2">
            //                 <a href="' . route('admin.influencers.activitylogShow', $row->id) . '"
            //                 target="_blank"
            //                 class="btn btn-primary">
            //                 <i class="bi bi-eye"></i>
            //                 </a>
            //             </div>';
            // })
            ->addColumn('action', function ($row) {
                return '
                    <button
                        class="btn btn-primary viewActivityBtn"
                        data-id="'.$row->id.'"
                        data-bs-toggle="modal"
                        data-bs-target="#activityModal">
                        <i class="bi bi-eye"></i>
                    </button>
                ';
            })
            ->editColumn('created_at', function ($row) {
                return $row->created_at
                    ? $row->created_at->format('Y-m-d H:i:s')
                    : '';
            })
            ->with([
                'extra_data' => [
                    'influencer_ids' => (clone $query)->pluck('id')->toArray()
                ],
                "mail_send_ids" => [
                    "ids" => $getUserIds,
                ],
                "user_info" => [
                    "name" => $username,
                    "email" => $useremail,
                ]
            ])
            ->rawColumns(['action'])
            ->make(true);
    }

    public function activityLogShowOld($id)
    {
        $activity = ModelUserActivity::findOrFail($id);
        $raw = $activity->content;
        if (empty($raw)) {
            return view('admin.activitylog.show', ['activity' => $activity,'content'  => []]);
        }
        if (is_array($raw)) {
            $content = $raw;
        } else {
            $raw = (string) $raw;
            if (str_starts_with($raw, '"')) {
                $raw = trim($raw, '"');
            }
            $raw = stripslashes($raw);
            $content = json_decode($raw, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $content = [];
            }
        }
        return view('admin.activitylog.show', compact('activity', 'content'));
    }

    public function activityLogShow($id)
    {
        $activity = ModelUserActivity::findOrFail($id);

        $userName = User::where('id',$activity->user_id)->value('name');
        $userEmail = User::where('id',$activity->user_id)->value('email');

        $content = is_array($activity->content)
            ? $activity->content
            : json_decode(stripslashes(trim((string)$activity->content, '"')), true);
        $content = is_array($content) ? $content : [];

        $influencerId = $content['Influencer ID'] ?? null;

        $html = '<div">';
        $html .= '<p><strong>ID:</strong> ' . $userName . ' , '.$userEmail .'</p>';
        // $html .= '<p><strong>User ID:</strong> ' . $activity->user_id . '</p>';
        if($influencerId != null && Str::contains($activity->title, 'Viewed an Influencer through Influencers list')){
            $html .= '<p><strong>Action:</strong> ' . ($activity->title ?? '-') . '<a href="'.route('admin.influencers.show', $influencerId).'" target="_blank" class="text-primary"> View Influencer </a>'. '</p>';
        }
        elseif($influencerId != null && Str::contains($activity->title, 'Viewed an Influencer through Influencer Entry list')){
            $html .= '<p><strong>Action:</strong> ' . ($activity->title ?? '-')  . '<a href="'.route('influencer-entry.influencers.show', $influencerId).'" target="_blank" class="text-primary"> View Influencer Entry </a>'. '</p>';
        }else{
            $html .= '<p><strong>Action:</strong> ' . ($activity->title ?? '-') . '</p>';
        }
        $html .= '<hr>';

        if (!empty($content)) {
            $html .= '<div class="table-responsive">';
            $html .= '<table class="table table-bordered">';
            $html .= '<tr><th>Title</th><th>Description</th></tr>';

            foreach ($content as $key => $value) {
                $value = is_array($value) ? json_encode($value) : $value;
                $html .= '<tr>
                            <td>' . $key . '</td>
                            <td style="overflow-wrap: break-word; word-break: break-word;">' . $value . '</td>
                        </tr>';
            }

            $html .= '</table>';
            $html .= '</div>';
        } else {
            $html .= '<p>No content available</p>';
        }

        $html .= '</div>';

        return response($html);
    }

    public function activityLogSendmail(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required',
            'message' => 'required',
            'user_ids'  => 'required|array|min:1',
            'user_ids.*'=> 'required|array',
        ]);
        $userIds = $request->user_ids;
        $subject = $request->subject;
        $message = $request->message;
        $data = $userIds[0];
        $influencerUser = [];
        if(isset($data['influencer_id']) && count($data['influencer_id'])>0){
            $influencerUser = Influencer::whereIn('id', $data['influencer_id'])->select(['email','name'])->get()->toArray();
        }
        $influencerEntryUser = [];
        if(isset($data['influencer_entry_id']) && count($data['influencer_entry_id'])>0){
            $influencerEntryUser = influencer_entry::whereIn('id', $data['influencer_entry_id'])->where('is_valid_email','=',1)->whereNotNull('email')->where('email', '!=', '')->where('email', 'NOT LIKE', '%dummy%')->select(['email','name'])->get()->toArray();
            dd($influencerEntryUser);
        }
        $influencers = array_merge($influencerUser , $influencerEntryUser);
        try{
             Log::info('Dispatching mail job', [
                'emails' => $influencers,
            ]);
            SendInfluencerMailJob::dispatch($influencers,$subject,$message,);
            return response()->json([
                'success' => true,
                'message' => 'Mail job dispatched successfully to ' . count($influencers) . ' influencers'
            ]);
        }catch(exception $e){
            Log::error('Mail dispatch failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['success' => false,'message' => 'Failed to dispatch mail: ' . $e->getMessage()], 500);
        }
        return redirect()->route('admin.influencers.index')->with(['success' => 'Mail Send',]);
    }

    public function activityLogGetUserIdQuery($request)
    {
        $query = $request->input('custom_search');
        $userid =  $request->input('id');
        $date = $request->input('date');
        $getUserIdQuery = ModelUserActivity::select(
            'user_id', 'id', 'title', 'content', 'created_at', 'influencer_id', 'influencer_entry_id'
        )
        ->where('user_id', $userid)
        ->when(!empty($query) && $query != null, function ($q) use ($query) {
            $q->where(function ($sub) use ($query) {
                $sub->where('title', 'LIKE', "%{$query}%")
                    ->orWhere('content', 'LIKE', "%{$query}%")
                    ->orWhere('influencer_id', 'LIKE', "%{$query}%")
                    ->orWhere('influencer_entry_id', 'LIKE', "%{$query}%");
            });
        })
        ->when(!empty($date), function ($q) use ($date) {
                $q->where('created_at', 'LIKE', "%{$date}%");
        });
        $getUserIds =  $getUserIdQuery->select(['influencer_id' ,'influencer_entry_id'])->get()->toArray();
        $getUserIdsTemp = [];
        foreach($getUserIds as $userId){
            if($userId['influencer_entry_id']>0){
                $getUserIdsTemp['influencer_entry_id'][] = $userId['influencer_entry_id'];
            }else if($userId['influencer_id']>0){
                $getUserIdsTemp['influencer_id'][] = $userId['influencer_id'];
            }
        }
        return $getUserIdsTemp;
    }

    public function downloadUserActivity(Request $request, $id)
    {
        $allids = $request->ids;
        $allids = explode(",",$allids);
        $data = ModelUserActivity::whereIn('id', $allids)
                ->select('id','title','content','influencer_id','influencer_entry_id','campaign_id','subadmin_id','created_at')->get();
        $formatted = [];
        $formatted[] = ['ID','Title','Influencer ID','Entry ID','Campaign ID','Subadmin ID','Date','Content',];
        foreach ($data as $row) {
            $raw = $row->content;
            $content = [];
            if (!empty($raw)) {
                if (is_array($raw)) {
                    $content = $raw;
                } else {
                    $raw = (string) $raw;
                    if (str_starts_with($raw, '"')) {
                        $raw = trim($raw, '"');
                    }
                    $decoded = json_decode(stripslashes($raw), true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $content = $decoded;
                    }
                }
            }
            $contentText = '';
            if (!empty($content)) {
                foreach ($content as $key => $value) {
                    $value = $value ?? '';
                    if ($key === 'niche' && $value) {
                        $value = str_replace('||', ', ', $value);
                    }
                    if (is_array($value)) {
                        // $value = implode(',', $value);
                        $value = json_encode($value);
                    }
                    $contentText .= ucfirst(str_replace('_', ' ', $key)) . ': ' . $value . ' | ';
                }
            }
            $contentText = rtrim($contentText, ' | ');
            // Row
            $formatted[] = [
                $row->id,
                $row->title,
                $row->influencer_id,
                $row->influencer_entry_id,
                $row->campaign_id,
                $row->subadmin_id,
                $row->created_at,
                $contentText,
            ];
        }
        // ✅ Download Excel
            return Excel::download(
            new UserActivityExport($formatted),
            "user_activity_{$id}.xlsx"
        );
    }

}
