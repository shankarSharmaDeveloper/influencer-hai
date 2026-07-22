<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserActivity extends Model
{
    use HasFactory;
    protected $table = 'user_acitvities';
    protected $fillable = [
        'user_id',
        'title',
        'content',
        'influencer_id',
        'influencer_entry_id',
        'campaign_id',
        'subadmin_id',
    ];
}
