<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\GuestCampaign;
use App\Models\Campaign;
use App\Models\CampaignRequirement;
use App\Models\CampaignInfluencer;
use App\Models\Influencer;
use App\Models\influencer_entry;
use App\Models\CampaignComment;
use App\Models\CampaignInfluencerRemark;
use App\Models\Module;
use App\Models\ModulePermission;
use App\Models\GuestCampaignModule;
use App\Models\GuestCampaignPermission;
use App\Models\AdminGuestRemark;
use App\Models\GuestAdminRemark;
use App\Jobs\SendInfluencerMailJob;
require_once app_path('Helpers/UserActivity.php');
require_once app_path('Helpers/Categorry.php');
require_once app_path('Helpers/HasPermission.php');
require_once app_path('Helpers/GuestModulePermissionHelper.php');
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;


class GuestController extends Controller
{
    private function abbreviateNumber($number)
    {
        if ($number >= 1000000000) {
            return round($number / 1000000000, 1) . 'B';
        }

        if ($number >= 1000000) {
            return round($number / 1000000, 1) . 'M';
        }

        if ($number >= 1000) {
            return round($number / 1000, 1) . 'K';
        }

        return $number;
    }
    // guests list
    public function index()
    {
        if(isset(Auth::user()->role) && Auth::user()->role === 'subadmin'){
            return redirect()->back();
        }
        return view('admin.guest.index');
    }
    // datatables
    public function list(Request $request)
    {
        if ($request->ajax()) {
            $campaignId = 0;
            if ($request->filled('campaign_id')) {
                $campaignId = $request->campaign_id;
            }
            $data = User::where('role','guest')->with('guestCampaigns.campaign','campaigns')->latest();
            $assignedGuestIds = DB::table('guest_campaigns')->where('campaign_id', $campaignId)->pluck('guest_id')->toArray();
            return datatables()->of($data)
                ->addColumn('is_assigned', function ($guest) use ($assignedGuestIds) {
                    return in_array($guest['id'], $assignedGuestIds) ? 1 : 0;
                })
                ->addColumn('campaignName', function ($guest) {
                    return '<ul class="mb-0 ps-3">' .
                        $guest->guestCampaigns
                            ->map(function ($guestCampaign) {
                                return '<li>' . optional($guestCampaign->campaign)->camaping_name . '</li>';
                            })
                            ->implode('') .
                        '</ul>';
                })
                ->addColumn('brandName', function ($guest) {
                    return '<ul class="mb-0 ps-3">' .
                        $guest->campaigns->pluck('brand_name')->filter()
                            ->map(fn($brand_name) => "<li>{$brand_name}</li>")
                            ->implode('') .
                        '</ul>';
                })
                ->addColumn('clientName', function ($guest) {
                    return '<ul class="mb-0 ps-3">' .
                        $guest->campaigns->pluck('client_name')->filter()
                            ->map(fn($client_name) => "<li>{$client_name}</li>")
                            ->implode('') .
                        '</ul>';
                })
                ->addColumn('contactName', function ($guest) {
                    return '<ul class="mb-0 ps-3">' .
                        $guest->campaigns->pluck('contact_person')->filter()
                            ->map(fn($contact_person) => "<li>{$contact_person}</li>")
                            ->implode('') .
                        '</ul>';
                })
                ->addColumn('action', function ($guest) {
                    $html = '<div class="d-flex gap-1">';
                    $html .= '<button class="btn btn-sm toggle-status-btn border-0 bg-transparent" data-id="'.$guest->id.'" data-status="'.$guest->status.'"
                        title="'.($guest->status == 1 ? 'Deactivate User' : 'Activate User').'">
                        <i class="bi '.($guest->status == 1 ? 'bi-toggle-on text-success' : 'bi-toggle-off text-danger').' fs-5"></i>
                    </button>';
                    $html .= '<a href="'.route('guest.change-password', $guest->id).'" class="btn btn-sm btn-info" title="Update" style="align-content: center">
                                <i class="bi bi-pencil-square"></i>
                            </a>';
                    $html .= '<button class="btn btn-sm btn-primary open-campaign-modal"
                                    data-guest="'.$guest->id.'"
                                    title="Assign Campaign">
                                    <i class="bi bi-link-45deg"></i>
                            </button>';
                    $html .= '<a href="'.route('guests.moduleListIndex', $guest->id).'"
                                    class="btn btn-sm btn-warning"
                                    title="Permissions">
                                    <i class="bi bi-shield-lock"></i>
                            </a>';
                    $html .= '</div>';
                    return $html;
                })
                ->rawColumns(['action','campaignName','brandName','clientName','contactName'])
                ->make(true);
        }
    }

