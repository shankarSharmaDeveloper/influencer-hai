<?php

namespace App\Http\Controllers;

use App\Models\InfluencerExcel;
use App\Models\Influencer;
use App\Models\influencer_entry;
use App\Models\influencer_entry_temp;
use Illuminate\Http\Request;
use Carbon\Carbon;

class InfluencerNormalizationController extends Controller
{

public function normalizeInfluencers()
{

    $allowedLanguages = array_map('strtolower', config('languages.list'));
    $allowedNiches    = array_map('strtolower', config('influencer.niches'));
    $allowedGenders   = ['male', 'female', 'other'];

    $allRows = [];

    InfluencerExcel::chunk(100, function ($influencers) use (
        $allowedLanguages,
        $allowedNiches,
        $allowedGenders,
        &$allRows
    ) {
        $normalizeNumber = function ($value) {
            if (!$value) return 0;
            $value = strtolower(trim((string) $value));
            if (str_contains($value, '-')) $value = explode('-', $value)[0];
            preg_match('/([\d\.]+)/', $value, $match);
            $number = $match[1] ?? 0;
            if (str_contains($value, 'k')) return (int) ($number * 1000);
            if (str_contains($value, 'm')) return (int) ($number * 1000000);
            if (str_contains($value, 'b')) return (int) ($number * 1000000000);
            return (int) preg_replace('/\D/', '', $number);
        };

        foreach ($influencers as $influencer) {
            // $email = strtolower(trim((string) $influencer->email));
            // $email = preg_replace('/\s+/', '', $email);
            // $email = filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : null;

            // $contactMobile = preg_replace('/\D+/', '', (string) $influencer->contact_mobile);
            // $whatsapp      = preg_replace('/\D+/', '', (string) $influencer->whatsapp);

            // $language = null;
            // if ($influencer->language) {
            //     $language = collect(explode(',', strtolower($influencer->language)))
            //         ->map(fn($v) => trim($v))
            //         ->filter(fn($v) => in_array($v, $allowedLanguages))
            //         ->map(fn($v) => ucfirst($v))
            //         ->unique()
            //         ->implode(', ');
            // }else{
            //     $language = 'na';
            // }

            // $niche = null;
            // if ($influencer->niche) {
            //     $niche = collect(explode(',', strtolower($influencer->niche)))
            //         ->map(fn($v) => trim($v))
            //         ->filter(fn($v) => in_array($v, $allowedNiches))
            //         ->map(fn($v) => ucfirst($v))
            //         ->unique()
            //         ->implode(', ');
            // }else{
            //     $niche = 'na';
            // }

            // $gender = strtolower(trim((string) $influencer->gender));
            // $gender = in_array($gender, $allowedGenders) ? ucfirst($gender) : 'NA';

            // // Update normalized values
            // $influencer->update([
            //     'email'           => $email,
            //     'contact_mobile'  => $contactMobile,
            //     'whatsapp'        => $whatsapp,
            //     'insta_followers' => $normalizeNumber($influencer->insta_followers),
            //     'yt_subscribers'  => $normalizeNumber($influencer->yt_subscribers),
            //     'fb_followers'    => $normalizeNumber($influencer->fb_followers),
            //     'tw_followers'    => $normalizeNumber($influencer->tw_followers),
            //     'other_followers' => $normalizeNumber($influencer->other_followers),
            //     'reel_commercial'        => $normalizeNumber($influencer->reel_commercial),
            //     'integrated_commercial'  => $normalizeNumber($influencer->integrated_commercial),
            //     'dedicated_commercial'   => $normalizeNumber($influencer->dedicated_commercial),
            //     'story_commercial'       => $normalizeNumber($influencer->story_commercial),
            //     'static_commercial'      => $normalizeNumber($influencer->static_commercial),
            //     'linkedin_commercial'    => $normalizeNumber($influencer->linkedin_commercial),
            //     'facebook_commercial'    => $normalizeNumber($influencer->facebook_commercial),
            //     'twitter_commercial'     => $normalizeNumber($influencer->twitter_commercial),
            //     'language' => $language,
            //     'niche'    => $influencer->niche,
            //     'gender'   => $gender,
            // ]);

            $tempArr = [
                'name'            => $influencer->name,
                'email'           => $influencer->email,
                'contact_mobile'  => $influencer->contact_mobile ?? 'NA',
                'whatsapp'        => $influencer->whatsapp,
                'insta_followers' => $influencer->insta_followers,
                'yt_subscribers'  => $influencer->yt_subscribers,
                'fb_followers'    => $influencer->fb_followers,
                'tw_followers'    => $influencer->tw_followers,
                'other_followers' => $influencer->other_followers,
                'reel_commercial'        => $influencer->reel_commercial,
                'integrated_commercial'  => $influencer->integrated_commercial,
                'dedicated_commercial'   => $influencer->dedicated_commercial,
                'story_commercial'       => $influencer->story_commercial,
                'static_commercial'      => $influencer->static_commercial,
                'linkedin_commercial'    => $influencer->linkedin_commercial,
                'facebook_commercial'    => $influencer->facebook_commercial,
                'twitter_commercial'     => $influencer->twitter_commercial,
                'language' => $influencer->language,
                'niche'    => $influencer->niche,
                'gender'   => $influencer->gender,
                'interested_in'   => $influencer->interested_in ?? 'N/A',
                'age'            => $influencer->age ?? 'N/A',
                'city'           => $influencer->city ?? 'N/A',
                'state'          => $influencer->state ?? 'N/A',
                'country'        => $influencer->country ?? 'N/A',
                'message'        => $influencer->message ?? 'N/A',
                'ugc_creator'    => $influencer->ugc_creator ?? 'N/A',
                'video_editing'  => $influencer->video_editing ?? 'N/A',
                'managed_by'      => 'Self Managed',
                'instagram'       => $influencer->instagram,
                'youtube'         => $influencer->youtube,
                'facebook'        => $influencer->facebook,
                'type'           => intval(2)
            ];

            Influencer::create($tempArr);

            $allRows[] = $influencer->toArray();
        }
    });

    // Generate HTML Table
    if (count($allRows) === 0) {
        return response('<p>No records found.</p>');
    }

    $columns = array_keys($allRows[0]);
    $html = '<table border="1" cellpadding="5" cellspacing="0" style="border-collapse:collapse;width:100%">';

    // Header row
    $html .= '<tr style="background:#f2f2f2">';
    foreach ($columns as $col) {
        $html .= '<th>' . e(ucwords(str_replace('_', ' ', $col))) . '</th>';
    }
    $html .= '</tr>';

    // Data rows
    foreach ($allRows as $row) {
        $html .= '<tr>';
        foreach ($columns as $col) {
            $html .= '<td>' . e($row[$col]) . '</td>';
        }
        $html .= '</tr>';
    }

    $html .= '</table>';

    return response($html);
}

