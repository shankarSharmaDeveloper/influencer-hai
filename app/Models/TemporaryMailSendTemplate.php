<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TemporaryMailSendTemplate extends Model
{
    use HasFactory;
    protected $fillable = [
        'subject',
        'slug',
        'content',
    ];
}
