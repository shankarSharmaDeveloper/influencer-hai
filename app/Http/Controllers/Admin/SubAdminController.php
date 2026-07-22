<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Campaign;
use App\Models\CampaignAssign;
require_once app_path('Helpers/UserActivity.php');
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SubAdminController extends Controller
{
    public function index()
    {
        return view('admin.subadmin.subadminIndex-DataTables');
    }

    public function list(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['data' => []]);
        }
        $query = User::query()->select('id', 'name', 'email','role','status', 'created_at')->whereIn('role',['subadmin','sales','BA']);

        return datatables()->of($query)
            ->addColumn('action', function ($row) {
                $btn = '<div class="d-flex gap-2">';
                    $btn .= '<button class="btn btn-sm toggle-status-btn border-0 bg-transparent" data-id="'.$row->id.'" data-status="'.$row->status.'"
                        title="'.($row->status == 1 ? 'Deactivate User' : 'Activate User').'">
                        <i class="bi '.($row->status == 1 ? 'bi-toggle-on text-success' : 'bi-toggle-off text-danger').' fs-5"></i>
                    </button>';
                    $btn .= '<a href="'.route('subadmin.influencers.subadmin.change-password', $row->id).'" class="btn btn-sm btn-primary" title="Update" style="align-content: center">
                                <i class="bi bi-pencil-square"></i>
                            </a>';
                    $btn .= '<a href="'.route('permission.moduleListIndex', $row->id).'" class="btn btn-sm btn-warning align-content-center" title="Permission" style="align-content-center">
                                 <i class="bi bi-shield-lock"></i>
                            </a>';
                    $btn .= '<button class="btn btn-success btn-campaign openCampaignModal" data-influencer-id="'.$row->id.'"><i class="bi bi-patch-plus-fill"></i></button>';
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

    public function subadminPasswordUpdateForm($id)
    {
        $user = User::where('id', $id)->whereIn('role', ['subadmin','sales','BA'])->firstOrFail();
        return view('admin.subadmin.subadminUpdatePasswordIndex', compact('user'));
    }

    public function subadminPasswordUpdate(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'nullable|string',
            'email' => 'nullable|email:filter',
            'newpass' => 'nullable',
            'confirmpass' => 'required_with:newpass|same:newpass'
        ]);
        $user = User::where('id', $id)->whereIn('role', ['subadmin','sales','BA'])->firstOrFail();

        if( isset($user->id ) && $user->id >0){
            if($request->newpass != null && isset($request->newpass)){
                    $user->update([
                        'name' => $request->name,
                        'email' => $request->email,
                        'role' => $request->role,
                        'password' => Hash::make($request->newpass),
                    ]);
            }else{
                $user->update([
                        'name' => $request->name,
                        'email' => $request->email,
                        'role' => $request->role,
                        // 'password' => Hash::make($request->newpass),
                    ]);
            }
            userActivityLog(Auth::id(), 'Sub Admin Password Updated',$user->id,null ,'influencer' ,json_encode($validated));

            return redirect()->route('subadmin.influencers.subadmin-list')->with(['success' => 'Sub Admin created successfully']);
        }else{
            return redirect()->route('subadmin.influencers.subadmin-list')->with(['error' => 'Some error occured']);
        }
    }

    public function addSubAdminIndex()
    {
        return view('admin.subadmin.newSubAdminIndex');
    }

    public function storeSubAdmin(Request $request)
    {
        try {
            $data = $request->validate([
                'name' => 'required',
                'email' => 'required|email:filter|unique:users,email',
                'role' => 'nullable|string',
                'password' => 'required',
                'confirmpass' => 'required|same:password'
            ]);
            $data['password'] = Hash::make($data['password']);
            if($request->has('sales') && $request->sales == 1){
                $data['role'] = 'sales';
            }
            $created = User::create($data);
            if($created->id >0){
                userActivityLog(Auth::id(), 'Sub Admin Added', $created->id, null ,'influencer', json_encode($data));
            }else{
                userActivityLog(Auth::id(), 'Sub Admin Creation Failed', $created->id, null , 'influencer' ,'Tried to create Sub Admin with email: ' . $created->email);
            }
            return redirect()->route('subadmin.influencers.subadmin-list')->with(['success' => 'Sub Admin created successfully']);

        } catch (\Throwable $e) {
            return back()->withError(['Error' => 'Creation failed'])->withInput();
        }
    }

    public function toggleStatus(Request $request)
    {
        $user = User::findOrFail($request->id);

        // Toggle status (1 → 0, 0 → 1)
        if($user->role == 'subadmin' || $user->role == 'sales'){
            $user->status = $user->status == 1 ? 0 : 1;
            $user->save();
        }else{
            // dd($user->role == 'subadmin');
        }

        return response()->json([
            'success' => true,
            'status' => $user->status
        ]);
    }

    public function subadminCampaignList(Request $request)
    {
        $id = $request->input('influencer_id');
        $campaignId = CampaignAssign::where('user_id' , $id)->pluck('campaign_id')->toArray();
        $campaigns = Campaign::whereIn('id',$campaignId)->with('campaignAssigns')->select('id','camaping_name','brand_name','client_name','contact_person','created_at')->latest()->get();
        return datatables()->of($campaigns)
            ->editColumn('created_at', function ($row) {
                return $row->created_at
                    ? $row->created_at->format('d-m-Y')
                    : '-';
            })
            ->addColumn('assigned_at', function ($row) use ($id) {
                return $row->campaignAssigns
                    ->where('user_id',$id)
                    ->map(function ($assign) {
                        return $assign->created_at->format('d-m-Y');
                    })
                    ->implode('<br>');
            })
            ->addColumn('action', function ($row) use ($request,$campaigns) {
            return '<button class="btn btn-danger btn-sm removeCampaign"
                    data-campaign-id="'.$row->id.'"
                    data-influencer-id="'.$request->influencer_id.'"
                    data-campaign-id="'.$row->id.'"
                    title="Remove Campaign">
                    <i class="bi bi-trash"></i>
                </button>';
            })
            ->rawColumns(['action','assigned_at'])
            ->make(true);
    }

    public function subadminRemveCampaign(Request $request)
    {
        $id = $request->input('id');
        $campaignId = $request->input('campaignId');
        $campaignRemoved = CampaignAssign::where('campaign_id',$campaignId)->where('user_id',$id)->delete();
        if ($campaignRemoved > 0) {
            userActivityLog(Auth::id(), 'Subadmin Removed from Campaign',$id, null,'influencer' ,json_encode(['Subadmin ID' => $id, 'campaign ID'=> $campaignId]));
            return response()->json([
                'success' => true,
                'message' => 'Campaign removed successfully.'
            ]);
        }
        return response()->json([
            'success' => false,
            'message' => 'Campaign assignment not found.'
        ], 404);
    }
}
