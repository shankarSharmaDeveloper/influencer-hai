<?php

namespace App\Http\Controllers\Home;

use App\Models\Influencer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Rule;
use App\Models\influencer_entry;
use App\Models\InfluencerCategoryId;
use App\Models\Category;
require_once app_path('Helpers/Categorry.php');
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class InfluencerController_ajex extends Controller
{
    public function create()
    {
        $niches = getAllCategories();
        $languages = config('languages.list');
        return view('home.page.influencers', compact('niches' , 'languages'));
    }


    public function store(Request $request)
    {
        $allowed = getAllCategories();

        $validator = Validator::make($request->all(),[
            'name' => 'required|string',
            'email' => 'required|email|unique:influencers,email',
            'contact_mobile' => [
                'required',
                'string',
                'not_regex:/^0/',
                Rule::unique('influencers', 'contact_mobile'),

                Rule::when($request->contact_country_code == 91,
                    ['regex:/^[6-9]\d{9}$/']
                ),

                Rule::when($request->contact_country_code != 91,
                    ['regex:/^[1-9]\d{7,11}$/']
                ),
            ],
            'contact_country_code' => 'nullable| string|max:5',
            'interested_in' => 'required',

            'whatsapp' => ['required','string','not_regex:/^0/','unique:influencers,whatsapp',
                Rule::when($request->whatsapp_country_code == 91, [
                    'regex:/^[1-9]\d{9}$/',
                ]),

                Rule::when($request->whatsapp_country_code != 91, [
                    'regex:/^[1-9]\d{7,11}$/',
                ]),
            ],
            'whatsapp_country_code'=> 'nullable|string|max:5',

            'instagram' => 'nullable|unique:influencers,instagram|required_without_all:youtube,facebook,linkedin,twitter,other_social',

            'youtube' => 'nullable|required_without_all:instagram,facebook,linkedin,twitter,other_social',

            'facebook' => 'nullable|required_without_all:instagram,youtube,linkedin,twitter,other_social',

            'linkedin' => 'nullable|required_without_all:instagram,youtube,facebook,twitter,other_social',

            'twitter' => 'nullable|required_without_all:instagram,youtube,facebook,linkedin,other_social',

            'other_social' => 'nullable|required_without_all:instagram,youtube,facebook,linkedin,twitter',

            'insta_followers' => 'nullable|integer',
            'yt_subscribers' => 'nullable|integer',
            'fb_followers' => 'nullable|integer',
            'tw_followers' => 'nullable|integer',
            'other_followers' => 'nullable|integer',

            'niche' => 'required|array|max:3',
            'niche.*' => ['required', Rule::in($allowed)],

            'age' => 'required',
            'city' => 'required',
            'state' => 'required_if:country,India',
            'country' => 'nullable',
            'language' => 'required',
            'gender' => 'required',
            'currency' => 'nullable|string',

            'reel_commercial' => 'required',
            'integrated_commercial' => 'required',
            'dedicated_commercial' => 'required',
            'story_commercial' => 'required',
            'static_commercial' => 'required',
            'linkedin_commercial' => 'nullable',
            'facebook_commercial' => 'nullable',
            'twitter_commercial' => 'nullable',

            'message' => 'nullable',
            'ugc_creator' => 'required|in:Yes,No',
            'video_editing' => 'required',
            'managed_by' => 'required|in:Self_Managed,Personal_Manager,Talent_Agency',

            'manager_name' => ['nullable', 'string', Rule::requiredIf($request->managed_by !== 'Self_Managed')],
            'manager_mobile' => ['nullable', 'string', Rule::requiredIf($request->managed_by !== 'Self_Managed')],
            'manager_website' => ['nullable', 'url', Rule::requiredIf($request->managed_by === 'Talent_Agency')],

            'ugc_shoot_type' => 'required_if:ugc_creator,Yes',
                'shoot_type'     => 'required_if:ugc_creator,Yes',

            'ugc_duration' => ['sometimes', 'array'],
            'ugc_duration.*' => ['required_if:ugc_creator,Yes', 'string'],

            'ugc_amount' => ['sometimes', 'array'],
            'ugc_amount.*' => ['required_if:ugc_creator,Yes', 'numeric', 'min:0'],

            'has_pet' => 'required|in:Yes,No',

            'pet_type'   => ['sometimes', 'array'],
            'pet_type.*' => ['required_if:has_pet,Yes', 'string'],

            'tools' => ['nullable', 'array'],
            'tools.*' => Rule::in(config('tools.ugc_tools')),
        ], [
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

            'instagram.required_without_all' => 'Please provide at least one social media link.',
            'youtube.required_without_all' => 'Please provide at least one social media link.',
            'facebook.required_without_all' => 'Please provide at least one social media link.',
            'linkedin.required_without_all' => 'Please provide at least one social media link.',
            'twitter.required_without_all' => 'Please provide at least one social media link.',
            'other_social.required_without_all' => 'Please provide at least one social media link.',
        ]);


        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
                'message' => 'Validation failed'
            ], 422);
        }
        $data = $validator->validated();
        // $data['niche'] = ;
        $data['language'] = implode(', ', $data['language']);

        // Managed by adjustments
        if ($data['managed_by'] === 'Self_Managed') {
            $data['manager_name'] = null;
            $data['manager_mobile'] = null;
            $data['manager_website'] = null;
        }

        if ($data['managed_by'] === 'Personal_Manager') {
            $data['manager_website'] = null;
        }

        // Pet type adjustments
        if ($data['has_pet'] === 'No') {
            $data['pet_type'] = null;
        } else {
            $data['pet_type'] = implode(', ', $data['pet_type']);
        }

        // UGC HANDLING
        if ($data['ugc_creator'] === 'No') {
            $data['ugc_shoot_type'] = 'No';
            $data['shoot_type'] = 'No';
            $data['ugc_duration'] = 'No';
            $data['ugc_amount'] = 'No';
        } else {
            // Store durations & amounts separately
            $data['ugc_duration'] = implode(' | ', $request->ugc_duration);
            $data['ugc_amount'] = implode(' | ', $request->ugc_amount);
        }

        if ($request->filled('tools')) {
            $data['tools'] = implode(', ', $request->tools);
        } else {
            $data['tools'] = null;
        }
        unset($data['niche']);
        $influencer = Influencer::create($data);
        $incomingNiches = $request->niche;
        if(count($incomingNiches)>0){
            $nicheIds = Category::whereIn('name' , $incomingNiches)->pluck('id')->toArray();
            DB::table('influencer_category_id')->insert(
                array_map(fn($id) => [
                    'influencer_id' => $influencer->id,
                    'category_id'   => $id,
                ], $nicheIds)
            );
        }
        Log::error('An Inflencer created Through Main form : ' . $influencer);
        if($influencer){

            if ($influencer && $data['ugc_creator'] === 'Yes' && !empty($request->ugc_duration)) {
                foreach ($request->ugc_duration as $index => $duration) {
                    $influencer->digitalAds()->create([
                        'name' => $duration,
                        'amount'   => $request->ugc_amount[$index] ?? 0,
                    ]);
                }
            }

            influencer_entry::where('email', $data['email'])
                ->update(['form_submited' => 1]);

            return response()->json([
                'status' => 'true',
                'message' => 'Influencer Created Succesfully'
            ], 200);
        }else{
            return response()->json([
                'status' => 'false',
                'message' => 'Influencer can not be Created'
            ], 422);
        }
    }


    public function uniqueValidate(Request $request, $offset, $limit){

    $emails = [
        "teamswatiandpareek@gmail.com",
        "xpwotbusiness@gmail.com",
        "breathtravelrepeat@gmail.com",
        "rebelplayz0722@gmail.com",
        "fauji.cj.gaming@raitraff.com",
        "akshaydhandha01@gmail.com",
        "lolohanikritika18@gmail.com",
        "gaintalks@outlook.com",
        "sharadasuman1@gmal.com",
        "simranshaugc15@gmail.com",
        "thekurriya3702@gmail.com",
        "khushboo@webzime.com",
        "dissharon10@gmail.com",
        "10sanjishah@gmail.com",
        "vithusiya94@gmail.com",
        "beaubeautube21@gmail.com",
        "itsglowclock@gmail.com",
        "sumanyatig2024@gmail.com",
        "akritiaranwal123@gmail.com",
        "blushbuzzugc@gmail.com",
        "anchanchhal541@gmail.com",
        "themakeupboime@gmail.com",
        "lulululubees048@gmail.com",
        "ugcwkanak@gmail.com",
        "shreyashreya.banerjee3112@gmail.com",
        "jublicollaborations@gmail.com",
        "taniabharadwaj622@gmail.com",
        "charvitriv06@gmail.com",
        "shreyshreya12ria@gmail.com",
        "thebrowngirl514@gmail.com",
        "mayank@gmail.com",
        "salonisehra1996@gmail.com",
        "ishiishitasworld99@gmail.com",
        "jdsolanki916@yahoo.com",
        "yourskbuddy@gmail.com",
        "prettyfing01@gmail.com",
        "contact@hetalsart.com",
        "dsbosskoteam@hotmail.com",
        "contact@werstupid.com",
        "harsh@technolobe.com",
        "contact.jeetfix@yahoo.com",
        "info@pixeltechnologies.in",
        "uq@guideblogging.com",
        "kanishk.cham@icloud.com",
        "kotharip@outlook.com",
        "onlysp16@yahoo.com",
        "soumyaakapur@hotmail.com",
        "ekgharagoura@gmail.com",
        "chirayu.m@hotmail.com",
        "nischay@collabx.in",
        "partnerships@jsw.in",
        "yamiripta77@icloud.com",
        "business@mambasr.com",
        "actormayur.more@yahoo.com",
        "rohitashvgour@hotmail.com",
        "monalisha_sharma9@yahoo.com",
        "laxmikashid@icloud.com",
        "info@influencerhai.com",
        "bijouth@live.com",
        "sanayapithawalla@wearelit.co",
        "reachdeepshi@hotmail.com",
        "manaliajagtap@icloud.com",
        "gunjanseh@outlook.com",
        "karanfoodfanatic@wearelit.co",
        "info@bnatalents.com",
        "avanti@avantideshpande.com",
        "reshmamarora@outlook.com",
        "iqbal.samina@outlook.com",
        "sachindohdiya@live.com",
        "sidhuji@icloud.com",
        "pooja@onegirlonejourney.in",
        "business@sarahsarosh.com",
        "shalini@bbeautilicious.com",
        "peppafoodieteam@outlook.com",
        "irfansview.pr@outlook.com",
        "hello@onepitchcatch.com",
        "nehachawla@outlook.com",
        "aishwarya172@icloud.com",
        "poojamohanpm@icloud.com",
        "official@khushboogrewal.com",
        "abhimanyuarora@live.com",
        "doctorrekha@outlook.com",
        "collabs@frontbenchersmarketing.com",
        "hello@mohitverma.com",
        "vikasnagwan@live.com",
        "business@mosttechy.com",
        "priyanka.munjal@hotmail.com",
        "shub@rainbowdiaries.com",
        "contact@ambikaanand.com",
        "payalshprem@outlook.com",
        "test1@gmail.com",
        "priyal@gmail.com",
        "itsnisa.style@outlook.com",
        "yasminyousri@outlook.com",
        "arunsoneji@rediffmail.com",
        "officialluv12@hotmail.com",
        "info@52nd.co.in",
        "kiran.gavali@timesgroup.com",
        "joshuaaronnn@hotmail.com",
        "irfansview@outlook.com",
        "dentistsahaana@icloud.com",
        "shriyasharmaofficial@outlook.com",
        "contactbawaal@yahoo.com",
        "contact@pallab.net",
        "aarpita09@hotmail.com",
        "dipti@gorgeouslyflawed.com",
        "manvi.bhargava@hotmail.com",
        "grace@22.com.au",
        "colleen@onemanagement.com",
        "jody@fusionmodelsnyc.com",
        "bloggeradmin@gingersnapsxoxo.com",
        "anupriya@allaboutwomen.in",
        "info@shopheymissy.com",
        "brandsonbargain@hotmail.com",
        "info@jogmayagaushala.com",
        "annuscreation@hotmail.com",
        "hello@sanjanabatra.com",
        "info@avadhojha.com",
        "viru@gmail.com",
        "test2@gmail.com",
        "manantest@gmail.com",
        "manan@gmail.com",
        "nikhil@hmmlife.com",
        "utkarsh.sharma24@outlook.com",
        "info@tulsikumaar.com",
        "flash@prashantsamtani.com",
        "onestepmusic@yahoo.com",
        "support@mxplayer.in",
        "anchal.m@sunnetwork.in",
        "content@rpsg.in",
        "orders@tannbeauty.com",
        "devikaduggal@live.com",
        "mousumi@exceedworld.co.in",
        "madhuranaik@hotmail.com",
        "saris_hh@outlook.com",
        "academy@colorbarcosmetics.com",
        "info@davidvidal.se",
        "mishra.suraj@hotmail.com",
        "artistbooking-india@believedigital.com",
        "info@rajshoker.co.uk",
        "care@taruntahiliani.com",
        "hemika.chatwal@zelador.in",
        "gopal@gmail.com",
        "deep21influ@gmail.com",
        "priyal555@gmail.com",
        "hudson@gmail.com",
        "deepakinflu@gmail.com",
        "info@collegekhabri.com",
        "support@toprankers.com",
        "info@mbachaiwala.com",
        "beniwal.paramvir@hotmail.com",
        "mssharma9057@gmail.com",
        "oddnaari@intoday.com",
        "team@techdecodetutorials.com",
        "contact@asycardrive.com",
        "contact@bikehibike.com",
        "avinashdm@outlook.com",
        "loggygamer@hotmail.com",
        "msmartacademy@outlook.com",
        "nikhil.dobhal15@live.com",
        "collaborations@theswishbrowse.com",
        "collaboration@beautiful-you.in",
        "laceandlashes@outlook.com",
        "kanuj@candytech.in",
        "bobofalltrades@outlook.com",
        "claijohn@outlook.com",
        "guitarist.programmer.deb@live.com",
        "sanjay1009@hotmail.com",
        "contact@foodsandflavors.in",
        "adishi@adishifilms.com",
        "business@prernachhabra.com",
        "funcho@nofiltr.social",
        "layannsalem@hotmail.com",
        "hello@jinaljj.com",
        "media@truebeacon.com",
        "arjun@gmail.com",
        "rashi.choudhary@live.com",
        "mygardenofrecipes@gmail.com",
        "sreejab.biz@gmail.com",
        "ovi.khan3333@gmail.com",
        "emydoestilo@gmail.com",
        "dharaniaruhn@gmail.com",
        "thelifestylecog@gmail.com",
        "starwordsindia@gmail.com",
        "zeeshann@live.com",
        "anshvi.bansal06@gmail.com",
        "priyalsethiyacollab@gmail.com",
        "wellness@nehasahaya.com",
        "swatikapil26@gmail.com",
        "biz.muffy@gmail.com",
        "techxrajat@techsable.com",
        "kirtijadhav2405@gmail.com",
        "itanmayftw@gmail.com",
        "diksha01vohra@gmail.com",
        "sohailboss1914@gmail.com",
        "singhtarun87437@gmail.com",
        "foodiemission@gmail.com",
        "alpasahni@gmail.com",
        "styledarn@gmail.com",
        "ojasrajani@hotmail.com",
        "vthawani100@hotmail.com",
        "thatfitmum@gmail.com",
        "shreenwanti@gmail.com",
        "soni.kayenat2@gmail.com",
        "bakhtawarsiddique53@gmail.com",
        "naveencheekatlla@gmail.com",
        "sheetal.techdevi@gmail.com",
        "drishtiispeaks@gmail.com",
        "cs.keerthana.12@gmail.com",
        "teamdivyanshrana@gmail.com",
        "menkap610@gmail.com",
        "namrathajauni@hotmail.com",
        "avtechrg@gmail.com",
        "manju.singh1984@hotmail.com",
        "myfoodproject@outlook.com",
        "debashreebiswas@hotmail.com",
        "drmanjotmarwah@hotmail.com",
        "bhavs_ds@hotmail.com",
        "yayoraman@hotmail.com",
        "thestyledge@outlook.com",
        "roopi_gill@hotmail.ca",
        "brundhaurs@icloud.com",
        "shalnigowda@icloud.com",
        "umangraza@icloud.com",
        "asilozbay@hotmail.com",
        "sheneela_h@hotmail.com",
        "deep21@gmail.com",
        "rgdeep56@gmail.com",
        "onestepmusic@yahoo.com",
        "rgdeeptech@tech.com",
        "gopi@influr.com",
        "krtechnew@krtech.com",
        "contact@neslihanatagul.com",
        "jk@junaidkaliwala.com",
        "karanaujlamanagement@hotmail.com",
        "rishabh.shukla@creatorsgram.online",
        "karan@brands.com",
        "adminbrands@example.com",
        "rgdeeptech51@gmail.com",
        "vaibhav21@gmail.com",
        "dipu@dipu.com",
        "contact@discoveragriculture.com",
        "foodbadger@outlook.com",
        "bandookbaaz@trinitytalents.com",
        "casetoo@trinitytalents.com"
    ];
    print_r(count($emails));
    // exit('hello');
        // $influencerEntryList = influencer_entry::whereIn('email',$emails)->pluck('email','id')->toArray();
        // $influencerList = Influencer::whereIn('email',$emails)->pluck('id')->toArray();
        // $notFoundEmail = [];

        // echo '<pre>';
        // print_r($emails);
        // print_r($notFoundEmail);
        // // print_r($influencerList);
        // print_r($influencerEntryList);

        // print_r(implode(',', $influencerList));
        // print_r("====".count($influencerList)."break".count($influencerEntryList)."=====");
        // print_r(implode(',', $influencerEntryList));



        // Influencer::whereIn('id', $influencerList)->update(['is_valid_email' => 1]);
        // influencer_entry::whereIn('id', $influencerEntryList)->update(['is_valid_email' => 0]);


exit('Jai Shri Ram');

        // $emails = [
        //     "teamswatiandpareek@gmail.com",
        //     "xpwotbusiness@gmail.com",
        //     "breathtravelrepeat@gmail.com",
        //     "rebelplayz0722@gmail.com",
        //     "fauji.cj.gaming@raitraff.com",
        //     "akshaydhandha01@gmail.com",
        //     "lolohanikritika18@gmail.com",
        //     "gaintalks@outlook.com",
        //     "sharadasuman1@gmal.com",
        //     "simranshaugc15@gmail.com",
        //     "thekurriya3702@gmail.com",
        //     "khushboo@webzime.com",
        //     "dissharon10@gmail.com",
        //     "10sanjishah@gmail.com",
        //     "vithusiya94@gmail.com",
        //     "beaubeautube21@gmail.com",
        //     "itsglowclock@gmail.com",
        //     "sumanyatig2024@gmail.com",
        //     "akritiaranwal123@gmail.com",
        //     "blushbuzzugc@gmail.com",
        //     "anchanchhal541@gmail.com",
        //     "themakeupboime@gmail.com",
        //     "lulululubees048@gmail.com",
        //     "ugcwkanak@gmail.com",
        //     "shreyashreya.banerjee3112@gmail.com",
        //     "jublicollaborations@gmail.com",
        //     "taniabharadwaj622@gmail.com",
        //     "charvitriv06@gmail.com",
        //     "shreyshreya12ria@gmail.com",
        //     "thebrowngirl514@gmail.com",
        //     "mayank@gmail.com",
        //     "salonisehra1996@gmail.com",
        //     "ishiishitasworld99@gmail.com",
        //     "imsuchitrivedi@gmail.com",
        //     "teamswapnalinavsarikar@flickzilla.com",
        //     "yourskbuddy@gmail.com",
        //     "prettyfing01@gmail.com",
        //     "shesugeetikashekhawat@gmail.co",
        //     "trippyphd@outlook.com",
        //     "tanmayorates@outlook.com",
        //     "crazyphilosophy@hotmail.com",
        //     "ishikaishikawatts2@gmail.com",
        //     "team@ritugrover.com",
        //     "info@influencerhai.com",
        //     "nushboo@hotmail.com",
        //     "contact@dikshaarora.com"
        // ];

        // $influencerEntryList = influencer_entry::whereIn('email',$emails)->pluck('id')->toArray();
        // $influencerList = Influencer::whereIn('email',$emails)->pluck('id')->toArray();

        // echo '<pre>';
        // print_r($influencerList);
        // print_r(implode(',', $influencerEntryList));

    // 23880,23811,23346,23763,23869,23805,23369,24044,23496,23543,23912,23355,23976,23711,24000,23532,23849,24087,23927,24187,23760,24007,23501,23636,23368,24006,23954,23617,24096,24016,23952,23819,24055,23557,23509,23691,23394,24014,23938,23761,23612,24110,23879,23373,23647


        exit('Jai Shri Ram');

        // // print_r($offset);
        // // print_r($limit);
        // // print_r('hello');
        // $influencerEntryList = influencer_entry::where('is_valid_email',1)->orderBy('id')->select(['email','id'])->limit($limit)->offset($offset)->get()->toArray();
        // print_r('<pre>');
        // foreach ($influencerEntryList as $key => $influencerEntry) {
        //     // print_r($influencerEntry->email);
        //     $influencerList = Influencer::where('email','like',$influencerEntry['email'])->pluck('email','id')->toArray();
        //     if(isset($influencerList) && count($influencerList)>0){
        //         // $influencerEntry['email'];
        //         influencer_entry::where('email', $influencerEntry['email'])
        //             ->update(['form_submited' => 1]);
        //         print_r($influencerList);
        //         print_r($influencerEntry);
        //         Log::info('form_submited.',$influencerEntry);

        //     }
        // }
        // exit('Jai Shri Ram');



    }
}
