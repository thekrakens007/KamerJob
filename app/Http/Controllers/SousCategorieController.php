<?php

namespace App\Http\Controllers;

use App\Models\SousCategorie;
use App\Http\Requests\StoreSousCategorieRequest;
use App\Http\Requests\UpdateSousCategorieRequest;

class SousCategorieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sousCategories = SousCategorie::all();
        return view('layouts.offre_emplois.index', compact('sousCategories'));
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
    public function store(StoreSousCategorieRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(SousCategorie $sousCategorie)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SousCategorie $sousCategorie)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSousCategorieRequest $request, SousCategorie $sousCategorie)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SousCategorie $sousCategorie)
    {
        //
    }
}
