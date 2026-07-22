<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
require_once app_path('Helpers/UserActivity.php');
require_once app_path('Helpers/Categorry.php');
require_once app_path('Helpers/HasPermission.php');
use App\Models\Campaign;
use App\Models\influencer_entry;
use App\Models\Influencer;
use App\Models\User;
use App\Models\CampaignAssign;
use App\Models\CampaignInfluencer;
use App\Models\CampaignRequirement;
use App\Models\InfluencerCategoryId;
use App\Models\Category;
use App\Models\Deliverable;
use App\Models\CampaignRequirementsDeliverable;
use App\Models\CampaignComment;
use App\Models\GuestCampaign;
use App\Models\CampaignInfluencerRemark;
use App\Models\AdminGuestRemark;
use App\Models\GuestAdminRemark;
use App\Models\CampaignPriceLog;
use App\Jobs\SendInfluencerMailJob;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;


class CampaignController extends Controller
{
    public function index()
    {
        if (!hasModulePermission([41, 42, 44])) {
            return redirect()->back();
        }
        $niches = getAllCategories();
        return view('admin.campaign.index', compact('niches'));
    }

    public function dataTablesList(Request $request)
    {
        if(Auth::user()->role == 'subadmin'){
            $userId = Auth::id();
            $campaignId = CampaignAssign::where('user_id', $userId)->pluck('campaign_id')->toArray();
            $campaigns = Campaign::query()->whereIn('id', $campaignId)->latest();
        } else if(Auth::user()->role == 'sales'){
            $userId = Auth::id();
            $campaignId = CampaignAssign::where('user_id', $userId)->pluck('campaign_id')->toArray();
            $campaigns = Campaign::query()->whereIn('id', $campaignId)->orWhere('created_by', $userId)->latest();
        }  else if(Auth::user()->role == 'BA'){
            $userId = Auth::id();
            $campaignId = CampaignAssign::where('user_id', $userId)->pluck('campaign_id')->toArray();
            $campaigns = Campaign::query()->whereIn('id', $campaignId)->latest();
        }else {
            // $campaigns = Campaign::query()->with('SubAdmins')->latest();
            $campaigns = Campaign::with(['SubAdmins.user', 'creator'])->latest();
        }
        // $subAdminName = User::where('id',)
        return datatables()->of($campaigns)
            ->editColumn('camaping_name', function ($row) {
                return hasModulePermission([53]) ? ($row->camaping_name ?? '-') : '-';
            })
            ->editColumn('email', function ($row) {
                return hasModulePermission([54]) ? ($row->email ?? '-') : maskEmail($row->email ?? '');
            })
            ->editColumn('brand_name', function ($row) {
                return hasModulePermission([55]) ? ($row->brand_name ?? '-') : '-';
            })
            ->editColumn('client_name', function ($row) {
                return hasModulePermission([86]) ? ($row->client_name ?? '-') : '-';
            })
            ->editColumn('contact_person', function ($row) {
                return hasModulePermission([87]) ? ($row->contact_person ?? '-') : '-';
                // return $row->contact_person;
            })
            ->editColumn('whats_up', function ($row) {
                return hasModulePermission([56]) ? ($row->whats_up ?? '-') : maskMobile($row->whats_up ?? '');
            })
            ->editColumn('platform_type', function ($row) {
                return hasModulePermission([57]) ? ($row->platform_type ?? '-') : '-';
            })
            ->editColumn('website', function ($row) {
                return hasModulePermission([59]) ? ($row->website ?? '-') : '-';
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
                $html = '<div class="d-flex flex-wrap gap-2 align-items-center">';
                if (hasModulePermission([44])) {
                    $html .= '<a href="' . route('campaign.campaigns.show', $campaign->id) . '"
                                    class="btn btn-sm btn-primary" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>';
                } else {
                    $html .= '-';
                }
                if (hasModulePermission([42])) {
                    $html .= '<a href="' . route('campaign.campaigns.edit', $campaign->id) . '"
                                    class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil-square text-white"></i>
                                </a>';
                } else {
                    $html .= '-';
                }
                $html .= '<a href="' . route('campaign.campaign.createCampaignInfluencer', $campaign->id) . '"
                                class="btn btn-sm btn-danger" title="Influencer List">
                                <i class="bi bi-arrow-right-circle text-white"></i>
                            </a>';
                if (hasModulePermission([50])) {
                    $html .= '<button class="btn btn-sm btn-info"
                                    data-bs-toggle="modal"
                                    data-bs-target="#userModal"
                                    data-campaign-id="' . $campaign->id . '"
                                    title="Campaign Influencers Entry">
                                    <i class="bi bi-person-check text-white"></i>
                                </button>';
                } else {
                    $html .= '-';
                }
                if (hasModulePermission([49])) {
                    $html .= '<button class="btn btn-sm btn-success"
                                    data-bs-toggle="modal"
                                    data-bs-target="#influencerUserModal"
                                    data-campaign-id="' . $campaign->id . '"
                                    title="Campaign Influencers">
                                    <i class="bi bi-person-lock text-white"></i>
                                </button>';
                } else {
                    $html .= '-';
                }
                if (auth()->check() && (auth()->user()->role == 'admin')) {
                    $html .= '<button type="button"
                                    class="btn btn-sm btn-brand-mocha"
                                    data-bs-toggle="modal"
                                    data-bs-target="#subAdminUserModal"
                                    data-campaign-id="' . $campaign->id . '"
                                    title="SubAdmin">
                                    <i class="bi bi-person-lines-fill text-white"></i>
                                </button>';
                } else {
                    $html .= '-';
                }
                if(Auth::user()->role == 'admin'){
                    $html .= '<button class="btn btn-primary btn-sm openCampaignPriceLog"
                                data-campaign-id="'.$campaign->id.'"
                                title="Campaign Price Log">
                                <i class="bi bi-box-arrow-in-right"></i>
                            </button>';
                }
                if(Auth::user()->role == 'admin'){
                    $html .= '<button class="btn btn-danger btn-sm removeCampaign"
                                    data-campaign-id="'.$campaign->id.'"
                                    title="Remove Campaign">
                                    <i class="bi bi-trash"></i>
                                </button>';
                }
                $html .= '</div>';
                return $html;
            })
            ->rawColumns(['action'])
            ->filter(function ($query) use ($request) {
                if ($search = $request->get('search')['value']) {
                    $query->where(function ($q) use ($search) {
                        $q->where('camaping_name', 'LIKE', "%{$search}%")
                            ->orWhere('email', 'LIKE', "%{$search}%")
                            ->orWhere('contact_person', 'LIKE', "%{$search}%")
                            ->orWhere('brand_name', 'LIKE', "%{$search}%")
                            ->orWhere('client_name', 'LIKE', "%{$search}%")
                            ->orWhere('whats_up', 'LIKE', "%{$search}%")
                            ->orWhere('website', 'LIKE', "%{$search}%")
                            ->orWhere('platform_type', 'LIKE', "%{$search}%")
                            ->orWhere('contact_person', 'LIKE', "%{$search}%")
                            ->orWhere('created_by', 'LIKE', "%{$search}%");
                    });
                }
            })
            ->make(true);
    }

    public function create()
    {
        if (!hasModulePermission([41]) )
            return redirect()->back();
        $campaignRequirements = CampaignRequirement::pluck('id', 'name')->toArray();
        $oldRequirements = old('campaignRequirements', []);
        $deliverables = Deliverable::where('status', 1)->select('id', 'campaign_requirements_id', 'name')->get();
        $niches = getAllCategories();
        $languages = getAllLanguages();
        $states = getAllStates();
        return view('admin.campaign.create', compact('campaignRequirements', 'oldRequirements', 'deliverables','niches','languages','states'));
    }

    public function store(Request $request)
    {
        $allowed = getAllCategories();
        try {
            $data = Validator::make($request->all(), [
                'camaping_name' => 'required|string|max:255',
                'campaign_requirements' => 'nullable|array|min:1',
                'brand_name' => 'nullable|string|max:255|regex:/^[\p{L}\s\'\.-]+$/u',
                'client_name' => 'nullable|string|max:255|regex:/^[\p{L}\s\'\.-]+$/u',
                'contact_person' => 'nullable|string|max:255|regex:/^[\p{L}\s\'-]+$/u',
                // 'whats_up' => 'nullable|string|digits:10',
                'whats_up' => ['nullable', 'string', 'regex:/^\+?[0-9\s\-]{10,15}$/'],
                'email' => 'nullable|email:filter|max:255',
                'website' => 'nullable|string|max:255',
                'platform_type' => 'array|nullable',
                'platform_type*' => 'string',
                'niche' => 'sometimes|nullable|array',
                'niche.*' => ['sometimes', Rule::in($allowed)],
                'gender' => 'sometimes|nullable|array|max:3',
                'gender.*' => ['sometimes'],
                'state' => 'sometimes|nullable|array',
                'state.*' => ['sometimes'],
                'city' => 'sometimes|nullable|string',
                'language' => 'sometimes|nullable|array',
                'language.*' => ['sometimes'],
                'budget_range' => 'nullable|string|max:255',
                'followers_range' => 'nullable|string|max:255',
                'campagin_goal' => 'nullable',
                'requirements' => 'nullable',
                'target_region_city' => 'nullable|string|max:255',
            ]);
            if ($data->fails()) {
                \Log::warning("Campaign can not be added");
                return response()->json(['success' => false, 'errors' => $data->errors(), 'message' => 'Please correct the errors below.'], 422);
                // return redirect()->back()->withErrors("Please correct the errors below");
            }
            $data = $data->validated();
            $requirementsIds = [];
            if (isset($data['campaign_requirements']) && !empty($data['campaign_requirements'])) {
                foreach ($data['campaign_requirements'] as $requirements) {
                    $ids = CampaignRequirement::where('id', $requirements)->pluck('id')->toArray();
                    $requirementsIds = array_merge($requirementsIds, $ids);
                }
            }
            if (isset($data['platform_type']) && !empty($data['platform_type'])) {
                $data['platform_type'] = implode(',', $data['platform_type']);
            }
            if (isset($data['gender']) && !empty($data['gender'])) {
                $data['gender'] = implode(',', $data['gender']);
            }
            if (isset($data['language']) && !empty($data['language'])) {
                $data['language'] = implode(',', $data['language']);
            }
            if (isset($data['state']) && !empty($data['state'])) {
                $data['state'] = implode(',', $data['state']);
            }
            if (isset($data['niche']) && !empty($data['niche'])) {
                $incomingNiches = $request->niche;
                if(count($incomingNiches)>0){
                    $nicheIds = Category::whereIn('name' , $incomingNiches)->pluck('id')->toArray();
                    $data['niche'] = implode(',', $nicheIds);
                }
            }
            $data['campaign_requirements'] = implode(',', $requirementsIds);
            $data['created_by'] = Auth::id();
            $createdCampaign = Campaign::create($data);
            if(Auth::user()->role == 'subadmin'){
                CampaignAssign::firstOrCreate([
                    'campaign_id' => $createdCampaign->id,
                    'user_id' => Auth::id(),
                ]);
            }
            if (!empty($createdCampaign)) {
                userActivityLog(Auth::id(), 'Campaign created', null, $createdCampaign->id, 'influencer', json_encode($createdCampaign));
            }
            $insertArr = [];
            $campaignId = $createdCampaign['id'];
            // foreach($request->deliverable as $id => $deliverable) {
            //     if($deliverable>0)
            //         $insertArr[] = ['campaign_id'=>$campaignId, 'deliverable_id'=>$id,'value'=>$deliverable];
            // }

            if (!empty($request->deliverable) && is_array($request->deliverable)) {
                foreach ($request->deliverable as $id => $deliverable) {
                    if ($deliverable > 0) {
                        $insertArr[] = [
                            'campaign_id' => $campaignId,
                            'deliverable_id' => $id,
                            'value' => $deliverable
                        ];
                    }
                }
            }

            CampaignRequirementsDeliverable::insert($insertArr);
            // return redirect()->route('campaign.campaign.createCampaignInfluencerList',['id'=>$createdCampaign->id]);
            return response()->json(['success' => true, 'message' => 'Campaign Added Successfully', 'redirect' => route('campaign.campaign.createCampaignInfluencer',['id'=>$createdCampaign->id])], 201);
        } catch (Exception $e) {
            \Log::warning("Campaign can not be added as " . $e . getMessage());
        }
    }
    // remove campaign
    public function campaignRemove(Request $request)
    {
        $campaignId = $request->input('campaignId');
        $campaign = Campaign::findOrFail($campaignId);
        if($campaign->status == 1){
            $campaignRemoved = $campaign->update(['status'=>0]);
            userActivityLog(Auth::id(), 'Campaign Removed',null,$campaignId,null ,json_encode(['campaign ID'=> $campaignId]));
            return response()->json([
                'success' => true,
                'message' => 'Campaign removed sucessfully.'
            ]);
        }
        else{
            return response()->json([
                'success' => false,
                'message' => 'Campaign already removed.'
            ]);
        }
    }
    // storing influencer to the campaign while creating
    public function createCampaignInfluencer($id)
    {
        $campaign = Campaign::findOrFail($id);
        $niches = getAllCategories();
        $states = getAllStates();
        $languages = getAllLanguages();
        return view('admin.campaign.get-influencer-list', compact('campaign','niches','states','languages'));
    }

