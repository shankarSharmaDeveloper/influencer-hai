<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GuestCampaignPermission extends Model
{
    use HasFactory;
    protected $fillable = [
        'guest_id',
        'campaign_id',
        'module_id',
    ];
}
