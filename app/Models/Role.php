<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name'])]
class Role extends Model
{
    use HasUlids;
    
    public function users() : BelongsToMany
    {
        return $this->belongsToMany(User::class, 'role_user');
    }
}
