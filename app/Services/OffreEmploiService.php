<?php

namespace App\Services;

use App\Models\Competence;
use App\Models\Notification;
use App\Models\OffreEmploi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class OffreEmploiService
{
    protected $candidatureService;

    public function __construct(CandidatureService $candidatureService)
    {
        $this->candidatureService = $candidatureService;
    }
    // La méthode qui crée une offre d'emploi à partir d'une requête
    public function storeOffre(Request $request)
    {
        //

        // Créer une nouvelle offre d'emploi
      $offreEmploi = new OffreEmploi();
         if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('offreimg'), $filename);
            $offreEmploi->image = $filename;
        }
        $offreEmploi->titre = $request->input('titre');
        $offreEmploi->description = $request->input('description');
        $offreEmploi->salaire = $request->input('salaire');
        $offreEmploi->localite_id = $request->input('lieu');
        $offreEmploi->souscategorie_id = $request->input('sous_categorie');
        $offreEmploi->date_publication = now();
         // Insère l'offre d'emploi dans la table offre_emplois
        $offreEmploi->user_id = $request->session()->get('usercourant')->id;

         // Attacher les compétences à l'offre d'emploi
         $competences = $request->input('competence');
        $offreEmploi->save();


        $offreEmploi->competences()->attach($competences);
        $users=User::whereHas('competences')->get();
             foreach($users as $user2){
                foreach($user2->competences as $competence2){
                    foreach($competences as $comp){
                        if($comp==$competence2->id){
                    $notification=new Notification();
                    $notification->user_id=$user2->id;
                    $notification->date_notif=now();
                    $notification->offre_emploi_id=$offreEmploi->id;
                    $notification->content="offre de competence ".$competence2->nom ." pour vous";
                    $notification->save();
                        }
                }
            }

             }
        return $offreEmploi;
    }

    // La méthode qui met à jour une offre d'emploi à partir d'une requête et d'un identifiant
    public function updateOffre(Request $request, string $id)
    {
        //
        $offreEmploi = OffreEmploi::findOrFail($id);

        if ($request->hasFile('image')) {
            // supprimer l'ancienne image si elle existe
            if ($offreEmploi->image) {
                File::delete(public_path('offreimg/' . $offreEmploi->image));
            }
            // enregistrer la nouvelle image
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('offreimg'), $filename);
            $offreEmploi->image = $filename;
        }

        $offreEmploi->titre = $request->input('titre');
        $offreEmploi->description = $request->input('description');
        $offreEmploi->salaire = $request->input('salaire');
        $offreEmploi->localite_id = $request->input('lieu');
        $offreEmploi->souscategorie_id = $request->input('sous_categorie_id');
        $offreEmploi->date_publication = now();
        // Mettre à jour les compétences de l'offre d'emploi
        $competences = $request->input('competence');
         // Met à jour l'offre d'emploi dans la table offre_emplois
        $offreEmploi->save();
        // Mettre à jour les compétences de l'offre d'emploi
        $offreEmploi->competences()->sync($competences);

        return $offreEmploi;

    }
     // La méthode qui supprime une offre d'emploi à partir d'un identifiant
     public function destroy(string $id)
     {
         $offreEmploi = OffreEmploi::findOrFail($id);
         $offreEmploi->competences()->detach(); // supprime les lignes de competencedoffres
         $offreEmploi->delete(); // supprime l'offre d'emploi
     }

     // La méthode qui recherche des offres d'emploi à partir d'un mot-clé
     public function search($keyword)
     {
         //
         $offreEmplois = OffreEmploi::where('titre', 'like', "%$keyword%")->orWhere('description', 'like', "%$keyword%")->get();

         return $offreEmplois;
     }
 }

    // Vous pouvez ajouter d'autres méthodes pour le service ici

