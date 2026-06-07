<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

#[Fillable(['ime'])]
class Tip extends Model
{
    use HasUlids;

    public function prilozi(): HasMany
    {
        return $this->hasMany(Prilog::class);
    }
}
