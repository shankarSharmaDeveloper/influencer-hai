<?php

use App\Models\Category;
use App\Models\State;
use App\Models\Language;

if (!function_exists('getAllCategories')) {
    function getAllCategories()
    {
        return Category::where('status',1)->orderBy('name', 'asc')->pluck('name');
    }
}
function getAllStates()
{
    return State::where('status',1)->orderBy('name', 'asc')->pluck('name');
}
function getAllLanguages()
{
    return Language::where('status',1)->orderBy('name', 'asc')->pluck('name');
}
