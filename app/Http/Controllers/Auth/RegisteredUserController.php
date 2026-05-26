<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    // public function store(Request $request): RedirectResponse
    // {
    //     $request->validate([
    //         'name' => ['required', 'string', 'max:255'],
    //         'email' => ['required', 'string', 'email', 'max:255', 'unique:' . User::class],
    //         'password' => ['required', 'confirmed', Rules\Password::defaults()],
    //     ]);

    //     $user = User::create([
    //         'name' => $request->name,
    //         'email' => $request->email,
    //         'is_active' => true,
    //         'password' => Hash::make($request->password),
    //     ]);
    //     $request->session()->put('usercourant', $user);
    //     event(new Registered($user));

    //     if ($user->hasVerifiedEmail()) {
    //         return redirect(RouteServiceProvider::HOME);
    //     }

    //     $user->sendEmailVerificationNotification();

    //     return redirect()->route('verification.notice');
    // }



    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Vérifier si le nom d'utilisateur ou l'e-mail existent déjà
        $existingUser = User::where('name', $request->name)
            ->first();

        if ($existingUser) {
            // Afficher un message d'erreur dans une boîte de dialogue
            return redirect()->back()->withInput()->withErrors([
                'message' => 'username deja utilise'
            ]);
        }

        $users = User::where('email', $request->email)->first();
        if (!$users) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);


            event(new Registered($user));

            if (config('auth.providers.users.require_email_verification') && !$user->hasVerifiedEmail()) {
                $user->sendEmailVerificationNotification();
                Session::flash('verification-notice', true);
                return Redirect::route('verification.notice');
            }

            Session::put('usercourant', $user);

        return redirect()->route('new.profil', ['user_id' => $user->id]);
    }
}


}
