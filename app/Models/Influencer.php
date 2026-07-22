<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Influencer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'contact_mobile',
        'contact_country_code',
        'interested_in',
        'whatsapp',
        'whatsapp_country_code',

        'instagram',
        'youtube',
        'facebook',
        'linkedin',
        'twitter',
        'other_social',

        'insta_followers',
        'yt_subscribers',
        'fb_followers',
        'tw_followers',
        'other_followers',

        'niche',
        'age',
        'city',
        'state',
        'country',
        'language',
        'gender',
        'currency',

        'reel_commercial',
        'integrated_commercial',
        'dedicated_commercial',
        'story_commercial',
        'static_commercial',
        'linkedin_commercial',
        'facebook_commercial',
        'twitter_commercial',

        'message',
        'ugc_creator',
        'video_editing',
        'managed_by',
        'manager_name',
        'manager_mobile',
        'manager_website',
        'status',

        'ugc_shoot_type',
        'shoot_type',
        // 'ugc_duration',
        // 'ugc_amount',

        'has_pet',
        'pet_type',
        'tools',
    ];
    public function digitalAds()
    {
        return $this->hasMany(DigitalAd::class);
    }
    public function categories()
    {
        return $this->belongsToMany( Category::class, 'influencer_category_id', 'influencer_id', 'category_id' );
    }
    public function Favorites()
    {
        return $this->hasMany(Favorite::class);
    }
    // public function getEmailAttribute($value)
    // {
    //     if ($this->shouldMask()) {
    //         return $this->maskEmail($value);
    //     }

    //     return $value;
    // }

    // public function getContactMobileAttribute($value)
    // {
    //     if ($this->shouldMask()) {
    //         return $this->maskMobile($value);
    //     }

    //     return $value;
    // }

    // public function getWhatsappAttribute($value)
    // {
    //     if ($this->shouldMask()) {
    //         return $this->maskWhatsapp($value);
    //     }

    //     return $value;
    // }

    // protected function shouldMask(): bool
    // {
    //     if (!Auth::check()) {
    //         return false;
    //     }

    //     $user = Auth::user();

    //     return $user && $user->role === 'subadmin';;
    // }

    // protected function maskEmail(?string $email): ?string
    // {
    //     // Email contains '@'
    //     if (str_contains($email, '@')) {

    //     [$name, $domain] = explode('@', $email, 2);
    //     $length = strlen($name);

    //     // If length <= 5 → show first 2, mask rest
    //     if ($length <= 5) {
    //         return substr($name, 0, 2)
    //             . str_repeat('*', max(0, $length - 2))
    //             . '@' . $domain;
    //     }

    //     // If length > 5 → show first 2 + last 2, mask middle
    //     return substr($name, 0, 2)
    //         . str_repeat('*', $length - 4)
    //         . substr($name, -2)
    //         . '@' . $domain;
    //     }

    //     // Email does NOT contain '@'
    //     $length = strlen($email);

    //     if ($length <= 5) {
    //         return substr($email, 0, 2)
    //             . str_repeat('*', max(0, $length - 2));
    //     }

    //     return substr($email, 0, 2)
    //         . str_repeat('*', $length - 4)
    //         . substr($email, -2);
    // }

    // protected function maskMobile(?string $mobile): ?string
    // {
    //     if (empty($mobile) || strlen($mobile) < 4) {
    //         return $mobile;
    //     }

    //     return substr($mobile, 0, 2)
    //         . str_repeat('*', strlen($mobile) - 4)
    //         . substr($mobile, -2);
    // }
    // protected function maskWhatsapp(?string $whatsapp): ?string
    // {
    //     if (empty($whatsapp) || strlen($whatsapp) < 4) {
    //         return $whatsapp;
    //     }

    //     return substr($whatsapp, 0, 2)
    //         . str_repeat('*', strlen($whatsapp) - 4)
    //         . substr($whatsapp, -2);
    // }
}
