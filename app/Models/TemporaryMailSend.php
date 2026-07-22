<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TemporaryMailSend extends Model
{
    use HasFactory;
    protected $fillable = [
        'influencer_entry_id',
        'email',
        'temporary_mail_send_template_id',
        'mailing_date',
        'mail_send'
    ];
}
