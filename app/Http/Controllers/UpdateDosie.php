<?php

namespace App\Http\Controllers;
use App\Models\Dosie;
use App\Models\Istrazuvac;
use App\Models\KlucenZbor;
use App\Models\Mentor;
use App\Models\Sorabotnik;
use App\Models\Prilog;
use App\Models\EtnickiPredel;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Requests\UpdateDosieRequest;
use Illuminate\Http\RedirectResponse;

class UpdateDosie extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(UpdateDosieRequest $request, Dosie $dosie) : RedirectResponse
    {
        // Updates on godina, etnicki_predel_id not allowed
        // Validate input
        
        $validated = $request->validated();

        // Istrazuvaci

        $iIds = [];

        foreach ($validated['istrazuvaci'] as $entry) {
            [$ime, $prezime] = explode(' ', trim($entry), 2);

            $istrazuvac = Istrazuvac::firstOrCreate([
                'ime' => $ime,
                'prezime' => $prezime,
            ]);

            $iIds[] = $istrazuvac->id;
        }

        $dosie->istrazuvaci()->sync($iIds);
        
        // Mentori

        $mIds = [];

        foreach ($validated['mentori'] as $entry) {
            [$ime, $prezime] = explode(' ', trim($entry), 2);

            $mentor = Mentor::firstOrCreate([
                'ime' => $ime,
                'prezime' => $prezime,
            ]);

            $mIds[] = $mentor->id;
        }

        $dosie->mentori()->sync($mIds);

        // Klucni zborovi

        $zIds = [];

        foreach ($validated['klucni_zborovi'] as $entry) {

            $klucen_zbor = KlucenZbor::firstOrCreate([
                'zbor' => $entry
            ]);

            $zIds[] = $klucen_zbor->id;
        }

        $dosie->zborovi()->sync($zIds);
        
        // Sorabotnici

        $dosie->sorabotnici()->delete();

        foreach ($validated['sorabotnici'] as $entry) {
            $dosie->sorabotnici()->create([
                'ime' => $entry,
            ]);
        }

        // Naseleni mesta

        $dosie->mesta()->delete();

        foreach ($validated['naseleni_mesta'] as $entry) {
            $dosie->mesta()->create([
                'ime' => $entry,
            ]);
        }

        return redirect('/dosieja');
    }
}
