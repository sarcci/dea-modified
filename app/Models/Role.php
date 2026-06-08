<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Database\Factories\RoleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['name', 'displayed_name'])]
class Role extends Model
{
    use HasFactory;
    
    public function users() : BelongsToMany
    {
        return $this->belongsToMany(User::class, 'role_user');
    }
}
