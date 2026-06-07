<?php

namespace App\Http\Controllers;

use App\Models\Dosie;
use App\Models\IgroornoPodracje;
use App\Models\EtnickiPredel;
use Illuminate\Http\Request;
use App\Models\Istrazuvac;
use App\Http\Requests\StoreDosieRequest;
use App\Http\Requests\UpdateDosieRequest;
use App\Models\Mentor;
use App\Models\KlucenZbor;
use App\Models\NaselenoMesto;
use App\Models\Tip;
use Illuminate\Http\RedirectResponse;

class DosieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dosieja = Dosie::all();
        return view('dosieja.index', ['dosieja' => $dosieja]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        return view('dosieja.create', [
            'podracja' => IgroornoPodracje::all(),
            'predeli' => EtnickiPredel::all()->groupBy('igroorno_podracje_id'),
            'istrazuvaci' => Istrazuvac::all(),
            'mentori' => Mentor::all(),
            'klucni_zborovi' => KlucenZbor::all(),
            'naseleni_mesta' => NaselenoMesto::all(),
            'tips' => Tip::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDosieRequest $request): RedirectResponse
    {
        return (new StoreDosie)($request);
    }

    /**
     * Display the specified resource.
     */
    public function show(Dosie $dosie)
    {
        return view('dosieja.show', ['dosie' => $dosie,]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dosie $dosie)
    {   
        
        return view('dosieja.edit', [
            'dosie' => $dosie,
            'istrazuvaci' => Istrazuvac::all(),
            'mentori' => Mentor::all(),
            'klucni_zborovi' => KlucenZbor::all(),
            'naseleni_mesta' => NaselenoMesto::all(),
            'tips' => Tip::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDosieRequest $request, Dosie $dosie) : RedirectResponse
    {
        return (new UpdateDosie)($request, $dosie);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dosie $dosie)
    {
        $dosie->delete();
 
        return redirect('/dosieja');
    }
}
