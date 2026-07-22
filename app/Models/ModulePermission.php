<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModulePermission extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'module_id',
        'can_create',
        'can_update',
        'can_view',
        'can_delete',
    ];
}
