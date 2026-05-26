<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\OffreEmploi;
use App\Models\SousCategorie;
use App\Models\User;
use App\Services\CandidatureService;
use App\Services\OffreEmploiService;
use App\Services\PorfileService;
use Illuminate\Contracts\Cache\Store;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class UserController extends Controller
{



    // L'instance du service
    protected $offreEmploiService;
    protected $candidatureService;

    // Le constructeur du contrôleur
    public function __construct(OffreEmploiService $offreEmploiService, CandidatureService $candidatureService)
    {
        // Injecter le service dans le contrôleur
        $this->offreEmploiService = $offreEmploiService;
        $this->candidatureService = $candidatureService;
    }

    public function candidatureuser()
    {
        $candidatures = User::findOrFail(session()->get('usercourant')->id)->Candidatures;
        return view('layouts.candidatureuser', compact('candidatures'));
    }
    /*
      public function index (Request $request){
        if($request->has('store')){
              // Appeler la méthode storeOffre du service
          $this->offreEmploiService->storeOffre($request);

          return redirect()->route('user.index')->with('success', 'Offre emploi creee avec succes.');

        }
          return view('dashboard');
      }
 */
    public function offreusershow(Request $req, string $id)
    {
        //
        $offreEmploi = OffreEmploi::findOrFail($id);
        $req->session()->put('offrecourante', $offreEmploi);
        return view('layouts.offreusershow', compact('offreEmploi'));
    }
    /**
     * Display a listing of the resource.
     */
    public function offreuser(Request $request)
    {
        //
        $sousCategories = SousCategorie::all();
        $categories = Categorie::paginate(10);
        $offreEmplois = User::findOrFail(session()->get('usercourant')->id)->OffreEmplois;
        $offreRecentes = $offreEmplois->sortByDesc('date_publication');


        return view('layouts.offreuser', compact('offreEmplois','categories','sousCategories','offreRecentes'));
    }

    public function search(Request $request)
    {
        $sousCategories = SousCategorie::all();
        $categories = Categorie::paginate(10);

        $offreEmplois = User::findOrFail(session()->get('usercourant')->id)->OffreEmplois;

        $offreRecentes = $offreEmplois->sortByDesc('date_publication');

        $search = $request->input('search');
        if ($search) {
            $offreEmplois = User::findOrFail(session()->get('usercourant')->id)
                    ->OffreEmplois()
                    ->where('titre', 'LIKE', '%' . $search . '%')
                    ->paginate('4');
        }

        return view('layouts.offreuser', compact('offreEmplois', 'categories', 'sousCategories', 'offreRecentes'));
    }

    public function offreuserstore(Request $request)
    {


        // Appeler la méthode storeOffre du service
        $this->offreEmploiService->storeOffre($request);

        return redirect()->route('user.offreuser')->with('success', 'Offre emploi creee avec succes.');
    }
    public function offreuserupdate(Request $request, string $id)
    {
        // Appeler la méthode updateOffre du service
        $this->offreEmploiService->updateOffre($request, $id);

        return redirect()->route('user.offreuser')->with('success', 'Offre emploi creee avec succes.');
    }
}
