<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GuestCampaign extends Model
{
    use HasFactory;
    protected $table = 'guest_campaigns';

    protected $fillable = [
        'guest_id',
        'campaign_id',
        'status'
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class, 'campaign_id');
    }
}
