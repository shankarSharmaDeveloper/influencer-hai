<?php

use App\Models\UserActivity;
use Illuminate\Support\Facades\Auth;


function userActivityLog($userId, $title, $id = null, $camaignId = null ,$type = null, $content = [])
{
    try {
        $data = [
            'user_id' => $userId,
            'title'   => $title,
            'content' => json_encode($content),
        ];

        if ($id && $type) {
            if ($type === 'influencer') {
                $data['influencer_id'] = $id;
            } elseif ($type === 'influencer_entry') {
                $data['influencer_entry_id'] = $id;
            } elseif ($type === 'subadmin') {
                $data['subadmin_id'] = $id;
            }
        }
        if($camaignId){
            $data['campaign_id'] = $camaignId;
        }

        UserActivity::create($data);

    } catch (\Exception $e) {
        UserActivity::create([
            'user_id' => $userId,
            'title'   => "Something went wrong while logging activity",
            'content' => "Error: " . $e->getMessage(),
        ]);
    }
}

