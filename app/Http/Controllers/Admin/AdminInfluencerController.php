<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Influencer;
use App\Models\influencer_entry;
use App\Models\User;
use App\Models\ContactUs;
use App\Models\DigitalAd;
use App\Models\Favorite;
use App\Jobs\InfluencerMailJob;
use App\Jobs\SendInfluencerMailJob;
use App\Helpers\UserActivity;
use Illuminate\Support\Facades\Log;
use App\Imports\BulkInfluencerImport;
require_once app_path('Helpers/UserActivity.php');
require_once app_path('Helpers/Categorry.php');
require_once app_path('Helpers/HasPermission.php');
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\File;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Number;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use \App\Models\UserActivity as ModelUserActivity;
use App\Models\InfluencerCategoryId;
use App\Models\Category;
use Yajra\DataTables\Facades\DataTables;


class AdminInfluencerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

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

    public function index()
    {
        if (!hasModulePermission([21,22,24])) {
            return redirect()->back();
        }
        $total = Influencer::orderBy('created_at', 'desc')->count();
        $niches = getAllCategories();
        $states = getAllStates();
        $languages = getAllLanguages();
        return view('admin.influencers.index-DataTable', compact('niches','total','states','languages'));
    }

    public function list(Request $request)
    {
        // dd($request->all());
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

        $query = Influencer::with('categories:id,name')->select('id','name','email','contact_mobile','instagram','youtube','facebook','twitter','other_social','insta_followers','yt_subscribers','fb_followers','tw_followers','other_followers','managed_by','created_at');
        if ($user->role === 'subadmin') {
                $hasFilters =
                    $request->filled('query') ||
                    $request->filled('niche') ||
                    $request->filled('language') ||
                    ($request->filled('age_min') && $request->age_min > 15) ||
                    ($request->filled('age_max') && $request->age_max < 61) ||
                    $request->filled('managed_by') ||
                    $request->filled('platform') ||
                    $request->filled('pets') ||
                    $request->filled('tools') ||
                    $request->filled('state') ||
                    $request->filled('city') ||
                    $request->filled('gender') ||
                    $request->filled('ugc_creator') ||
                    $request->filled('shoot_type') ||
                    $request->filled('ugc_shoot_type') ||
                    $request->filled('video_editing') ||
                    $request->filled('intrestedIn');

                if (!$hasFilters) {
                    $query->whereRaw('1 = 0');
                }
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
                                // ->where($col, '>', 0)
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
                                // ->where($col, '>', 0)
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
                                // ->where($col, '>', 0)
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
        // $getUserIds =  $this->getUserIdQuery($request);
        // $getUserIds = $query->pluck('id')->toArray();
        $getUserIds =  [];
        // returning to DataTables
        if(Auth::user()->role === 'subadmin' && $hasFilters){
            $filters = collect([
                'query' => $request->input('query'),
                'niche' => $request->input('niche'),
                'language' => $request->input('language'),
                'age_min' => $request->input('age_min'),
                'age_max' => $request->input('age_max'),
                'managed_by' => $request->input('managed_by'),
                'platform' => $request->input('platform'),
                'pets' => $request->input('pets'),
                'tools' => $request->input('tools'),
                'state' => $request->input('state'),
                'city' => $request->input('city'),
                'gender' => $request->input('gender'),
                'ugc_creator' => $request->input('ugc_creator'),
                'shoot_type' => $request->input('shoot_type'),
                'ugc_shoot_type' => $request->input('ugc_shoot_type'),
                'video_editing' => $request->input('video_editing'),
                'intrestedIn' => $request->input('intrestedIn'),
            ])
            ->filter(function ($value, $key) {
                // remove null, empty, and apply custom conditions
                if (is_null($value) || $value === '') {
                    return false;
                }
                if ($key === 'age_min' && $value <= 15) {
                    return false;
                }
                if ($key === 'age_max' && $value >= 61) {
                    return false;
                }
                return true;
            })
            ->toArray();
            userActivityLog(Auth::id(), 'SubAdmin Searched for a Influencer in Influencers list',null, null ,null , json_encode(['SubAdmin ID'=>Auth::id(),'Keyword Searched'=>$filters]));
        }

        $emailModulePermission = hasModulePermission([25]);
        $mobileModulePermission = hasModulePermission([26]);
        $influencerViewModulePermission = hasModulePermission([24]);
        $influencerEditModulePermission = hasModulePermission([22]);
        $campaingModelModulePermission = hasModulePermission([49]);
        return datatables()->of($query)
            ->addColumn('platform', function ($row) use ($request) {
                $platformMap = [
                    'instagram' => [
                        'url' => 'instagram',
                        'followers' => 'insta_followers',
                        'icon' => 'bi bi-instagram text-danger',
                    ],
                    'youtube' => [
                        'url' => 'youtube',
                        'followers' => 'yt_subscribers',
                        'icon' => 'bi bi-youtube text-danger',
                    ],
                    'facebook' => [
                        'url' => 'facebook',
                        'followers' => 'fb_followers',
                        'icon' => 'bi bi-facebook text-primary',
                    ],
                    'twitter' => [
                        'url' => 'twitter',
                        'followers' => 'tw_followers',
                        'icon' => 'bi bi-twitter-x',
                    ],
                    'linkedin' => [
                        'url' => 'linkedin',
                        'followers' => 'linkedin_followers', // Change if your field name is different
                        'icon' => 'bi bi-linkedin text-primary',
                    ],
                ];
                // Default to Instagram
                $platforms = $request->input('platform')
                    ? (array) $request->input('platform')
                    : ['instagram'];
                $html = '<div class="d-flex align-items-center mb-1 flex-wrap gap-1">';
                foreach ($platforms as $platform) {
                    if (!isset($platformMap[$platform])) {
                        continue;
                    }
                    $config = $platformMap[$platform];
                    $url = trim($row->{$config['url']} ?? '');
                    if (empty($url)) {
                        continue;
                    }
                    // If only username is stored, generate the profile URL
                    if (!preg_match('/^https?:\/\//i', $url)) {
                        switch ($platform) {
                            case 'instagram':
                                $url = 'https://instagram.com/' . ltrim($url, '@');
                                break;
                            case 'youtube':
                                $url = 'https://youtube.com/@' . ltrim($url, '@');
                                break;
                            case 'facebook':
                                $url = 'https://facebook.com/' . ltrim($url, '/');
                                break;
                            case 'twitter':
                                $url = 'https://x.com/' . ltrim($url, '@');
                                break;
                            case 'linkedin':
                                $url = 'https://linkedin.com/in/' . trim($url, '/');
                                break;
                        }
                    }
                    $followers = $config['followers']
                        ? ($row->{$config['followers']} ?? null)
                        : null;
                    $html .= '
                            <a href="' . e($url) . '" target="_blank" class="me-2 text-decoration-none">
                                <i class="' . $config['icon'] . ' fs-5"></i>';
                                if (!is_null($followers)) {
                                    $html .= '<span>' . $this->abbreviateNumber($followers) . '</span>';
                                }
                                }
                            '</a>';
                    $html .= '
                        </div>';
                return $html ?: '-';
            })
            ->addColumn('niche', function ($row) {
                return $row->categories->pluck('name')->implode(', ');
            })
            ->addColumn('is_favorite', function ($user) {
                    return Favorite::where('user_id', auth()->id())
                        ->where('influencer_id', $user->id)
                        ->exists();
            })
            ->editColumn('email', function ($row) use($emailModulePermission) {
                if (!isset($row->email)) {
                    return '-';
                }
                return $emailModulePermission
                    ? $row->email
                    : maskEmail($row->email);
            })
            ->editColumn('contact_mobile', function ($row) use($mobileModulePermission) {
                if (!isset($row->contact_mobile)) {
                    return '-';
                }
                return $mobileModulePermission ? $row->contact_mobile : maskMobile($row->contact_mobile);
            })
            ->addColumn('action', function ($row)  use($influencerViewModulePermission,$influencerEditModulePermission,$campaingModelModulePermission)  {
                $btn = '<div class="d-flex gap-2">';
                if ($influencerViewModulePermission) {
                    $btn .= '<a href="'.route('admin.influencers.show',$row->id).'" target="_blank" class="btn btn-primary"><i class="bi bi-eye"></i></a>';
                }else{
                    $btn .= '-';
                }
                if ($influencerEditModulePermission) {
                    $btn .= '<a href="'.route('admin.influencers.edit',$row->id).'" class="btn btn-warning"><i class="bi bi-pencil"></i></a>';
                }else{
                    $btn .= '-';
                }
                if ($campaingModelModulePermission) {
                    $btn .= '<button class="btn btn-success btn-campaign openCampaignModal" data-influencer-id="'.$row->id.'"><i class="bi bi-patch-plus-fill"></i></button>';
                }else{
                    $btn .= '-';
                }
                $btn .= '</div>';
                return $btn;
            })
            // ->editColumn('instagram', function ($row) {
            //     return Str::limit($row->instagram, 20);
            // })
            ->editColumn('created_at', function ($row) {
                return $row->created_at ? $row->created_at->format('Y-m-d H:i:s') : '';
            })
            ->rawColumns(['action','platform'])
            ->with([
                'extra_data'=>[
                    'influencer_ids' => $getUserIds,
                ]
            ])
            ->make(true);
    }

    public function list_old(Request $request)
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

        $query = Influencer::query()->select('id','name', 'email', 'contact_mobile','instagram','insta_followers','created_at');
        if ($user->role === 'subadmin') {
                $hasFilters =
                    $request->filled('query') ||
                    $request->filled('niche') ||
                    $request->filled('language') ||
                    ($request->filled('age_min') && $request->age_min > 15) ||
                    ($request->filled('age_max') && $request->age_max < 61) ||
                    $request->filled('managed_by') ||
                    $request->filled('platform') ||
                    $request->filled('pets') ||
                    $request->filled('tools') ||
                    $request->filled('state') ||
                    $request->filled('city') ||
                    $request->filled('gender') ||
                    $request->filled('ugc_creator') ||
                    $request->filled('shoot_type') ||
                    $request->filled('ugc_shoot_type') ||
                    $request->filled('video_editing') ||
                    $request->filled('intrestedIn');

                if (!$hasFilters) {
                    $query->whereRaw('1 = 0');
                }
        }
        if ($request->filled('query')) {
            $search = $request->input('query');
            $query->where(function ($q) use ($search) {
                $q->orWhere('name', 'LIKE', "%{$search}%")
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
                        ->orWhereRaw("DATE_FORMAT(created_at, '%Y-%m-%d %H:%i%s') LIKE ?", ["%{$search}%"])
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
                $query->where('pets', 'LIKE', "%{$pet}%");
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
        $getUserIds =  $this->getUserIdQuery($request);
        // $getUserIds = $query->pluck('id')->toArray();
        // $getUserIds =  [];
        // print_r($query);
        // exit;
        // returning to DataTables
        return datatables()->of($query)
            ->addColumn('is_favorite', function ($user) {
                    return Favorite::where('user_id', auth()->id())
                        ->where('influencer_id', $user->id)
                        ->exists();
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
                return hasModulePermission([26])
                    ? $row->contact_mobile
                    : maskEmail($row->contact_mobile);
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
            // ->editColumn('instagram', function ($row) {
            //     return Str::limit($row->instagram, 20);
            // })
            ->editColumn('created_at', function ($row) {
                return $row->created_at ? $row->created_at->format('Y-m-d H:i:s') : '';
            })
            ->rawColumns(['action'])
            ->with([
                'extra_data'=>[
                    'influencer_ids' => $getUserIds,
                ]
            ])
            ->make(true);
    }

    public function show(Influencer $influencer , $type = null)
    {
        if(!hasModulePermission([24,51]))
            return redirect()->back();
        if(Auth::user()->role === 'subadmin'){
            userActivityLog(Auth::id(), 'SubAdmin Viewed an Influencer through Influencers list',Auth::id(), null ,'subadmin' , json_encode(['SubAdmin ID'=>Auth::id(),'Influencer ID'=>$influencer->id,'Influencer Name'=>$influencer->name]));
        }
        $niches = $influencer->categories()->pluck('name')->toArray();
        $digitalAds = $influencer->digitalAds()->select('name', 'amount')->get();
        $influencerMailShowPermission = hasModulePermission([25]);
        $camaignInfluencerMailShowPermission = hasModulePermission([45]);
        $influencerMobileShowPermission = hasModulePermission([26]);
        $influencerWhatsAppShowPermission = hasModulePermission([27]);
        $camaignInfluencerMobileShowPermission = hasModulePermission([46]);
        $camaignInfluencerWhatsAppShowPermission = hasModulePermission([69]);


        $unMaskedEmail = $influencer->email;
        $unMaskedMobile = $influencer->contact_mobile;
        if ($type === 'campaign') {
            if (!$camaignInfluencerMailShowPermission && !empty($unMaskedEmail)) {
                $influencer->email = maskEmail($influencer->email);
            }
            if (!$camaignInfluencerMobileShowPermission && !empty($unMaskedMobile)) {
                $influencer->contact_mobile = maskMobile($influencer->contact_mobile);
            }
            if (!$camaignInfluencerWhatsAppShowPermission) {
                $influencer->whatsapp = maskMobile($influencer->whatsapp);
            }
        }else{
            if (!$influencerMailShowPermission && !empty($influencer->email)) {
                $influencer->email = maskEmail($influencer->email);
            }

            if (!$influencerMobileShowPermission) {
                $influencer->contact_mobile = maskMobile($influencer->contact_mobile);
            }
            if (!$influencerWhatsAppShowPermission) {
                $influencer->whatsapp = maskMobile($influencer->whatsapp);
            }

        }

        return view('admin.influencers.show', compact('influencer', 'digitalAds','niches'));
    }

    public function resetIndex()
    {
        return view('admin.influencers.ChangePassword');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'oldpass' => 'required',
            'newpass' => 'required',
            'confirmpass' => 'required|same:newpass'
        ]);
        $user = Auth::user();
        if (!Hash::check($request->oldpass, $user->password)) {
            return back()->withErrors(['oldpass' => 'Old password is incorrect.'])->withInput();
        }
        $user->password = Hash::make($request->newpass);
        $user->save();
        return back()->with(['success' => 'Password Updated successfully'])->withInput();
    }

    public function influencersSendmail(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required',
            'message' => 'required',
            'user_ids'  => 'required|array|min:1',
            'user_ids.*'=> 'required|integer',
        ]);
        $userIds = $request->user_ids;
        $subject = $request->subject;
        $message = $request->message;

        $influencers = Influencer::whereIn('id', $userIds)->select(['email','name'])->get()->chunk(2)->toArray();
        $count = array_sum(array_map('count', $influencers));
        try{
            Log::info(
                "SendInfluencerMailJob started from Influencers List\n" .
                json_encode([
                    'emails_count' => array_sum(array_map('count', $influencers)),
                    'emails'       => array_map(fn($chunk) => array_values($chunk), $influencers),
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

    public function contactUsList()
    {
         if(!hasModulePermission([81,82,83,84]))
            return redirect()->back();
        $users = ContactUs::select('name', 'email', 'phone', 'message', 'created_at')->orderBy('created_at', 'desc')->paginate(10);
        $showName = hasModulePermission([81]);
        $showEmail = hasModulePermission([82]);
        $showPhone = hasModulePermission([83]);
        $showMessage = hasModulePermission([84]);
        return view('admin.contactUs.index', compact('users','showName','showEmail','showPhone','showMessage'));
    }

    public function edit($id)
    {
        if(!hasModulePermission([22]))
            return redirect()->back();
        $influencer = Influencer::findOrFail($id);
        $digitalAds = DigitalAd::where('influencer_id', $id)->get();
        $niches = getAllCategories();
        $nichesToDisplay = $influencer->categories()->pluck('name')->toArray();
        $languages = config('languages.list');
        return view('admin.influencers.edit', compact('influencer','digitalAds','niches','nichesToDisplay','languages'));
    }

    public function update(Request $request, $id)
    {
        $influencer = Influencer::findOrFail($id);
        $allowed = getAllCategories();
        $validated = $request->validate([
            'name' => 'sometimes|nullable|string|max:255',
            'email' => ['sometimes','nullable','email:filter',],
            'contact_mobile' => ['sometimes','string','not_regex:/^0/',
                Rule::when($request->contact_country_code == 91, [
                    'regex:/^[1-9]\d{9}$/',
                ]),

                Rule::when($request->contact_country_code != 91, [
                    'regex:/^[1-9]\d{7,11}$/',
                ]),
            ],
            'contact_country_code' => 'nullable|string|max:5',
            'interested_in' => 'sometimes|nullable|string',
            'whatsapp' => ['sometimes','string','not_regex:/^0/',

                Rule::when($request->whatsapp_country_code == 91, [
                    'regex:/^[1-9]\d{9}$/',
                ]),

                Rule::when($request->whatsapp_country_code != 91, [
                    'regex:/^[1-9]\d{7,11}$/',
                ]),
            ],
            'whatsapp_country_code'=> 'nullable|string|max:5',
            'instagram' => 'sometimes|nullable|string',
            'insta_followers' => 'sometimes|nullable',
            'yt_subscribers' => 'sometimes|nullable',
            'fb_followers' => 'sometimes|nullable',
            'tw_followers' => 'sometimes|nullable',
            'other_followers' => 'sometimes|nullable',
            'youtube' => 'sometimes|nullable|string',
            'facebook' => 'sometimes|nullable|string',
            'linkedin' => 'sometimes|nullable|string',
            'twitter' => 'sometimes|nullable|string',
            'other_social' => 'sometimes|nullable|string',
            'insta_followers' => 'sometimes|nullable|integer|min:0',
            'yt_subscribers' => 'sometimes|nullable|integer|min:0',
            'fb_followers' => 'sometimes|nullable|integer|min:0',
            'tw_followers' => 'sometimes|nullable|integer|min:0',
            'other_followers' => 'sometimes|nullable|integer|min:0',
            'niche' => 'required|nullable|array|max:3',
            'niche.*' => ['required', Rule::in($allowed)],
            'age' => 'sometimes|nullable',
            'city' => 'sometimes|nullable|string',
            'state' => 'sometimes|nullable|string',
            'country' => 'sometimes|nullable|string',
            'language' => 'sometimes|nullable|array',
            'gender' => 'sometimes|nullable|string',
            'currency' => 'sometimes|nullable|string',
            'reel_commercial' => 'sometimes|nullable',
            'integrated_commercial' => 'sometimes|nullable',
            'dedicated_commercial' => 'sometimes|nullable',
            'story_commercial' => 'sometimes|nullable',
            'static_commercial' => 'sometimes|nullable',
            'linkedin_commercial' => 'sometimes|nullable',
            'facebook_commercial' => 'sometimes|nullable',
            'twitter_commercial' => 'sometimes|nullable',
            'ugc_creator' => 'sometimes|nullable|in:Yes,No',
            'video_editing' => 'sometimes|nullable',
            'managed_by' => 'sometimes|nullable|in:Self_Managed,Personal_Manager,Talent_Agency',
            'manager_name' => 'sometimes|nullable|string',
            'manager_mobile' => 'sometimes|nullable|string|max:10',
            'manager_website' => 'sometimes|nullable|url',
            'ugc_shoot_type' => 'sometimes|nullable',
            'shoot_type' => 'sometimes|nullable',
            'has_pet' => 'sometimes|nullable|in:Yes,No',
            'pet_type' => 'sometimes|nullable|array',
            'pet_type.*' => 'nullable|string',
            'tools' => 'sometimes|nullable|array',
            'ugc' => 'sometimes|nullable|array',
            'ugc.*.id' => 'nullable|exists:digital_ads,id',
            'ugc.*.name' => 'nullable|string|max:255',
            'ugc.*.amount' => 'nullable|numeric|min:0',
            'message' => 'nullable|string',],[
            'niche.max' => 'You cannot select more than 3 categories.',

            // 1. starts with 0
            'contact_mobile.not_regex' => 'Contact mobile number should not start with 0.',

            // 2. country code = 91
            'contact_mobile.regex' => ($request->contact_country_code==91?'Contact mobile should be 10 character.':'Contact mobile should be 8-12 character.'),

            // optional general fallback
            'contact_mobile.required' => 'Contact mobile number is required.',


            // 1. starts with 0
            'whatsapp.not_regex' => 'whatsapp number should not start with 0.',

            // 2. country code = 91
            'whatsapp.regex' => ($request->whatsapp_country_code==91?'whatsapp should be 10 character.':'whatsapp should be 8-12 character.'),

            // optional general fallback
            'whatsapp.required' => 'whatsapp mobile number is required.',
        ]);
        if (data_get($validated, 'contact_mobile') && strtolower($validated['contact_mobile']) === 'na') {
            $validated['contact_mobile'] = null;
        }
        if ($validated['gender'] === null) {
            $validated['gender'] = 'male';
        }
        if (isset($validated['language'])) {
            $validated['language'] = implode(', ', $validated['language']);
        }
        if (isset($validated['has_pet']) && $validated['has_pet'] === 'No') {
            $validated['pet_type'] = null;
        }
        if(!empty($validated['pet_type'])){
            $validated['has_pet'] = 'Yes';
        }else{
            $validated['pet_type'] = null;
            $validated['has_pet'] = 'No';
        }
        if($validated['managed_by'] == 'Self_Managed'){
            $validated['manager_name'] = null;
            $validated['manager_mobile'] = null;
            $validated['manager_website'] = null;
        }
        if($validated['managed_by'] == 'Personal_Manager'){
            $validated['manager_website'] = null;
        }
        if (isset($validated['pet_type']) && is_array($validated['pet_type'])) {
            $validated['pet_type'] = implode(', ', $validated['pet_type']);
        }
        if (isset($validated['tools']) && is_array($validated['tools'])) {
            $validated['tools'] = implode(', ', $validated['tools']);
        }
        if (isset($validated['ugc_shoot_type']) && is_array($validated['ugc_shoot_type'])) {
            $validated['ugc_shoot_type'] = implode(', ', $validated['ugc_shoot_type']);
        }
        if (isset($validated['shoot_type']) && is_array($validated['shoot_type'])) {
            $validated['shoot_type'] = implode(', ', $validated['shoot_type']);
        }
        unset($validated['ugc']);
        unset($validated['niche']);
        $updated = $influencer->update($validated);
        $incomingNiches = $request->niche;
        DB::table('influencer_category_id')->where('influencer_id', $influencer->id)->delete();
        if (!empty($incomingNiches)) {
            $nicheIds = Category::whereIn('name', $incomingNiches)->pluck('id')->toArray();
            $nicheUpdated = $influencer->categories()->sync($nicheIds);
            userActivityLog(Auth::id(), 'Influencer Niche updated',$influencer->id, null ,'influencer' , json_encode(['Value'=>$incomingNiches]));
        }
        if($updated){
            userActivityLog(Auth::id(), 'Influencer Updated',$influencer->id, null ,'influencer' , json_encode($validated));
        }else{
            userActivityLog(Auth::id(), 'Influencer Update Failed', $influencer->id,null , 'influencer', 'Tried to update Influencer ID: ' . $influencer->id);
        }
        if ($request->ugc_creator === 'No') {
            $influencer->update([
                'ugc_shoot_type' => null,
                'shoot_type' => null,
            ]);
            DigitalAd::where('influencer_id', $influencer->id)->delete();
        } else {
            if ($request->has('ugc')) {
                $ugcData = $request->input('ugc', []);
                $existingIds = [];
                foreach ($ugcData as $ugc) {
                    if (!empty($ugc['id'])) {
                        DigitalAd::where('id', $ugc['id'])->update([
                            'name' => $ugc['name'] ?? null,
                            'amount' => $ugc['amount'] ?? null,
                        ]);
                        $existingIds[] = $ugc['id'];
                    } else {
                        $new = DigitalAd::create([
                            'influencer_id' => $influencer->id,
                            'name' => $ugc['name'] ?? null,
                            'amount' => $ugc['amount'] ?? null,
                        ]);
                        $existingIds[] = $new->id;
                    }
                }
                DigitalAd::where('influencer_id', $influencer->id)->whereNotIn('id', $existingIds)->delete();
                if(!empty($existingIds)){
                    userActivityLog(Auth::id(), 'Influencer UGC Contracts Updated',$influencer->id, null,'influencer' ,json_encode(['message' => 'Influencer ID: ' . $influencer->id . ', Digital Ad IDs: ' . implode(', ', $existingIds)]));
                }else{
                    userActivityLog(Auth::id(), 'Influencer UGC Contracts Update Failed', 'Tried to update UGC Contracts for Influencer ID: ' . $influencer->id);
                }
            }
        }
        return redirect()->route('admin.influencers.index')->with('success', 'Influencer updated successfully.');
    }

    public function BulkInfluencerImport(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv',
        ]);
        try {
            $file = $request->file('file');
            Excel::import(new \App\Imports\BulkInfluencerImport, $file);
            $skippedEmail = session('email_skipped', []);
            $skippedList   = implode(', ', $skippedEmail);
            $message = 'Influencers imported successfully. Skipped: ' . ($skippedList ?: 'none');
            \Log::info('Influencer Email skipped while importing => '.$skippedList);
            session()->forget(['email_skipped']);
            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    public function download()
    {
        $filePath = public_path('document/import_influencer/influencer_import_temlate.xlsx');
        return response()->download($filePath);
    }

    public function getUserIdQuery($request)
    {
        $query = $request->input('query');
        $inputNiches = $request->input('niche', []);
        $niches = Category::whereIn('name',$inputNiches)->pluck('id')->toArray();
        // $niches  = is_array($niches) ? $niches : implode(',', $niches);
        $language = $request->input('language', []);
        $intrestedIn = $request->input('intrestedIn');
        $managedBy = $request->input('managed_by', []);
        $managedBy = is_array($managedBy) ? $managedBy : explode(',', $managedBy);
        $platforms = $request->input('platform', []);
        $commercial = $request->input('commercial', []);
        $state = $request->input('state');
        $city = $request->input('city');
        $gender = $request->input('gender');
        $ugcCreator = $request->input('ugc_creator');
        $shoot_type = $request->input('shoot_type');
        $ugc_shoot_type = $request->input('ugc_shoot_type');
        $video_editing = $request->input('video_editing');
        $pets = $request->input('pets', []);
        $tools = $request->input('tools', []);
        $min = is_numeric($request->input('followers_min')) ? (int) $request->input('followers_min') : 0;
        $max = is_numeric($request->input('followers_max')) ? (int) $request->input('followers_max') : PHP_INT_MAX;
        $comercialmin = is_numeric($request->input('comercial_min')) ? (int) $request->input('comercial_min') : 0;
        $comercialmax = is_numeric($request->input('comercial_max')) ? (int) $request->input('comercial_max') : PHP_INT_MAX;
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

        $getUserIdQuery = Influencer::query()
            ->when($query, function ($q) use ($query) {
                $q->where(function ($sub) use ($query) {
                    $sub->where('name', 'LIKE', "%{$query}%")
                        ->orWhere('email', 'LIKE', "%{$query}%")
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
                        ->orWhere('message', 'LIKE', "%{$query}%")
                        ->orWhere('created_at', 'LIKE' , "%{$query}%")
                        ->orWhereRaw("DATE_FORMAT(created_at, '%Y-%m-%d') LIKE ?", ["%{$query}%"])
                        ->orWhere('contact_mobile', 'LIKE', "%{$query}%");});})
            ->when($niches, fn($q) => $q->where(function ($sub) use ($niches) {
                $userIds = InfluencerCategoryId::whereIn('category_id',$niches)->pluck('influencer_id')->toArray();
                $sub->orWhereIn('id', $userIds);
                }))
            ->when($language, fn($q) => $q->where(function ($sub) use ($language) {
                foreach ($language as $languages) {
                    $sub->orWhere('language', 'LIKE', "%{$languages}%");}}))
            ->when(!empty($intrestedIn), fn($q) => $q->where('interested_in', $intrestedIn))
            ->when($state || $city, function ($q) use ($state, $city) {
                $q->where(function ($sub) use ($state, $city) {
                    if (!empty($state)) {
                        $sub->where('state', $state);
                    }
                    if (!empty($city)) {
                        $sub->where('city', 'LIKE', '%' . $city . '%');
                    }});})
            ->when(!empty($gender), fn($q) => $q->where('gender', $gender))
            ->when(!empty($managedBy), fn($q) => $q->whereIn('managed_by', $managedBy))
            ->when(!empty($ugcCreator), fn($q) => $q->where('ugc_creator', $ugcCreator))
            ->when(!empty($shoot_type), fn($q) => $q->where('shoot_type', $shoot_type))
            ->when(!empty($ugc_shoot_type), fn($q) => $q->where('ugc_shoot_type', $ugc_shoot_type))
            ->when(!empty($video_editing), fn($q) => $q->where('video_editing', $video_editing))
            ->when($pets, fn($q) => $q->where(function ($sub) use ($pets) {
                foreach ($pets as $pet) {
                    $sub->orWhere('pet_type', 'LIKE', "%{$pet}%");}}))
            ->when($tools, fn($q) => $q->where(function ($sub) use ($tools) {
                foreach ($tools as $tool) {
                    $sub->orWhere('tools', 'LIKE', "%{$tool}%");
                }}))
            ->when(($min > 0 || $max < 100000000001) || !empty($platforms),
                function ($q) use ($platforms, $platformColumns, $min, $max) {
                    if (!empty($platforms)) {
                        $columnsToCheck = array_intersect_key($platformColumns, array_flip($platforms));
                        $q->where(function ($sub) use ($columnsToCheck, $min, $max) {
                            foreach ($columnsToCheck as $col) {
                                $sub->orWhere(function ($p) use ($col, $min, $max) {
                                    $p->where($col, '!=', 'No')
                                        ->whereBetween($col, [$min, $max]);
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
            )
            ->when(($comercialmin > 0 || $comercialmax < 100000000001),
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
                                    ->where($col, '>', 0)
                                    ->whereBetween($col, [$comercialmin, $comercialmax]);
                                });
                            }
                        });
                    }
                }
            );
        $getUserIds =  $getUserIdQuery->select(['id'])->get()->toArray();
        $getUserIdTemp = [];
        foreach($getUserIds as $userId){
            $getUserIdTemp[] = $userId['id'];
        }
        // dd($getUserIdTemp);
        return $getUserIdTemp;
    }

    public function favorite(Request $request){
        $id = $request->user_id;
        $tag = $request->tag;
        $status = $request->status;
        if($request->filled('user_id') && $tag == "influencer" && $status == 'true'){
            Favorite::firstOrCreate([
                'user_id' => Auth::id(),
                'influencer_id' => $id,
            ]);
            userActivityLog(Auth::id(), 'Favorited Influencers '.$id,$id, null ,'influencer' , json_encode(['User who made the influencer favorite'=>Auth::id(),'Favorited Influencers'=>$id]));
        }
        else{
            Favorite::where("influencer_id",$id)->delete();
        }
    }
}
