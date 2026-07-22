<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GuestAdminRemark extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'campaign_id',
        'influencer_id',
        'influencer_entry_id',
        'comment',
    ];
    public function users(){
        return $this->belongsTo(User::class , 'user_id');
    }
    public function getUserNameAttribute()
    {
        return $this->users->name ?? 'Unknown User';
    }
}
