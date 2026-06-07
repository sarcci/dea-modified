<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['inv_broj','reden_broj', 'godina', 'etnicki_predel_id'])]
class Dosie extends Model
{
    use HasUlids;

    public function predel(): BelongsTo
    {
        return $this->belongsTo(EtnickiPredel::class, 'etnicki_predel_id');
    }

    public function istrazuvaci(): BelongsToMany
    {
        return $this->belongsToMany(Istrazuvac::class, 'dosie_istrazuvac');
    }

    public function mentori(): BelongsToMany
    {
        return $this->belongsToMany(Mentor::class, 'dosie_mentor');
    }

    public function zborovi(): BelongsToMany
    {
        return $this->belongsToMany(KlucenZbor::class, 'dosie_zbor');
    }

    public function prilozi(): HasMany
    {
        return $this->hasMany(Prilog::class);
    }

    public function istorii(): HasMany
    {
        return $this->hasMany(Istorija::class); 
    }

    public function sorabotnici(): HasMany
    {
        return $this->hasMany(Sorabotnik::class);
    }

    public function mesta(): HasMany
    {
        return $this->hasMany(NaselenoMesto::class);
    }

}
