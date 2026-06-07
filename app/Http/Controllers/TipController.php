<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Tip;

class TipController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tipovi = Tip::all();
        return view('tipovi.index', compact('tipovi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tipovi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ime' => ['required', 'unique:tips', 'string', 'max:255'],
        ]);
        $tip = Tip::create([
            'ime' => $validated['ime'],
        ]);
 
        return redirect('/tipovi');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tip $tip)
    {
        return view('tipovi.show', compact('tipovi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tip $tip)
    {
        
        // No view.

        return view('tipovi.edit', compact('tip'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tip $tip)
    {
        $validated = $request->validate([
            'ime' => ['required', 'unique:tips', 'string', 'max:255'],
        ]);

        $tip->update([
            'ime' => $validated['ime'],
        ]);

        return redirect('tipovi/' . $tip->id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tip $tip)
    {
        $tip->delete();
 
        return redirect('/tipovi');
    }
}
