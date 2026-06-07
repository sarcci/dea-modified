<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['ime', 'broj', 'igroorno_podracje_id'])]
class EtnickiPredel extends Model
{
    use HasUlids, SoftDeletes;

    public function dosies(): HasMany
    {
        return $this->hasMany(Dosie::class);
    }

    public function igroornoPodracje(): BelongsTo
    {
        return $this->belongsTo(IgroornoPodracje::class, 'igroorno_podracje_id');
    }
}
