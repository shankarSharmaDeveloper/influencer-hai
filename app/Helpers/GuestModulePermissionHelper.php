<?php

use App\Models\GuestCampaignPermission;
use Illuminate\Support\Facades\Auth;

if(!function_exists('guestModulePermissionHelper')){
    function guestModulePermissionHelper($moduleId){
        $userId = auth()->id();
        if($userId == 1){
            return true;
        }
        $perm = GuestCampaignPermission::where("guest_id",$userId)->whereIn("module_id",$moduleId)->exists();
        if(!$perm){
            return false;
        }else{
            return true;
        }
        // return match($permission){
        //     'create' => $perm->can_create == 1,
        //     'update' => $perm->can_update == 1,
        //     'view' => $perm->can_view == 1,
        //     'delete' => $perm->can_delete == 1,
        //     default => false,
        // };
    }

    // function maskEmail($email){
    //     // Email contains '@'
    //     if (str_contains($email, '@gmail.com')) {
    //         [$name, $domain] = explode('@', $email, 2);
    //         $length = strlen($name);
    //         // If length <= 5 → show first 2, mask rest
    //         if ($length <= 5) {
    //             return substr($name, 0, 2) . str_repeat('*', max(0, $length - 2)) . '@' . $domain;
    //         }
    //         // If length > 5 → show first 2 + last 2, mask middle
    //         return substr($name, 0, 2). str_repeat('*', $length - 4). substr($name, -2)
    //             . '@' . $domain;
    //     }
    //     else{
    //         [$name, $domain] = explode('@', $email, 2);
    //         $nameLength = strlen($name);
    //         $domainLength = strlen($domain);
    //         // Mask name → first + last char
    //         $maskedName = substr($name, 0, 1). str_repeat('*', max(0, $nameLength - 2))
    //             . substr($name, -1);
    //         // Mask domain → first + last 2 chars
    //         $maskedDomain = substr($domain, 0, 1). str_repeat('*', max(0, $domainLength - 5)). substr($domain, - 4);
    //         return $maskedName . '@' . $maskedDomain;
    //     }
    //     // Email does NOT contain '@'
    //     $length = strlen($email);
    //     if ($length <= 5) {
    //         return substr($email, 0, 2). str_repeat('*', max(0, $length - 2));
    //     }
    //     return substr($email, 0, 2). str_repeat('*', $length - 4). substr($email, -2);
    // }
    // function maskMobile($mobile){
    //     if (empty($mobile) || strlen($mobile) < 4) {
    //         return $mobile;
    //     }
    //     return substr($mobile, 0, 2)
    //         . str_repeat('*', strlen($mobile) - 4)
    //         . substr($mobile, -2);
    // }
}
