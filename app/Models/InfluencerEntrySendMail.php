<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InfluencerEntrySendMail extends Model
{
    use HasFactory;
    protected $fillable = [
        'day',
        'user_id',
        'email',
        'name',
        'mail_send',
        'mail_send_date',
    ];
}
