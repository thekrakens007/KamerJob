<?php

namespace App\Services;


use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class utilisateurService
{
    // Le constructeur du service
    public function __construct()
    {
        // Ici vous pouvez injecter les dépendances dont le service a besoin
    }
    public function store(Request $request)
    {

        $request->validate(['email' => 'require',
                            'mot_de_passe' => 'require'
                           ]);
        $utilisateur = new Utilisateur();
        $utilisateur->email = $request->input('email');
        $utilisateur->mot_de_passe = Hash::make($request->input('mot_de_passe'));
        $utilisateur->save();
        return $utilisateur;
    }

}
