<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deliverable extends Model
{
    use HasFactory;
    protected $fillable = [
        'campaign_requirements_id',
        'name',
        'status',
    ];

    public function CampaignRequirement()
    {
        return $this->belongsTo(CampaignRequirement::class , 'campaign_requirements_id');
    }
}
