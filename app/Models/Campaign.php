<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Campaign extends Model
{
    use HasFactory;
    protected $fillable = [
        'camaping_name',
        'brand_name',
        'client_name',
        'contact_person',
        'whats_up',
        'email',
        'website',
        'platform_type',
        'niche',
        'gender',
        'city',
        'state',
        'language',
        'budget_range',
        'followers_range',
        'campagin_goal',
        'requirements',
        'target_region_city',
        'campaign_requirements',
        'created_by',
        'status',
    ];

    protected static function booted()
    {
        static::addGlobalScope('active', function (Builder $builder) {
            $builder->where('status', 1);
        });
    }

    public function CampaignRequirementsDeliverable()
    {
        return $this->hasMany(CampaignRequirementsDeliverable::class);
    }

    public function subAdmins()
    {
        return $this->hasMany(CampaignAssign::class, 'campaign_id', 'id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function CampaignInfluencer(){
        return $this->hasOne(CampaignInfluencer::class, 'campaign_id', 'id');
    }
    public function CampaignInfluencerEntry(){
        return $this->hasOne(CampaignInfluencer::class, 'campaign_id', 'id');
    }
    public function campaignAssigns()
    {
        return $this->hasMany(CampaignAssign::class,'campaign_id');
    }
}

