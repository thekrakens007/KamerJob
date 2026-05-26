<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\OffreEmploi;
use Illuminate\Http\Request;

class AcceuilController extends Controller
{
    public function index()
    {
        $categories = Categorie::paginate('6');
        $offreEmplois = OffreEmploi::paginate('8');

        return view('layouts.index', compact('categories', 'offreEmplois'));
    }
}
