<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Competence;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    //

    public function getSousCategories($id)
    {
        $categorie = Categorie::find($id);
        if ($categorie) {

            $sous_categories = $categorie->sousCategories()->with('competences')->get();
            //$competences= $sous_categories->first()->competences;
            //    dd($sous_categories->first()->competences->first()->nom);

            //return response()->json(['sous_categories' => $sous_categories, 'competences' => $competences]);
            return response()->json($sous_categories);
        } else {
            return response()->json([]);
        }
    }

    // Dans CategorieController.php
    public function getSousCategoriesEtCompetences($categorie_id)
    {
        // Trouver la catégorie par son id
        $categorie = Categorie::findOrFail($categorie_id);
        // Récupérer les sous-catégories associées à la catégorie
        $sous_categories = $categorie->sousCategories;

        // dd($sous_categories->first()->competences->first()->nom);
        // Récupérer les compétences associées aux sous-catégories
        //$competences = $sous_categories->competences;
        // Retourner les données au format JSON
        return response()->json($sous_categories);
    }

    public function index()
    {
        $categories = Categorie::all();
        return view('layouts.services', compact('categories'));
    }
}
