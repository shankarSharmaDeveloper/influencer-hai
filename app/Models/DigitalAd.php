<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DigitalAd extends Model
{
    use HasFactory;
    protected $fillable = [
        'influencer_id',
        'name',
        'amount',
        'influencer_entry_id',
    ];

    public function influencer()
    {
        return $this->belongsTo(Influencer::class);
    }
}
