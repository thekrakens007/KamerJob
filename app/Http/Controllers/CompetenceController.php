<?php

namespace App\Http\Controllers;

use App\Models\Competence;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompetenceController extends Controller
{
    // public function afficherFormulaireCompetence()
    // {
    //     $competences = Competence::all();
    //     return view('layouts.competence.ajoutercompetence', compact('competences'));
    // }
    // public function ajouterCompetences(Request $request)
    // {
    //     $user = session()->get('usercourant');

    //     // Récupérez les compétences saisies par l'utilisateur depuis le formulaire
    //     $skillIds = $request->input('competences');

    //     // Attachez les compétences à l'utilisateur
    //     //$user->competences()->attach($skillIds);

    //     return redirect()->back()->with('success', 'Compétences ajoutées avec succès.');
    // }
    public function getCompetences($id)
    {
        // Récupérer la sous-catégorie dont l'id est passé en paramètre
        $competences = Competence::where('souscategorie_id', $id)->get();
        // Renvoyer une réponse JSON avec les compétences
        return response()->json($competences);
    }

    public function index()
    {
        $user = Auth::user();
        // $competences = $user->competences;
        $competences = Competence::all();

        return view('dashboard', compact('competences'));
    }
    public function choisir_competence(){

        $competences = Competence::all();
        $user = Auth::user();
        return view('dashboard', ['competences'=>$competences, 'user'=>$user]);

    }

    public function stocker_competence(Request $request){

        $user = session()->get('usercourant');
        $competences = $request->competence;
        $user->competences()->sync($competences);
        $user = session()->get('usercourant');
        $competences = $request->competence;
        $user->competences()->sync($competences);
        $competences = Competence::all();
        return redirect()->back()->with('competences',$competences );

    }


    public function destroy($id){

        $user=session()->get('usercourant');
        $user->competences()->detach($id);
        $competences = Competence::all();

        return view('dashboard', compact('competences'));

    }
}
