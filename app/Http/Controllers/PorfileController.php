<?php

namespace App\Http\Controllers;

use App\Models\Porfile;
use App\Http\Requests\StorePorfileRequest;
use App\Http\Requests\UpdatePorfileRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\User;
use App\Http\Requests\ProfileUpdateRequest;



class PorfileController extends Controller
{
    /**
     * Summary of compteur
     * @var int
     */
    public static int $compteur = 0;
    /**
     * Display the user's profile form.
     */
    public function index(Request $request)
    {
        //
          // $user= $request->session()->get('usercourant');
          $user = Auth::user();
            $profile = $request->route('profile');
         return redirect()->route('dashboard');


    }

     public function create_profil(Request $request){

//        $user = $request->session()->get('usercourant');
        $user = Auth::user();

        return view('profil_users.edit_profil', compact('user'));

     }

     public function update_profil(Request $request){
        $profile = Porfile::find($request->route('profile_id'));
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'sexe' => 'required',
            'pseudo' => 'required',
            'phone' => ['required', 'regex:/^\d{9}$/'],

        ]);
        $profile->first_name = $request->first_name;
        $profile->last_name = $request->last_name;
        $profile->phone = $request->phone;
        $profile->dateNaissance = $request->date;
        $profile->sexe = $request->sexe;
        $profile->pseudo = $request->pseudo;
        
        if ($request->hasFile('image')) {
            // supprimer l'ancienne image si elle existe

            if (Auth::user()->profile->image) {
                File::delete(public_path('images_profil/' . Auth::user()->profile->image));
            }

            $file = $request->file('image');

            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images_profil'), $filename);

            // Assigner le chemin du fichier à la propriété cv
            $profile->image = $filename;
        }

        $profile->save();
        $user = User::find($profile->user_id);
        return redirect()->route('dashboard');


     }

     public function store(Request $request){


        $user_id = $request->route('user_id');
        $user = User::find($user_id);
        $profile = new Porfile();
        $profile->first_name = $user->name;
        $profile->last_name = $user->name;
        $profile->user_id = $user_id;
        $profile->sexe = 'M';
        $profile->image = 'profil_homme.png';

        $profiles = Porfile::where('pseudo', $user->email)->get();
        if(!$profiles){

            $profile->pseudo = $user->email;

        $profile->save();
        return redirect()->route('dashboard');
    }else{
            self::$compteur++;
            $profile->pseudo = $user->email.self::$compteur;
            $profile->save();
            return redirect()->route('dashboard');

        }
    }
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    public function image_edit(){
        return view('profil_users.choose_image');
    }

    public function image_update(Request $request){
        $user = Auth::user();
        if ($request->hasFile('image')) {
            // supprimer l'ancienne image si elle existe

            if ($user->profile->image) {
                File::delete(public_path('images_profil/' . $user->profile->image));
            }

            $file = $request->file('image');

            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images_profil'), $filename);

            // Assigner le chemin du fichier à la propriété cv
            $user->profile->image = $filename;
        }
        $user->profile->save();
        return redirect()->route('dashboard');
    }
}
