<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['ime', 'prezime'])]
class Sorabotnik extends Model
{
    use HasUlids;
    
    public function dosie(): BelongsTo
    {
        return $this->belongsTo(Dosie::class, 'dosie_id');
    }
}
