<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InfluencerCategoryId extends Model
{
    use HasFactory;
    protected $table = "influencer_category_id";
    protected $fillable = [
        'influencer_id',
        'category_id',
    ];
    public $timestamps = false;
}
