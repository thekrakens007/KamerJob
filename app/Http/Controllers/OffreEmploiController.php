<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\CategorieEmploi;
use App\Models\Competence;
use App\Models\Entreprise;
use App\Models\Localite;
use App\Models\Message;
use App\Models\OffreEmploi;
use App\Models\Region;
use App\Models\SousCategorie;
use App\Services\OffreEmploiService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class OffreEmploiController extends Controller
{
    // L'instance du service
    protected $offreEmploiService;

    // Le constructeur du contrôleur
    public function __construct(OffreEmploiService $offreEmploiService)
    {
        // Injecter le service dans le contrôleur
        $this->offreEmploiService = $offreEmploiService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $messages = Message::all();
        $competences = Competence::paginate(5);
        $competences = Competence::all();
        $localites = Localite::all();
        $sousCategories = SousCategorie::all();
        $offreRecentes = OffreEmploi::OrderBy('date_publication', 'desc')->paginate('8');
        $categories = Categorie::paginate('10');
        $regions = Region::all();
        $search = $request->input('search');
        if ($search) {
            $offreEmplois = OffreEmploi::where('titre', 'LIKE', '%' . $search . '%')
                ->orWhere('localite_id', 'LIKE', '%' . $search . '%')
                ->orWhere('souscategorie_id', 'LIKE', '%' . $search . '%')
                ->paginate(5);
        } else {
            $offreEmplois = OffreEmploi::orderBy("titre", "asc")->paginate(20);
        }
        return view('layouts.offre_emplois.index', compact('offreEmplois', 'categories', 'sousCategories', 'offreRecentes', 'messages', 'competences', 'regions', 'localites'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {


        $competences = Competence::all();
        $categories = Categorie::all();
        $localites = Localite::all();
        $usercourant = session()->get('usercourant');

        return view('layouts.offre_emplois.create', compact('competences', 'usercourant', 'localites', 'categories'));
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {


        // Appeler la méthode storeOffre du service
        $offreEmploi = $this->offreEmploiService->storeOffre($request);



        return redirect()->route('offre_emplois.index')->with('success', 'Offre emploi creee avec succes.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $req, string $id)
    {
        //
        $offreEmploi = OffreEmploi::findOrFail($id);
        session()->put('offrecourante', $offreEmploi);
        $user = session()->get('usercourant');
        $messages = Message::all();
        session()->put('offrecourante', $offreEmploi);
        return view('layouts.offre_emplois.show', compact('offreEmploi', 'user', 'messages'));
    }
    public function offrecat($id)
    {
                $competences = Competence::all();

        $messages = Message::all();
        $regions = Region::all();
        $categorie = Categorie::findorFail($id);
        $competences = Competence::all();
        $localites = Localite::all();
        // On suppose que vous avez déjà une connexion à la base de données et que vous avez récupéré l'objet $categorie
        $offreEmplois = array(); // Un tableau vide pour stocker les offres d'emploi
        foreach ($categorie->souscategories as $souscategorie) { // On parcourt les sous-catégories de la catégorie
            foreach ($souscategorie->offreEmplois as $offreEmploi) { // On parcourt les offres d'emploi de la sous-catégorie
                if (!in_array($offreEmploi, $offreEmplois)) { // On vérifie si l'offre d'emploi n'est pas déjà dans le tableau
                    $offreEmplois[] = $offreEmploi; // On ajoute l'offre d'emploi au tableau
                }
            }
        }
        $competences = Competence::all();

        // On crée une collection à partir du tableau
        $offreEmplois = collect($offreEmplois);

        // On convertit la collection en un objet LengthAwarePaginator
        $pagination = 10; // Le nombre d'éléments par page
        $currentPage = request()->get('page', 1); // Le numéro de la page courante
        $offreEmplois = new LengthAwarePaginator(
            $offreEmplois->forPage($currentPage, $pagination), // Les éléments pour la page courante
            $offreEmplois->count(), // Le nombre total d'éléments
            $pagination, // Le nombre d'éléments par page
            $currentPage, // Le numéro de la page courante
            ['path' => request()->url(), 'query' => request()->query()] // Les paramètres pour générer les liens de pagination
        );
        $sousCategories = SousCategorie::all();
        $offreRecentes = OffreEmploi::OrderBy("date_publication", "asc")->paginate('6');
        $categories = Categorie::paginate('6');
        return view('layouts.offre_emplois.index', compact('offreEmplois', 'categories', 'sousCategories', 'offreRecentes', 'messages', 'competences', 'regions', 'localites'));
    }

    
    public function offrecatuser($id)
    {
        $messages = Message::all();
        $categorie = Categorie::findorFail($id);
        // On suppose que vous avez déjà une connexion à la base de données et que vous avez récupéré l'objet $categorie
        $offreEmplois = array(); // Un tableau vide pour stocker les offres d'emploi
        foreach ($categorie->souscategories as $souscategorie) { // On parcourt les sous-catégories de la catégorie
            foreach ($souscategorie->offreEmplois->where('user_id', session()->get('usercourant')->id) as $offreEmploi) { // On parcourt les offres d'emploi de la sous-catégorie
                if (!in_array($offreEmploi, $offreEmplois)) { // On vérifie si l'offre d'emploi n'est pas déjà dans le tableau
                    $offreEmplois[] = $offreEmploi; // On ajoute l'offre d'emploi au tableau
                }
            }
        }
        

        // On crée une collection à partir du tableau
        $offreEmplois = collect($offreEmplois);

        // On convertit la collection en un objet LengthAwarePaginator
        $pagination = 10; // Le nombre d'éléments par page
        $currentPage = request()->get('page', 1); // Le numéro de la page courante
        $offreEmplois = new LengthAwarePaginator(
            $offreEmplois->forPage($currentPage, $pagination), // Les éléments pour la page courante
            $offreEmplois->count(), // Le nombre total d'éléments
            $pagination, // Le nombre d'éléments par page
            $currentPage, // Le numéro de la page courante
            ['path' => request()->url(), 'query' => request()->query()] // Les paramètres pour générer les liens de pagination
        );
        $sousCategories = SousCategorie::all();
        $competences = Competence::all();
        $offreRecentes = OffreEmploi::OrderBy("date_publication", "asc")->paginate('6');
        $categories = Categorie::paginate('6');
        return view('layouts.offreuser', compact('offreEmplois','competences', 'categories', 'sousCategories', 'offreRecentes', 'messages'));
    }

    public function souscat($id)
    {
        $messages = Message::all();
        $regions = Region::all();
        $competences = Competence::all();
        $localites = Localite::all();
        $souscategorie = SousCategorie::findorFail($id);
        // On suppose que vous avez déjà une connexion à la base de données et que vous avez récupéré l'objet $categorie
        $offreEmplois = array(); // Un tableau vide pour stocker les offres d'emploi
        foreach ($souscategorie->offreEmplois as $offreEmploi) { // On parcourt les offres d'emploi de la sous-catégorie
            if (!in_array($offreEmploi, $offreEmplois)) { // On vérifie si l'offre d'emploi n'est pas déjà dans le tableau
                $offreEmplois[] = $offreEmploi; // On ajoute l'offre d'emploi au tableau
            }
        }
        // On crée une collection à partir du tableau
        $offreEmplois = collect($offreEmplois);

        // On convertit la collection en un objet LengthAwarePaginator
        $pagination = 10; // Le nombre d'éléments par page
        $currentPage = request()->get('page', 1); // Le numéro de la page courante
        $offreEmplois = new LengthAwarePaginator(
            $offreEmplois->forPage($currentPage, $pagination), // Les éléments pour la page courante
            $offreEmplois->count(), // Le nombre total d'éléments
            $pagination, // Le nombre d'éléments par page
            $currentPage, // Le numéro de la page courante
            ['path' => request()->url(), 'query' => request()->query()] // Les paramètres pour générer les liens de pagination
        );
        $sousCategories = SousCategorie::all();
        $offreRecentes = OffreEmploi::OrderBy("date_publication", "asc")->paginate('6');
        $categories = Categorie::paginate('6');
        return view('layouts.offre_emplois.index', compact('offreEmplois', 'categories', 'sousCategories', 'offreRecentes', 'messages', 'competences', 'regions', 'localites'));
    }

    public function souscatuser($id)
    {
        $messages = Message::all();
        $regions = Region::all();
        $competences = Competence::all();
        $localites = Localite::all();
        $souscategorie = SousCategorie::findorFail($id);
        // On suppose que vous avez déjà une connexion à la base de données et que vous avez récupéré l'objet $categorie
        $offreEmplois = array(); // Un tableau vide pour stocker les offres d'emploi
        foreach ($souscategorie->offreEmplois as $offreEmploi) { // On parcourt les offres d'emploi de la sous-catégorie
            if (!in_array($offreEmploi, $offreEmplois)) { // On vérifie si l'offre d'emploi n'est pas déjà dans le tableau
                $offreEmplois[] = $offreEmploi; // On ajoute l'offre d'emploi au tableau
            }
        }
        // On crée une collection à partir du tableau
        $offreEmplois = collect($offreEmplois);

        // On convertit la collection en un objet LengthAwarePaginator
        $pagination = 10; // Le nombre d'éléments par page
        $currentPage = request()->get('page', 1); // Le numéro de la page courante
        $offreEmplois = new LengthAwarePaginator(
            $offreEmplois->forPage($currentPage, $pagination), // Les éléments pour la page courante
            $offreEmplois->count(), // Le nombre total d'éléments
            $pagination, // Le nombre d'éléments par page
            $currentPage, // Le numéro de la page courante
            ['path' => request()->url(), 'query' => request()->query()] // Les paramètres pour générer les liens de pagination
        );
        $sousCategories = SousCategorie::all();
        $offreRecentes = OffreEmploi::OrderBy("date_publication", "asc")->paginate('6');
        $categories = Categorie::paginate('6');
        return view('layouts.offreuser', compact('offreEmplois', 'categories', 'sousCategories', 'offreRecentes', 'messages', 'competences', 'regions', 'localites'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //

        $offreEmploi = OffreEmploi::findOrFail($id);
        $competences = Competence::all();
        $sous_categories = SousCategorie::all();
        $categories = Categorie::all();
        $localites = Localite::all();
        $usercourant = session()->get('usercourant');
        $old_categorie = old('categorie', $offreEmploi->categorie_id);
        $old_sous_categorie = old('sous_categorie', $offreEmploi->sous_categorie_id);
        $old_competences = old('competences', $offreEmploi->competences->pluck('id')->toArray());
        $usercourant = session()->get('usercourant');
        //

        return view('layouts.offre_emplois.edit', compact('offreEmploi', 'competences', 'old_competences', 'categories', 'usercourant', 'localites', 'old_categorie', 'sous_categories', 'old_sous_categorie'));

        //


    }
    public function competence(string $id)
    {
        $messages = Message::all();
        $competences = Competence::all();
        $regions = Region::all();
        $localites = Localite::all();
        $competence = Competence::findorFail($id);
        // On suppose que vous avez déjà une connexion à la base de données et que vous avez récupéré l'objet $categorie
        $offreEmplois = array(); // Un tableau vide pour stocker les offres d'emploi
        foreach ($competence->offreEmplois as $offreEmploi) { // On parcourt les offres d'emploi de la sous-catégorie
            if (!in_array($offreEmploi, $offreEmplois)) { // On vérifie si l'offre d'emploi n'est pas déjà dans le tableau
                $offreEmplois[] = $offreEmploi; // On ajoute l'offre d'emploi au tableau
            }
        }
        // On crée une collection à partir du tableau
        $offreEmplois = collect($offreEmplois);

        // On convertit la collection en un objet LengthAwarePaginator
        $pagination = 10; // Le nombre d'éléments par page
        $currentPage = request()->get('page', 1); // Le numéro de la page courante
        $offreEmplois = new LengthAwarePaginator(
            $offreEmplois->forPage($currentPage, $pagination), // Les éléments pour la page courante
            $offreEmplois->count(), // Le nombre total d'éléments
            $pagination, // Le nombre d'éléments par page
            $currentPage, // Le numéro de la page courante
            ['path' => request()->url(), 'query' => request()->query()] // Les paramètres pour générer les liens de pagination
        );
        $sousCategories = SousCategorie::all();
        $offreRecentes = OffreEmploi::OrderBy("date_publication", "asc")->paginate('6');
        $categories = Categorie::paginate('6');

        return view('layouts.offre_emplois.index', compact('offreEmplois', 'categories', 'sousCategories', 'offreRecentes', 'messages', 'competences', 'regions', 'localites'));
    }
    public function region(string $id)
    {
        $messages = Message::all();
        $regions = Region::all();
        $competences = Competence::all();
        $localites = Localite::all();
        $region = Region::findorFail($id);
        // On suppose que vous avez déjà une connexion à la base de données et que vous avez récupéré l'objet $categorie
        $offreEmplois = array(); // Un tableau vide pour stocker les offres d'emploi
        foreach ($region->localites as $localite) { // On parcourt les sous-catégories de la catégorie
            foreach ($localite->offreEmplois as $offreEmploi) { // On parcourt les offres d'emploi de la sous-catégorie
                if (!in_array($offreEmploi, $offreEmplois)) { // On vérifie si l'offre d'emploi n'est pas déjà dans le tableau
                    $offreEmplois[] = $offreEmploi; // On ajoute l'offre d'emploi au tableau
                }
            }
        }
        // On crée une collection à partir du tableau
        $offreEmplois = collect($offreEmplois);

        // On convertit la collection en un objet LengthAwarePaginator
        $pagination = 10; // Le nombre d'éléments par page
        $currentPage = request()->get('page', 1); // Le numéro de la page courante
        $offreEmplois = new LengthAwarePaginator(
            $offreEmplois->forPage($currentPage, $pagination), // Les éléments pour la page courante
            $offreEmplois->count(), // Le nombre total d'éléments
            $pagination, // Le nombre d'éléments par page
            $currentPage, // Le numéro de la page courante
            ['path' => request()->url(), 'query' => request()->query()] // Les paramètres pour générer les liens de pagination
        );
        $sousCategories = SousCategorie::all();
        $offreRecentes = OffreEmploi::OrderBy("date_publication", "asc")->paginate('6');
        $categories = Categorie::paginate('6');

        return view('layouts.offre_emplois.index', compact('offreEmplois', 'categories', 'sousCategories', 'offreRecentes', 'messages', 'competences', 'regions', 'localites'));
    }

    public function localite(string $id)
    {
        $messages = Message::all();
        $regions = Region::all();
        $competences = Competence::all();
        $localites = Localite::all();
        $localite = Region::findorFail($id);
        // On suppose que vous avez déjà une connexion à la base de données et que vous avez récupéré l'objet $categorie
        $offreEmplois = array(); // Un tableau vide pour stocker les offres d'emploi
        foreach ($localite->offreEmplois as $offreEmploi) { // On parcourt les offres d'emploi de la sous-catégorie
            if (!in_array($offreEmploi, $offreEmplois)) { // On vérifie si l'offre d'emploi n'est pas déjà dans le tableau
                $offreEmplois[] = $offreEmploi; // On ajoute l'offre d'emploi au tableau
            }
        }
        // On crée une collection à partir du tableau
        $offreEmplois = collect($offreEmplois);

        // On convertit la collection en un objet LengthAwarePaginator
        $pagination = 10; // Le nombre d'éléments par page
        $currentPage = request()->get('page', 1); // Le numéro de la page courante
        $offreEmplois = new LengthAwarePaginator(
            $offreEmplois->forPage($currentPage, $pagination), // Les éléments pour la page courante
            $offreEmplois->count(), // Le nombre total d'éléments
            $pagination, // Le nombre d'éléments par page
            $currentPage, // Le numéro de la page courante
            ['path' => request()->url(), 'query' => request()->query()] // Les paramètres pour générer les liens de pagination
        );
        $sousCategories = SousCategorie::all();
        $offreRecentes = OffreEmploi::OrderBy("date_publication", "asc")->paginate('6');
        $categories = Categorie::paginate('6');

        return view('layouts.offre_emplois.index', compact('offreEmplois', 'categories', 'sousCategories', 'offreRecentes', 'messages', 'competences', 'regions', 'localites'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Appeler la méthode updateOffre du service
        $offreEmploi = $this->offreEmploiService->updateOffre($request, $id);

        return redirect()->route('layouts.offre_emplois.index')->with('success', 'Offre emploi updated successfully.');
    }
    public function destroy(string $id)
    {
        // Appeler la méthode destroy du service
        $this->offreEmploiService->destroy($id);

        return redirect()->route('user.offreuser')->with('success', 'deleted successfully.');
    }

    public function search($keyword)
    {
        // Appeler la méthode search du service
        $offreEmplois = $this->offreEmploiService->search($keyword);

        return view('layouts.offre_emplois.index', compact('offreEmplois'));
    }
}
