<?php

namespace App\Http\Controllers;

use App\Models\IgroornoPodracje;
use Illuminate\Http\Request;

class IgroornoPodracjeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $podracja = IgroornoPodracje::all();
        return view('podracja.index', ['podracja' => $podracja]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('podracja.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ime' => ['required', 'unique:igroorno_podracjes', 'string', 'max:255'],
        ]);
        $podracje = IgroornoPodracje::create([
            'ime' => $validated['ime'],
        ]);
 
        return redirect('/podracja');
    }

    /**
     * Display the specified resource.
     */
    public function show(IgroornoPodracje $podracje)
    {
        return view('podracja.show', ['podracje' => $podracje]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(IgroornoPodracje $podracje)
    {
        return view('podracja.edit', ['podracje' => $podracje]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, IgroornoPodracje $podracje)
    {
        $validated = $request->validate([
            'ime' => ['required', 'unique:igroorno_podracjes', 'string', 'max:255'],
        ]);

        $podracje->update([
            'ime' => $validated['ime'],
        ]);

        return redirect('podracja/' . $podracje->id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(IgroornoPodracje $podracje)
    {
        $podracje->delete();
 
        return redirect('/podracja');
    }
}