    // password Update
    public function guestPasswordUpdateForm($id)
    {
        $user = User::where('id', $id)->where('role', 'guest')->firstOrFail();
        return view('admin.guest.passwordUpdate', compact('user'));
    }
    public function guestPasswordUpdate(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'nullable|string',
            'email' => 'nullable|email:filter',
            'newpass' => 'nullable',
            'confirmpass' => 'required_with:newpass|same:newpass'
        ]);
        $user = User::where('id', $id)->where('role', 'guest')->firstOrFail();

        if( isset($user->id ) && $user->id >0){
            if($request->newpass != null && isset($request->newpass)){
                $user->update([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->newpass),
                ]);
            }else{
                $user->update([
                    'name' => $request->name,
                    'email' => $request->email,
                    // 'password' => Hash::make($request->newpass),
                ]);
            }
            userActivityLog(Auth::id(), 'Guest Password Updated',$user->id,null ,'subadmin' ,json_encode($validated));

            return response()->json([
                'status' => true,
                'message' => 'Guest password updated successfully.',
                'redirect' => route('guests.index'),
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'An error occurred.',
            ], 500);
        }
    }

     // guest campaign list
    public function guestCampaignListOld(Request $request)
    {
        // $campaigns = Campaign::select('id', 'camaping_name', 'budget_range', 'brand_name', 'client_name', 'contact_person')->latest()->get();
        $guestId = $request->guest_id;
        $campaigns = Campaign::select('campaigns.id','campaigns.camaping_name','campaigns.brand_name',DB::raw("IF(gc.campaign_id IS NOT NULL, 1, 0) as assigned"))
            ->leftJoin('guest_campaigns as gc', function ($join) use ($guestId) {
                $join->on('campaigns.id', '=', 'gc.campaign_id')
                    ->where('gc.guest_id', $guestId);
            })->orderBy('campaigns.created_at', 'desc')->get();

        return response()->json(['data' => $campaigns]);
    }

    public function guestCampaignList(Request $request)
    {
        $guestId = $request->guest_id;

        $campaigns = Campaign::select(
                'campaigns.id',
                'campaigns.camaping_name',
                'campaigns.brand_name',
                DB::raw("IF(gc.campaign_id IS NOT NULL, 1, 0) as assigned")
            )
            ->leftJoin('guest_campaigns as gc', function ($join) use ($guestId) {
                $join->on('campaigns.id', '=', 'gc.campaign_id')
                    ->where('gc.guest_id', $guestId);
            })
            ->orderBy('campaigns.created_at', 'desc');

        return datatables()->of($campaigns)->make(true);
    }
    // assign from campaign details
    public function assignGuests(Request $request)
    {
        if(isset(Auth::user()->role) && Auth::user()->role === 'subadmin'){
            return redirect()->back();
        }
        $guests = $request->input('guests');
        $campaignId = $request->input('campaign_id');
        $existing = DB::table('guest_campaigns')
            ->where('campaign_id', $campaignId)
            ->pluck('guest_id')
            ->toArray();

        $data = collect($guests)
            ->reject(fn($id) => in_array($id, $existing))
            ->map(fn($id) => [
                'guest_id' => $id,
                'campaign_id' => $campaignId,
                'created_at' => now(),
                'updated_at' => now(),
            ])->toArray();

        DB::table('guest_campaigns')->insert($data);
        $stingGuestsId = implode(',',$guests);
        userActivityLog(Auth::id(),'Guest Assigned to Campaign',Auth::id(),    $campaignId,'subadmin',json_encode(['guest_ids' => $guests,'campaign_id' => $campaignId]));
        return response()->json(['success' => true]);
    }
    // assign from guest list
    public function assignCampaignsToGuests(Request $request)
    {
        if(isset(Auth::user()->role) && Auth::user()->role === 'subadmin'){
            return redirect()->back();
        }
        $guests = $request->input('guest_id', []);
        $campaignId = $request->input('campaign_id');
        $data = [];
        foreach($campaignId as $campid){
            $existing = DB::table('guest_campaigns')->where('campaign_id', $campid)->pluck('guest_id')->toArray();
            $filtered = collect($guests)->reject(fn($id) => in_array($id, $existing))
                ->map(fn($id) => [
                    'guest_id' => $id,
                    'campaign_id' => $campid,
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            ->values()
            ->toArray();
            $data = array_merge($data, $filtered);
        }
        // insert only if data exists
        if (!empty($data)) {
            DB::table('guest_campaigns')->insert($data);
        }
        // activity log
        userActivityLog(Auth::id(),'Guest Assigned to Campaign',json_encode(['guest_ids' => $guests,'campaign_id' => $campaignId]),Auth::id(),$campaignId,'subadmin');
        return response()->json(['success' => true]);
    }
    // function to rmove guests
    public function removeGuest(Request $request){
        if(isset($request->guest_id) && isset($request->campaign_id)){
            DB::table('guest_campaigns')
            ->where('guest_id', $request->guest_id)
            ->where('campaign_id', $request->campaign_id)
            ->delete();

            return response()->json(['success' => true]);
        }
    }
    // assigned campaign index
    public function campaignIndex()
    {
        if(isset(Auth::user()->role) && Auth::user()->role === 'subadmin'){
            return redirect()->back();
        }
        $niches = getAllCategories();
        return view('admin.guest.campaignIndex', compact('niches'));
    }
    // datatables
    public function campaignDataTablesList(Request $request)
    {
        if(isset(Auth::user()->role) && Auth::user()->role === 'subadmin'){
            return redirect()->back();
        }
        $userId = Auth::id();
        $campaignId = GuestCampaign::where('guest_id', $userId)->pluck('campaign_id')->toArray();
        $campaigns = Campaign::with(['subAdmins.user', 'creator'])
            ->whereIn('id', $campaignId)
            ->latest();

        return datatables()->of($campaigns)
            ->editColumn('email', function ($row) {
                return guestModulePermissionHelper([5]) ? ($row->email ?? '-') : maskEmail($row->email ?? '');
            })
            ->editColumn('brand_name', function ($row) {
                return guestModulePermissionHelper([3]) ? ($row->brand_name ?? '-') : '-';
            })
            ->editColumn('client_name', function ($row) {
                return guestModulePermissionHelper([4]) ? ($row->client_name ?? '-') : '-';
            })
            ->editColumn('contact_person', function ($row) {
                return guestModulePermissionHelper([6]) ? ($row->contact_person ?? '-') : '-';
                // return $row->contact_person;
            })
            ->editColumn('whats_up', function ($row) {
                return guestModulePermissionHelper([7]) ? ($row->whats_up ?? '-') : maskMobile($row->whats_up ?? '');
            })
            ->editColumn('platform_type', function ($row) {
                return guestModulePermissionHelper([9]) ? ($row->platform_type ?? '-') : '-';
            })
            ->editColumn('website', function ($row) {
                return guestModulePermissionHelper([8]) ? ($row->website ?? '-') : '-';
            })
            ->addColumn('sub_admins', function ($campaign) {
                if ($campaign->subAdmins->isEmpty()) {
                    return '-';
                }
                return $campaign->subAdmins
                    ->pluck('user.name')
                    ->filter()
                    ->implode(', ');
            })
            ->addColumn('created_by', function ($campaign) {
                if ($campaign->created_by == 0) {
                    return '-';
                }
                return $campaign->creator->name;
            })
            ->addColumn('action', function ($campaign) {
                $html = '<div class="d-flex gap-1">';
                $html .= '<a href="' . route('guests.campaignShow', $campaign->id) . '" class="btn btn-sm btn-primary" title="View">
                <i class="bi bi-eye"></i>
                </a>';
                $html .= '</div>';
                return $html;
            })
            ->rawColumns(['action'])
            ->filter(function ($query) use ($request) {
                $search = $request->input('search.value');

                if (!empty($search)) {
                    $query->where(function ($q) use ($search) {
                        $q->where('camaping_name', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%")
                        ->orWhere('contact_person', 'LIKE', "%{$search}%")
                        ->orWhere('brand_name', 'LIKE', "%{$search}%")
                        ->orWhere('client_name', 'LIKE', "%{$search}%")
                        ->orWhere('whats_up', 'LIKE', "%{$search}%")
                        ->orWhere('website', 'LIKE', "%{$search}%")
                        ->orWhere('platform_type', 'LIKE', "%{$search}%")
                        ->orWhere('created_by', 'LIKE', "%{$search}%");
                    });
                }
            })
            ->make(true);
    }
    // assigned campaign details
    public function campaignShow(Request $request, $id)
    {
        if(isset(Auth::user()->role) && Auth::user()->role === 'subadmin'){
            return redirect()->back();
        }
        $campaigns = Campaign::with('CampaignRequirementsDeliverable.Deliverable')->findOrFail($id);
        // [$budget_min, $budget_max] = explode('-', $campaigns['budget_range'], 2);
        if (!empty($campaign['budget_range'])) {
            [$budget_min, $budget_max] = explode('-', $campaign['budget_range'], 2);
        } else {
            [$budget_min, $budget_max] = 0;
        }
        $requirements = explode(',', $campaigns['campaign_requirements']);
        $campaignRequirements = [];
        foreach ($requirements as $ids) {
            $campaignRequirements[] = CampaignRequirement::where('id', $ids)->value('name');
        }

        $grouped = $campaigns->CampaignRequirementsDeliverable
        ->groupBy(function ($item) {
            return $item->deliverable->campaignRequirement->name ?? 'Unknown';
        });


        $allInfluecnerUsersIds = implode(",", CampaignInfluencer::where('campaign_id', $id)->pluck('influencer_id')->toArray());
        $allInfluecnerUsersIds = explode(",", $allInfluecnerUsersIds);
        $influencerUser = Influencer::whereIn('influencers.id', $allInfluecnerUsersIds)
            ->leftJoin('campaign_influencers', function ($join) use ($id) {
                $join->on('influencers.id', '=', 'campaign_influencers.influencer_id')
                    ->where('campaign_influencers.campaign_id', $id);
            })
            ->select(
                'influencers.id',
                'influencers.name',
                'influencers.email',
                'influencers.instagram',
                'influencers.insta_followers',
                'influencers.contact_mobile',
                'campaign_influencers.influencer_quote',
                'campaign_influencers.our_quote',
                'campaign_influencers.brand_budget',
                'campaign_influencers.status',
                'campaign_influencers.is_selected',
            )
            ->orderBy('campaign_influencers.is_selected', 'desc')
            ->paginate(5);

        $allInfluecnerEntryUsersIds = implode(",", CampaignInfluencer::where('campaign_id', $id)->pluck('influencer_entry_id')->toArray());
        $allInfluecnerEntryUsersIds = explode(",", $allInfluecnerEntryUsersIds);
        $influencerEntryUser = influencer_entry::whereIn('influencer_entry.id', $allInfluecnerEntryUsersIds)
            ->leftJoin('campaign_influencers', function ($join) use ($id) {
                $join->on('influencer_entry.id', '=', 'campaign_influencers.influencer_entry_id')
                    ->where('campaign_influencers.campaign_id', $id);
            })
            ->select(
                'influencer_entry.id',
                'influencer_entry.name',
                'influencer_entry.email',
                'influencer_entry.instagram',
                'influencer_entry.insta_followers',
                'influencer_entry.contact_mobile',
                'campaign_influencers.influencer_quote',
                'campaign_influencers.our_quote',
                'campaign_influencers.brand_budget',
                'campaign_influencers.status',
                'campaign_influencers.is_selected',
            )
            ->orderBy('campaign_influencers.is_selected', 'desc')
            ->paginate(5);

        $influencerNameShowPermission = guestModulePermissionHelper([14]);
        $influencerMailShowPermission = guestModulePermissionHelper([15]);
        $influencerMobileShowPermission = guestModulePermissionHelper([16]);
        $influencerFollowersPermission = guestModulePermissionHelper([17]);

        $influencerEntryNameShowPermission = guestModulePermissionHelper([20]);
        $influencerEntryMailShowPermission = guestModulePermissionHelper([21]);
        $influencerEntryMobileShowPermission = guestModulePermissionHelper([22]);
        $influencerEntryFollowersShowPermission = guestModulePermissionHelper([23]);

        $influencerUser->getCollection()->transform(function ($item) use ($influencerMailShowPermission, $influencerMobileShowPermission,$influencerNameShowPermission,$influencerFollowersPermission) {
            if (!$influencerMailShowPermission) {
                $item->email = maskEmail($item->email);
            }
            if (!$influencerMobileShowPermission) {
                $item->contact_mobile = maskMobile($item->contact_mobile);
            }
            if (!$influencerNameShowPermission) {
                $item->name = 'Instagram';
            }
            if (!$influencerFollowersPermission) {
                $item->insta_followers = '-';
            }
            if($item->is_selected == 0){
                $item->email = maskEmail($item->email);
                $item->contact_mobile = maskMobile($item->contact_mobile);
                $item->name = maskMobile('Instagram');
                $item->insta_followers = maskMobile($item->insta_followers);
                if(isset($item->influencer_quote)){
                    $item->influencer_quote = maskMobile($item->influencer_quote);
                }
                if(isset($item->our_quote)){
                    $item->our_quote = maskMobile($item->our_quote);
                }
            }

            return $item;
        });

        $influencerEntryUser->getCollection()->transform(function ($item) use ($influencerEntryMailShowPermission, $influencerEntryMobileShowPermission,$influencerEntryNameShowPermission,$influencerFollowersPermission) {
            if (!$influencerEntryMailShowPermission) {
                $item->email = maskEmail($item->email);
            }
            if (!$influencerEntryMobileShowPermission) {
                $item->contact_mobile = maskMobile($item->contact_mobile);
            }
            if (!$influencerEntryNameShowPermission) {
                $item->name = 'Instagram';
            }
            if (!$influencerFollowersPermission) {
                $item->insta_followers = '-';
            }

            if($item->is_select == 0){
                $item->email = maskEmail($item->email);
                $item->contact_mobile = maskMobile($item->contact_mobile);
                $item->name = maskMobile('Instagram');
                $item->insta_followers = maskMobile($item->insta_followers);
                if(isset($item->influencer_quote)){
                    $item->influencer_quote = maskMobile($item->influencer_quote);
                }
                if(isset($item->our_quote)){
                    $item->our_quote = maskMobile($item->our_quote);
                }
            }
            return $item;
        });
        $guestCampaignRequirementsShow = guestModulePermissionHelper([1]);
        $guestCampaignWhatsappNumberShowPermission = guestModulePermissionHelper([7]);
        $guestCampaignWebsiteShowPermission = guestModulePermissionHelper([8]);
        $guestCampaignEmailPermission = guestModulePermissionHelper([5]);
        $guestCampaignBrandNamePermission = guestModulePermissionHelper([3]);
        $guestCampaignClientNamePermission = guestModulePermissionHelper([4]);
        $guestCampaignContactPersonPermission = guestModulePermissionHelper([6]);
        $guestCampaignPlatformPermission = guestModulePermissionHelper([9]);
        $guestCampaignBudgetPermission = guestModulePermissionHelper([10]);
        $guestCampaignTargetRegionPermission = guestModulePermissionHelper([11]);
        $guestCampaignGoalPermission = guestModulePermissionHelper([12]);
        $guestCampaignRequirementsPermission = guestModulePermissionHelper([13]);
        $guestCampaignBudgetRangePermission = guestModulePermissionHelper([108]);

        if(!$guestCampaignRequirementsShow){
            $campaignRequirements = ['-'];
        }
        if (!$guestCampaignEmailPermission) {
            $campaigns->email = maskEmail($campaigns->email);
        }
        if (!$guestCampaignWhatsappNumberShowPermission) {
            $campaigns->whats_up = maskMobile($campaigns->whats_up);
        }
        if (!$guestCampaignWebsiteShowPermission) {
            $campaigns->website = '-';
        }
        if (!$guestCampaignBrandNamePermission) {
            $campaigns->brand_name = '-';
        }
        if (!$guestCampaignClientNamePermission) {
            $campaigns->client_name = '-';
        }
        if (!$guestCampaignContactPersonPermission) {
            $campaigns->contact_person = '-';
        }
        if (!$guestCampaignPlatformPermission) {
            $campaigns->platform_type = '-';
        }
        if(!$guestCampaignBudgetPermission){
            $campaigns->followers_range = '-';
        }
        if(!$guestCampaignTargetRegionPermission){
            $campaigns->target_region_city = '-';
        }
        if(!$guestCampaignGoalPermission){
            $campaigns->campagin_goal = '-';
        }
        if(!$guestCampaignRequirementsPermission){
            $campaigns->requirements = '-';
        }
        if(!$guestCampaignBudgetRangePermission) {
            $campaigns->budget_range = '-';
        }
        $comments = CampaignComment::where('user_id', Auth::id())->where('campaign_id', $campaigns->id)->select('user_id', 'comment', 'reminder')->get()->toArray();
        if (!empty($comments) && $comments != null) {
            $commentUser = User::where('id', Auth::id())->pluck('name');
        } else {
            $commentUser = null;
        }
        $influencerRemarks = CampaignInfluencerRemark::where('user_id', Auth::id())->where('campaign_id', $campaigns->id)->whereNotNull('influencer_id')->select('user_id', 'campaign_id', 'comment', 'created_at')->get()->toArray();
        if (!empty($influencerRemarks) && $influencerRemarks != null) {
            $influencerRemarksUser = User::where('id', Auth::id())->pluck('name');
        } else {
            $influencerRemarksUser = null;
        }
        $influencerEntryRemarks = CampaignInfluencerRemark::where('user_id', Auth::id())->where('campaign_id', $campaigns->id)->whereNotNull('influencer_entry_id')->select('user_id', 'campaign_id', 'comment', 'created_at')->get()->toArray();
        if (!empty($influencerEntryRemarks) && $influencerEntryRemarks != null) {
            $influencerEntryRemarksUser = User::where('id', Auth::id())->pluck('name');
        } else {
            $influencerEntryRemarksUser = null;
        }
        $influencerQuote = CampaignInfluencer::where('campaign_id', $id)->select('influencer_quote')->paginate(5);
        $ourQuote = CampaignInfluencer::where('campaign_id', $id)->select('our_quote')->paginate(5);
        return view('admin.guest.campaignShow', compact('campaigns', 'budget_min', 'budget_max', 'campaignRequirements', 'influencerUser', 'influencerEntryUser', 'influencerQuote', 'ourQuote', 'comments', 'commentUser', 'influencerRemarksUser', 'influencerEntryRemarksUser', 'influencerRemarks', 'influencerEntryRemarks','grouped'));
    }

    public function getGuestInfluencerDataList(Request $request)
    {
        $campaignId = $request->campaign_id;
        $user = auth()->user();

        $nameShowPermission = guestModulePermissionHelper([14]);
        $mailPermission = guestModulePermissionHelper([15]);
        $mobilePermission = guestModulePermissionHelper([16]);
        $whatsappPermission = guestModulePermissionHelper([28]);
        $influencerQuotePermission = guestModulePermissionHelper([18]);
        $ourQuotePermission = guestModulePermissionHelper([19]);
        $reelPermission = guestModulePermissionHelper([48]);
        $integratedPermission = guestModulePermissionHelper([49]);
        $dedicatedPermission = guestModulePermissionHelper([50]);
        $storyPermission = guestModulePermissionHelper([51]);
        $staticPermission = guestModulePermissionHelper([52]);
        $linkedinCommercialPermission = guestModulePermissionHelper([53]);
        $facebookCommercialPermission = guestModulePermissionHelper([54]);
        $twitterCommercialPermission = guestModulePermissionHelper([55]);

        $campaign = Campaign::with('CampaignRequirementsDeliverable.Deliverable.CampaignRequirement')->findOrFail($campaignId);

        if(isset($campaign->CampaignRequirementsDeliverable[0]->deliverable->CampaignRequirement->name) && !empty($campaign->CampaignRequirementsDeliverable[0]->deliverable->CampaignRequirement->name))
        {
            $campaignRequirementName = $campaign->CampaignRequirementsDeliverable[0]->deliverable->CampaignRequirement->name;
        }else{
            $campaignRequirementName = '-';
        }
        $platformPermissions = [
            'instagram'   => guestModulePermissionHelper([29]),
            'youtube'     => guestModulePermissionHelper([30]),
            'facebook'    => guestModulePermissionHelper([31]),
            'linkedin'    => guestModulePermissionHelper([32]),
            'twitter'     => guestModulePermissionHelper([33]),
            'other_social'=> guestModulePermissionHelper([34]),
        ];
        $ids = CampaignInfluencer::where('campaign_id', $campaignId)->pluck('influencer_id');

        $query = CampaignInfluencer::
        select(
                'influencers.id',
                'influencers.name',
                'influencers.email',
                'influencers.contact_mobile',
                'influencers.interested_in',
                'influencers.whatsapp',
                'influencers.instagram',
                'influencers.youtube',
                'influencers.facebook',
                'influencers.linkedin',
                'influencers.twitter',
                'influencers.other_social',
                'influencers.insta_followers',
                'influencers.yt_subscribers',
                'influencers.fb_followers',
                'influencers.tw_followers',
                'influencers.other_followers',
                'influencers.niche',
                'influencers.age',
                'influencers.city',
                'influencers.state',
                'influencers.country',
                'influencers.language',
                'influencers.gender',
                'influencers.currency',
                'influencers.reel_commercial',
                'influencers.integrated_commercial',
                'influencers.dedicated_commercial',
                'influencers.story_commercial',
                'influencers.static_commercial',
                'influencers.linkedin_commercial',
                'influencers.facebook_commercial',
                'influencers.twitter_commercial',
                'influencers.message',
                'influencers.ugc_creator',
                'influencers.video_editing',
                'influencers.managed_by',
                'influencers.manager_name',
                'influencers.manager_mobile',
                'influencers.manager_website',
                'influencers.pet_type',
                'influencers.shoot_type',
                'influencers.tools',
                'influencers.ugc_shoot_type',
                'campaign_influencers.influencer_quote',
                'campaign_influencers.our_quote',
                'campaign_influencers.brand_budget',
                'campaign_influencers.admin_influencer_quote',
                'campaign_influencers.status',
                'campaign_influencers.is_selected'
            )
        ->where('campaign_influencers.campaign_id', $campaignId)
        ->join(
            'influencers',
            'influencers.id',
            '=',
            'campaign_influencers.influencer_id'
        )
        ->leftJoin(
            'users',
            'users.id',
            '=',
            'campaign_influencers.store_by'
        );
        if (!$request->has('order')) {
                $query->orderBy('campaign_influencers.is_selected', 'desc')
                    ->orderBy('influencers.name', 'asc');
            }else{
            $query->orderBy('is_selected','desc')
            ->orderBy('name','asc');

            }

        return datatables()->of($query)
            ->addColumn('platform', function ($row) use ($platformPermissions) {
                $platforms = [
                    'instagram' => [
                        'icon' => 'bi bi-instagram text-danger',
                        'followers' => 'insta_followers',
                        'label' => 'Followers',
                    ],
                    'youtube' => [
                        'icon' => 'bi bi-youtube text-danger',
                        'followers' => 'yt_subscribers',
                        'label' => 'Subscribers',
                    ],
                    'facebook' => [
                        'icon' => 'bi bi-facebook text-primary',
                        'followers' => 'fb_followers',
                        'label' => 'Followers',
                    ],
                    'linkedin' => [
                        'icon' => 'bi bi-linkedin text-primary',
                        'followers' => null,
                        'label' => '',
                    ],
                    'twitter' => [
                        'icon' => 'bi bi-twitter-x',
                        'followers' => 'tw_followers',
                        'label' => 'Followers',
                    ],
                    'other_social' => [
                        'icon' => 'bi bi-globe',
                        'followers' => 'other_followers',
                        'label' => 'Followers',
                    ],
                ];
                $html = '<div class="d-flex align-items-center mb-1 flex-wrap gap-1">';
                foreach ($platforms as $field => $config) {
                    if (empty($platformPermissions[$field]) || empty($row->$field)){
                        continue;
                    }
                    $url = $row->{$field};
                    if (!preg_match('#^https?://#i', $url)) {
                        $url = 'https://' . $url;
                    }
                    $html .='<a href="'.e($url).'"target="_blank"rel="noopener noreferrer">
                                <i class="'.$config['icon'].' fs-5"></i>
                            </a>';
                    if ($config['followers']) {
                        $followers = $row->{$config['followers']} ?? 0;
                        $html .= '<small>'. $this->abbreviateNumber($followers). '</small>';
                    }
                }
                $html .= '</div>';
                return $html ?: '-';
            })
            //Row class
            ->setRowClass(function ($row) {
                return $row->is_selected == 0 ? 'blur-row' : '';
            })
            //Name with condition
            ->editColumn('name', function ($row) use ($campaignRequirementName , $nameShowPermission) {
                $url = 'javascript:void(0)';
                if($nameShowPermission){
                    if ($campaignRequirementName == "Instagram Influencer Marketing") {
                        $url = str_starts_with($row->instagram, 'http')
                            ? $row->instagram
                            : 'https://www.instagram.com/'.$row->instagram.'/?hl=en';

                    } elseif ($campaignRequirementName == "Youtube Influencer Marketing") {
                        $url = str_starts_with($row->youtube, 'http')
                            ? $row->youtube
                            : 'https://www.youtube.com/'.$row->youtube.'/?hl=en';

                    } elseif ($campaignRequirementName == "Facebook") {
                        $url = str_starts_with($row->facebook, 'http')
                            ? $row->facebook
                            : 'https://www.facebook.com/'.$row->facebook.'/?hl=en';

                    } elseif ($campaignRequirementName == "Twitter") {
                        $url = str_starts_with($row->twitter, 'http')
                            ? $row->twitter
                            : 'https://www.twitter.com/'.$row->twitter.'/?hl=en';

                    } elseif ($campaignRequirementName == "Linkedin") {
                        $url = str_starts_with($row->linkedin, 'http')
                            ? $row->linkedin
                            : 'https://www.linkedin.com/'.$row->linkedin.'/?hl=en';
                    }
                } else{
                    $row->name = maskMobile($row->name);
                }
                return '<a href="'.$url.'" target="_blank">'.($row->name ?? 'Profile').'</a>';
            })
            //Email
            ->editColumn('email', function ($row) use ($mailPermission) {
                if ($row->is_selected == 0){
                    $row->email = maskEmail($row->email);
                }
                return $mailPermission ? ($row->email ?? '-') : maskEmail($row->email);
            })
            ->editColumn('whatsapp', function ($row) use ($whatsappPermission) {
                if ($row->is_selected == 0) {
                    return maskMobile($row->whatsapp);
                }

                return $whatsappPermission ? ($row->whatsapp ?? '-') : maskMobile($row->whatsapp);
            })
            //Mobile
            ->editColumn('contact_mobile', function ($row) use ($mobilePermission) {
                // if ($row->is_selected == 0){
                //     $row->contact_mobile = maskMobile($row->contact_mobile);
                // }
                // return $mobilePermission ? ($row->contact_mobile ?? '-') : maskMobile($row->contact_mobile);
                if ($row->is_selected == 0){
                    $row->contact_mobile = maskMobile($row->contact_mobile);
                }
                return $mobilePermission ? ($row->contact_mobile ?? '-') : maskMobile($row->contact_mobile);
            })
            //Followers
            ->editColumn('insta_followers', fn($row) => $row->insta_followers ?? '-')
            ->editColumn('reel_commercial', function ($row) use ($reelPermission) {
                if ($row->is_selected == 0) {
                    $row->reel_commercial = maskMobile($row->reel_commercial);

                }

                return $reelPermission ? ($row->reel_commercial ?? '-') : '****';
            })

            ->editColumn('integrated_commercial', function ($row) use ($integratedPermission) {
                if ($row->is_selected == 0) {
                    $row->integrated_commercial = maskMobile($row->integrated_commercial);

                }

                return $integratedPermission ? ($row->integrated_commercial ?? '-') : '****';
            })

            ->editColumn('dedicated_commercial', function ($row) use ($dedicatedPermission) {
                if ($row->is_selected == 0) {
                    $row->dedicated_commercial = maskMobile($row->dedicated_commercial);

                }

                return $dedicatedPermission ? ($row->dedicated_commercial ?? '-') : '****';
            })

            ->editColumn('story_commercial', function ($row) use ($storyPermission) {
                if ($row->is_selected == 0) {
                    $row->story_commercial = maskMobile($row->story_commercial);

                }

                return $storyPermission ? ($row->story_commercial ?? '-') : '****';
            })

            ->editColumn('static_commercial', function ($row) use ($staticPermission) {
                if ($row->is_selected == 0) {
                    $row->static_commercial = maskMobile($row->static_commercial);

                }

                return $staticPermission ? ($row->static_commercial ?? '-') : '****';
            })

            ->editColumn('linkedin_commercial', function ($row) use ($linkedinCommercialPermission) {
                if ($row->is_selected == 0) {
                    $row->linkedin_commercial = maskMobile($row->linkedin_commercial);
                }

                return $linkedinCommercialPermission ? ($row->linkedin_commercial ?? '-') : '****';
            })

            ->editColumn('facebook_commercial', function ($row) use ($facebookCommercialPermission) {
                if ($row->is_selected == 0) {
                    $row->facebook_commercial = maskMobile($row->facebook_commercial);
                }

                return $facebookCommercialPermission ? ($row->facebook_commercial ?? '-') : '****';
            })

            ->editColumn('twitter_commercial', function ($row) use ($twitterCommercialPermission) {
                if ($row->is_selected == 0) {
                    $row->twitter_commercial = maskMobile($row->twitter_commercial);
                }

                return $twitterCommercialPermission ? ($row->twitter_commercial ?? '-') : '****';
            })
            //Influencer Budget
            ->addColumn('influencer_quote', function ($row) use ($influencerQuotePermission) {
                if ($row->is_selected == 0){
                    $row->influencer_quote = maskMobile($row->influencer_quote);
                }
                return $influencerQuotePermission ? ($row->influencer_quote ?? '-') : '-';
            })
            //brand_cost
            ->addColumn('brand_budget', function ($row) use ($ourQuotePermission) {
                $html = '<button class="btn btn-sm brandQuotebtn"
                                                data-bs-toggle="modal"
                                                data-bs-target="#brandQuoteModal"
                                                data-value="' . $row->id . '"
                                                title="Brand Quote">
                                                <i class="bi bi-pencil"></i>
                                        </button>';

                return $row->brand_budget.' '.$html;
            })
            //Our Budget
            ->addColumn('our_quote', function ($row) use ($ourQuotePermission) {
                if ($row->is_selected == 0){
                    $row->our_quote = maskMobile($row->our_quote);
                }
                return ($ourQuotePermission ? ($row->our_quote ?? '-') : '-');
            })
            //  Action Column
            ->addColumn('action', function ($row) use ($campaignId) {
                return '
                <div class="d-flex gap-2 align-items-center">
                    <button
                        class="btn btn-sm btn-info adminRemarksToGuestEntrybtn"
                        data-value="'.$row->id.'"
                        onclick="openAdminGuestRemarkModal('.$row->id.', '.$campaignId.', \'influencer\')"
                        data-bs-toggle="modal"
                        title="Admin to Guest remark"
                        data-bs-target="#adminRemarksToGuestModal">
                        <i class="bi bi-chat-right-quote-fill text-white"></i>
                    </button>
                    <button
                        class="btn btn-sm btn-info guestRemarksToAdminbtn custom-remark-btn"
                        data-value="'.$row->id.'"
                        onclick="openGuestToAdminRemarkModal('.$row->id.', '.$campaignId.', \'influencer\')"
                        data-bs-toggle="modal"
                        title="Guest to Admin remark"
                        data-bs-target="#guestRemarksToAdminModal">
                        <i class="bi bi-chat-square-dots-fill text-white"></i>
                    </button>
                </div>';
            })
            ->rawColumns(['name','action','brand_budget','platform'])
            ->make(true);
    }

    public function getGuestInfluencerEntryDataList(Request $request)
    {
        $campaignId = $request->campaign_id;
        //Permissions
        $nameShowPermission = guestModulePermissionHelper([20]);
        $mailPermission = guestModulePermissionHelper([21]);
        $mobilePermission = guestModulePermissionHelper([22]);
        $whatsappPermission = hasModulePermission([69]);
        $influencerQuotePermission = guestModulePermissionHelper([24]);
        $ourQuotePermission = guestModulePermissionHelper([25]);
        $reelPermission = guestModulePermissionHelper([89]);
        $integratedPermission = guestModulePermissionHelper([90]);
        $dedicatedPermission = guestModulePermissionHelper([91]);
        $storyPermission = guestModulePermissionHelper([92]);
        $staticPermission = guestModulePermissionHelper([93]);
        $linkedinCommercialPermission = guestModulePermissionHelper([94]);
        $facebookCommercialPermission = guestModulePermissionHelper([95]);
        $twitterCommercialPermission = guestModulePermissionHelper([96]);

        $campaign = Campaign::with('CampaignRequirementsDeliverable.Deliverable.CampaignRequirement')->findOrFail($campaignId);

        if(isset($campaign->CampaignRequirementsDeliverable[0]->deliverable->CampaignRequirement->name) && !empty($campaign->CampaignRequirementsDeliverable[0]->deliverable->CampaignRequirement->name))
        {
            $campaignRequirementName = $campaign->CampaignRequirementsDeliverable[0]->deliverable->CampaignRequirement->name;
        }else{
            $campaignRequirementName = '-';

        }
        $platformPermissions = [
            'instagram'   => guestModulePermissionHelper([70]),
            'youtube'     => guestModulePermissionHelper([71]),
            'facebook'    => guestModulePermissionHelper([72]),
            'linkedin'    => guestModulePermissionHelper([73]),
            'twitter'     => guestModulePermissionHelper([74]),
            'other_social'=> guestModulePermissionHelper([75]),
        ];
        //Get entry IDs
        $ids = CampaignInfluencer::where('campaign_id', $campaignId)->pluck('influencer_entry_id')->filter()->toArray();

        //Query for Influencer Entry
        $query = CampaignInfluencer::
            where('campaign_influencers.campaign_id',$campaignId)
            ->join('influencer_entry','influencer_entry.id', '=', 'campaign_influencers.influencer_entry_id')
            ->leftJoin('users', 'users.id', '=', 'campaign_influencers.store_by')
            ->select(
                'influencer_entry.id',
                'influencer_entry.name',
                'influencer_entry.email',
                'influencer_entry.contact_mobile',
                'influencer_entry.interested_in',
                'influencer_entry.whatsapp',
                'influencer_entry.instagram',
                'influencer_entry.youtube',
                'influencer_entry.facebook',
                'influencer_entry.linkedin',
                'influencer_entry.twitter',
                'influencer_entry.other_social',
                'influencer_entry.insta_followers',
                'influencer_entry.yt_subscribers',
                'influencer_entry.fb_followers',
                'influencer_entry.tw_followers',
                'influencer_entry.other_followers',
                'influencer_entry.niche',
                'influencer_entry.age',
                'influencer_entry.city',
                'influencer_entry.state',
                'influencer_entry.country',
                'influencer_entry.language',
                'influencer_entry.gender',
                'influencer_entry.currency',
                'influencer_entry.reel_commercial',
                'influencer_entry.integrated_commercial',
                'influencer_entry.dedicated_commercial',
                'influencer_entry.story_commercial',
                'influencer_entry.static_commercial',
                'influencer_entry.linkedin_commercial',
                'influencer_entry.facebook_commercial',
                'influencer_entry.twitter_commercial',
                'influencer_entry.message',
                'influencer_entry.ugc_creator',
                'influencer_entry.video_editing',
                'influencer_entry.managed_by',
                'influencer_entry.manager_name',
                'influencer_entry.manager_mobile',
                'influencer_entry.manager_website',
                'influencer_entry.pet_type',
                'influencer_entry.shoot_type',
                'influencer_entry.tools',
                'influencer_entry.ugc_shoot_type',
                'campaign_influencers.influencer_quote',
                'campaign_influencers.our_quote',
                'campaign_influencers.brand_budget',
                'campaign_influencers.admin_influencer_quote',
                'campaign_influencers.status',
                'campaign_influencers.is_selected'
            );
            if (!$request->has('order')) {
                $query->orderBy('campaign_influencers.is_selected', 'desc')
                    ->orderBy('influencer_entry.name', 'asc');
            }
            // ->orderBy('is_selected','desc')
            // ->orderBy('name','asc');

        return datatables()->of($query)
            ->addColumn('platform', function ($row) use ($platformPermissions) {
                $platforms = [
                    'instagram' => [
                        'icon' => 'bi bi-instagram text-danger',
                        'followers' => 'insta_followers',
                        'base_url' => 'https://www.instagram.com/',
                    ],
                    'youtube' => [
                        'icon' => 'bi bi-youtube text-danger',
                        'followers' => 'yt_subscribers',
                        'base_url' => 'https://www.youtube.com/@',
                    ],
                    'facebook' => [
                        'icon' => 'bi bi-facebook text-primary',
                        'followers' => 'fb_followers',
                        'base_url' => 'https://www.facebook.com/',
                    ],
                    'linkedin' => [
                        'icon' => 'bi bi-linkedin text-primary',
                        'followers' => null,
                        'base_url' => 'https://www.linkedin.com/in/',
                    ],
                    'twitter' => [
                        'icon' => 'bi bi-twitter-x',
                        'followers' => 'tw_followers',
                        'base_url' => 'https://x.com/',
                    ],
                    'other_social' => [
                        'icon' => 'bi bi-globe',
                        'followers' => 'other_followers',
                        'base_url' => '',
                    ],
                ];
                $html = '<div class="d-flex align-items-center mb-1 flex-wrap gap-1">';
                foreach ($platforms as $field => $config) {
                    if (empty($platformPermissions[$field]) || empty($row->$field)){
                        continue;
                    }
                    $value = trim($row->{$field});
                    if (preg_match('#^https?://#i', $value)) {
                        // Already a full URL
                        $url = $value;
                    } else {
                        // Username or ID only
                        $url = $config['base_url'] . ltrim($value, '@');
                    }
                    $html .='<a href="'.e($url).'"target="_blank"rel="noopener noreferrer">
                                <i class="'.$config['icon'].' fs-5"></i>
                            </a>';
                    if ($config['followers']) {
                        $followers = $row->{$config['followers']} ?? 0;
                        $html .= '<small>'. $this->abbreviateNumber($followers). '</small>';
                    }
                }
                $html .= '</div>';
                return $html ?: '-';
            })
            //Row Blur
            ->setRowClass(function ($row) {
                return $row->is_selected == 0 ? 'blur-row' : '';
            })
            //Name
            // ->editColumn('name', function ($row) use ($nameShowPermission) {
            //     $url = str_starts_with($row->instagram, 'http')
            //         ? $row->instagram
            //         : 'https://www.instagram.com/'.$row->instagram.'/?hl=en';

            //     if ($row->is_selected == 0) {
            //         return '<a href="javascript:void(0)">Instagram</a>';
            //     }
            //     if (!$nameShowPermission) {
            //         return '<a href="'.$url.'" target="_blank">Instagram</a>';
            //     }
            //     return '<a href="'.$url.'" target="_blank">'.($row->name ?? '-').'</a>';
            // })
            ->editColumn('name', function ($row) use ($campaignRequirementName , $nameShowPermission) {
                $url = 'javascript:void(0)';
                if($nameShowPermission){
                    if ($campaignRequirementName == "Instagram Influencer Marketing") {
                        $url = str_starts_with($row->instagram, 'http')
                            ? $row->instagram
                            : 'https://www.instagram.com/'.$row->instagram.'/?hl=en';

                    } elseif ($campaignRequirementName == "Youtube Influencer Marketing") {
                        $url = str_starts_with($row->youtube, 'http')
                            ? $row->youtube
                            : 'https://www.youtube.com/'.$row->youtube.'/?hl=en';

                    } elseif ($campaignRequirementName == "Facebook") {
                        $url = str_starts_with($row->facebook, 'http')
                            ? $row->facebook
                            : 'https://www.facebook.com/'.$row->facebook.'/?hl=en';

                    } elseif ($campaignRequirementName == "Twitter") {
                        $url = str_starts_with($row->twitter, 'http')
                            ? $row->twitter
                            : 'https://www.twitter.com/'.$row->twitter.'/?hl=en';

                    } elseif ($campaignRequirementName == "Linkedin") {
                        $url = str_starts_with($row->linkedin, 'http')
                            ? $row->linkedin
                            : 'https://www.linkedin.com/'.$row->linkedin.'/?hl=en';
                    }
                } else{
                    $row->name = maskMobile($row->name);
                }
                return '<a href="'.$url.'" target="_blank">'.($row->name ?? 'Profile').'</a>';
            })
            //Email
            ->editColumn('email', function ($row) use ($mailPermission) {
                if ($row->is_selected == 0){
                    $row->email = maskEmail($row->email);
                }
                return $mailPermission ? ($row->email ?? '-') : maskEmail($row->email);
            })
            ->editColumn('whatsapp', function ($row) use ($whatsappPermission) {
                if ($row->is_selected == 0) {
                    return maskMobile($row->whatsapp);
                }

                return $whatsappPermission ? ($row->whatsapp ?? '-') : maskMobile($row->whatsapp);
            })
            //Mobile
            ->editColumn('contact_mobile', function ($row) use ($mobilePermission) {
                // if ($row->is_selected == 0){
                //     $row->contact_mobile = maskMobile($row->contact_mobile);
                // }
                // return $mobilePermission ? ($row->contact_mobile ?? '-') : maskMobile($row->contact_mobile);
                if ($row->is_selected == 0){
                    $row->contact_mobile = maskMobile($row->contact_mobile);
                }
                return $mobilePermission ? ($row->contact_mobile ?? '-') : maskMobile($row->contact_mobile);
            })
            //Followers
            ->editColumn('insta_followers', fn($row) => $row->insta_followers ?? '-')
            ->editColumn('reel_commercial', function ($row) use ($reelPermission) {
                if ($row->is_selected == 0) {
                    $row->reel_commercial = maskMobile($row->reel_commercial);

                }

                return $reelPermission ? ($row->reel_commercial ?? '-') : '****';
            })

            ->editColumn('integrated_commercial', function ($row) use ($integratedPermission) {
                if ($row->is_selected == 0) {
                    $row->integrated_commercial = maskMobile($row->integrated_commercial);

                }

                return $integratedPermission ? ($row->integrated_commercial ?? '-') : '****';
            })

            ->editColumn('dedicated_commercial', function ($row) use ($dedicatedPermission) {
                if ($row->is_selected == 0) {
                    $row->dedicated_commercial = maskMobile($row->dedicated_commercial);

                }

                return $dedicatedPermission ? ($row->dedicated_commercial ?? '-') : '****';
            })

            ->editColumn('story_commercial', function ($row) use ($storyPermission) {
                if ($row->is_selected == 0) {
                    $row->story_commercial = maskMobile($row->story_commercial);

                }

                return $storyPermission ? ($row->story_commercial ?? '-') : '****';
            })

            ->editColumn('static_commercial', function ($row) use ($staticPermission) {
                if ($row->is_selected == 0) {
                    $row->static_commercial = maskMobile($row->static_commercial);

                }

                return $staticPermission ? ($row->static_commercial ?? '-') : '****';
            })

            ->editColumn('linkedin_commercial', function ($row) use ($linkedinCommercialPermission) {
                if ($row->is_selected == 0) {
                    $row->linkedin_commercial = maskMobile($row->linkedin_commercial);
                }

                return $linkedinCommercialPermission ? ($row->linkedin_commercial ?? '-') : '****';
            })

            ->editColumn('facebook_commercial', function ($row) use ($facebookCommercialPermission) {
                if ($row->is_selected == 0) {
                    $row->facebook_commercial = maskMobile($row->facebook_commercial);
                }

                return $facebookCommercialPermission ? ($row->facebook_commercial ?? '-') : '****';
            })

            ->editColumn('twitter_commercial', function ($row) use ($twitterCommercialPermission) {
                if ($row->is_selected == 0) {
                    $row->twitter_commercial = maskMobile($row->twitter_commercial);
                }

                return $twitterCommercialPermission ? ($row->twitter_commercial ?? '-') : '****';
            })
            //Followers
            ->editColumn('insta_followers', function ($row) {
                if ($row->is_selected == 0) {
                    return maskMobile($row->insta_followers);
                }
                return $row->insta_followers ?? '-';
            })
            //Influencer Budget
            ->addColumn('influencer_quote', function ($row) use ($influencerQuotePermission) {
                if ($row->is_selected == 0) {
                    return $row->influencer_quote ? maskMobile($row->influencer_quote) : '-';
                }
                return $influencerQuotePermission ? ($row->influencer_quote ?? '-') : '-';
            })
            //Our Budget
            ->addColumn('brand_budget', function ($row) use ($ourQuotePermission) {
                    $html = '<button class="btn btn-sm entryBrandQuotebtn"
                            data-bs-toggle="modal"
                            title="Brand Quote"
                            data-bs-target="#entryBrandQuoteModal"
                            data-value="'.$row->id.'">
                            <i class="bi bi-pencil"></i>
                    </button>';

                if ($row->is_selected == 0) {
                    return $row->brand_budget ? maskMobile($row->brand_budget) : '-';
                }
                return $row->brand_budget.' '.$html;


            })
            //Action Buttons
            ->addColumn('action', function ($row) use ($campaignId) {
                $disabled = $row->status == 1 ? '' : '';
                return '
                <div class="d-flex gap-2 align-items-center">
                    <button
                        class="btn btn-sm btn-info guestRemarksToAdminEntrybtn"
                        '.$disabled.'
                        data-value="'.$row->id.'"
                        onclick="openAdminGuestRemarkModal('.$row->id.', '.$campaignId.', \'influencer_entry\')"
                        data-bs-toggle="modal"
                        data-bs-target="#adminRemarksToGuestEntryModal">
                        <i class="bi bi-chat-right-quote-fill text-white"></i>
                    </button>
                    <button
                        class="btn btn-sm guestRemarksToAdminEntrybtn custom-remark-btn"
                        '.$disabled.'
                        data-value="'.$row->id.'"
                        onclick="openGuestToAdminRemarkModal('.$row->id.', '.$campaignId.', \'influencer_entry\')"
                        data-bs-toggle="modal"
                        data-bs-target="#guestRemarksToAdminEntryModal">
                        <i class="bi bi-chat-square-dots-fill text-white"></i>
                    </button>
                </div>';
            })
            ->rawColumns(['name','action','brand_budget','platform'])
            ->make(true);
    }

    // permission index
    public function moduleListIndex($id){
        if(isset(Auth::user()->role) && Auth::user()->role === 'subadmin'){
            return redirect()->back();
        }
        $subadmin = User::findOrFail($id);
        $modules = GuestCampaignModule::all()->groupBy('type');
        $permissions = GuestCampaignPermission::where('guest_id', $id)
                    ->get()
                    ->keyBy('module_id');
        return view('admin.guest.modulePermission',compact('subadmin','modules','permissions'));
    }
    // storing permissions
    public function guestPermissionStore(Request $request)
    {
        if(isset(Auth::user()->role) && Auth::user()->role === 'subadmin'){
            return redirect()->back();
        }
        $anyPermissions = false;
        $moduleIds = [];
        $subadminId = $request->subadminId;
        GuestCampaignPermission::where("guest_id" , $request->subadminId)->delete();

        foreach ($request->modules ?? [] as $moduleId => $permissions) {
            // if($permissions['permission']== 0){
            //     $anyPermissions = false;
            // }else{
            //     $anyPermissions = true;
            // }
            // $moduleIds[] = $moduleId;
            // echo '<pre>';
            // print_r($permissions);
            // exit;
            if($permissions){
            //     foreach($request->modules as permission)

            GuestCampaignPermission::updateOrCreate(
                [
                    'guest_id' => $request->subadminId,
                    'module_id' => $moduleId
                ]
            );
            }
        }
        $moduleName = Module::where('id' , $moduleId)->pluck('name');
        userActivityLog(Auth::id(), 'Module Permission assigned to subadmin = '. $subadminId, $subadminId ,null, 'subadmin' ,json_encode(['Permission to = '=>$moduleName]));
        // if(!$anyPermissions){
        //     return redirect()->back()->with('error','All permissions denied of Module: '.implode(',',$moduleIds));
        // }
        return redirect()->back()->with('success','Permissions saved successfully');
    }

    public function toggleStatus(Request $request)
    {
        $user = User::findOrFail($request->id);

        // Toggle status (1 → 0, 0 → 1)
        if($user->role == 'guest'){
            $user->status = $user->status == 1 ? 0 : 1;
            $user->save();
        }

        return response()->json([
            'success' => true,
            'status' => $user->status
        ]);
    }

    // admin to guest remarks
    public function getGuestAdminInfluencerRemark($id)
    {
        $GuestAdminRemark = GuestAdminRemark::with('users')->where('influencer_id', $id)->whereNotNull('influencer_id')->get();
        return response()->json([
            'data' => $GuestAdminRemark
        ]);
    }
    public function getGuestAdminInfluencerEntryRemark($id)
    {
        $GuestAdminRemark = GuestAdminRemark::with('users')->where('influencer_entry_id', $id)->whereNotNull('influencer_entry_id')->get();
        return response()->json([
            'data' => $GuestAdminRemark
        ]);
    }
    public function guestAdminRemark(Request $request)
    {
        $guestRemark = $request->input('guestRemark');
        $guestRemarksToAdminInfluencerId = $request->input('guestRemarksToAdminInfluencerId');
        $campaignId = $request->input('campaignId');
        $guestRemarksToAdminInfluencerEntryTag = $request->input('guestRemarksToAdminInfluencerEntryTag');
        $guestRemarksToAdminInfluencerEntryId = $request->input('guestRemarksToAdminInfluencerEntryId');
        $userId = Auth::id();
        try {
            if(isset($guestRemarksToAdminInfluencerEntryTag) && $guestRemarksToAdminInfluencerEntryTag == 'InfluencerEntry'){
                GuestAdminRemark::firstOrCreate([
                    'user_id' => $userId,
                    'campaign_id' => $campaignId,
                    'influencer_entry_id' => $guestRemarksToAdminInfluencerEntryId,
                    'comment' => $guestRemark,
                ]);
                userActivityLog(Auth::id(), 'Guest Remark added to Influencer Entry', $guestRemarksToAdminInfluencerEntryId, $campaignId, 'influencer', json_encode(['Remark' => $guestRemark]));
                return response()->json(['status' => true, 'message' => 'Comment added', 'data' => $guestRemark]);
            }else{
                GuestAdminRemark::firstOrCreate([
                    'user_id' => $userId,
                    'campaign_id' => $campaignId,
                    'influencer_id' => $guestRemarksToAdminInfluencerId,
                    'comment' => $guestRemark,
                ]);
                userActivityLog(Auth::id(), 'Guest Remark added to Influencer', $guestRemarksToAdminInfluencerId, $campaignId, 'influencer', json_encode(['Remark' => $guestRemark]));
                return response()->json(['status' => true, 'message' => 'Comment added', 'data' => $guestRemark]);
            }
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occured');
            Log::error("An error occured while adding remark " . $e . getMessage());
        }
    }

    public function sendGueestMail(Request $request){
        $searchedTerm = $request->input('searched');
        $subject = $request->input('subject');
        $message = $request->input('message');
        $guests = User::where('role', 'guest')
        ->where(function ($query) use ($searchedTerm) {
            $query->where('name', 'LIKE', "%{$searchedTerm}%")
                ->orWhere('email', 'LIKE', "%{$searchedTerm}%")
                ->orWhere('mobile_no', 'LIKE', "%{$searchedTerm}%");
        })
        ->select(['email','name'])
        ->get()
        ->chunk(2)->toArray();
        $count = array_sum(array_map('count', $guests));

        try{
             Log::info(
                "Guest Mail Job started from Guest List\n" .
                json_encode([
                    'emails_count' => array_sum(array_map('count', $guests)),
                    'emails'       => array_map(fn($chunk) => array_values($chunk), $guests),
                    'subject'      => $subject,
                ], JSON_PRETTY_PRINT)
            );
            SendInfluencerMailJob::dispatch($guests,$subject,$message,);
            return response()->json([
                'success' => true,
                'message' => 'Mail job dispatched successfully to ' . $count . ' influencers'
            ]);
        }catch(exception $e){
            Log::error('Mail dispatch failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to dispatch mail: ' . $e->getMessage()
            ], 500);
        }
    }
}