    public function normalizeInfluencersEntry()
    {
        exit('off');
        $results = influencer_entry::where('is_valid_email', 177)
            ->orderBy('email', 'asc')
            ->get();
        if (empty($results)) {
            return response('<p>No records found.</p>');
        }
        $fixDate = function ($value) {
            if (is_string($value) && str_contains($value, 'T') && str_ends_with($value, 'Z')) {
                $value = \Carbon\Carbon::parse($value)->format('Y-m-d H:i:s');
                }
            return $value;
        };
        $toCheck = influencer_entry_temp::all();
        $skipEmail = [];
        // echo '<pre>';


        if($toCheck->isEmpty()){

            foreach($results as $result){
                if(!in_array(strtolower($result->email) , $skipEmail)){

                    $checkIfExists = true;
                    $skipEmail[] = strtolower($result->email);
                    print_r($result->id.',');
                    // print_r($skipEmail);
                    // $insertData = influencer_entry::where('email', $result->email)->first()->toArray();
                    // $insertData['created_at'] = $fixDate($insertData['created_at']);
                    // $insertData['updated_at'] = $fixDate($insertData['updated_at']);
                    $insertData = $result->toArray();
                    $insertData['created_at'] = $fixDate($result->created_at);
                    $insertData['updated_at'] = $fixDate($result->updated_at);
                    // if($checkIfExists == true){
                    //     try {
                    //         influencer_entry_temp::insert($insertData);
                    //         $checkIfExists = false;
                    //     } catch (\Exception $e) {
                    //         return $e->getMessage();
                    //     }
                    // }
                }
            }
        // echo '<pre>';
        // print_r($skipEmail);

        }else{
            $html = '<h1>There are some Records</h1>';
            return response($html);
        }
        // /* ---------- HTML TABLE ---------- */
        // $influencers = influencer_entry::where('is_valid_email', 1)
        //     ->orderBy('email', 'asc')
        //     ->get()->toArray();
        // $columns = array_keys($influencers[0]);
        // $html = '<table border="1" cellpadding="5" cellspacing="0"
        //         style="border-collapse:collapse;width:100%">';
        // $html .= '<tr style="background:#f2f2f2">';
        // foreach ($columns as $col) {
        //     $html .= '<th>' . e(ucwords(str_replace('_', ' ', $col))) . '</th>';
        // }
        // $html .= '</tr>';
        // foreach ($influencers as $row) {
        //     $html .= '<tr>';
        //     foreach ($columns as $col) {
        //         $value = $row[$col] ?? '';
        //         $value = is_array($value) ? implode(', ', $value) : $value;
        //         $value = is_object($value) ? json_encode($value) : $value;
        //         $html .= '<td>' . e((string) $value) . '</td>';
        //     }
        //     $html .= '</tr>';
        // }
        // $html .= '</table>';
        // return response($html);
    }
}
