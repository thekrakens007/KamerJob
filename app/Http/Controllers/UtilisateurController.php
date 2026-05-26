<?php

namespace App\Http\Controllers;

use App\Models\TypeUtilisateur;
use App\Models\Utilisateur;
use App\Services\utilisateurService;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use function PHPSTORM_META\type;

class UtilisateurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $utilisateurService;

    public function __construct(utilisateurService $utilisateurService)
    {
        $this->utilisateurService = $utilisateurService;
    }
    public function index()
    {
        //


        $utilisateurs = Utilisateur::paginate(7);

        return view('utilisateur.index', compact('utilisateurs'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('utilisateur.create');

    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try{ //
            $this->utilisateurService->store($request);
            return redirect()->route('utilisateur.index');
           }catch (ModelNotFoundException $e) {

            return view('errors.404', compact('id')); // Passe la variable $id à la vue d'erreur 404

           }
    }

}