    public function createCampaignInfluencerList(Request $request , $id)
    {
        if (!auth()->check()) {
            return response()->json(['data' => []]);
        }
        $user = auth()->user();

        $platformColumns = [
            'instagram' => 'insta_followers',
            'youtube'   => 'yt_subscribers',
            'facebook'  => 'fb_followers',
            'twitter'   => 'tw_followers',
            'other'     => 'other_followers',
        ];

        $commercialColumns = [
            'reel_commercial' => 'reel_commercial',
            'integrated_commercial' => 'integrated_commercial',
            'dedicated_commercial' => 'dedicated_commercial',
            'story_commercial' => 'story_commercial',
            'static_commercial' => 'static_commercial',
            'linkedin_commercial' => 'linkedin_commercial',
            'facebook_commercial' => 'facebook_commercial',
            'twitter_commercial' => 'twitter_commercial',
        ];
        $min = is_numeric($request->followers_min) ? (int) $request->followers_min : 0;
        $max = is_numeric($request->followers_max) ? (int) $request->followers_max : 100000000001;

        $comMin = is_numeric($request->comercial_min) ? (int) $request->comercial_min : 0;
        $comMax = is_numeric($request->comercial_max) ? (int) $request->comercial_max : 100000000001;

        $platforms = (array) $request->platform;
        $commercial = (array) $request->commercial;
        $filter =  $request->filter;
        $campaign = Campaign::findOrFail($id);
        $allSelected = filter_var($request->all_selected, FILTER_VALIDATE_BOOLEAN);
        $excluded = is_array($request->excluded) ? $request->excluded : [];
        $assignedInfluencerIds = CampaignInfluencer::where('campaign_id', $id)->pluck('influencer_id')->toArray();

        $campaignPlatforms = array_filter((array) $campaign->platform_type);

        if($filter == 'true'){
            $query = Influencer::with('categories:id,name');
            if (filled($campaign->gender)) {
                $query->where('gender', $campaign->gender);
            }
            if (filled($campaign->city)) {
                $query->where('city', 'LIKE', "%{$campaign->city}%");
            }
            if (filled($campaign->state)) {
                $query->where('state', 'LIKE', "%{$campaign->state}%");
            }
            if (filled($campaign->language)) {
                $query->where('language', 'LIKE', "%{$campaign->language}%");
            }
            if (filled($campaign->niche)) {
                $niche = explode(',',$campaign->niche);
                $categoryQuery = Category::whereIn('id',$niche)->with(['InfluencerCategoryIds'=>function($q){
                    $q->select('influencer_id','category_id');
                }])->select('id')->get()->toArray();
                $influencerIds=[];
                foreach($categoryQuery as $category){
                    foreach($category['influencer_category_ids'] as $influencerCat){
                        if(isset($influencerCat['influencer_id']))
                            $influencerIds[] = $influencerCat['influencer_id'];
                    }
                }
                $query->whereIn('id', $influencerIds);
            }
            if (!empty($campaignPlatforms)) {
                $campaignPlatforms = explode(',', $campaign->platform);
                $query->where(function ($q) use ($campaignPlatforms) {
                    foreach ($campaignPlatforms as $platform) {
                        // Skip invalid/empty platform names
                        if (blank($platform)) {
                            continue;
                        }
                        $q->orWhere(function ($sub) use ($platform) {
                            $sub->whereNotNull(Str::lower($platform))
                                ->where(Str::lower($platform), '<>', '');
                        });
                    }
                });
            }
            $query->select(
                'id',
                'name',
                'email',
                'contact_mobile',
                'instagram',
                'insta_followers',
                'managed_by',
                'created_at'
            );
        }else{
            $query = Influencer::with('categories:id,name')->select(
                'id',
                'name',
                'email',
                'contact_mobile',
                'instagram',
                'insta_followers',
                'managed_by',
                'created_at'
            );


        if ($request->filled('query')) {
            $search = $request->input('query');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('instagram', 'LIKE', "%{$search}%")
                        ->orWhere('whatsapp', 'LIKE', "%{$search}%")
                        ->orWhere('youtube', 'LIKE', "%{$search}%")
                        ->orWhere('facebook', 'LIKE', "%{$search}%")
                        ->orWhere('linkedin', 'LIKE', "%{$search}%")
                        ->orWhere('twitter', 'LIKE', "%{$search}%")
                        ->orWhere('other_social', 'LIKE', "%{$search}%")
                        ->orWhere('manager_name', 'LIKE', "%{$search}%")
                        ->orWhere('manager_website', 'LIKE', "%{$search}%")
                        ->orWhere('manager_mobile', 'LIKE', "%{$search}%")
                        ->orWhere('tools', 'LIKE', "%{$search}%")
                        ->orWhere('state', 'LIKE', "%{$search}%")
                        ->orWhere('city', 'LIKE', "%{$search}%")
                        ->orWhere('message', 'LIKE', "%{$search}%")
                        // ->orWhere('created_at', 'LIKE' , "%{$search}%")
                        // ->orWhereRaw("DATE_FORMAT(created_at, '%Y-%m-%d %H:%i%s') LIKE ?", ["%{$search}%"])
                        ->orWhereDate('created_at', $search)
                        ->orWhere('contact_mobile', 'LIKE', "%{$search}%");
            });
        }
        if ($request->filled('niche')) {
            $categoryQuery = Category::whereIn('name',$request->niche)->with(['InfluencerCategoryIds'=>function($q){
                $q->select('influencer_id','category_id');
            }])->select('id')->get()->toArray();
            $influencerIds=[];
            foreach($categoryQuery as $category){
                foreach($category['influencer_category_ids'] as $influencerCat){

                    if(isset($influencerCat['influencer_id']))
                        $influencerIds[] = $influencerCat['influencer_id'];
                }
            }
            $query->whereIn('id', $influencerIds);
        }
        if ($request->filled('language')) {
            foreach ($request->language as $lang) {
                $query->where('language', 'LIKE', "%{$lang}%");
            }
        }
        if ($request->filled('managed_by')) {
            $query->whereIn('managed_by', $request->managed_by);
        }
        if ($request->filled('pets')) {
            foreach ($request->pets as $pet) {
                $query->where('pet_type', 'LIKE', "%{$pet}%");
            }
        }
        if ($request->filled('tools')) {
            foreach ($request->tools as $tool) {
                $query->where('tools', 'LIKE', "%{$tool}%");
            }
        }
        if ($request->filled('state')) {
            $query->whereIn('state', $request->state);
        }
        if ($request->filled('city')) {
            $query->where('city', 'LIKE', "%{$request->city}%");
        }
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }
        if ($request->filled('ugc_creator')) {
            $query->where('ugc_creator', $request->ugc_creator);
        }
        if ($request->filled('shoot_type')) {
            $query->where('shoot_type', $request->shoot_type);
        }
        if ($request->filled('ugc_shoot_type')) {
            $query->where('ugc_shoot_type', $request->ugc_shoot_type);
        }
        if ($request->filled('video_editing')) {
            $query->where('video_editing', $request->video_editing);
        }
        if ($request->filled('intrestedIn')) {
            $query->where('interested_in', $request->intrestedIn);
        }
        if ($request->filled('favorites')) {
            if ($request->favorites == "favorites_exists") {
                $query->whereHas('favorites', function ($q) {
                    $q->where('user_id', auth()->id());
                });
            }
            if ($request->favorites == "favorites_not_exists") {
                $query->whereDoesntHave('favorites', function ($q) {
                    $q->where('user_id', auth()->id());
                });
            }
        }
        // Followers
        $query->when(($min > 0 || $max != 100000000001) || !empty($platforms),
            function ($q) use ($platforms, $platformColumns, $min, $max) {
                // If specific platforms selected
                if (!empty($platforms)) {
                    $columnsToCheck = array_intersect_key($platformColumns, array_flip($platforms));
                    $q->where(function ($sub) use ($columnsToCheck, $min, $max) {
                        foreach ($columnsToCheck as $col) {
                            $sub->orWhere(function ($p) use ($col, $min, $max) {
                                $p->whereNotNull($col)
                                ->where($col, '>', 0)
                                ->when($min > 0 || $max < 100000000001, function ($qq) use ($col, $min, $max) {
                                    $qq->whereBetween($col, [$min, $max]);
                                });
                            });
                        }
                    });
                } else {
                    // No platform selected → check all
                    $followerColumns = array_values($platformColumns);
                    $q->where(function ($sub) use ($followerColumns, $min, $max) {
                        foreach ($followerColumns as $col) {
                            $sub->orWhere(function ($p) use ($col, $min, $max) {
                                $p->whereNotNull($col)
                                ->where($col, '>', 0)
                                ->when($min > 0 || $max < 100000000001, function ($qq) use ($col, $min, $max) {
                                    $qq->whereBetween($col, [$min, $max]);
                                });
                            });
                        }
                    });
                }
            }
        );
        // Commercial Range
        $query->when(($comMin > 0 || $comMax != 100000000001),
            function ($q) use ($commercial, $commercialColumns, $comMin, $comMax) {
                $columnsToCheck = !empty($commercial)
                    ? array_intersect_key($commercialColumns, array_flip($commercial))
                    : $commercialColumns;
                if (!empty($columnsToCheck)) {
                    $q->where(function ($sub) use ($columnsToCheck, $comMin, $comMax) {
                        foreach ($columnsToCheck as $col) {
                            $sub->orWhere(function ($p) use ($col, $comMin, $comMax) {
                                $p->whereNotNull($col)
                                ->where($col, '>', 0)
                                ->whereBetween($col, [$comMin, $comMax]);
                            });
                        }
                    });
                }
            }
        );
        // age
        $ageMin = is_numeric($request->age_min) ? (int) $request->age_min : null;
        $ageMax = is_numeric($request->age_max) ? (int) $request->age_max : null;
        $query->when($ageMin || $ageMax, function ($q) use ($ageMin, $ageMax) {
            if ($ageMin > 15  && $ageMax != 61) {
                $q->whereBetween('age', [$ageMin, $ageMax]);
            }
            // elseif ($ageMin > 15) {
                // dd("twoooooo");
                // $q->where('age', '>=', $ageMin);
            // } elseif ($ageMax != 61) {
                // dd("threeeee");
                // $q->where('age', '<=', $ageMax);
            // }
        });
        // sort_by
        if ($request->sortBy === 'Low-High') {
            $query->orderBy('insta_followers', 'asc');
        } elseif ($request->sortBy === 'High-Low') {
            $query->orderBy('insta_followers', 'desc');
        }
        if ($request->reel_sortBy === 'Low-High') {
            $query->orderBy('reel_commercial', 'asc');
        } elseif ($request->reel_sortBy === 'High-Low') {
            $query->orderBy('reel_commercial', 'desc');
        }
        }
        return datatables()->of($query)
            ->addColumn('select', function ($row) use ($allSelected, $excluded, $assignedInfluencerIds) {

                $checked = '';

                if ($allSelected && !in_array($row->id, $excluded) || in_array($row->id, $assignedInfluencerIds)) {
                    $checked = 'checked';
                }

                return '<input type="checkbox"
            class="influencer-checkbox"
            value="'.$row->id.'"
            '.($checked ? 'checked' : '').'>';
            })

            ->addColumn('niche', function ($row) {
                return $row->categories->pluck('name')->implode(', ');
            })

            ->editColumn('email', function ($row) {
                if (!isset($row->email)) {
                    return '-';
                }
                return hasModulePermission([25])
                    ? $row->email
                    : maskEmail($row->email);
            })
            ->editColumn('contact_mobile', function ($row) {
                if (!isset($row->contact_mobile)) {
                    return '-';
                }
                return hasModulePermission([26]) ? $row->contact_mobile : maskMobile($row->contact_mobile);
            })
            ->addColumn('action', function ($row) {
                $btn = '<div class="d-flex gap-2">';
                if (hasModulePermission([24])) {
                    $btn .= '<a href="'.route('admin.influencers.show',$row->id).'" target="_blank" class="btn btn-primary"><i class="bi bi-eye"></i></a>';
                }else{
                    $btn .= '-';
                }
                if (hasModulePermission([22])) {
                    $btn .= '<a href="'.route('admin.influencers.edit',$row->id).'" class="btn btn-warning"><i class="bi bi-pencil"></i></a>';
                }else{
                    $btn .= '-';
                }
                if (hasModulePermission([49])) {
                    $btn .= '<button class="btn btn-success btn-campaign openCampaignModal" data-influencer-id="'.$row->id.'"><i class="bi bi-patch-plus-fill"></i></button>';
                }else{
                    $btn .= '-';
                }
                $btn .= '</div>';
                return $btn;
            })
            ->editColumn('created_at', function ($row) {
                return $row->created_at ? $row->created_at->format('Y-m-d H:i:s') : '';
            })
            ->rawColumns(['action','select'])
            ->make(true);
    }

    public function saveCampaignInfluencer(Request $request)
    {
        $campaignId = $request->campaign_id;
        $allSelected = filter_var($request->all_selected, FILTER_VALIDATE_BOOLEAN);
        $excluded = is_array($request->excluded_ids) ? $request->excluded_ids : [];
        $influencerIds = [];

        if ($allSelected) {
            $platformColumns = [
                'instagram' => 'insta_followers',
                'youtube'   => 'yt_subscribers',
                'facebook'  => 'fb_followers',
                'twitter'   => 'tw_followers',
                'other'     => 'other_followers',
            ];

            $commercialColumns = [
                'reel_commercial' => 'reel_commercial',
                'integrated_commercial' => 'integrated_commercial',
                'dedicated_commercial' => 'dedicated_commercial',
                'story_commercial' => 'story_commercial',
                'static_commercial' => 'static_commercial',
                'linkedin_commercial' => 'linkedin_commercial',
                'facebook_commercial' => 'facebook_commercial',
                'twitter_commercial' => 'twitter_commercial',
            ];

            $min = is_numeric($request->followers_min) ? (int) $request->followers_min : 0;
            $max = is_numeric($request->followers_max) ? (int) $request->followers_max : 100000000001;

            $comMin = is_numeric($request->comercial_min) ? (int) $request->comercial_min : 0;
            $comMax = is_numeric($request->comercial_max) ? (int) $request->comercial_max : 100000000001;

            $platforms = (array) $request->platform;
            $commercial = (array) $request->commercial;

            $campaign = Campaign::findOrFail($campaignId);
            $campaignPlatforms = array_filter((array) $campaign->platform_type);

            $hasFilters =
            $request->filled('query') ||
            $request->followers_min > 0 ||
            $request->followers_max < 100000000001 ||
            $request->comercial_min > 0 ||
            $request->comercial_max < 100000000001 ||
            filled($request->niche) ||
            filled($request->language) ||
            filled($request->platform) ||
            filled($request->commercial) ||
            filled($request->state) ||
            filled($request->city) ||
            filled($request->gender) ||
            filled($request->ugc_creator) ||
            filled($request->shoot_type) ||
            filled($request->ugc_shoot_type) ||
            filled($request->video_editing) ||
            filled($request->pets) ||
            filled($request->tools) ||
            filled($request->managed_by);

            $query = Influencer::with('categories:id,name');

            if (filled($campaign->gender)&& !$hasFilters) {
                $query->where('gender', $campaign->gender);
            }
            if (filled($campaign->city)&& !$hasFilters) {
                $query->where('city', 'LIKE', "%{$campaign->city}%");
            }
            if (filled($campaign->state)&& !$hasFilters) {
                $query->where('state', 'LIKE', "%{$campaign->state}%");
            }
            if (filled($campaign->language)&& !$hasFilters) {
                $query->where('language', 'LIKE', "%{$campaign->language}%");
            }
            if (filled($campaign->niche) && !$hasFilters) {
                $niche = explode(',', $campaign->niche);
                $categoryQuery = Category::whereIn('id',$niche)->with(['InfluencerCategoryIds'=>function($q){
                    $q->select('influencer_id','category_id');
                }])->select('id')->get()->toArray();
                $influencerIdsForSearch=[];
                foreach($categoryQuery as $category){
                    foreach($category['influencer_category_ids'] as $influencerCat){
                        if(isset($influencerCat['influencer_id'])) {
                            $influencerIdsForSearch[] = $influencerCat['influencer_id'];
                        }
                    }
                }
                $query->whereIn('id', $influencerIdsForSearch);
            }
            if (!empty($campaignPlatforms)&& !$hasFilters) {
                $query->where(function ($q) use ($campaignPlatforms) {
                    foreach ($campaignPlatforms as $platform) {
                        if (blank($platform)) {
                            continue;
                        }
                        $q->orWhere(function ($sub) use ($platform) {
                            $sub->whereNotNull($platform)
                                ->where($platform, '<>', '');
                        });
                    }
                });
            }

            if ($request->filled('query')) {
                $search = $request->input('query');
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%")
                        ->orWhere('instagram', 'LIKE', "%{$search}%")
                        ->orWhere('whatsapp', 'LIKE', "%{$search}%")
                        ->orWhere('youtube', 'LIKE', "%{$search}%")
                        ->orWhere('facebook', 'LIKE', "%{$search}%")
                        ->orWhere('linkedin', 'LIKE', "%{$search}%")
                        ->orWhere('twitter', 'LIKE', "%{$search}%")
                        ->orWhere('other_social', 'LIKE', "%{$search}%")
                        ->orWhere('manager_name', 'LIKE', "%{$search}%")
                        ->orWhere('manager_website', 'LIKE', "%{$search}%")
                        ->orWhere('manager_mobile', 'LIKE', "%{$search}%")
                        ->orWhere('tools', 'LIKE', "%{$search}%")
                        ->orWhere('state', 'LIKE', "%{$search}%")
                        ->orWhere('city', 'LIKE', "%{$search}%")
                        ->orWhere('message', 'LIKE', "%{$search}%")
                        ->orWhereDate('created_at', $search)
                        ->orWhere('contact_mobile', 'LIKE', "%{$search}%");
                });
            }
            if ($request->filled('niche')) {
                $categoryQuery = Category::whereIn('name',$request->niche)->with(['InfluencerCategoryIds'=>function($q){
                    $q->select('influencer_id','category_id');
                }])->select('id')->get()->toArray();
                $influencerIdsForSearch=[];
                foreach($categoryQuery as $category){
                    foreach($category['influencer_category_ids'] as $influencerCat){
                        if(isset($influencerCat['influencer_id'])) {
                            $influencerIdsForSearch[] = $influencerCat['influencer_id'];
                        }
                    }
                }
                $query->whereIn('id', $influencerIdsForSearch);
            }
            if ($request->filled('language')) {
                foreach ($request->language as $lang) {
                    $query->where('language', 'LIKE', "%{$lang}%");
                }
            }
            if ($request->filled('managed_by')) {
                $query->whereIn('managed_by', $request->managed_by);
            }
            if ($request->filled('pets')) {
                foreach ($request->pets as $pet) {
                    $query->where('pet_type', 'LIKE', "%{$pet}%");
                }
            }
            if ($request->filled('tools')) {
                foreach ($request->tools as $tool) {
                    $query->where('tools', 'LIKE', "%{$tool}%");
                }
            }
            if ($request->filled('state')) {
                $query->whereIn('state', $request->state);
            }
            if ($request->filled('city')) {
                $query->where('city', 'LIKE', "%{$request->city}%");
            }
            if ($request->filled('gender')) {
                $query->where('gender', $request->gender);
            }
            if ($request->filled('ugc_creator')) {
                $query->where('ugc_creator', $request->ugc_creator);
            }
            if ($request->filled('shoot_type')) {
                $query->where('shoot_type', $request->shoot_type);
            }
            if ($request->filled('ugc_shoot_type')) {
                $query->where('ugc_shoot_type', $request->ugc_shoot_type);
            }
            if ($request->filled('video_editing')) {
                $query->where('video_editing', $request->video_editing);
            }
            if ($request->filled('intrestedIn')) {
                $query->where('interested_in', $request->intrestedIn);
            }
            if ($request->filled('favorites')) {
                if ($request->favorites == "favorites_exists") {
                    $query->whereHas('favorites', function ($q) {
                        $q->where('user_id', auth()->id());
                    });
                }
                if ($request->favorites == "favorites_not_exists") {
                    $query->whereDoesntHave('favorites', function ($q) {
                        $q->where('user_id', auth()->id());
                    });
                }
            }
            $query->when(( $min > 0 || $max != 100000000001) || !empty($platforms),
                function ($q) use ($platforms, $platformColumns, $min, $max) {
                    if (!empty($platforms)) {
                        $columnsToCheck = array_intersect_key($platformColumns, array_flip($platforms));
                        $q->where(function ($sub) use ($columnsToCheck, $min, $max) {
                            foreach ($columnsToCheck as $col) {
                                $sub->orWhere(function ($p) use ($col, $min, $max) {
                                    $p->whereNotNull($col)
                                    ->where($col, '>', 0)
                                    ->when($min > 0 || $max < 100000000001, function ($qq) use ($col, $min, $max) {
                                        $qq->whereBetween($col, [$min, $max]);
                                    });
                                });
                            }
                        });
                    } else {
                        $followerColumns = array_values($platformColumns);
                        $q->where(function ($sub) use ($followerColumns, $min, $max) {
                            foreach ($followerColumns as $col) {
                                $sub->orWhere(function ($p) use ($col, $min, $max) {
                                    $p->whereNotNull($col)
                                    ->where($col, '>', 0)
                                    ->when($min > 0 || $max < 100000000001, function ($qq) use ($col, $min, $max) {
                                        $qq->whereBetween($col, [$min, $max]);
                                    });
                                });
                            }
                        });
                    }
                }
            );
            $query->when(($comMin > 0 || $comMax != 100000000001),
                function ($q) use ($commercial, $commercialColumns, $comMin, $comMax) {
                    $columnsToCheck = !empty($commercial)
                        ? array_intersect_key($commercialColumns, array_flip($commercial))
                        : $commercialColumns;
                    if (!empty($columnsToCheck)) {
                        $q->where(function ($sub) use ($columnsToCheck, $comMin, $comMax) {
                            foreach ($columnsToCheck as $col) {
                                $sub->orWhere(function ($p) use ($col, $comMin, $comMax) {
                                    $p->whereNotNull($col)
                                    ->where($col, '>', 0)
                                    ->whereBetween($col, [$comMin, $comMax]);
                                });
                            }
                        });
                    }
                }
            );
            $ageMin = is_numeric($request->age_min) ? (int) $request->age_min : null;
            $ageMax = is_numeric($request->age_max) ? (int) $request->age_max : null;
            $query->when($ageMin || $ageMax, function ($q) use ($ageMin, $ageMax) {
                if ($ageMin > 15  && $ageMax != 61) {
                    $q->whereBetween('age', [$ageMin, $ageMax]);
                }
            });
            if ($request->sortBy === 'Low-High') {
                $query->orderBy('insta_followers', 'asc');
            } elseif ($request->sortBy === 'High-Low') {
                $query->orderBy('insta_followers', 'desc');
            }
            if ($request->reel_sortBy === 'Low-High') {
                $query->orderBy('reel_commercial', 'asc');
            } elseif ($request->reel_sortBy === 'High-Low') {
                $query->orderBy('reel_commercial', 'desc');
            }

            if (!empty($excluded)) {
                $query->whereNotIn('id', $excluded);
            }
            $influencerIds = $query->pluck('id')->toArray();
        } else {
            $influencerIds = (array) $request->influencer_ids;
        }

        foreach ($influencerIds as $influencerId) {
            CampaignInfluencer::firstOrCreate([
                'campaign_id'   => $campaignId,
                'influencer_id' => $influencerId,
                'store_by' => Auth::id(),
            ]);
        }
        $userIds = implode(',', $influencerIds);
        userActivityLog(Auth::id(), 'Influencer Added to the Campaign '.$campaignId, $campaignId, null,null, json_encode(['Influencers added to Campaign '.$campaignId=>$influencerIds]));
        return response()->json([
            'success' => true,
            'message' => 'Influencers Added Successfully',
            'redirect' => route('campaign.campaigns.index')
        ], 201);
    }

    public function edit(Request $request, $id)
    {
        if (!hasModulePermission([42])) {
            return redirect()->back();
        }

        $campaign = Campaign::with('CampaignRequirementsDeliverable.Deliverable')
            ->findOrFail($id);

        // Budget Range
        if (!empty($campaign->budget_range)) {
            [$budget_min, $budget_max] = explode('-', $campaign->budget_range);
        } else {
            $budget_min = 0;
            $budget_max = 0;
        }

        // Followers Range
        if (!empty($campaign->followers_range)) {
            [$followers_min, $followers_max] = explode('-', $campaign->followers_range);
        } else {
            $followers_min = 0;
            $followers_max = 0;
        }

        // Selected Requirements
        $selectedRequirementIds = array_filter(
            explode(',', $campaign->campaign_requirements)
        );

        // Requirements List
        $campaignRequirementsList = CampaignRequirement::select('id', 'name')
            ->orderBy('name')
            ->get();

        // Deliverables Grouped By Requirement ID
        $deliverablesGrouped = Deliverable::where('status', 1)
            ->select('id', 'campaign_requirements_id', 'name')
            ->get()
            ->groupBy('campaign_requirements_id');

        // Saved Deliverables
        $savedDeliverables = $campaign->CampaignRequirementsDeliverable
            ->pluck('value', 'deliverable_id')
            ->toArray();
        if($campaign->niche != null){
            $campaignNiche = explode(',',$campaign->niche);
            $nichesToDisplay = Category::whereIn('id',$campaignNiche)->pluck('name')->toArray();
        }else{
            $nichesToDisplay = [];
        }
        if($campaign->gender != null){
            $campaignGenderExtract = $campaign->where('id',$id)->pluck('gender')->toArray();
            $campaignGenderString = implode(',',$campaignGenderExtract);
            $campaignGender = explode(',',$campaignGenderString);
        }else{
            $campaignGender = [];
        }
        $allStates = getAllStates();
        if($campaign->state != null){
            $selectedStates = explode(',',$campaign->state);
        }else{
            $selectedStates = [];
        }
        $allLanguages = getAllLanguages();
        if($campaign->language != null){
            $selectedLanguages = explode(',',$campaign->language);
        }else{
            $selectedLanguages = [];
        }
        return view(
            'admin.campaign.edit',
            compact(
                'campaign',
                'budget_min',
                'budget_max',
                'followers_min',
                'followers_max',
                'selectedRequirementIds',
                'campaignRequirementsList',
                'deliverablesGrouped',
                'savedDeliverables',
                'nichesToDisplay',
                'campaignGender',
                'allStates',
                'selectedStates',
                'allLanguages',
                'selectedLanguages',
            )
        );
    }

    public function update(Request $request, $id)
    {
        $campaign = Campaign::with('CampaignRequirementsDeliverable')->findOrFail($id);
        $allowed = getAllCategories();
        $data = $request->validate([
            'camaping_name' => 'required|string|max:255',
            'campaign_requirements' => 'nullable|array|min:1',
            'campaign_requirements.*' => 'exists:campaign_requirements,id',
            'brand_name' => 'nullable|string|max:255|regex:/^[\p{L}\s\'\-]+$/u',
            'client_name' => 'nullable|string|max:255|regex:/^[\p{L}\s\'\-]+$/u',
            'contact_person' => 'nullable|string|max:255|regex:/^[\p{L}\s\'-]+$/u',
            // 'whats_up' => 'nullable|digits:10',
            'whats_up' => ['nullable', 'string', 'regex:/^\+?[0-9\s\-]{10,15}$/'],
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|string|max:255',
            'platform_type' => 'nullable|array',
            'platform_type.*' => 'string',
            'niche' => 'required|nullable|array|max:3',
            'niche.*' => ['required', Rule::in($allowed)],
            'gender' => 'sometimes|nullable|array|max:3',
            'gender.*' => ['sometimes'],
            'state' => 'sometimes|nullable|array',
            'state.*' => ['sometimes'],
            'city' => 'sometimes|nullable|string',
            'language' => 'sometimes|nullable|array',
            'language.*' => ['sometimes'],
            'budget_range' => 'nullable|string|max:255',
            'budget_range' => 'nullable|string|max:255',
            'followers_range' => 'nullable|string|max:255',
            'campagin_goal' => 'nullable',
            'requirements' => 'nullable',
            'target_region_city' => 'nullable|string|max:255',
            'deliverable' => 'nullable|array',
            'deliverable.*' => 'nullable|numeric|min:0'
        ]);

        $requirementsIds = $request->campaign_requirements;
        if (!empty($data['campaign_requirements'])) {
            $data['campaign_requirements'] = implode(',', $requirementsIds);
        }else{
            $data['campaign_requirements'] = 0;
        }
        if (!empty($data['platform_type'])) {
            $data['platform_type'] = implode(',', $request->platform_type);
        }
        if(!empty($data['niche'])){
            $ids = Category::whereIn('name',$data['niche'])->pluck('id')->toArray();
            $data['niche'] = implode(',',$ids);
        }
        if(!empty($data['gender'])){
            $data['gender'] = implode(',',$data['gender']);
        }
        if(!empty($data['state'])){
            $data['state'] = implode(',',$data['state']);
        }
        if(!empty($data['language'])){
            $data['language'] = implode(',',$data['language']);
        }
        $updateCampaign = $campaign->update($data);
        if ($updateCampaign) {
            userActivityLog(Auth::id(), 'Campaign Updated', null, $id, 'influencer', json_encode($data));
        }
        $campaignId = $id;

        $incomingCampaignId = [$request->campaign_requirements];
        if ($request->has('deliverable')) {
            $submittedIds = [];
            foreach ($request->deliverable as $deliverableId => $value) {
                if ($value > 0) {
                    $submittedIds[] = $deliverableId;
                    CampaignRequirementsDeliverable::updateOrCreate(
                        ['campaign_id' => $campaignId, 'deliverable_id' => $deliverableId],
                        ['value' => $value]
                    );
                }
            }
            CampaignRequirementsDeliverable::where('campaign_id', $campaignId)
                ->whereNotIn('deliverable_id', $submittedIds)
                ->delete();
        }
        return redirect()->route('campaign.campaigns.index')->with('success', 'Campaign updated successfully.');
    }

    public function show(Request $request, $id)
    {
        if (!hasModulePermission([44]) && Auth::user()->role !== 'guest')
            return redirect()->back();

        if (Auth::user()->role == 'subadmin') {
            $userId = Auth::id();
            $campaignId = CampaignAssign::where('user_id', $userId)->pluck('campaign_id')->toArray();
            if (!in_array($id, $campaignId)) {
                return redirect()->back();
            }
            userActivityLog(Auth::id(), 'SubAdmin Viewed Campaign '.$id,Auth::id(), $id ,'subadmin' , json_encode(['SubAdmin ID'=>Auth::id(),'Campaign ID'=>$id,'Viewed At'=>now()->toDateTimeString()]));
        }
        $campaigns = Campaign::with('CampaignRequirementsDeliverable.Deliverable.CampaignRequirement')->findOrFail($id);

        $campaignRequirementsId = CampaignRequirement::pluck('id')->toArray();

        $campaignRequirementsDeliverableValue = $campaigns->CampaignRequirementsDeliverable->pluck('value')->toArray();
        if(isset($campaigns->CampaignRequirementsDeliverable[0]->deliverable->name)&&$campaigns->CampaignRequirementsDeliverable[0]->deliverable->name != null){
            $DeliverableName = $campaigns->CampaignRequirementsDeliverable[0]->deliverable->pluck('name')->toArray();
        }else{
            $DeliverableName = '-';
        }

        $grouped = $campaigns->CampaignRequirementsDeliverable
        ->groupBy(function ($item) {
            return $item->deliverable->campaignRequirement->name ?? 'Unknown';
        });

        // [$budget_min, $budget_max] = explode('-', $campaigns['budget_range'], 2);
        if (!empty($campaign['budget_range'])) {
            [$budget_min, $budget_max] = explode('-', $campaign['budget_range'], 2);
        } else {
            [$budget_min, $budget_max] = 0;
        }
        if(!empty($campaigns['niche'] && $campaigns['niche'] != null)){
            $nicheId = $campaigns['niche'];
            $categoryName = Category::whereIn('id', explode(',', $nicheId))->pluck('name')->toArray();
            $campaigns['niche'] = implode(', ', $categoryName);
        }
        $requirements = explode(',', $campaigns['campaign_requirements']);
        $campaignRequirements = [];
        foreach ($requirements as $ids) {
            $campaignRequirements[] = CampaignRequirement::where('id', $ids)->value('name');
        }

        $campaignWhatsappNumberShowPermission = hasModulePermission([56]);
        $campaignWebsiteShowPermission = hasModulePermission([59]);
        $campaignWebsiteEmailPermission = hasModulePermission([54]);
        $campaignBrandNamePermission = hasModulePermission([55]);
        $campaignClientNamePermission = hasModulePermission([86]);
        $campaignContactPersonPermission = hasModulePermission([87]);
        $campaignPlatformPermission = hasModulePermission([57]);
        $campaignBudgetRangePermission = hasModulePermission([58]);

        if (!$campaignWebsiteEmailPermission) {
            $campaigns->email = maskEmail($campaigns->email);
        }
        if (!$campaignWhatsappNumberShowPermission) {
            $campaigns->whats_up = maskMobile($campaigns->whats_up);
        }
        if (!$campaignWebsiteShowPermission) {
            $campaigns->website = '-';
        }
        if (!$campaignBrandNamePermission) {
            $campaigns->brand_name = '-';
        }
        if (!$campaignClientNamePermission) {
            $campaigns->client_name = '-';
        }
        if (!$campaignContactPersonPermission) {
            $campaigns->contact_person = '-';
        }
        if (!$campaignPlatformPermission) {
            $campaigns->platform_type = '-';
        }
        if (!$campaignBudgetRangePermission) {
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
        return view('admin.campaign.show', compact('campaigns', 'budget_min', 'budget_max', 'campaignRequirements', 'influencerQuote', 'ourQuote', 'comments', 'commentUser', 'influencerRemarksUser', 'influencerEntryRemarksUser', 'influencerRemarks', 'influencerEntryRemarks','campaignRequirementsDeliverableValue','DeliverableName' ,'grouped'));
    }

    public function getInfluencerDataList(Request $request)
    {
        $user = auth()->user();
        $id = $request->campaign_id;

        $influencerMailShowPermission = hasModulePermission([45]);
        $influencerMobileShowPermission = hasModulePermission([46]);

        $campaigns = Campaign::with('CampaignRequirementsDeliverable.Deliverable.CampaignRequirement')->findOrFail($id);
        if(isset($campaigns->CampaignRequirementsDeliverable[0]->deliverable->CampaignRequirement->name) && !empty($campaigns->CampaignRequirementsDeliverable[0]->deliverable->CampaignRequirement->name))
        {
            $campaignRequirementName = $campaigns->CampaignRequirementsDeliverable[0]->deliverable->CampaignRequirement->name;
        }else{
            $campaignRequirementName = '-';
        }

        $query = CampaignInfluencer::
        select('influencers.id',
               'influencers.name',
               'influencers.email',
               'influencers.instagram',
               'influencers.youtube',
               'influencers.facebook',
               'influencers.linkedin',
               'influencers.twitter',
               'influencers.insta_followers',
               'influencers.contact_mobile',
               'campaign_influencers.influencer_quote',
               'campaign_influencers.our_quote',
               'campaign_influencers.brand_budget',
               'campaign_influencers.admin_influencer_quote',
               'campaign_influencers.admin_brand_budget',
               'campaign_influencers.status',
               'campaign_influencers.is_selected',
               'campaign_influencers.store_by',
               'campaign_influencers.created_at',
               'campaign_influencers.campaign_id',
               'users.name as store_by_name',)
        ->where('campaign_influencers.campaign_id', $id)
        ->join('influencers','influencers.id','=','campaign_influencers.influencer_id')
        ->leftJoin('users','users.id','=','campaign_influencers.store_by');
        if (!$request->has('order')) {
                $query->orderBy('campaign_influencers.is_selected', 'desc')
                    ->orderBy('influencers.name', 'asc');
            }

        return datatables()->of($query)
            ->addColumn('checkbox', function ($row) {
                return '
                <div class="form-check">
                    <input type="checkbox"
                        class="form-check-input select-user-checkbox"
                        data-id="'.$row->id.'"
                        data-email="'.$row->email.'"
                        '.($row->is_selected == 1 ? 'checked' : '').'>
                </div>';
            })
            ->editColumn('influencers.email', function ($row) use ($influencerMailShowPermission) {
                return $influencerMailShowPermission ? $row->email : $row->email = maskEmail($row->email) ;
            })
            ->editColumn('influencers.contact_mobile', function ($row) use ($influencerMobileShowPermission) {
                return $influencerMobileShowPermission ? $row->contact_mobile : $row->contact_mobile = maskMobile($row->contact_mobile);
            })
            ->editColumn('influencers.name', function ($row) use ($campaignRequirementName) {
                $url = 'javascript:void(0)';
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
                return '<a href="'.$url.'" target="_blank">'.($row->name ?? 'Profile').'</a>';
            })
            ->editColumn('influencers.insta_followers', fn($row) => $row->insta_followers ?? '-')
            ->addColumn('influencers.created_at', function ($row) {
                return $row->created_at->format('Y-m-d H:i:s');
            })
            ->addColumn('influencer_quote', function ($row)  use ($user) {
                // Influencer Quote

                $html = '';
                if ( (hasModulePermission([63]) && $user->role === 'subadmin') ||  $user->role === 'admin' ||  $user->role === 'BA') {
                    $html .= '
                        <button class="btn btn-sm influencerQuotebtn"
                            data-bs-toggle="modal"
                            data-bs-target="#influencerQuoteModal"
                            data-value="'.$row->id.'"
                            '.($row->status == 1 ? 'disabled' : '').'
                            title="Influencer Quote">
                            <i class="bi bi-pencil"></i>
                        </button>';
                }
                return '
                    <div class="d-inline-flex align-items-center gap-2 text-nowrap">
                        <span>' . ((hasModulePermission([65]) || $user->role === 'BA')
                            ? ($row->influencer_quote ?? '')
                            : '') . '</span>
                        ' . $html . '
                    </div>
                ';
            })
            ->addColumn('admin_influencer_quote', function ($row) {

                $html = '';
                if (Auth::user()->role === 'admin' || Auth::user()->role === 'BA') {
                    $html .= '
                        <button class=" btn btn-sm adminInfluencerQuotebtn"
                            data-bs-toggle="modal"
                            data-bs-target="#adminInfluencerQuoteModal"
                            data-value="'.$row->id.'"
                            '.($row->status == 1 ? 'disabled' : '').'
                            title="BA Quote for IME">
                            <i class="bi bi-pencil"></i>
                        </button>';
                }
                return '
                    <div class="d-inline-flex align-items-center gap-2 text-nowrap">
                        <span>'.($row->admin_influencer_quote ?? '-').'</span>
                        '.$html.'
                    </div>
                ';

            })
            // ->addColumn('brand_cost', function ($row) use ($user) {
            //     $html = '';
            //     if ($user->role === 'admin' || $user->role === 'guest' || $user->role === 'sales') {
            //         $html .= '
            //             <button class="btn btn-sm btn-warning brandQuotebtn"
            //                 data-bs-toggle="modal"
            //                 data-bs-target="#brandQuoteModal"
            //                 data-value="' . $row->id . '"
            //                 title="Brand Quote">
            //                 <i class="bi bi-wallet-fill"></i>
            //             </button>';
            //     }
            //     return $row->brand_cost.' '.$html;
            // })
            ->addColumn('our_quote', function ($row) {
                return hasModulePermission([62]) ? ($row->our_quote ?? '-') : '-';
            })
            ->addColumn('brand_budget', function ($row) use ($user) {

                $html = '';
                $brand_budget = '';
                if($user->role === 'admin' || $user->role === 'guest' || $user->role === 'sales' || $user->role === 'BA'){

                    $brand_budget = $row->brand_budget;
                    // ? ($row->brand_budget ?? '-') : '-';
                    $html .= '
                        <button class="btn btn-sm brandQuotebtn"
                            data-bs-toggle="modal"
                            data-bs-target="#brandQuoteModal"
                            data-value="'.$row->id.'"
                            '.($row->status == 1 ? 'disabled' : '').'
                            title="Brand Quote">
                            <i class="bi bi-pencil"></i>
                        </button>';
                }

                return '
                    <div class="d-inline-flex align-items-center gap-2 text-nowrap">
                        <span>'.($row->brand_budget ?? '-').'</span>
                        '.$html.'
                    </div>
                ';
            })
            ->addColumn('admin_brand_budget', function ($row) use ($user) {

                $html = '';
                $admin_brand_budget = '';
                if (Auth::user()->role === 'admin'||Auth::user()->role === 'subadmin' || Auth::user()->role === 'BA') {
                    $admin_brand_budget = $row->admin_brand_budget;
                }
                if(Auth::user()->role === 'admin' || Auth::user()->role === 'BA') {
                    $html .= '
                        <button class=" btn btn-sm adminBrandBudgetbtn"
                            data-bs-toggle="modal"
                            data-bs-target="#adminBrandBudgetModal"
                            data-value="'.$row->id.'"
                            '.($row->status == 1 ? 'disabled' : '').'
                            title="Influencer Quote for Brand">
                            <i class="bi bi-pencil"></i>
                        </button>';

                }

                return '
                    <div class="d-inline-flex align-items-center gap-2 text-nowrap">
                        <span>'.($row->admin_brand_budget ?? '-').'</span>
                        '.$html.'
                    </div>
                ';
            })


            ->addColumn('store_by', function ($row) {
                return $row->store_by_name ?? '-';
            })
            ->addColumn('status', function ($row) use ($user) {
                if (!hasModulePermission([71])) {
                    return '-';
                }

                $disabled = ($row->status == 1 && $user->role != 'admin');

                return '
                    <div class="form-check form-switch">
                        <input class="form-check-input toggle-status"
                            type="checkbox"
                            data-id="'.$row->id.'"
                            '.($row->status == 1 ? 'checked' : '').'
                            '.($disabled ? 'disabled' : '').'>
                    </div>';
            })
            ->addColumn('action', function ($row) use ($id, $user) {
                $disabled = $row->status == 1 ? 'disabled' : '';
                $html = '<div class="d-flex flex-wrap gap-2 responsive-layout">';
                // View Button
                if (hasModulePermission([51])) {
                    $html .= '
                        <a href="' . route('admin.influencers.show', [$row->id, 'campaign']) . '"
                        target="_blank"
                        class="btn btn-sm btn-primary">
                            <i class="bi bi-eye"></i>
                        </a>';
                }

                // // Influencer Quote
                // if ( (hasModulePermission([63]) && $user->role === 'subadmin') ||  $user->role === 'admin' ) {
                //     $html .= '
                //         <button class="btn btn-sm btn-info influencerQuotebtn"
                //             data-bs-toggle="modal"
                //             data-bs-target="#influencerQuoteModal"
                //             data-value="' . $row->id . '"
                //             title="Influencer Quote"
                //             ' . $disabled . '>
                //             <i class="bi bi-cash-coin"></i>
                //         </button>';
                // }

                // Admin Influencer Quote
                // if (Auth::user()->role === 'admin') {
                //     $html .= '
                //         <button class="custom-admin-influencer-quote-btn btn btn-sm adminInfluencerQuotebtn"
                //             data-bs-toggle="modal"
                //             data-bs-target="#adminInfluencerQuoteModal"
                //             data-value="' . $row->id . '"
                //             title="BA Quote for IME"
                //             ' . $disabled . '>
                //             <i class="bi bi-cash-coin"></i>
                //         </button>';
                // }
                // Brand Quote
                // if ($user->role === 'admin' || $user->role === 'guest' || $user->role === 'sales') {
                //     $html .= '
                //         <button class="btn btn-sm btn-warning brandQuotebtn"
                //             data-bs-toggle="modal"
                //             data-bs-target="#brandQuoteModal"
                //             data-value="' . $row->id . '"
                //             title="Brand Quote"
                //             ' . $disabled . '>
                //             <i class="bi bi-wallet-fill"></i>
                //         </button>';
                // }

                // Admin brand budget
                // if (Auth::user()->role === 'admin') {
                //     $html .= '
                //         <button class="custom-guest-brand-budget-btn btn btn-sm adminBrandBudgetbtn"
                //             data-bs-toggle="modal"
                //             data-bs-target="#adminBrandBudgetModal"
                //             data-value="' . $row->id . '"
                //             title="Influencer Quote for Brand"
                //             ' . $disabled . '>
                //             <i class="bi bi-cash-coin"></i>
                //         </button>';
                // }

                // if ($user->role === 'admin' || $user->role === 'guest' || $user->role === 'sales') {
                //     $html .= '
                //         <button class="btn btn-sm btn-warning brandQuotebtn"
                //             data-bs-toggle="modal"
                //             data-bs-target="#brandQuoteModal"
                //             data-value="' . $row->id . '"
                //             title="Brand Quote"
                //             ' . $disabled . '>
                //             <i class="bi bi-wallet-fill"></i>
                //         </button>';
                // }
                // Our Quote

                if (hasModulePermission([64])) {
                    // $html .= '
                    //     <button class="btn btn-sm btn-success ourQuotebtn"
                    //         data-bs-toggle="modal"
                    //         data-bs-target="#ourQuoteModal"
                    //         data-value="' . $row->id . '"
                    //         title="Our Quote"
                    //         ' . $disabled . '>
                    //         <i class="bi bi-bank2"></i>
                    //     </button>';
                }
                // Remark
                $html .= '
                    <button class="btn btn-sm btn-info influencerRemarkbtn"
                        onclick="openRemarkModal(' . $row->id . ', \'influencer\')"
                        data-bs-toggle="modal"
                        data-bs-target="#influencerRemarkModal"
                        title="Remark">
                        <i class="bi bi-chat-dots-fill text-white"></i>
                    </button>';
                // Admin / Guest Remarks
                if ($user->role !== 'subadmin' && $user->role !== 'sales') {
                    $html .= '
                        <button class="btn btn-sm custom-remark-btn"
                            onclick="openAdminGuestRemarkModal(' . $row->id . ', ' . $id . ', \'influencer\')"
                            data-bs-toggle="modal"
                            data-bs-target="#adminRemarksToGuestModal"
                            title="Admin to Guest Remark">
                            <i class="bi bi-chat-right-quote-fill text-white"></i>
                        </button>';
                    $html .= '
                        <button class="btn btn-sm custom-guest-remark-btn"
                            onclick="openGuestToAdminRemarkModal(' . $row->id . ', ' . $id . ', \'influencer\')"
                            data-bs-toggle="modal"
                            data-bs-target="#guestRemarksToAdminModal"
                            title="Guest to Admin Remark">
                            <i class="bi bi-chat-square-dots-fill text-white"></i>
                        </button>';
                }
                if(Auth::user()->role == 'admin'){
                    $html .= '<button class="btn btn-primary btn-sm openCampaignPriceLog"
                                data-campaign-id="'.$id.'"
                                data-influencer-id="'.$row->id.'"
                                data-tag="influencer"
                                title="Campaign Price Log">
                                <i class="bi bi-box-arrow-in-right"></i>
                            </button>';
                }
                if (hasModulePermission([88])) {
                    $html .= '
                            <button class="btn btn-sm btn-danger influencerRemovebtn" id="influencerRemovebtn"
                                data-value="' . $row->id . '"
                                title="Remove Influencer"
                                ' . $disabled . '>
                                <i class="bi bi-trash-fill text-white"></i>
                            </button>';
                }
                $html .= '</div>';
                return $html;
            })
            ->rawColumns(['checkbox','influencers.name','status','action','influencer_quote','admin_influencer_quote','brand_budget','admin_brand_budget' ])
            ->make(true);
    }

    public function getInfluencerEntryDataList(Request $request)
    {
        $user = auth()->user();
        $id = $request->campaign_id;

        $influencerMailShowPermission = hasModulePermission([47]);
        $influencerMobileShowPermission = hasModulePermission([48]);

        $campaigns = Campaign::with('CampaignRequirementsDeliverable.Deliverable.CampaignRequirement')->findOrFail($id);

        if(isset($campaigns->CampaignRequirementsDeliverable[0]->deliverable->CampaignRequirement->name) && !empty($campaigns->CampaignRequirementsDeliverable[0]->deliverable->CampaignRequirement->name))
        {
            $campaignRequirementName = $campaigns->CampaignRequirementsDeliverable[0]->deliverable->CampaignRequirement->name;
        }else{
            $campaignRequirementName = '-';
        }

        $query = CampaignInfluencer::
            where('campaign_influencers.campaign_id',$id)
            ->join('influencer_entry','influencer_entry.id', '=', 'campaign_influencers.influencer_entry_id')
            ->leftJoin('users', 'users.id', '=', 'campaign_influencers.store_by')
            ->select(
                'influencer_entry.id',
                'influencer_entry.name',
                'influencer_entry.email',
                'influencer_entry.instagram',
                'influencer_entry.youtube',
                'influencer_entry.facebook',
                'influencer_entry.linkedin',
                'influencer_entry.twitter',
                'influencer_entry.insta_followers',
                'influencer_entry.contact_mobile',
                'campaign_influencers.influencer_quote',
                'campaign_influencers.our_quote',
                'campaign_influencers.brand_budget',
                'campaign_influencers.admin_influencer_quote',
                'campaign_influencers.admin_brand_budget',
                'campaign_influencers.status',
                'campaign_influencers.is_selected',
                'campaign_influencers.created_at',
                'users.name as store_by_name'
            );
            if (!$request->has('order')) {
                $query->orderBy('campaign_influencers.is_selected', 'desc')
                    ->orderBy('influencer_entry.name', 'asc');
            }

        return datatables()->of($query)
            ->addColumn('checkbox', function ($row) {
                return '
                <div class="form-check">
                    <input type="checkbox"
                        class="form-check-input select-user-checkbox"
                        data-id="'.$row->id.'"
                        '.($row->is_selected == 1 ? 'checked' : '').'>
                </div>';
            })
            ->editColumn('influencer_entry.name',  function ($row) use ($campaignRequirementName) {
                $url = 'javascript:void(0)';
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
                return '<a href="'.$url.'" target="_blank">'.($row->name ?? 'Profile').'</a>';
            })
            ->editColumn('influencer_entry.email', function ($row) use ($influencerMailShowPermission) {
                return $influencerMailShowPermission
                    ? ($row->email ?? '-')
                    : maskEmail($row->email);
            })
            ->editColumn('influencer_entry.contact_mobile', function ($row) use ($influencerMobileShowPermission) {
                return $influencerMobileShowPermission
                    ? ($row->contact_mobile ?? '-')
                    : maskMobile($row->contact_mobile);
            })
            ->editColumn('influencer_entry.insta_followers', fn($row) => $row->insta_followers ?? '-')
            ->addColumn('influencer_entry.created_at', function ($row) {
                return $row->created_at->format('Y-m-d H:i:s');
            })
            ->addColumn('influencer_quote', function ($row) use($user) {
                // return hasModulePermission([65]) ? ($row->influencer_quote ?? '-') : '-';
                // Influencer Quote
                $html = '';
                if ( (hasModulePermission([67]) && $user->role === 'subadmin') ||  $user->role === 'admin' ||  $user->role === 'BA' ) {
                    $html .= '<div class="col-auto">
                        <button class="btn btn-sm influencerEntryQuotebtn"
                            data-bs-toggle="modal"
                            data-bs-target="#influencerEntryQuoteModal"
                            title="Influencer Quote"
                            data-value="'.$row->id.'"
                            '.($row->status == 1 ? 'disabled' : '').'>
                            <i class="bi bi-pencil"></i>
                        </button>
                    </div>';
                }
                return '
                    <div class="d-inline-flex align-items-center gap-2 text-nowrap">
                        <span>' . ((hasModulePermission([65]) || $user->role === 'BA')
                            ? ($row->influencer_quote ?? '')
                            : '') . '</span>
                        ' . $html . '
                    </div>
                ';
            })
            ->addColumn('admin_influencer_quote', function ($row) use($user) {
                $html = '';
                if ($user->role === 'admin' || $user->role === 'BA') {
                    $html .= '<div class="col-auto">
                        <button class=" btn btn-sm adminInfluencerEntryQuotebtn"
                            data-bs-toggle="modal"
                            data-bs-target="#adminInfluencerEntryQuoteModal"
                            title="BA Quote for IME"
                            data-value="'.$row->id.'"
                            '.($row->status == 1 ? 'disabled' : '').'>
                            <i class="bi bi-pencil"></i>
                        </button>
                    </div>';
                }

                return '
                    <div class="d-inline-flex align-items-center gap-2 text-nowrap">
                        <span>'.($row->admin_influencer_quote ?? '-').'</span>
                        '.$html.'
                    </div>
                ';
            })
            ->addColumn('our_quote', function ($row) {
                return hasModulePermission([66]) ? ($row->our_quote ?? '-') : '-';
            })
            ->addColumn('brand_budget', function ($row) use ($user) {

                $brand_budget = '';
                $html = '';
                if ($user->role === 'admin' || $user->role === 'guest' || $user->role === 'sales' || $user->role === 'BA') {
                    $html .= '<div class="col-auto">
                        <button class="btn btn-sm entryBrandQuotebtn"
                            data-bs-toggle="modal"
                            title="Brand Quote"
                            data-bs-target="#entryBrandQuoteModal"
                            data-value="'.$row->id.'"
                            '.($row->status == 1 ? 'disabled' : '').'>
                            <i class="bi bi-pencil"></i>
                        </button>
                    </div>';
                    $brand_budget = $row->brand_budget;
                }
                // return $user->role === 'admin' || $user->role === 'guest' || $user->role === 'sales'
                //     ? ($row->brand_budget ?? '-')
                //     : '-';
                return '
                    <div class="d-inline-flex align-items-center gap-2 text-nowrap">
                        <span>'.($row->brand_budget ?? '-').'</span>
                        '.$html.'
                    </div>
                ';
            })
            ->addColumn('admin_brand_budget', function ($row) use ($user) {
                $html = '';
                $admin_brand_budget = '';
                if (Auth::user()->role === 'admin'||Auth::user()->role === 'subadmin' || Auth::user()->role === 'BA') {
                    $admin_brand_budget = $row->admin_brand_budget;
                }
                if (Auth::user()->role === 'admin' || Auth::user()->role === 'BA') {
                    $html .= '<div class="col-auto">
                        <button class=" btn btn-sm adminBrandBudgetEntrybtn"
                            data-bs-toggle="modal"
                            data-bs-target="#adminBrandBudgetEntryModal"
                            title="Influencer Quote for Brand"
                            data-value="'.$row->id.'"
                            '.($row->status == 1 ? 'disabled' : '').'>
                            <i class="bi bi-pencil"></i>
                        </button>
                    </div>';
                }
                return '
                    <div class="d-inline-flex align-items-center gap-2 text-nowrap">
                        <span>'.($row->admin_brand_budget ?? '-').'</span>
                        '.$html.'
                    </div>
                ';
            })


            ->addColumn('store_by', function ($row) {
                return $row->store_by_name ?? '-';
            })
            ->addColumn('status', function ($row) use ($user) {
                if (!hasModulePermission([72])) return '-';
                $disabled = ($row->status == 1 && $user->role != 'admin');

                return '
                <div class="form-check form-switch">
                    <input class="form-check-input toggle-entry-status"
                        type="checkbox"
                        data-id="'.$row->id.'"
                        '.($row->status == 1 ? 'checked' : '')
                        .($disabled ? ' disabled' : '')
                        .'>';'>
                </div>';
            })
            ->addColumn('action', function ($row) use ($id, $user) {
                $disabled = $row->status == 1 ? 'disabled' : '';

                $html = '<div class="row g-2 responsive-layout">';

                if (hasModulePermission([52])) {
                    $html .= '<div class="col-auto">
                        <a href="'.route('influencer-entry.influencers.show', [$row->id,'campaign']).'"
                            target="_blank"
                            class="btn btn-sm btn-primary">
                            <i class="bi bi-eye"></i>
                        </a>
                    </div>';
                } else {
                    $html .= '<div class="col-auto"><span>-</span></div>';
                }

                // if ( (hasModulePermission([63]) && $user->role === 'subadmin') ||  $user->role === 'admin' ) {
                //     $html .= '<div class="col-auto">
                //         <button class="btn btn-sm btn-info influencerEntryQuotebtn"
                //             data-bs-toggle="modal"
                //             data-bs-target="#influencerEntryQuoteModal"
                //             title="Influencer Quote"
                //             data-value="'.$row->id.'"
                //             '.($row->status == 1 ? 'disabled' : '').'>
                //             <i class="bi bi-cash-coin"></i>
                //         </button>
                //     </div>';
                // } else {
                //     $html .= '<div class="col-auto"><span>-</span></div>';
                // }

                // if ($user->role === 'admin') {
                //     $html .= '<div class="col-auto">
                //         <button class="custom-admin-influencer-quote-btn btn btn-sm adminInfluencerEntryQuotebtn"
                //             data-bs-toggle="modal"
                //             data-bs-target="#adminInfluencerEntryQuoteModal"
                //             title="BA Quote for IME"
                //             data-value="'.$row->id.'"
                //             '.($row->status == 1 ? 'disabled' : '').'>
                //             <i class="bi bi-cash-coin"></i>
                //         </button>
                //     </div>';
                // } else {
                //     $html .= '<div class="col-auto"><span>-</span></div>';
                // }

                // if ($user->role === 'admin' || $user->role === 'guest' || $user->role === 'sales') {
                //     $html .= '<div class="col-auto">
                //         <button class="btn btn-sm btn-warning entryBrandQuotebtn"
                //             data-bs-toggle="modal"
                //             title="Brand Quote"
                //             data-bs-target="#entryBrandQuoteModal"
                //             data-value="'.$row->id.'"
                //             '.($row->status == 1 ? 'disabled' : '').'>
                //             <i class="bi bi-wallet-fill"></i>
                //         </button>
                //     </div>';
                // }

                // if (Auth::user()->role === 'admin') {
                //     $html .= '<div class="col-auto">
                //         <button class="custom-guest-brand-budget-btn btn btn-sm adminBrandBudgetEntrybtn"
                //             data-bs-toggle="modal"
                //             data-bs-target="#adminBrandBudgetEntryModal"
                //             title="Influencer Quote for Brand"
                //             data-value="'.$row->id.'"
                //             '.($row->status == 1 ? 'disabled' : '').'>
                //             <i class="bi bi-cash-coin"></i>
                //         </button>
                //     </div>';
                // } else {
                //     $html .= '<div class="col-auto"><span>-</span></div>';
                // }
                // if ($user->role === 'admin' || $user->role === 'guest' || $user->role === 'sales') {
                //     $html .= '<div class="col-auto">
                //         <button class="btn btn-sm btn-warning entryBrandQuotebtn"
                //             data-bs-toggle="modal"
                //             title="Brand Quote"
                //             data-bs-target="#entryBrandQuoteModal"
                //             data-value="'.$row->id.'"
                //             '.($row->status == 1 ? 'disabled' : '').'>
                //             <i class="bi bi-wallet-fill"></i>
                //         </button>
                //     </div>';
                // }

                if (hasModulePermission([68])) {
                    // $html .= '<div class="col-auto">
                    //     <button class="btn btn-sm btn-success ourEntryQuotebtn"
                    //         data-bs-toggle="modal"
                    //         data-bs-target="#ourEntryQuoteModal"
                    //         title="Our Quote"
                    //         data-value="'.$row->id.'"
                    //         '.($row->status == 1 ? 'disabled' : '').'>
                    //         <i class="bi bi-bank2"></i>
                    //     </button>
                    // </div>';
                } else {
                    // $html .= '<div class="col-auto"><span>-</span></div>';
                }

                $html .= '<div class="col-auto">
                    <button class="btn btn-sm btn-info influencerEntryRemarkbtn"
                        onclick="openRemarkModal('.$row->id.', \'entry\')"
                        data-bs-toggle="modal"
                        title="Remark"
                        data-bs-target="#influencerEntryRemarkModal">
                        <i class="bi bi-chat-dots-fill text-white"></i>
                    </button>
                </div>';

                if ($user->role === 'admin' || $user->role === 'guest') {
                    $html .= '
                    <div class="col-auto">
                        <button class="btn btn-sm btn-info custom-remark-btn adminRemarksToGuestEntrybtn"
                            onclick="openAdminGuestRemarkModal('.$row->id.', '.$id.', \'influencer_entry\')"
                            data-bs-toggle="modal"
                            data-value="'.$row->id.'"
                            title="Admin to Guest Remark"
                            data-bs-target="#adminRemarksToGuestEntryModal">
                            <i class="bi bi-chat-right-quote-fill text-white"></i>
                        </button>
                    </div>

                    <div class="col-auto">
                        <button class="btn btn-sm btn-info custom-guest-remark-btn"
                            onclick="openGuestToAdminRemarkModal('.$row->id.', '.$id.', \'influencer_entry\')"
                            data-bs-toggle="modal"
                            title="Guest to Admin Remark"
                            data-bs-target="#guestRemarksToAdminEntryModal">
                            <i class="bi bi-chat-square-dots-fill text-white"></i>
                        </button>
                    </div>';
                }
                if(Auth::user()->role == 'admin'){
                    $html .= '<div class="col-auto">
                                <button class="btn btn-primary btn-sm openCampaignPriceLog"
                                    data-campaign-id="'.$id.'"
                                    data-influencer-id="'.$row->id.'"
                                    data-tag="influencerEntry"
                                    title="Campaign Price Log">
                                        <i class="bi bi-box-arrow-in-right"></i>
                                </button>
                            </div>';

                }
                if (hasModulePermission([89])) {
                    $html .= '
                            <div class="col-auto">
                                <button class="btn btn-sm btn-danger influencerRemovebtn" id="influencerEntryRemovebtn"
                                    data-value="' . $row->id . '"
                                    title="Remove Influencer"
                                    ' . $disabled . '>
                                    <i class="bi bi-trash-fill text-white"></i>
                                </button>
                            </div>';
                }
                $html .= '</div>';

                return $html;
            })
            ->rawColumns(['checkbox','influencer_entry.name','status','action','influencer_quote','brand_budget','admin_influencer_quote','admin_brand_budget'])
            ->make(true);
    }

    public function list(Request $request)
    {
        $users = influencer_entry::query();
        $influencers = Influencer::query();
        $subAdmin = User::query();
        $niches = getAllCategories();
        $campaignId = $request->campaign_id;
        $campaignBudget = Campaign::where('id', $campaignId)->pluck('budget_range')->toArray();
        $stringCamaignbudget = implode(',', $campaignBudget);
        $tag = $request->tag;
        $subAdminTag = $request->subAdminTag;

        if (!empty($tag) && $tag != null) {
            $users = $influencers->orderBy('name')->get();
            $selectedUsers = CampaignInfluencer::where('campaign_id', $campaignId)->pluck('influencer_id')->toArray();
            return view('admin.users.ajax-influencer-list', compact('users', 'selectedUsers', 'stringCamaignbudget'));
        } else if (!empty($subAdminTag) && $subAdminTag != null) {
            $users = $subAdmin->where('role', 'subadmin')->orderBy('name')->get();
            $selectedUsers = CampaignAssign::where('campaign_id', $campaignId)->pluck('user_id')->toArray();
            return view('admin.users.ajax-subadmin-list', compact('users', 'selectedUsers', 'stringCamaignbudget'));
        }
        $users = $users->orderBy('name')->get();
        $selectedUsers = CampaignInfluencer::where('campaign_id', $campaignId)->pluck('influencer_entry_id')->toArray();
        return view('admin.users.ajax-list', compact('users', 'selectedUsers', 'niches', 'stringCamaignbudget'));
    }

    public function listSearch(Request $request)
    {
        $users = influencer_entry::query();
        $campaignId = $request->campaign_id;
        $campaignBudget = Campaign::where('id', $campaignId)->pluck('budget_range')->toArray();
        $stringCamaignbudget = implode(',', $campaignBudget);
        $filters = $request->filters;
        $query = $filters['query'] ?? null;
        $niches = $filters['niche'] ?? [];
        $language = $filters['language'] ?? [];
        $interestedIn = $filters['interested_in'] ?? null;
        $managedBy = $filters['managed_by'] ?? null;
        $state = $filters['state'] ?? null;
        $city = $filters['city'] ?? null;
        $gender = $filters['gender'] ?? null;
        $ugcCreator = $filters['ugc_creator'] ?? null;
        $shootType = $filters['shoot_type'] ?? null;
        $ugcShootType = $filters['ugc_shoot_type'] ?? null;
        $videoEditing = $filters['video_editing'] ?? null;
        $pets = $filters['pets'] ?? null;
        $tools = $filters['tools'] ?? [];
        $platforms = $filters['platform'] ?? [];
        $commercial = $filters['commercial'] ?? [];
        $min = is_numeric($filters['followers_min']) ? (int) $filters['followers_min'] : 0;
        $max = is_numeric($filters['followers_max']) ? (int) $filters['followers_max'] : PHP_INT_MAX;
        $comercialmin = is_numeric($filters['comercial_min']) ? (int) $filters['comercial_min'] : 0;
        $comercialmax = is_numeric($filters['comercial_max']) ? (int) $filters['comercial_max'] : PHP_INT_MAX;
        $platformColumns = [
            'instagram' => 'insta_followers',
            'youtube' => 'yt_subscribers',
            'facebook' => 'fb_followers',
            'twitter' => 'tw_followers',
            'other_social' => 'other_followers',
        ];
        $comercialColumns = [
            'reel_commercial' => 'reel_commercial',
            'integrated_commercial' => 'integrated_commercial',
            'dedicated_commercial' => 'dedicated_commercial',
            'story_commercial' => 'story_commercial',
            'static_commercial' => 'static_commercial',
            'linkedin_commercial' => 'linkedin_commercial',
            'facebook_commercial' => 'facebook_commercial',
            'twitter_commercial' => 'twitter_commercial',
        ];
        if (isset($query)) {
            $users->when(filled($query), function ($q) use ($query) {
                $q->where(function ($sub) use ($query) {
                    $sub->where('name', 'like', "%{$query}%")
                        ->orWhere('contact_mobile', 'LIkE', "%{$query}%")
                        ->orWhere('email', 'like', "%{$query}%")
                        ->orWhere('instagram', 'LIKE', "%{$query}%")
                        ->orWhere('niche', 'LIKE', "%{$query}%")
                        ->orWhere('whatsapp', 'LIKE', "%{$query}%")
                        ->orWhere('youtube', 'LIKE', "%{$query}%")
                        ->orWhere('facebook', 'LIKE', "%{$query}%")
                        ->orWhere('linkedin', 'LIKE', "%{$query}%")
                        ->orWhere('twitter', 'LIKE', "%{$query}%")
                        ->orWhere('other_social', 'LIKE', "%{$query}%")
                        ->orWhere('manager_name', 'LIKE', "%{$query}%")
                        ->orWhere('manager_website', 'LIKE', "%{$query}%")
                        ->orWhere('manager_mobile', 'LIKE', "%{$query}%")
                        ->orWhere('tools', 'LIKE', "%{$query}%")
                        ->orWhere('created_at', 'LIKE', "%{$query}%")
                        ->orWhereRaw("DATE_FORMAT(created_at, '%Y-%m-%d') LIKE ?", ["%{$query}%"])
                        ->orWhere('contact_mobile', 'LIKE', "%{$query}%");
                });
            });
        }
        if (count($niches) > 0) {
            $users->when(!empty($niches), fn($q) => $q->where(function ($sub) use ($niches) {
                foreach ($niches as $niche) {
                    $sub->orWhere('niche', 'LIKE', "%{$niche}%");
                }
            }));
        }
        if (count($language) > 0) {
            $users->when(!empty($language), fn($q) => $q->where(function ($sub) use ($language) {
                foreach ($language as $lang) {
                    $sub->orWhere('language', 'LIKE', "%{$lang}%");
                }
            }));
        }
        if (isset($interestedIn)) {
            $users->where('interested_in', $interestedIn);
        }
        if (isset($managedBy)) {
            $users->where('managed_by', $managedBy);
        }
        if (isset($state) || isset($city)) {
            $users->when($state || $city, function ($q) use ($state, $city) {
                $q->where(function ($sub) use ($state, $city) {
                    if (!empty($state)) {
                        $sub->where('state', $state);
                    }
                    if (!empty($city)) {
                        $sub->orWhere('city', 'LIKE', '%' . $city . '%');
                    }
                });
            });
        }
        if (isset($gender)) {
            $users->where('gender', $gender);
        }
        if (isset($pets) && count($pets) > 0) {
            $users->when($pets, fn($q) => $q->where(function ($sub) use ($pets) {
                foreach ($pets as $pet) {
                    $sub->orWhere('pet_type', 'LIKE', "%{$pet}%");
                }
            }));
        }
        if (count($tools) > 0) {
            $users->when($tools, fn($q) => $q->where(function ($sub) use ($tools) {
                foreach ($tools as $tool) {
                    $sub->orWhere('tools', 'LIKE', "%{$tool}%");
                }
            }));
        }
        if (isset($ugcCreator)) {
            $users->where('ugc_creator', $ugcCreator);
        }
        if (isset($shootType)) {
            $users->where('shoot_type', $shootType);
        }
        if (isset($ugcShootType)) {
            $users->where('ugc_shoot_type', $ugcShootType);
        }
        if (count($platforms) > 0) {
            $users->when(
                !empty($platforms) || ($min !== null && $max !== null && $max > 0),
                function ($q) use ($platforms, $platformColumns, $min, $max) {
                    if (!empty($platforms) && count($platforms) > 0) {
                        $columnsToCheck = array_intersect_key($platformColumns, array_flip($platforms));
                        $q->where(function ($sub) use ($columnsToCheck, $min, $max) {
                            foreach ($columnsToCheck as $col) {
                                $sub->orWhere(function ($p) use ($col, $min, $max) {
                                    $p->where($col, '!=', 'No');
                                    if ($max < PHP_INT_MAX) {
                                        $p->whereBetween($col, [$min, $max]);
                                    }
                                });
                            }
                        });
                    } else {
                        $followerColumns = [
                            'insta_followers',
                            'yt_subscribers',
                            'fb_followers',
                            'tw_followers',
                            'other_followers',
                        ];

                        $q->where(function ($sub) use ($followerColumns, $min, $max) {
                            foreach ($followerColumns as $col) {
                                $sub->orWhere(function ($p) use ($col, $min, $max) {
                                    $p->whereNotNull($col)
                                        ->where($col, '>', 0)
                                        ->whereBetween($col, [$min, $max]);
                                });
                            }
                        });
                    }
                }
            );
        }
        if (count($commercial) > 0) {
            $users->when(
                !empty($commercial) || ($comercialmin !== null && $comercialmax !== null && $comercialmax > 0),
                function ($q) use ($commercial, $comercialColumns, $comercialmin, $comercialmax) {
                    $columnsToCheck = [];
                    if (!empty($commercial)) {
                        $columnsToCheck = array_intersect_key($comercialColumns, array_flip($commercial));
                    } else {
                        $columnsToCheck = $comercialColumns;
                    }
                    if (!empty($columnsToCheck)) {
                        $q->where(function ($sub) use ($columnsToCheck, $comercialmin, $comercialmax) {
                            foreach ($columnsToCheck as $col) {
                                $sub->orWhere(function ($p) use ($col, $comercialmin, $comercialmax) {
                                    $p->whereNotNull($col)
                                        // ->orWhere($col, '!=', '')
                                        ->whereRaw("CAST($col AS UNSIGNED) BETWEEN ? AND ?", [$comercialmin, $comercialmax]);
                                    // ->orWhere($col, '>', 0);
                                    // if($comercialmax > 0 ){
                                    //     $p->whereBetween($col, [$comercialmin, $comercialmax]);
                                    // }
                                });
                            }
                        });
                    }
                }
            );
        }
        $selectedUsers = [];
        $users = $users->orderby('created_at', 'desc')->get();
        $influencerMailShowPermission = hasModulePermission([53]);
        $influencerNameShowPermission = hasModulePermission([54]);

        $users = $users->transform(function ($item) use ($influencerMailShowPermission, $influencerNameShowPermission) {

            if (!$influencerMailShowPermission && !empty($item->email)) {
                $item->email = maskEmail($item->email);
            }

            if (!$influencerNameShowPermission) {
                $item->name = '-';
            }

            return $item;
        });
        // $selectedUsersIds = CampaignInfluencer::where('campaign_id',$campaignId)->pluck('influencer_entry_id')->toArray();
        $selectedUsersIds = CampaignInfluencer::where('campaign_id', $campaignId)->pluck('influencer_entry_id')->toArray();
        $selectedUsers = implode(",", str_replace('"', '', $selectedUsersIds));
        $selectedUsers = explode(",", $selectedUsers);
        return view('admin.users.ajax-list', compact('users', 'selectedUsers', 'stringCamaignbudget'));
    }

    public function influencerListSearch(Request $request)
    {
        $users = Influencer::query();
        $niches = $request->niche;
        $campaignId = $request->campaign_id;
        $campaignBudget = Campaign::where('id', $campaignId)->pluck('budget_range')->toArray();
        $stringCamaignbudget = implode(',', $campaignBudget);
        $filters = $request->filters;
        $query = $filters['query'] ?? null;
        $inputNiches = $filters['niche'] ?? [];
        $niches = Category::whereIn('name', $inputNiches)->pluck('id')->toArray();
        $language = $filters['language'] ?? [];
        $interestedIn = $filters['interested_in'] ?? null;
        $managedBy = $filters['managed_by'] ?? null;
        $state = $filters['state'] ?? null;
        $city = $filters['city'] ?? null;
        $gender = $filters['gender'] ?? null;
        $ugcCreator = $filters['ugc_creator'] ?? null;
        $shootType = $filters['shoot_type'] ?? null;
        $ugcShootType = $filters['ugc_shoot_type'] ?? null;
        $videoEditing = $filters['video_editing'] ?? null;
        $pets = $filters['pets'] ?? null;
        $tools = $filters['tools'] ?? [];
        $platforms = $filters['platform'] ?? [];
        $commercial = $filters['commercial'] ?? [];
        $min = is_numeric($filters['followers_min']) ? (int) $filters['followers_min'] : 0;
        $max = is_numeric($filters['followers_max']) ? (int) $filters['followers_max'] : PHP_INT_MAX;
        $comercialmin = is_numeric($filters['comercial_min']) ? (int) $filters['comercial_min'] : 0;
        $comercialmax = is_numeric($filters['comercial_max']) ? (int) $filters['comercial_max'] : PHP_INT_MAX;
        $platformColumns = [
            'instagram' => 'insta_followers',
            'youtube' => 'yt_subscribers',
            'facebook' => 'fb_followers',
            'twitter' => 'tw_followers',
            'other_social' => 'other_followers',
        ];
        $comercialColumns = [
            'reel_commercial' => 'reel_commercial',
            'integrated_commercial' => 'integrated_commercial',
            'dedicated_commercial' => 'dedicated_commercial',
            'story_commercial' => 'story_commercial',
            'static_commercial' => 'static_commercial',
            'linkedin_commercial' => 'linkedin_commercial',
            'facebook_commercial' => 'facebook_commercial',
            'twitter_commercial' => 'twitter_commercial',
        ];
        if (isset($query)) {
            $users->when($query, function ($q) use ($query) {
                $q->where(function ($sub) use ($query) {
                    $sub->where('name', 'LIKE', "%{$query}%")
                        ->orWhere('contact_mobile', 'LIkE', "%{$query}%")
                        ->orWhere('email', 'like', "%{$query}%")
                        ->orWhere('instagram', 'LIKE', "%{$query}%")
                        // ->orWhere('niche', 'LIKE', "%{$query}%")
                        ->orWhereHas('categories', function ($q) use ($query) {
                            $q->where('name', 'LIKE', "%{$query}%");
                        })
                        ->orWhere('whatsapp', 'LIKE', "%{$query}%")
                        ->orWhere('youtube', 'LIKE', "%{$query}%")
                        ->orWhere('facebook', 'LIKE', "%{$query}%")
                        ->orWhere('linkedin', 'LIKE', "%{$query}%")
                        ->orWhere('twitter', 'LIKE', "%{$query}%")
                        ->orWhere('other_social', 'LIKE', "%{$query}%")
                        ->orWhere('manager_name', 'LIKE', "%{$query}%")
                        ->orWhere('manager_website', 'LIKE', "%{$query}%")
                        ->orWhere('manager_mobile', 'LIKE', "%{$query}%")
                        ->orWhere('tools', 'LIKE', "%{$query}%")
                        ->orWhere('created_at', 'LIKE', "%{$query}%")
                        ->orWhereRaw("DATE_FORMAT(created_at, '%Y-%m-%d') LIKE ?", ["%{$query}%"])
                        ->orWhere('contact_mobile', 'LIKE', "%{$query}%");
                });
            });
        }
        if (count($niches) > 0) {
            $users->when($niches, fn($q) => $q->where(function ($sub) use ($niches) {
                $userIds = InfluencerCategoryId::whereIn('category_id', $niches)->pluck('influencer_id')->toArray();
                $sub->orWhereIn('id', $userIds);
            }));
        }
        if (count($language) > 0) {
            $users->when($language, fn($q) => $q->where(function ($sub) use ($language) {
                foreach ($language as $languages) {
                    $sub->orWhere('language', 'LIKE', "%{$languages}%");
                }
            }));
        }
        if (isset($interestedIn)) {
            $users->orWhere('interested_in', $interestedIn);
        }
        if (isset($managedBy)) {
            $users->orWhere('managed_by', $managedBy);
        }
        if (isset($state) || isset($city)) {
            $users->when($state || $city, function ($q) use ($state, $city) {
                $q->where(function ($sub) use ($state, $city) {
                    if (!empty($state)) {
                        $sub->where('state', $state);
                    }
                    if (!empty($city)) {
                        $sub->where('city', 'LIKE', '%' . $city . '%');
                    }
                });
            });
        }
        if (isset($gender)) {
            $users->orWhere('gender', $gender);
        }
        if (isset($pets) && count($pets) > 0) {
            $users->when($pets, fn($q) => $q->where(function ($sub) use ($pets) {
                foreach ($pets as $pet) {
                    $sub->orWhere('pet_type', 'LIKE', "%{$pet}%");
                }
            }));
        }
        if (count($tools) > 0) {
            $users->when($tools, fn($q) => $q->where(function ($sub) use ($tools) {
                foreach ($tools as $tool) {
                    $sub->orWhere('tools', 'LIKE', "%{$tool}%");
                }
            }));
        }
        if (isset($ugcCreator)) {
            $users->orWhere('ugc_creator', $ugcCreator);
        }
        if (isset($shootType)) {
            $users->orWhere('shoot_type', $shootType);
        }
        if (isset($ugcShootType)) {
            $users->orWhere('ugc_shoot_type', $ugcShootType);
        }
        if (count($platforms) > 0) {
            $users->when(
                !empty($platforms) || ($min !== null && $max !== null && $max > 0),
                function ($q) use ($platforms, $platformColumns, $min, $max) {
                    if (!empty($platforms)) {
                        $columnsToCheck = array_intersect_key($platformColumns, array_flip($platforms));
                        $q->where(function ($sub) use ($columnsToCheck, $min, $max) {
                            foreach ($columnsToCheck as $col) {
                                $sub->orWhere(function ($p) use ($col, $min, $max) {
                                    $p->where($col, '!=', null);
                                    if ($min !== null && $max !== null && $max > 0) {
                                        $p->whereBetween($col, [$min, $max]);
                                    }
                                });
                            }
                        });
                    } else {

                        $followerColumns = [
                            'insta_followers',
                            'yt_subscribers',
                            'fb_followers',
                            'tw_followers',
                            'other_followers',
                        ];

                        $q->where(function ($sub) use ($followerColumns, $min, $max) {
                            foreach ($followerColumns as $col) {
                                $sub->orWhere(function ($p) use ($col, $min, $max) {
                                    $p->whereNotNull($col)
                                        ->where($col, '>', 0)
                                        ->whereBetween($col, [$min, $max]);
                                });
                            }
                        });
                    }
                }
            );
        }
        if (count($commercial) > 0) {
            $users->when(
                !empty($commercial) || ($comercialmin !== null && $comercialmax !== null && $comercialmax > 0),
                function ($q) use ($commercial, $comercialColumns, $comercialmin, $comercialmax) {
                    $columnsToCheck = [];
                    if (!empty($commercial)) {
                        $columnsToCheck = array_intersect_key($comercialColumns, array_flip($commercial));
                    } else {
                        $columnsToCheck = $comercialColumns;
                    }
                    if (!empty($columnsToCheck)) {
                        $q->where(function ($sub) use ($columnsToCheck, $comercialmin, $comercialmax) {
                            foreach ($columnsToCheck as $col) {
                                $sub->orWhere(function ($p) use ($col, $comercialmin, $comercialmax) {
                                    $p->whereNotNull($col)
                                        // ->orWhere($col, '!=', '')
                                        ->whereRaw("CAST($col AS UNSIGNED) BETWEEN ? AND ?", [$comercialmin, $comercialmax]);
                                    // ->orWhere($col, '>', 0);
                                    // if($comercialmax > 0 ){
                                    //     $p->whereBetween($col, [$comercialmin, $comercialmax]);
                                    // }
                                });
                            }
                        });
                    }
                }
            );
        }
        $users = $users->orderBy('name')->get();
        $influencerMailShowPermission = hasModulePermission([53]);
        $influencerNameShowPermission = hasModulePermission([54]);

        $users = $users->transform(function ($item) use ($influencerMailShowPermission, $influencerNameShowPermission) {

            if (!$influencerMailShowPermission && !empty($item->email)) {
                $item->email = maskEmail($item->email);
            }

            if (!$influencerNameShowPermission) {
                $item->name = '-';
            }

            return $item;
        });
        $selectedUsersIds = CampaignInfluencer::where('campaign_id', $campaignId)->pluck('influencer_id')->toArray();
        $selectedUsers = implode(",", str_replace('"', '', $selectedUsersIds));
        $selectedUsers = explode(",", $selectedUsers);
        return view('admin.users.ajax-influencer-list', compact('users', 'selectedUsers', 'stringCamaignbudget'));
    }

    public function subAdminListSearch(Request $request)
    {
        $users = User::query();
        $campaignId = $request->campaign_id;
        if ($request->filled('subadminSearch')) {
            $search = $request->subadminSearch;
            $users->when($request->filled('subadminSearch'), function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            });
        }
        $users = $users->whereIn('role', ['subadmin','sales','BA'])->where('status',1)->orderBy('name')->get();

        $selectedUsers = CampaignAssign::where('campaign_id', $campaignId)->pluck('user_id')->toArray();
        return view('admin.users.ajax-subadmin-list', compact('users', 'selectedUsers'));
    }

    public function storeSelected(Request $request)
    {
        $campaignId = $request->campaign_id;
        $incomingUsers = json_decode($request->users, true);
        $stringConvertedIds = implode(",", $incomingUsers);
        $saveTag = $request->saveTag;
        $subadminTag = $request->subadminTag;
        if (!$campaignId) {
            return;
        }
        if (empty($saveTag)) {
            // CampaignInfluencer::where('campaign_id', $campaignId)->whereNotIn('influencer_entry_id', $incomingUsers)->whereNotNull('influencer_entry_id')->delete();

            // $jsonIds = json_encode(str_replace('"', '',$stringConvertedIds));
            foreach ($incomingUsers as $user) {
                $stored = CampaignInfluencer::firstOrCreate(['campaign_id' => $campaignId, 'influencer_entry_id' => $user]);
                $storeBy = CampaignInfluencer::where('influencer_entry_id', $user)->update(['store_by' => Auth::id()]);
            }
            if ($stored) {
                userActivityLog(Auth::id(), 'Influencer Added to Campaign', $stringConvertedIds, $campaignId, 'influencer_entry', json_encode($stored));
            }
            $incomingUsers = [];
            $stringConvertedIds = [];
        } else {
            // CampaignInfluencer::where('campaign_id', $campaignId)->whereNotIn('influencer_id', $incomingUsers)->whereNotNull('influencer_id')->delete();

            // $jsonIds = json_encode(str_replace('"', '',$stringConvertedIds));
            foreach ($incomingUsers as $user) {
                $stored = CampaignInfluencer::firstOrCreate(['campaign_id' => $campaignId, 'influencer_id' => $user]);
                $storeBy = CampaignInfluencer::where('influencer_id', $user)->update(['store_by' => Auth::id()]);
            }
            if ($stored) {
                userActivityLog(Auth::id(), 'Influencer Added to Campaign', $stringConvertedIds, $campaignId, 'influencer', json_encode($stored));
            }
            $incomingUsers = [];
            $stringConvertedIds = [];
        }
    }

    public function storeSubAdminSelected(Request $request)
    {
        $campaignId = $request->campaign_id;
        $incomingUsers = $request->input('users', []);
        $subadminTag = $request->subadminTag;
        if (!$campaignId) {
            return;
        }

        foreach ($incomingUsers as $id) {
            $stored = CampaignAssign::firstOrCreate(['campaign_id' => $campaignId, 'user_id' => $id]);
            if ($stored) {
                userActivityLog(Auth::id(), 'Subadmin Added to Campaign', $stored->user_id, $campaignId, 'subadmin', json_encode($stored));
            }
        }
    }

    public function removeSubAdmin(Request $request)
    {
        $idToRemove = $request->id;
        $campaignId = $request->campaign_id;
        if (isset($idToRemove) && isset($campaignId)) {
            CampaignAssign::where('campaign_id', $campaignId)->where('user_id', $idToRemove)->whereNotNull('user_id')->delete();
            userActivityLog(Auth::id(), 'Sub Admin Removed From Campaign', $idToRemove, $campaignId, 'subadmin', json_encode(["SubAdmin ID" => $idToRemove]));
            return response()->json([
                'success' => true,
                'message' => 'User removed successfully'
            ]);
        }
    }
    // removeing influencer from the influecners modal box
    public function removeInfluencer(Request $request)
    {
        $idToRemove = $request->id;
        $campaignId = $request->campaign_id;
        if (isset($idToRemove) && isset($campaignId)) {
            CampaignInfluencer::where('campaign_id', $campaignId)->where('influencer_id', $idToRemove)->whereNotNull('influencer_id')->delete();
            userActivityLog(Auth::id(), 'Influencer Removed From Campaign', $idToRemove, $campaignId, 'influencer', json_encode(["Influencer ID" => $idToRemove]));
            return response()->json([
                'success' => true,
                'message' => 'User removed successfully'
            ]);
        }
    }
    public function removeInfluencerEntry(Request $request)
    {
        $idToRemove = $request->id;
        $campaignId = $request->campaign_id;
        if (isset($idToRemove) && isset($campaignId)) {
            CampaignInfluencer::where('campaign_id', $campaignId)->where('influencer_entry_id', $idToRemove)->whereNotNull('influencer_entry_id')->delete();
            userActivityLog(Auth::id(), 'Influencer Entry Removed From Campaign', $idToRemove, $campaignId, 'influencer_entry', json_encode(["Influencer Entry ID" => $idToRemove]));
            return response()->json([
                'success' => true,
                'message' => 'User removed successfully'
            ]);
        }
    }
    // removing influencers from the main campaign show blade
    public function removeInfluencerFromMainList(Request $request){
        $userId = Auth::id();
        $influencerId = $request->input('id');
        $influencerType = $request->input('type');
        $campaignId = $request->input('campaignId');

        if($influencerType == 'influencer' && isset($influencerId)){
            $removed = CampaignInfluencer::where('influencer_id', $influencerId)->where('campaign_id',$campaignId)->delete();
            if ($removed > 0) {
                userActivityLog($userId, 'Influencer Removed from main Campaign page '.$campaignId, $influencerId, $campaignId, 'influencer', json_encode(["Influencer ID" => $influencerId , 'Campaign ID' => $campaignId , "who removed" => Auth::user()->name]));

                return response()->json([
                    'success' => true,
                    'message' => 'User removed successfully'
                ]);
            } else {
                userActivityLog($userId, 'Influencer cannot be Removed from main Campaign page '.$campaignId, $influencerId, $campaignId, 'influencer', json_encode(["Influencer ID" => $influencerId , 'Campaign ID' => $campaignId , "who removed" => Auth::user()->name]));

                return response()->json([
                    'success' => false,
                    'message' => 'User cannot be removed'
                ]);
            }
        }
        if($influencerType == 'influencerEntry' && isset($influencerId)){
            $removed = CampaignInfluencer::where('influencer_entry_id', $influencerId)->where('campaign_id',$campaignId)->delete();
            if ($removed > 0) {
                userActivityLog($userId, 'Influencer Entry Removed from main Campaign page '.$campaignId, $influencerId, $campaignId, 'influencer_entry', json_encode(["Influencer ID" => $influencerId , 'Campaign ID' => $campaignId , "who removed" => Auth::user()->name]));

                return response()->json([
                    'success' => true,
                    'message' => 'User removed successfully'
                ]);
            } else {
                userActivityLog($userId, 'Influencer Entry cannot be Removed from main Campaign page '.$campaignId, $influencerId, $campaignId, 'influencer_entry', json_encode(["Influencer ID" => $influencerId , 'Campaign ID' => $campaignId , "who removed" => Auth::user()->name]));

                return response()->json([
                    'success' => false,
                    'message' => 'User cannot be removed'
                ]);
            }
        }
    }
    // influencer and influencer entry campaign list
    public function campaignList(Request $request)
    {
        $data = $request->all();
        $influencer_entry_id = ((isset($data['influencer_entry_id']) && $data['influencer_entry_id']>0)?$data['influencer_entry_id']:0);
        $influencer_id = (isset($data['influencer_id']) && $data['influencer_id']>0?$data['influencer_id']:0);
        // print_r($influencer_id);
        if (Auth::user()->role == 'subadmin') {
            $userId = Auth::id();
            $campaignId = CampaignAssign::where('user_id', $userId)->pluck('campaign_id')->toArray();
            $campaigns = Campaign::select('id', 'camaping_name', 'budget_range', 'brand_name', 'client_name', 'contact_person')->whereIn('id', $campaignId)
            ->with(['CampaignInfluencerEntry'=>function($query) use($influencer_entry_id){
                $query->where('influencer_entry_id', $influencer_entry_id)
                ->select('id','campaign_id','influencer_id','influencer_entry_id');
            },
            'CampaignInfluencer'=>function($query) use($influencer_id){
                $query->where('influencer_id', $influencer_id)
                ->select('id','campaign_id','influencer_id','influencer_entry_id');
            }])
            ->latest()->get()->map(function ($campaign)
            {
                if (!hasModulePermission([53])) {
                    $campaign->camaping_name = '-';
                }
                if (!hasModulePermission([55])) {
                    $campaign->brand_name = '-';
                }
                if (!hasModulePermission([86])) {
                    $campaign->client_name = '-';
                }
                if (!hasModulePermission([87])) {
                    $campaign->contact_person = '-';
                }
                return $campaign;
            });
        } else {
            $campaigns = Campaign::select('id', 'camaping_name', 'budget_range', 'brand_name', 'client_name', 'contact_person')
            ->with(['CampaignInfluencerEntry'=>function($query) use($influencer_entry_id){
                $query->where('influencer_entry_id', $influencer_entry_id)
                ->select('id','campaign_id','influencer_id','influencer_entry_id');
            },
            'CampaignInfluencer'=>function($query) use($influencer_id){
                $query->where('influencer_id', $influencer_id)
                ->select('id','campaign_id','influencer_id','influencer_entry_id');
            }])
            ->latest()
            ->get();
        }

        return response()->json($campaigns);
    }
    // influencer and influencer entry campaign search
    public function campaignListSearch(Request $request)
    {
        $query = $request->search;
        $campaigns = Campaign::where('camaping_name', 'LIKE', "%{$query}%")->orWhere('brand_name', 'LIKE', "%{$query}%")->orWhere('client_name', 'LIKE', "%{$query}%")->orWhere('contact_person', 'LIKE', "%{$query}%")->latest()->get();
        return response()->json($campaigns);
    }
    // adding influencers from the main lists
    public function toCampaign(Request $request)
    {
        $campaignId = $request->campaign_id;
        $influencerId = $request->influencer_id;
        $influencerIds = explode(",", $influencerId);
        $tag = $request->tag;
        // decide column

        $column = !empty($tag) ? 'influencer_entry_id' : 'influencer_id';
        $campaign = CampaignInfluencer::firstWhere('campaign_id', $campaignId);
        $existingInfluencer = CampaignInfluencer::where('campaign_id', $campaignId)->where($column, $influencerId)->first();
        if ($campaign) {
            // $existingIds = $campaign->$column
            //  ? explode(",", $campaign->$column) : [];
            // $mergedIds = array_unique(array_merge($existingIds, $influencerIds));
            // $campaign->$column = implode(",", $mergedIds);
            // $campaign->save();
            if (!$existingInfluencer) {
                CampaignInfluencer::firstOrCreate(['campaign_id' => $campaignId, $column => $influencerId]);
                $storeBy = CampaignInfluencer::where($column, $influencerId)->update(['store_by' => Auth::id()]);
                userActivityLog(Auth::id(), 'Influencers Added', $influencerId, $campaignId, $tag, json_encode(['Influencer Id' => $influencerId]));
            }
        } else {
            CampaignInfluencer::create([
                'campaign_id' => $campaignId,
                $column => implode(",", $influencerIds)
            ]);
            $storeBy = CampaignInfluencer::where($column, $influencerId)->update(['store_by' => Auth::id()]);
            userActivityLog(Auth::id(), 'Influencers Created', $influencerIds, $campaignId, $column, json_encode($influencerIds));
        }
        return response()->json(['success' => true]);
    }

    public function influencerQuote(Request $request)
    {
        $budget = $request->input("influencerBudget");
        $userId = $request->input("quoteInput");
        $entryUserId = $request->input("ourquoteInput");
        $campaignId = $request->input("campaignId");
        $influencerTag = $request->input("influencerTag");
        $ourTag = $request->input("ourTag");
        $influencerBrandQuoteTag = $request->input("influencerBrandQuoteTag");
        $brandUserId = $request->input('brandUserId');
        try {
            if ($influencerTag != null) {
                $updated = CampaignInfluencer::where('campaign_id', $campaignId)->where('influencer_id', $userId)->update(['influencer_quote' => $budget]);
                userActivityLog(Auth::id(), 'Campaign Influencers quote updated', $userId, $campaignId, 'influencer', json_encode(['Influencer Quote Updated' => $budget, 'Influencer ID' => $userId]));
                if(Auth::user()->role == "admin"){
                $log = CampaignPriceLog::firstOrCreate([
                    'campaign_id' => $campaignId,
                    'influencer_id' => $userId,
                    'updated_by' => Auth::id(),
                    'title' => "Influencers(For IME) quote updated",
                    'price' => $budget
                ]);
                }
                if(Auth::user()->role == "subadmin"){
                $log = CampaignPriceLog::firstOrCreate([
                    'campaign_id' => $campaignId,
                    'influencer_id' => $userId,
                    'updated_by' => Auth::id(),
                    'title' => "Influencer Quote updated",
                    'price' => $budget
                ]);
                }
            }
            if ($ourTag != null) {
                $updated = CampaignInfluencer::where('campaign_id', $campaignId)->where('influencer_id', $entryUserId)->update(['our_quote' => $budget]);
                userActivityLog(Auth::id(), 'Campaign Our quote updated', $entryUserId, $campaignId, 'influencer', json_encode(['Our Quote Updated' => $budget, 'Influencer ID' => $entryUserId]));
                $log = CampaignPriceLog::firstOrCreate([
                    'campaign_id' => $campaignId,
                    'influencer_id' => $entryUserId,
                    'updated_by' => Auth::id(),
                    'title' => "Our quote updated",
                    'price' => $budget
                ]);
            }
            if ($influencerBrandQuoteTag != null && $influencerBrandQuoteTag == 'brandBudget') {
                $updated = CampaignInfluencer::where('campaign_id', $campaignId)->where('influencer_id', $brandUserId)->update(['brand_budget' => $budget]);
                userActivityLog(Auth::id(), 'Campaign Brand quote updated', $brandUserId, $campaignId, 'influencer', json_encode(['Brand Quote Updated' => $budget, 'Influencer ID' => $brandUserId]));
                if(Auth::user()->role == 'guest'){
                     $log = CampaignPriceLog::firstOrCreate([
                        'campaign_id' => $campaignId,
                        'influencer_id' => $brandUserId,
                        'updated_by' => Auth::id(),
                        'title' => "Your budget updated",
                        'price' => $budget
                    ]);
                }else{
                    $log = CampaignPriceLog::firstOrCreate([
                        'campaign_id' => $campaignId,
                        'influencer_id' => $brandUserId,
                        'updated_by' => Auth::id(),
                        'title' => "Brand budget updated",
                        'price' => $budget
                    ]);
                }
            }
            return redirect()->back()->with('success', 'Budget Updated');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function adminInfluencerQuote(Request $request){
        $adminInfluencerQuoteInput = (int)$request->input("adminInfluencerQuoteInput");
        $adminInfluencerEntryQuoteInput = (int)$request->input("adminInfluencerEntryQuoteInput");
        $adminInfluencerQuoteID = $request->input("adminInfluencerQuoteID");
        $adminInfluencerEntryQuoteID = $request->input("adminInfluencerEntryQuoteID");
        $adminInfluencerQuote = $request->input("adminInfluencerQuote");
        $campaignId = $request->input("campaignId");
        $adminInfluencerTag = $request->input("adminInfluencerQuote");
        $adminInfluencerEntryTag = $request->input("adminInfluencerEntryQuote");

        if(isset($adminInfluencerTag) && $adminInfluencerTag == 'adminInfluencerQuote'){
            $updated = CampaignInfluencer::where('campaign_id', $campaignId)->where('influencer_id',$adminInfluencerQuoteID)->update(['admin_influencer_quote' => $adminInfluencerQuoteInput]);
            userActivityLog(Auth::id(), 'Campaign Admin Influencers quote updated', $adminInfluencerQuoteID, $campaignId, 'influencer', json_encode(['Admin Influencer Quote Updated' => $adminInfluencerQuote]));
            $log = CampaignPriceLog::firstOrCreate([
                    'campaign_id' => $campaignId,
                    'influencer_id' => $adminInfluencerQuoteID,
                    'updated_by' => Auth::id(),
                    'title' => "Influencer quote(For Brand) updated",
                    'price' => $adminInfluencerQuoteInput
                ]);
        }else if(isset($adminInfluencerEntryTag) && $adminInfluencerEntryTag == 'adminInfluencerEntryQuote'){
            $updated = CampaignInfluencer::where('campaign_id', $campaignId)->where('influencer_entry_id', $adminInfluencerEntryQuoteID)->update(['admin_influencer_quote' => $adminInfluencerEntryQuoteInput]);
            userActivityLog(Auth::id(), 'Campaign Admin Influencers Entry  quote updated', $adminInfluencerEntryQuoteID, $campaignId, 'influencer_entry', json_encode(['Admin Our Quote Updated' => $adminInfluencerEntryQuoteInput]));
            $log = CampaignPriceLog::firstOrCreate([
                    'campaign_id' => $campaignId,
                    'influencer_entry_id' => $adminInfluencerEntryQuoteID,
                    'updated_by' => Auth::id(),
                    'title' => "Influencer quote(For Brand) quote updated",
                    'price' => $adminInfluencerEntryQuoteInput
                ]);
        }
        return redirect()->back()->with('success', 'Budget Updated');
    }

    public function adminBrandBudget(Request $request){
        // dd($request->all());
        $adminBrandBudgetInput = (int)$request->input("adminBrandBudgetInput");
        $adminBrandBudgetEntryInput = (int)$request->input("adminBrandBudgetEntryInput");
        $adminBrandBudgetID = $request->input("adminBrandBudgetID");
        $adminBrandBudgetEntryID = $request->input("adminBrandBudgetEntryID");
        $campaignId = $request->input("campaignId");
        $adminBrandBudgetTag = $request->input("adminBrandBudget");
        $adminBrandBudgetEntryTag = $request->input("adminBrandBudgetEntry");

        if(isset($adminBrandBudgetTag) && $adminBrandBudgetTag == 'adminBrandBudget'){
            $updated = CampaignInfluencer::where('campaign_id', $campaignId)->where('influencer_id',$adminBrandBudgetID)->update(['admin_brand_budget' => $adminBrandBudgetInput]);
            userActivityLog(Auth::id(), 'Campaign Admin Brand Budget updated', $adminBrandBudgetID, $campaignId, 'influencer', json_encode(['Admin Brand Budget Updated' => $adminBrandBudgetInput]));
            $log = CampaignPriceLog::firstOrCreate([
                    'campaign_id' => $campaignId,
                    'influencer_id' => $adminBrandBudgetID,
                    'updated_by' => Auth::id(),
                    'title' => "Brand Budget(For IME) updated",
                    'price' => $adminBrandBudgetInput
                ]);
        }else if(isset($adminBrandBudgetEntryTag) && $adminBrandBudgetEntryTag == 'adminBrandBudgetEntry'){
            $updated = CampaignInfluencer::where('campaign_id', $campaignId)->where('influencer_entry_id', $adminBrandBudgetEntryID)->update(['admin_brand_budget' => $adminBrandBudgetEntryInput]);
            userActivityLog(Auth::id(), 'Campaign Admin Brand Budget Entry updated', $adminBrandBudgetEntryID, $campaignId, 'influencer_entry', json_encode(['Admin Our Quote Updated' => $adminBrandBudgetEntryInput]));
            $log = CampaignPriceLog::firstOrCreate([
                    'campaign_id' => $campaignId,
                    'influencer_entry_id' => $adminBrandBudgetEntryID,
                    'updated_by' => Auth::id(),
                    'title' => "Brand Budget(For IME) updated",
                    'price' => $adminBrandBudgetEntryInput
                ]);
        }
        return redirect()->back()->with('success', 'Budget Updated');
    }
    // influencer entry qutations
    public function ourQuote(Request $request)
    {
        $budget = $request->input("influencerBudget");
        $userId = $request->input("quoteEntryInput");
        $entryUserId = $request->input("ourEntryQuoteInput");
        $campaignId = $request->input("campaignId");
        $influencerTag = $request->input("influencerTag");
        $ourTag = $request->input("ourTag");
        $influencerBrandQuoteTag = $request->input("influencerEntryBrandQuoteTag");
        $brandUserId = $request->input('brandEntryUserId');
        try {
            if ($influencerTag != null) {
                $updated = CampaignInfluencer::where('campaign_id', $campaignId)->where('influencer_entry_id', $userId)->update(['influencer_quote' => $budget]);
                userActivityLog(Auth::id(), 'Influencers quote updated', $userId, $campaignId, 'influencer_entry', json_encode(['Influencer Quote Updated' => $budget, 'Influencer Entry ID' => $userId]));
                if(Auth::user()->role == "admin"){
                $log = CampaignPriceLog::firstOrCreate([
                    'campaign_id' => $campaignId,
                    'influencer_entry_id' => $userId,
                    'updated_by' => Auth::id(),
                    'title' => "Influencers Quote(For IME) updated",
                    'price' => $budget
                ]);
                }
                if(Auth::user()->role == "subadmin"){
                    $log = CampaignPriceLog::firstOrCreate([
                        'campaign_id' => $campaignId,
                        'influencer_entry_id' => $userId,
                        'updated_by' => Auth::id(),
                        'title' => "Influencers quote updated",
                        'price' => $budget
                    ]);
                }
            }
            if ($ourTag != null) {
                $updated = CampaignInfluencer::where('campaign_id', $campaignId)->where('influencer_entry_id', $entryUserId)->update(['our_quote' => $budget]);
                userActivityLog(Auth::id(), 'Our quote updated', $entryUserId, $campaignId, 'influencer_entry', json_encode(['Our Quote Updated' => $budget, 'Influencer Entry ID' => $entryUserId]));
                $log = CampaignPriceLog::firstOrCreate([
                    'campaign_id' => $campaignId,
                    'influencer_entry_id' => $entryUserId,
                    'updated_by' => Auth::id(),
                    'title' => "Our quote updated",
                    'price' => $budget
                ]);
            }
            if ($influencerBrandQuoteTag != null && $influencerBrandQuoteTag == 'brandBudget') {
                $updated = CampaignInfluencer::where('campaign_id', $campaignId)->where('influencer_entry_id', $brandUserId)->update(['brand_budget' => $budget]);
                userActivityLog(Auth::id(), 'Brand quote updated', $brandUserId, $campaignId, 'influencer_entry', json_encode(['Brand Quote Updated' => $budget, 'Influencer Entry ID' => $brandUserId]));
                $log = CampaignPriceLog::firstOrCreate([
                    'campaign_id' => $campaignId,
                    'influencer_entry_id' => $brandUserId,
                    'updated_by' => Auth::id(),
                    'title' => "Brand budget updated",
                    'price' => $budget
                ]);
            }
            return redirect()->back()->with('success', 'Budget Updated');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function influencerUpdateStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:campaign_influencers,influencer_id',
        ]);
        $userId = $request->id;
        $campaignId = $request->campaignId;
        $records = CampaignInfluencer::where('influencer_id', $userId)->get();
        if ($records->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'No records found'], 404);
        }
        $newStatus = $records->first()->status == 1 ? 0 : 1;
        CampaignInfluencer::where('influencer_id', $userId)->update(['status' => $newStatus]);
        userActivityLog(Auth::id(), 'Influencer status updated', $userId, $campaignId, 'influencer', json_encode(['Status Updated to ' => $newStatus]));
        return response()->json(['success' => true, 'status' => $newStatus]);
    }
    public function influencerEntryUpdateStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:campaign_influencers,influencer_entry_id'
        ]);
        $userId = $request->id;
        $campaignId = $request->campaignId;
        $records = CampaignInfluencer::where('influencer_entry_id', $userId)->get();
        if ($records->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'No records found'], 404);
        }
        $newStatus = $records->first()->status == 1 ? 0 : 1;
        CampaignInfluencer::where('influencer_entry_id', $userId)->update(['status' => $newStatus]);
        userActivityLog(Auth::id(), 'Influencer status updated', $userId, $campaignId, 'influencer_entry', json_encode(['Status Updated to ' => $newStatus]));
        return response()->json(['success' => true, 'status' => $newStatus]);
    }

    public function finalizeInfluencerList(Request $request, $id)
    {
        if (!hasModulePermission([73, 74]))
            return redirect()->back();
        $campaigns = Campaign::with('CampaignRequirementsDeliverable.Deliverable')->findOrFail($id);
        [$budget_min, $budget_max] = explode('-', $campaigns['budget_range'], 2);
        $requirements = explode(',', $campaigns['campaign_requirements']);
        $campaignRequirements = [];
        foreach ($requirements as $ids) {
            $campaignRequirements[] = CampaignRequirement::where('id', $ids)->value('name');
        }
        $allInfluecnerUsersIds = implode(",", CampaignInfluencer::where('campaign_id', $id)->pluck('influencer_id')->toArray());
        $allInfluecnerUsersIds = explode(",", $allInfluecnerUsersIds);
        $influencerUser = Influencer::whereIn('influencers.id', $allInfluecnerUsersIds)
            ->join('campaign_influencers', function ($join) use ($id) {
                $join->on('influencers.id', '=', 'campaign_influencers.influencer_id')
                    ->where('campaign_influencers.status', 1)
                    ->where('campaign_influencers.campaign_id', $id);
            })
            ->select(
                'influencers.id',
                'influencers.name',
                'influencers.email',
                'influencers.insta_followers',
                'influencers.contact_mobile',
                'campaign_influencers.influencer_quote',
                'campaign_influencers.our_quote',
                'campaign_influencers.brand_budget',
                'campaign_influencers.status',
                'campaign_influencers.video_link',
            )
            ->paginate(5);

        $influencerMailShowPermission = hasModulePermission([25]);
        $influencerMobileShowPermission = hasModulePermission([26]);

        $influencerUser->getCollection()->transform(function ($item) use ($influencerMailShowPermission, $influencerMobileShowPermission) {
            if (!$influencerMailShowPermission) {
                $item->email = maskEmail($item->email);
            }
            if (!$influencerMobileShowPermission) {
                $item->contact_mobile = maskMobile($item->contact_mobile);
            }

            return $item;
        });
        $allInfluecnerEntryUsersIds = implode(",", CampaignInfluencer::where('campaign_id', $id)->pluck('influencer_entry_id')->toArray());
        $allInfluecnerEntryUsersIds = explode(",", $allInfluecnerEntryUsersIds);
        $influencerEntryUser = influencer_entry::whereIn('influencer_entry.id', $allInfluecnerEntryUsersIds)
            ->join('campaign_influencers', function ($join) use ($id) {
                $join->on('influencer_entry.id', '=', 'campaign_influencers.influencer_entry_id')
                    ->where('campaign_influencers.status', 1)
                    ->where('campaign_influencers.campaign_id', $id);
            })
            ->select(
                'influencer_entry.id',
                'influencer_entry.name',
                'influencer_entry.email',
                'influencer_entry.insta_followers',
                'influencer_entry.contact_mobile',
                'campaign_influencers.influencer_quote',
                'campaign_influencers.our_quote',
                'campaign_influencers.brand_budget',
                'campaign_influencers.status',
                'campaign_influencers.video_link',
            )
            ->paginate(5);

        $influencerEntryMailShowPermission = hasModulePermission([35]);
        $influencerEntryMobileShowPermission = hasModulePermission([36]);

        $influencerEntryUser->getCollection()->transform(function ($item) use ($influencerEntryMailShowPermission, $influencerEntryMobileShowPermission) {
            if (!$influencerEntryMailShowPermission) {
                $item->email = maskEmail($item->email);
            }
            if (!$influencerEntryMobileShowPermission) {
                $item->contact_mobile = maskMobile($item->contact_mobile);
            }

            return $item;
        });

        return view('admin.campaign.finalize-influencer-list', compact('campaigns', 'budget_min', 'budget_max', 'campaignRequirements', 'influencerUser', 'influencerEntryUser'));
    }

    public function influencerVideoLinkSave(Request $request)
    {
        $request->validate([
            'videoLink' => 'required|url|max:255',
        ]);
        $videoLink = $request->input("videoLink");
        $userId = $request->input("userId");
        $campaignId = $request->input("campaignId");
        $updated = CampaignInfluencer::where('campaign_id', $campaignId)->where('influencer_id', $userId)->update(['video_link' => $videoLink]);
        userActivityLog(Auth::id(), 'Finallize Influencers video link added', $userId, $campaignId, 'influencer', json_encode(['Link' => $videoLink]));
        return redirect()->back()->with('success', 'Influencer video link added');
    }

    public function influencerEntryVideoLinkSave(Request $request)
    {
        $request->validate([
            'videoLink' => 'required|url|max:255',
        ]);
        $videoLink = $request->input("videoLink");
        $userId = $request->input("entryuserId");
        $campaignId = $request->input("campaignId");
        $updated = CampaignInfluencer::where('campaign_id', $campaignId)->where('influencer_entry_id', $userId)->update(['video_link' => $videoLink]);
        userActivityLog(Auth::id(), 'Finallize Influencers video link added', $userId, $campaignId, 'influencer_entry', json_encode(['Link' => $videoLink]));
        return redirect()->back()->with('success', 'Influencer video link added');
    }

    public function campaingComments(Request $request)
    {
        try {
            $campaignId = $request->input('campaignId');
            $comments = $request->input('comment');
            $showDateTime = $request->input('showDateTime');
            $date = $request->input('date');
            $time = $request->input('time');
            $reminder = $date . ' ' . $time;
            $userId = Auth::id();
            if ($showDateTime == 'on') {
                if ($date == null || $time == null) {
                    return response()->json(['status' => false, 'message' => 'Provide Date and Time', 'data' => $date]);
                }
                $commentStored = CampaignComment::firstOrCreate(['campaign_id' => $campaignId, 'user_id' => $userId, 'comment' => $comments, 'reminder' => $reminder]);
                userActivityLog(Auth::id(), 'Comment added', Auth::id(), $campaignId, 'subadmin', json_encode(['comment' => $comments]));
            } else {
                $commentStored = CampaignComment::firstOrCreate(['campaign_id' => $campaignId, 'user_id' => $userId, 'comment' => $comments, 'reminder' => null]);
                $role = Auth::user()->role;
                userActivityLog(Auth::id(), 'Comment added', Auth::id(), $campaignId, 'subadmin', json_encode(['comment' => $comments]));
            }
            // return redirect()->back()->with('success' , 'Comment Added');
            return response()->json(['status' => true, 'message' => 'Comment added', 'data' => $commentStored]);
        } catch (Exception $e) {
            // return redirect()->back()->with('error' , 'An error occured');
            return response()->json('error', 400);
            Log::error("An error occured while adding comments " . $e . getMessage());
        }
    }

    public function getRemarks(Request $request)
    {
        $query = CampaignInfluencerRemark::with('user')->where('campaign_id', $request->campaign_id)->where('user_id', auth()->id());
        if ($request->type === 'influencer') {
            $query->where('influencer_id', $request->id);
        } else {
            $query->where('influencer_entry_id', $request->id);
        }
        $remarks = $query->latest()->get();
        return response()->json(['data' => $remarks]);
    }

    public function getComments($id)
    {
        $comments = CampaignComment::with('users')
            ->where('campaign_id', $id)
            ->get();
        return response()->json([
            'data' => $comments
        ]);
    }

    public function influencerRemark(Request $request)
    {
        $influencerRemark = $request->input('influencerRemark');
        $influencerId = $request->input('influencerId');
        $campaignId = $request->input('campaignId');
        $userId = Auth::id();
        try {
            CampaignInfluencerRemark::firstOrCreate([
                'user_id' => $userId,
                'campaign_id' => $campaignId,
                'influencer_id' => $influencerId,
                'comment' => $influencerRemark,
            ]);
            userActivityLog(Auth::id(), 'Influencer Remark added', Auth::id(), $campaignId, 'influencer', json_encode(['Remark' => $influencerRemark]));
            return redirect()->back()->with('success', 'Influencer Remark Added');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occured');
            Log::error("An error occured while adding remark " . $e . getMessage());
        }
    }

    public function influencerEntryRemark(Request $request)
    {
        $influencerRemark = $request->input('influencerEntryRemark');
        $influencerId = $request->input('influencerEntryRemarkInput');
        $campaignId = $request->input('campaignId');
        $userId = Auth::id();
        try {
            CampaignInfluencerRemark::firstOrCreate([
                'user_id' => $userId,
                'campaign_id' => $campaignId,
                'influencer_entry_id' => $influencerId,
                'comment' => $influencerRemark,
            ]);
            userActivityLog(Auth::id(), 'Influencer Entry Remark added', Auth::id(), $campaignId, 'influencer_entry', json_encode(['Remark' => $influencerRemark]));
            return redirect()->back()->with('success', 'Influencer Remark Added');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occured');
            Log::error("An error occured while adding remark " . $e . getMessage());
        }
    }

    // admin to guest remarks
    public function getadminGuestInfluencerRemark($id)
    {
        $AdminGuestRemark = AdminGuestRemark::with('users')->where('influencer_id', $id)->whereNotNull('influencer_id')->get();
        return response()->json([
            'data' => $AdminGuestRemark
        ]);
    }
    public function getadminGuestInfluencerEntryRemark($id)
    {
        $AdminGuestRemark = AdminGuestRemark::with('users')->where('influencer_entry_id', $id)->whereNotNull('influencer_entry_id')->get();
        return response()->json([
            'data' => $AdminGuestRemark
        ]);
    }
    public function adminGuestRemark(Request $request)
    {
        $guestRemark = $request->input('guestRemark');
        $adminRemarksToGuestInfluencerId = $request->input('adminRemarksToGuestInfluencerId');
        $campaignId = $request->input('campaignId');
        $adminRemarksToGuestInfluencerEntryTag = $request->input('adminRemarksToGuestInfluencerEntryTag');
        $adminRemarksToGuestInfluencerEntryId = $request->input('adminRemarksToGuestInfluencerEntryId');
        $userId = Auth::id();
        try {
            if(isset($adminRemarksToGuestInfluencerEntryTag) && $adminRemarksToGuestInfluencerEntryTag == 'InfluencerEntry'){
                AdminGuestRemark::firstOrCreate([
                    'user_id' => $userId,
                    'campaign_id' => $campaignId,
                    'influencer_entry_id' => $adminRemarksToGuestInfluencerEntryId,
                    'comment' => $guestRemark,
                ]);
                userActivityLog(Auth::id(), 'Guest Remark added to Influencer Entry', $adminRemarksToGuestInfluencerEntryId, $campaignId, 'influencer', json_encode(['Remark' => $guestRemark]));
                return redirect()->back()->with('success', 'Influencer Remark Added');
            }else{
                AdminGuestRemark::firstOrCreate([
                    'user_id' => $userId,
                    'campaign_id' => $campaignId,
                    'influencer_id' => $adminRemarksToGuestInfluencerId,
                    'comment' => $guestRemark,
                ]);
                userActivityLog(Auth::id(), 'Guest Remark added to Influencer', $adminRemarksToGuestInfluencerId, $campaignId, 'influencer', json_encode(['Remark' => $guestRemark]));
                return redirect()->back()->with('success', 'Influencer Remark Added');
            }
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occured');
            Log::error("An error occured while adding remark " . $e . getMessage());
        }
    }
    // is_sleceted functionallity
    public function updateSelection(Request $request)
    {
        try{
           $user = CampaignInfluencer::where('campaign_id', $request->campaign_id)
                    ->where(function($q) use ($request) {
                        $q->where('influencer_id', $request->user_id)
                        ->orWhere('influencer_entry_id', $request->user_id);
                    })->first();
            if (!$user || $user == null) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not found'
                ]);
            }

            $user->is_selected = $request->is_selected;
            $user->save();

            return response()->json([
                'status' => true,
                'message' => 'Selection updated successfully'
            ]);
        }catch(Exception $e){
            return response()->json([
            'status' => false,
            'message' => $e.getMessage()
        ]);
            Log::error(["message"=>$e.getMessage()]);
        }
    }
    // campaign influencer entry mail send
    public function sendCampaignInfluencerEntryMail(Request $request){
        $validated = $request->validate([
            'subject' => 'required',
            'message' => 'required',
            'emails'  => 'required|array|min:1',
        ]);
        $emails = $request->emails;
        $subject = $request->subject;
        $message = $request->message;

        $influencers = influencer_entry::whereIn('email', $emails)->where('is_valid_email','=',1)->whereNotNull('email')->where('email', '!=', '')
        ->where('email','!=','dummy')->select(['email','name'])->get()->chunk(5)->toArray();
        dd($influencers);
        $count = count($emails);
        try{
            Log::info(
                "SendInfluencerMailJob started from campaign Influencer Entry List\n" .
                json_encode([
                    'emails_count' => count($influencers),
                    'emails'       => array_chunk($emails,2),
                    'subject'      => $subject,
                ], JSON_PRETTY_PRINT)
            );
            SendInfluencerMailJob::dispatch($influencers,$subject,$message,);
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
        return redirect()->route('admin.influencers.index')->with(['success' => 'Mail Send',]);
    }
    public function loadPriceLog(Request $request)
    {
        $campaignId = $request->input('campaignId');

        $influencerId = $request->input('influencerId');
        $tag = $request->input('tag');

        if($request->filled('tag') && $tag == 'influencer' && $request->filled('influencerId')){
            $data = CampaignPriceLog::where('campaign_id',$campaignId)->where('influencer_id', $influencerId)->select('campaign_id','influencer_id','influencer_entry_id','updated_by','title','price')->latest();
        } else if ($request->filled('tag') && $tag == 'influencerEntry' && $request->filled('influencerId')) {
            $data = CampaignPriceLog::where('campaign_id',$campaignId)->where('influencer_entry_id', $influencerId)->select('campaign_id','influencer_id','influencer_entry_id','updated_by','title','price')->latest();

        } else{
            $data = CampaignPriceLog::where('campaign_id',$campaignId)->select('campaign_id','influencer_id','influencer_entry_id','updated_by','title','price')->latest();
        }

        return datatables()->of($data)
            ->addColumn('influencer_name', function ($row) {
                $influencer = Influencer::find($row->influencer_id);
                return $influencer
                    ? $influencer->name : '-';
            })
            ->addColumn('influencer_entry_name', function ($row) {
                $entry = influencer_entry::find($row->influencer_entry_id);
                return $entry ? $entry->name : '-';
            })
            ->addColumn('updated_by_name', function ($row) {
                $user = User::where('id', $row->updated_by)->select('name', 'email')->first();
                return $user ? $user->name . ' (' . $user->email . ')' : '-';
            })

            ->make(true);
    }
}
