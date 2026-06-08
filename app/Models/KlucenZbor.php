<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['zbor'])]
class KlucenZbor extends Model
{
    public function dosies(): BelongsToMany
    {
        return $this->belongsToMany(Dosie::class, 'dosie_zbor');
    }

}
