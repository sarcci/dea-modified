<?php

namespace App\Http\Controllers;
use App\Models\Dosie;
use App\Models\Istrazuvac;
use App\Models\KlucenZbor;
use App\Models\Mentor;
use App\Models\Sorabotnik;
use App\Models\Prilog;
use App\Models\EtnickiPredel;
use App\Models\Tip;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Requests\StoreDosieRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class StoreDosie extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(StoreDosieRequest $request) : RedirectResponse
    {
        
        // Validate input

        $validated = $request->validated();

        $etnicki_predel_id = $validated['etnicki_predel_id'];
        $etnicki_predel_broj = EtnickiPredel::find($etnicki_predel_id)->broj;
        $godina = $validated['godina'];
        //$reden_broj = $validated['reden_broj'];
        
        // Set the inventaren broj

        $reden_broj = Dosie::latest()->where('etnicki_predel_id', $etnicki_predel_id)->value('reden_broj') + 1 ?? 1;
        $inv_broj = $etnicki_predel_broj . '/' . $reden_broj . '-' . $godina;
        

        $dosie = Dosie::create([
            'reden_broj'           => $reden_broj,
            'godina'               => $godina,
            'etnicki_predel_id'    => $etnicki_predel_id,
            'inv_broj'             => $inv_broj,
        ]);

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

        // Prilozi

        // Handle file naming and storage

        if (isset($validated['prilozi_datoteki'])) {
            foreach ($validated['prilozi_datoteki'] as $entry) {
                if (isset($entry['datoteka'])) {
                    $datoteka = $entry['datoteka'];
                    $filename = $datoteka->hashName();
                    
                    $vidliv = isset($entry['vidliv']) ? 1 : 0;
                    $disk = $vidliv ? 'public' : 'local';
                    
                    $path = Storage::disk($disk)->putFileAs('prilozi', $datoteka, $filename);

                    $dosie->prilozi()->create([
                        'tip_id'  => $entry['tip_id'],
                        'vidliv'  => isset($entry['vidliv']) ? 1 : 0,
                        'path'    => $path,
                        'url'     => null
                    ]);
                }
            }
        }
        
        if (isset($validated['prilozi_linkovi'])) {
            foreach ($validated['prilozi_linkovi'] as $entry) {
                if (!empty($entry['url'])) {
                    $dosie->prilozi()->create([
                        'tip_id'  => $entry['tip_id'],
                        'vidliv'  => isset($entry['vidliv']) ? 1 : 0,
                        'path'    => null,
                        'url'     => $entry['url']
                    ]);
                }
            }
        }


        return redirect('/dosieja');
    }
}
