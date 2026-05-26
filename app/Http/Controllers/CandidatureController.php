<?php

namespace App\Http\Controllers;

use App\Models\Candidature;
use App\Models\Categorie;
use App\Models\Competence;
use App\Models\Localite;
use App\Models\OffreEmploi;
use App\Models\SousCategorie;
use App\Services\CandidatureService;
use Illuminate\Http\Request;

class CandidatureController extends Controller
{
    // Injecter le service CandidatureService dans le constructeur du contrôleur
    protected $candidatureService;

    public function __construct(CandidatureService $candidatureService)
    {
        $this->candidatureService = $candidatureService;
    }

    // Utiliser le service CandidatureService dans les méthodes du contrôleur

    // Afficher la liste des candidatures
    public function index()
    {
        // Récupérer toutes les candidatures avec le service CandidatureService
        $candidatures = $this->candidatureService->getAll();

        // Retourner la vue index avec les candidatures
        return view('layouts.candidatures.index', compact('candidatures'));
    }

    // Afficher le formulaire de création d'une candidature
    public function create(Request $req)
    {

        $usercourant = session()->get('usercourant');
        $offrecourante = $req->session()->get('offrecourante');
        if ($usercourant->id == $offrecourante->User->id || $usercourant->Candidatures()->where('offre_emploi_id', $offrecourante->id)->exists()) {
            $offreEmploi = OffreEmploi::findOrFail(session()->get('offrecourante')->id);
            return redirect()->route('offre_emplois.show', $offreEmploi->id);
            if (session()->get('usercourant')->id == session()->get('offrecourante')->User->id) {

                $offreEmploi = OffreEmploi::findOrFail(session()->get('offrecourante')->id);
                return view('layouts.offre_emplois.show', compact('offreEmploi'));
            }
        }
        // Récupérer les offres d'emploi et les statuts de candidature avec le service CandidatureService
        $offre_emploi = $req->session()->get('offrecourante');
        $usercourant = $req->session()->get('usercourant');
        // Retourner la vue create avec les offres et les statuts
        return view('layouts.candidatures.create', compact('offre_emploi', 'usercourant'));
    }


    // Enregistrer une nouvelle candidature dans la base de données
    public function store(Request $request)
    {

        // Utiliser le service CandidatureService pour créer une candidature
        $candidature = $this->candidatureService->storeCandidature($request);

        // Rediriger vers la vue de la candidature avec un message de succès
        return redirect()->route('candidature.show', $candidature->id)->with('success', 'Candidature créée avec succès.');
    }
    public function status(string $id)
    {
        // Récupérer la candidature avec le service CandidatureService
        $candidature = $this->candidatureService->getCandidature($id);
        $user = session()->get('usercourant');
        // Retourner la vue show avec la candidature
        return view('layouts.candidatures.status', compact('candidature', 'user'));
    }

    // Afficher une candidature spécifique
    public function show(string $id)
    {

        // Récupérer la candidature avec le service CandidatureService
        $candidature = $this->candidatureService->getCandidature($id);

        // Retourner la vue show avec la candidature
        return view('layouts.candidatures.show', compact('candidature'));
    }

    // Afficher le formulaire de modification d'une candidature
    public function edit(string $id)
    {

        // Récupérer la candidature, les offres d'emploi et les statuts de candidature avec le service CandidatureService
        $candidature = $this->candidatureService->getCandidature($id);

        $user = session()->get('usercourant');
        // Retourner la vue edit avec la candidature, les offres et les statuts
        return view('layouts.candidatures.edit', compact('candidature', 'user'));
    }

    // Mettre à jour une candidature dans la base de données
    public function update(Request $request, string $id)
    {
        // Utiliser le service CandidatureService pour mettre à jour une candidature
        $candidature = $this->candidatureService->updateCandidature($request, $id);

        // Rediriger vers la vue de la candidature avec un message de succès
        return redirect()->route('candidature.show', $candidature)->with('success', 'Candidature modifiée avec succès.');
    }

    // Supprimer une candidature de la base de données
    public function destroy(string $id)
    {

        // Utiliser le service CandidatureService pour supprimer une candidature
        $this->candidatureService->destroyCandidature($id);

        // Rediriger vers la liste des candidatures avec un message de succès
        return redirect()->route('user.offreusershow', $id);
    }

    // Rechercher des candidatures à partir d'un mot-clé
    public function search($keyword)
    {
        // Utiliser le service CandidatureService pour rechercher des candidatures
        $candidatures = $this->candidatureService->searchCandidatures($keyword);

        // Retourner la vue index avec les candidatures trouvées
        return view('layouts.candidatures.index', compact('candidatures'));
    }
}
