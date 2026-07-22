<?php

use App\Models\influencer_entry;

function verifiedCount(){
    return influencer_entry::where('is_valid_email',1)->where('status',1)->count();
}

function notVerifiedCount(){
    return influencer_entry::where('is_valid_email',0)->where('status',1)->count();
}

function pendingCount(){
    return influencer_entry::whereNull('is_valid_email')->where('status',1)->count();
}

