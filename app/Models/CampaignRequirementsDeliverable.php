<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampaignRequirementsDeliverable extends Model
{
    use HasFactory;
    protected $fillable = [
        'campaign_id',
        'deliverable_id',
        'value',
    ];

    public function Deliverable()
    {
        return $this->belongsTo(Deliverable::class,'deliverable_id');
    }
}
