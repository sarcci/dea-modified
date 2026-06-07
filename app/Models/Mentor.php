<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['ime', 'prezime', 'titula'])]
class Mentor extends Model
{
    use HasUlids;

    public function dosies(): BelongsToMany
    {
        return $this->belongsToMany(Dosie::class, 'dosie_mentor');
    }
}
