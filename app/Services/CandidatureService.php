<?php

namespace App\Services;

use App\Models\Candidature;
use App\Models\OffreEmploi;
use App\Models\StatutCandidature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;


class CandidatureService
{
    // Le constructeur du service
    public function __construct()
    {
        // Ici vous pouvez injecter les dépendances dont le service a besoin
    }

    // La méthode qui crée une candidature à partir d'une requête
    public function storeCandidature(Request $request)
    {
        // Créer une nouvelle candidature
        $candidature = new Candidature();

        // Modifier les données de la candidature avec celles de la requête
        $candidature->date_candidature = now();
        $candidature->lettre_motivation = $request->input('lettre_motivation');
        $candidature->user_id = $request->session()->get('usercourant')->id;
        $candidature->offre_emploi_id = $request->session()->get('offrecourante')->id;
        $candidature->status = "Pending";
        /*   $fileName = $candidature->prenom . '_' . $candidature->nom_de_famille . '.' . $file->extension();
       $path = $file->storeAs('public/resumes', $fileName);
       */

        if ($request->hasFile('cv')) {
            // supprimer l'ancienne image si elle existe

            if ($candidature->cv) {
                File::delete(public_path('cvs/' . $candidature->cv));
            }

            $file = $request->file('cv');

            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('cvs'), $filename);

            // Assigner le chemin du fichier à la propriété cv
            $candidature->cv = $filename;
        }


        // Enregistrer les modifications dans la base de données
        $candidature->save();


        return $candidature;
    }

    // La méthode qui met à jour une candidature à partir d'une requête et d'un identifiant
    public function updateCandidature(Request $request, string $id)
    {
        // Récupérer la candidature à modifier
        $candidature = Candidature::findOrFail($id);
        // Modifier les données de la candidature avec celles de la requête
        $candidature->date_candidature = now();
        $candidature->lettre_motivation = $request->input('lettre_motivation');
        if($candidature->offreEmploi->user->id!=$request->session()->get('usercourant')->id)
        {
        $candidature->user_id = $request->session()->get('usercourant')->id;
        }
        $candidature->offre_emploi_id = $request->session()->get('offrecourante')->id;
        if($request->input('status'))
        {$candidature->status=$request->input('status');
        }
            if ($request->hasFile('cv')) {
            // supprimer l'ancienne image si elle existe

            if ($candidature->cv) {
                File::delete(public_path('cvs/' . $candidature->cv));
            }

            $file = $request->file('cv');

            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('cvs'), $filename);

            // Assigner le chemin du fichier à la propriété cv
            $candidature->cv = $filename;
        }

        // Enregistrer les modifications dans la base de données
        $candidature->save();

        return $candidature;
    }

    // La méthode qui supprime une candidature à partir d'un identifiant
    public function destroyCandidature( $id)
    {

        // Récupérer la candidature à supprimer
        $candidature = Candidature::findOrFail($id);
        // Supprimer la candidature de la base de données
        $candidature->delete();
    }
    // La méthode qui recherche des candidatures à partir d'un mot-clé
    public function searchCandidatures($keyword)
    {
        // Récupérer les candidatures qui contiennent le mot-clé dans leur lettre de motivation ou dans le titre de l'offre d'emploi associée
        $candidatures = Candidature::where('lettre_motivation', 'like', "%$keyword%")
            ->orWhereHas('offreEmploi', function ($query) use ($keyword) {
                $query->where('titre', 'like', "%$keyword%");
            })
            ->get();

        return $candidatures;
    }
    // La méthode qui récupère toutes les candidatures
    public function getAll()
    {
        // Récupérer toutes les candidatures avec leurs relations
        return Candidature::with(['user', 'offreEmploi'])->get();
    }

    // La méthode qui récupère une candidature spécifique à partir d'un identifiant
    public function getCandidature(string $id)
    {
        // Récupérer la candidature avec ses relations
        return Candidature::with(['user', 'offreEmploi'])->findOrFail($id);
    }

    // La méthode qui récupère toutes les offres d'emploi
    public function getOffres()
    {
        // Récupérer toutes les offres d'emploi avec leurs relations
        return OffreEmploi::with(['user', 'competences', 'categories'])->get();
    }

    // La méthode qui récupère tous les statuts de candidature

}
