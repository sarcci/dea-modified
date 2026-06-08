<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['ime'])]
class Tip extends Model
{
    public function prilozi(): HasMany
    {
        return $this->hasMany(Prilog::class);
    }
}
