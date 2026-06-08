<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['ime'])]
class IgroornoPodracje extends Model
{
    use SoftDeletes;

    public function dosies(): HasMany
    {
        return $this->hasMany(Dosie::class);
    }

    public function etnickiPredels(): HasMany
    {
        return $this->hasMany(EtnickiPredel::class);
    }
}
