<?php

namespace App\Http\Controllers;

use App\Models\EtnickiPredel;
use App\Models\IgroornoPodracje;
use Illuminate\Http\Request;

class EtnickiPredelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $podracja = IgroornoPodracje::all();
        $selectedPodracje = $request->podracje;

        $predeli = $selectedPodracje
            ? EtnickiPredel::where('igroorno_podracje_id', $selectedPodracje)->get()
            : EtnickiPredel::all();

        return view('predeli.index', [
            'podracja' => $podracja, 
            'selectedPodracje' => $selectedPodracje, 
            'predeli' => $predeli
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $podracja = IgroornoPodracje::all();
        return view('predeli.create', ['podracja' => $podracja]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ime'      => ['required', 'unique:etnicki_predels', 'string', 'max:255'],
            'broj'     => ['required', 'unique:etnicki_predels', 'integer'],
            'igroorno_podracje_id' => ['required', 'exists:igroorno_podracjes,id'],
        ]);

        $predel = EtnickiPredel::create([
            'ime' => $validated['ime'],
            'broj' => $validated['broj'],
            'igroorno_podracje_id' => $validated['igroorno_podracje_id']
        ]);
 
        return redirect('/predeli');
    }

    /**
     * Display the specified resource.
     */
    public function show(EtnickiPredel $predel)
    {
        return view('predeli.show', ['predel' => $predel]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EtnickiPredel $predel)
    {
        $podracja = IgroornoPodracje::all();
        return view('predeli.edit', [
            'predel' => $predel,
            'podracja' => $podracja
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EtnickiPredel $predel)
    {
        $validated = $request->validate([
            'ime'      => ['required', 'unique:etnicki_predels', 'string', 'max:255'],
            'broj'     => ['required', 'unique:etnicki_predels', 'integer'],
            'podracje' => ['required|exists:igroorno_podracjes,id'],
        ]);

        $predel->update([
            'ime' => $validated['ime'],
            'broj' => $validated['broj'],
            'igroorno_podracje_id' => $validated['podracje'],
        ]);
 
        return redirect('/predeli' . $predel->id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EtnickiPredel $predel)
    {
        $predel->delete();
 
        return redirect('/predeli');
    }
}
