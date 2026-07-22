<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampaignInfluencerRemark extends Model
{
    use HasFactory;
    protected $fillable=[
        'user_id',
        'campaign_id',
        'influencer_id',
        'influencer_entry_id',
        'comment',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
