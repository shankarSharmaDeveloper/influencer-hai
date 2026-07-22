<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;
use App\Models\influencer_entry;
require_once app_path('Helpers/UserActivity.php');

class InfluencerImportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public Collection $rows;
    protected $authId;

    public $timeout = 120;
    public $tries = 3;

    public function __construct(Collection $rows , $authId)
    {
        $this->rows = $rows;
        $this->authId = $authId;
    }

    public function handle(): void
    {
        $loggedInUser = $this->authId;
        \Log::info('Influencer Entry Excel Import job started');
        $skippedEmails = [];
        foreach ($this->rows as $index => $row) {
            if (
                empty($row['name']) &&
                empty($row['email']) &&
                empty($row['secondary_email']) &&
                empty($row['contact_mobile']) &&
                empty($row['are_you_interested'])&&
                empty($row['whatsapp_number'])&&
                empty($row['managed_by'])&&
                empty($row['instagram_handle_link'])&&
                empty($row['youtube_handle_link_if_any'])&&
                empty($row['facebook_page_or_profile_handle_link_if_any'])&&
                empty($row['linkedin_handle_link_if_any'])&&
                empty($row['twitter_handle_link_if_any'])&&
                empty($row['if_any_other_handle_link'])&&
                empty($row['followers_in_instagram'])&&
                empty($row['subscribers_in_youtube'])&&
                empty($row['followers_in_facebook'])&&
                empty($row['followers_in_twitter'])&&
                empty($row['followers_in_any_other_platform'])&&
                empty($row['nichecategory_you_are_working'])&&
                empty($row['age'])&&
                empty($row['city'])&&
                empty($row['state'])&&
                empty($row['Country'])&&
                empty($row['language'])&&
                empty($row['reel_commercial'])&&
                empty($row['integrated_video_commercial'])&&
                empty($row['dedicated_video_commercial'])&&
                empty($row['insta_story_commercial'])&&
                empty($row['static_post_in_instagram_commercial'])&&
                empty($row['linkedin_commercial'])&&
                empty($row['facebook_post_commercial'])&&
                empty($row['twitter_post_commercial'])&&
                empty($row['managed_by'])&&
                empty($row['manager_name'])&&
                empty($row['manager_mobile'])&&
                empty($row['manager_website'])&&
                empty($row['has_pet'])&&
                empty($row['pet_type'])&&
                empty($row['can_you_shoot_with'])&&
                empty($row['tools_you_shoot_with'])&&
                empty($row['do_you_shoot'])&&
                empty($row['if_anything_feel_free_to_write_us'])&&
                empty($row['are_you_ugc_creator'])&&
                empty($row['Gender']) &&
                empty($row['are_you_open_for_video_editing']) &&
                empty($row['niche'])
            ) {
                continue;
            }
            $data = [
                'name' => trim($row['name'] ?? null),
                'email' => trim($row['email'] ?? null),
                'secondary_email' => trim($row['secondary_email'] ?? null),
                'contact_mobile' => $row['contact_mobile'] ?? null,
                'whatsapp'        => $row['whatsapp_number'] ?? 'NA',
                'managed_by'      => $row['managed_by'] ?? 'NA',
                'gender' => strtolower(trim($row['Gender'] ?? '')),
                'niche' =>ucwords(preg_replace('/\s*,\s*/',', ',str_replace('/', ',', trim($row['niche'] ?? ''))
                            )
                        ),
                'interested_in' => $row['are_you_interested'] ?? 'NA',
                'instagram' => trim($row['instagram'] ?? null),
                'facebook' => trim($row['facebook'] ?? null),
                'linkedin' => trim($row['linkedin'] ?? null),
                'youtube' => trim($row['youtube'] ?? null),
                'twitter' => trim($row['twitter'] ?? null),
                'other_social'    => $row['if_any_other_handle_link'] ?? 'NA',

                'insta_followers' => $this->cleanNumber($row['followers_in_instagram'] ?? '0'),
                'yt_subscribers'  => $this->cleanNumber($row['subscribers_in_youtube'] ?? '0'),
                'fb_followers'    => $this->cleanNumber($row['followers_in_facebook'] ?? '0'),
                'tw_followers'    => $this->cleanNumber($row['followers_in_twitter'] ?? '0'),
                'other_followers' => $this->cleanNumber($row['followers_in_any_other_platform'] ?? '0'),
                'age'             => $row['age'] ?? 'NA',
                'city'            => $row['city'] ?? 'NA',
                'state'           => $row['state'] ?? 'NA',
                'country'         => $row['Country'] ?? 'NA',
                'language'        => $row['language'] ?? 'NA',

                'reel_commercial'        => $this->cleanNumber($row['reel_commercial'] ?? '0'),
                'integrated_commercial'  => $this->cleanNumber($row['integrated_video_commercial'] ?? '0'),
                'dedicated_commercial'   => $this->cleanNumber($row['dedicated_video_commercial'] ?? '0'),
                'story_commercial'       => $this->cleanNumber($row['insta_story_commercial'] ?? '0'),
                'static_commercial'      => $this->cleanNumber($row['static_post_in_instagram_commercial'] ?? '0'),
                'linkedin_commercial'    => $this->cleanNumber($row['linkedin_commercial'] ?? '0'),
                'facebook_commercial'    => $this->cleanNumber($row['facebook_post_commercial'] ?? '0'),
                'twitter_commercial'     => $this->cleanNumber($row['twitter_post_commercial'] ?? '0'),

                'managed_by'        => $row['managed_by'] ?? 'NA',
                'manager_name'        => $row['manager_name'] ?? 'NA',
                'manager_mobile'        => $row['manager_mobile'] ?? 'NA',
                'manager_website'        => $row['manager_website'] ?? 'NA',

                'has_pet'        => $row['has_pet'] ?? 'NA',
                'pet_type'        => $row['pet_type'] ?? 'NA',
                'shoot_type'        => $row['can_you_shoot_with'] ?? 'NA',
                'tools'        => $row['tools_you_shoot_with'] ?? 'NA',
                'ugc_shoot_type'        => $row['do_you_shoot'] ?? 'NA',



                'message'        => $row['if_anything_feel_free_to_write_us'] ?? 'NA',
                'ugc_creator'    => $row['are_you_ugc_creator'] ?? 'No',
                'video_editing'  => $row['are_you_open_for_video_editing'] ?? 'No',
                'store_by'        => $this->authId,
            ];
            $validator = Validator::make($data, [
                'email' => 'required|email|max:255|unique:influencer_entry,email',
            ]);

            if ($validator->fails()) {
                \Log::warning("Row skipped due to validation errors", [
                    'row_index' => $index,
                    'email'     => $data['email'] ?? 'N/A',
                    'errors'    => $validator->errors()->all(),
                    ]);
                $skipped[] = $data['email'] ?? 'N/A';
                userActivityLog($loggedInUser, 'Influencer Entry Email skipped '.$data['email'], null, null ,'influencer_entry' ,json_encode(['email'=>$data['email'],'Error throw' => $validator->errors()->all()]));
                Cache::put('ie_email_skipped', count($skipped), 20);
                continue;
            }
            $skipped = [];
            $userImported = influencer_entry::create($data);
            \Log::info("Imported into influencer entry", ['email' => $data['email'] ?? 'N/A',]);
            userActivityLog($loggedInUser, 'Influencer Entry imported', $userImported->id, null ,'influencer_entry' ,json_encode(['Email Imported: '.$data['email']]));
        }
        \Log::info('Influencer Entry Excel Import job end');
    }
    private function cleanNumber($value)
    {
        if (!$value || $value === 'NA') return 0;
        if (preg_match('/^[0-9]+(\.[0-9]+)?k$/i', $value)) {
            $value = str_replace('k', '', $value);
            $value = floatval($value)* 1000;
        }
        //–

        // echo '<pre>';
        $valueArr = explode('-', $value);
        if(count($valueArr)>=2){
            $valueArr[0] = trim($valueArr[0]);
            $valueArr[0] = trim($valueArr[1]);
            // print_r('$first');
            // print_r($valueArr);
            if ( preg_match('/^[0-9]+k$/i', $valueArr[0]) || preg_match('/^[0-9]+k$/i', $valueArr[1])) {
                if(preg_match('/^[0-9]+k$/i', $valueArr[0])){
                    $valueArr[0] = str_replace('k', '', $valueArr[0]);
                    $valueArr[0] = str_replace('K', '', $valueArr[0]);
                    $valueArr[0] = $valueArr[0].'000';
                }else{
                    $valueArr[0] = $valueArr[0].'000';
                }
                // print_r('$valueArr');
                // print_r($valueArr);
            }
            // print_r($valueArr);


            $value = $valueArr[0];
        }
        $valueArr = explode('–', $value);
        if(count($valueArr)>=2){
            $valueArr[0] = trim($valueArr[0]);
            $valueArr[0] = trim($valueArr[1]);
            // print_r('$third');
            // print_r($valueArr);
            if ( preg_match('/^[0-9]+k$/i', $valueArr[0]) || preg_match('/^[0-9]+k$/i', $valueArr[1])) {
                if(preg_match('/^[0-9]+k$/i', $valueArr[0])){
                    $valueArr[0] = str_replace('k', '', $valueArr[0]);
                    $valueArr[0] = str_replace('K', '', $valueArr[0]);
                    $valueArr[0] = $valueArr[0].'000';
                }else{
                    $valueArr[0] = $valueArr[0].'000';
                }
                // print_r('$valueArr');
                // print_r($valueArr);
            }
            // print_r($valueArr);


            $value = $valueArr[0];
        }

        $valueArr = explode('to', $value);
        if(count($valueArr)>=2){
            $valueArr[0] = trim($valueArr[0]);
            $valueArr[0] = trim($valueArr[1]);
            // print_r('$second');
            // print_r($valueArr);
            if ( preg_match('/^[0-9]+k$/i', $valueArr[0]) || preg_match('/^[0-9]+k$/i', $valueArr[1])) {
                if(preg_match('/^[0-9]+k$/i', $valueArr[0])){
                    $valueArr[0] = str_replace('k', '', $valueArr[0]);
                    $valueArr[0] = str_replace('K', '', $valueArr[0]);
                    $valueArr[0] = $valueArr[0].'000';
                }else{
                    $valueArr[0] = $valueArr[0].'000';
                }
                // print_r('$valueArr');
                // print_r($valueArr);
            }
            // print_r($valueArr);
            $value = $valueArr[0];
        }
        $value = str_replace(',', '', $value);
        if (preg_match('/(\d{3,})/', $value, $match)) {
            // print_r('$fourth');
            // print_r($valueArr);
            $value = $match[1];   // 123
        }

        // print_r('<br>final<br>');
        // print_r($value);
        return (int) preg_replace('/[^0-9]/', '', $value);
    }

    /**
     * Convert Yes/No to boolean
     */
    private function yesNo($value)
    {
        return strtolower(trim($value)) === 'yes' ? 1 : 0;
    }
}

