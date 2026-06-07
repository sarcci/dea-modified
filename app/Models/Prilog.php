<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['vidliv', 'url', 'path'])]
class Prilog extends Model
{
    use HasUlids;

    public function dosie(): BelongsTo
    {
        return $this->belongsTo(Dosie::class, 'dosie_id');
    }

    public function tip(): BelongsTo
    {
        return $this->belongsTo(Tip::class, 'tip_id');
    }
}
