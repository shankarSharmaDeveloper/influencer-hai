<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampaignComment extends Model
{
    use HasFactory;
    protected $fillable = [
        'campaign_id',
        'user_id',
        'comment',
        'reminder',
    ];

    public function users(){
        return $this->belongsTo(User::class , 'user_id');
    }
    public function getUserNameAttribute()
    {
        return $this->users->name ?? 'Unknown User';
    }
    public function campaign(){
        return $this->belongsTo(Campaign::class , 'campaign_id');
    }
    public function permission()
    {
        return $this->hasMany(ModulePermission::class, 'user_id', 'user_id');
    }
}
