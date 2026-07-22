<?php

namespace App\Imports;

use App\Models\Influencer;
use App\Models\InfluencerExcel;
use App\Models\Category;
use App\Models\InfluencerCategoryId;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;
use DateTime;
class BulkInfluencerImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {

        $skippedEmails = [];
        foreach ($rows as $key=>$row) {
            // exit('jai shree ram');
            $validator = Validator::make($row->toArray(), [
                'email_id' => 'required|email|unique:influencers,email',
                'contact_mobile_number' => 'sometimes|digits_between:7,15',
            ]);

            if ($validator->fails()) {
                if (!empty($row['email_id'])) {
                    $skippedEmails[] = $row['email_id'];
                }
                continue;
            }
echo '<pre>';

// print_r($row);
// exit;
$date = new DateTime(); // Current date
$date->modify('-'.$row['age'].' years'); // Subtract 42 years
$rows[$key]['age'] = $date->format('Y/m/d'); // Output: 1984-03-27 (based on today)
// $priceArr = explode('-', $row['price_range']);
// print_r($row['email_id']. ' >> ');
// print_r($priceArr);

// $rows[$key]['reel_commercial'] = str_replace('k','000',$priceArr[1]);

$rows[$key]['reel_commercial'] = $row['max_reels_rate'];


$rows[$key]['gender_2'] = ($row['gender_2']?'male':'female');

$niche1Arr = explode(' ',$row['niche1']);
$niche2Arr = explode(' ',$row['niche2']);

// print_r($row['email_id']);
// print_r($niche1Arr);
// print_r($niche2Arr);
// exit;

$niche1 = [];
if(isset($niche1Arr[0]) && !empty($niche1Arr[0]))
    $niche1 = Category::where('name','LIKE',"%$niche1Arr[0]%")->pluck('id','name')->toArray();
$niche2 = [];
if(isset($niche2Arr[0]) && !empty($niche2Arr[0]))
    $niche2 = Category::where('name','LIKE',"%$niche2Arr[0]%")->pluck('id','name')->toArray();
$niches = array_merge($niche1,$niche2); 

            $insertArr = [
                'name'            => $row['name'] ?? 'NA',
                'email'           => $row['email_id'] ?? 'NA',
                'contact_mobile'  => $row['contact_mobile_number'] ?? 'NA',
                'interested_in'   => $row['are_you_interested'] ?? 'NA',
                'whatsapp'        => $row['whatsapp_number'] ?? 'NA',
                'managed_by'      => $row['managed_by'] ?? 'NA',
                'contact_country_code' => '91',
                'whatsapp_country_code' => '91',
                'currency'=>'INR',
                'instagram'       => $row['instagram_handle_link'] ?? 'NA',
                'youtube'         => $row['youtube_handle_link_if_any'] ?? 'NA',
                'facebook'        => $row['facebook_page_or_profile_handle_link_if_any'] ?? 'NA',
                'linkedin'        => $row['linkedin_handle_link_if_any'] ?? 'NA',
                'twitter'         => $row['twitter_handle_link_if_any'] ?? 'NA',
                'other_social'    => $row['if_any_other_handle_link'] ?? 'NA',

                'insta_followers' => $this->cleanNumber($row['followers_in_instagram'] ?? '0'),
                'yt_subscribers'  => $this->cleanNumber($row['subscribers_in_youtube'] ?? '0'),
                'fb_followers'    => $this->cleanNumber($row['followers_in_facebook'] ?? '0'),
                'tw_followers'    => $this->cleanNumber($row['followers_in_twitter'] ?? '0'),
                'other_followers' => $this->cleanNumber($row['followers_in_any_other_platform'] ?? '0'),

                'niche'           => $row['nichecategory_you_are_working'] ?? 'NA',
                'age'             => $row['age'] ?? 'NA',
                'city'            => $row['city'] ?? 'NA',
                'state'           => $row['state'] ?? 'NA',
                'country'         => $row['country'] ?? 'NA',
                'language'        => $row['language'] ?? 'NA',
                'gender'          => $row['gender_2'] ?? 'NA',

                'reel_commercial'        => $this->cleanNumber($row['reel_commercial'] ?? '0'),
                'integrated_commercial'  => $this->cleanNumber($row['integrated_video_commercial'] ?? '0'),
                'dedicated_commercial'   => $this->cleanNumber($row['dedicated_video_commercial'] ?? '0'),
                'story_commercial'       => $this->cleanNumber($row['insta_story_commercial'] ?? '0'),
                'static_commercial'      => $this->cleanNumber($row['static_post_in_instagram_commercial'] ?? '0'),
                'linkedin_commercial'    => $this->cleanNumber($row['linkedin_commercial'] ?? '0'),
                'facebook_commercial'    => $this->cleanNumber($row['facebook_post_commercial'] ?? '0'),
                'twitter_commercial'     => $this->cleanNumber($row['twitter_post_commercial'] ?? '0'),

                'managed_by'            => $row['managed_by'] ?? 'NA',
                'manager_name'          => $row['manager_name'] ?? 'NA',
                'manager_mobile'        => $row['manager_mobile'] ?? 'NA',
                'manager_website'       => $row['manager_website'] ?? 'NA',

                'has_pet'               => $row['has_pet '] ?? 'NA',
                'pet_type'              => $row['pet_type'] ?? 'NA',
                'shoot_type'            => $row['can_you_shoot_with'] ?? 'NA',
                'tools'                 => $row['tools_you_shoot_with'] ?? 'NA',
                'ugc_shoot_type'        => $row['do_you_shoot'] ?? 'NA',



                'message'        => $row['if_anything_feel_free_to_write_us'] ?? 'NA',
                'ugc_creator'    => $this->yesNo($row['are_you_ugc_creator'] ?? 'No'),
                'video_editing'  => $this->yesNo($row['are_you_open_for_video_editing'] ?? 'No'),
                // 'status'         => 1, 
                // 'type'           => 2,
                // 'ugc_duration'      => null,
                // 'ugc_amount'        => null,
            ];
            // print_r($row);
            // print_r($insertArr);
            // exit('oneeee');
            // try{
                // $influencer = InfluencerExcel::create($insertArr);    
                $influencer = Influencer::create($insertArr);    
            // }catch(Exception $e){
            //     print_r($e->getMessage());
            // }
            
            $influencerCategory = [];
            $temp=0;
            // print_r($influencer->exists); // should be true
            // print_r($influencer);
            // print_r($skippedEmails);
            // print_r($influencer->exists);
            // print_r(InfluencerExcel::find($influencer->id));
            // exit('one');
            foreach ($niches as $key => $nicheId) {
                
                $influencerCategory[$temp]['influencer_id'] = $influencer->id;
                $influencerCategory[$temp]['category_id'] = $nicheId;
                $temp++;
            }
            if($influencerCategory>0)
                InfluencerCategoryId::insert($influencerCategory);
            // exit('two');

        }
        // exit('jai shree ram');
        session(['email_skipped'=>$skippedEmails]);
    }

    /**
     * Convert numeric columns safely
     */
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
