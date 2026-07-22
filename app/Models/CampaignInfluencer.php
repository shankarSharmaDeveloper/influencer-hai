<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampaignInfluencer extends Model
{
    use HasFactory;
    protected $fillable = [
        'campaign_id',
        'influencer_id',
        'influencer_entry_id',
        'influencer_quote',
        'admin_influencer_quote',
        'brand_budget',
        'admin_brand_budget',
        'our_quote',
        'status',
        'is_selected',
        'store_by',
    ];

    public function influencer_entry()
    {
        return $this->belongsTo(influencer_entry::class, 'influencer_entry_id');
    }
}
