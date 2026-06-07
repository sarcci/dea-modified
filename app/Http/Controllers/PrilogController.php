<?php

namespace App\Http\Controllers;

use App\Models\Prilog;
use Illuminate\Http\Request;

class PrilogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $prilozi = Prilog::with('dosie')->get();
        return view('prilozi.index', compact('prilozi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Prilog $prilog)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Prilog $prilog)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Prilog $prilog)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Prilog $prilog)
    {
        //
    }
}
