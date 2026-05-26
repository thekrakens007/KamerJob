<?php

use App\Http\Controllers\AcceuilController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CandidatureController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\CompetenceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\offrecat;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\NotificationController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

use App\Http\Controllers\OffreEmploiController;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\PorfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Auth::routes(['verify' => true]);


// Route::get('/email/verify', function () {
//     return view('auth.verify-email');
// })->middleware('auth')->name('verification.notice');


// Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
//     $request->fulfill();

//     return redirect('/home');
// })->middleware(['auth', 'signed'])->name('verification.verify');




// Route::post('/email/verification-notification', function (Request $request) {
//     $request->user()->sendEmailVerificationNotification();

//     return back()->with('message', 'Verification link sent!');
// })->middleware(['auth', 'throttle:6,1'])->name('verification.send');


// Route::get('/profile', function () {
//     // Only verified users may access this route...
// })->middleware(['auth', 'verified']);


Route::get('/competences/{id}', [CompetenceController::class, 'getCompetences']);
// Dans web.php
Route::get('/sous_categories_et_competences/{categorie_id}', [CategorieController::class, 'getSousCategoriesEtCompetences']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    Route::get('/store_profil/{user}', [PorfileController::class, 'create_profil'])->name('edit.profile');
    Route::post('/update_profil/{profile_id}', [PorfileController::class, 'update_profil'])->name('update.profil');
    Route::get('/ajouter', [CompetenceController::class, 'choisir_competence'])->name('competence.add');

    Route::post('/ajouter/store', [CompetenceController::class, 'stocker_competence'])->name('competence.store');

    Route::delete('/destroy{id}', [CompetenceController::class, 'destroy'])->name('competence.destroy');
    Route::get('/experience/edit/{experience}', [ExperienceController::class, 'edit'])->name('experience.edit');

    Route::post('/experience/update/{id}', [ExperienceController::class, 'update'])->name('experience.update');

    Route::delete('/experience/delete/{experience}', [ExperienceController::class, 'destroy'])->name('experience.destroy');

    Route::get('/experience/add', [ExperienceController::class, 'create'])->name('experience.add');

    Route::post('/experience/store', [ExperienceController::class, 'store'])->name('experience.store');

    Route::get('/image/edit/', [PorfileController::class, 'image_edit'])->name('image.edit');

    Route::post('/image/update/', [PorfileController::class, 'image_update'])->name('image.update');
});


require __DIR__ . '/auth.php';



Route::get('/', [AcceuilController::class, 'index'])->name('acceuil');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');




Route::get('/blog-single', function () {
    return view('layouts.offre_emplois.show');
});
//routes pour le template
// Route::get('/services', function () {
//     return view('layouts.services');
// });
//categories
Route::get('/services', [CategorieController::class, 'index'])->name('layouts.services');

Route::get('/portfolio', function () {
    return view('layouts.portfolio');
});

Route::get('/offre-emploi-details', function () {
    return view('layouts.offre_emplois.show');
});

Route::get('/pricing', function () {
    return view('layouts.pricing');
});

Route::get('/blog', function () {
    return view('layouts.blog');
});

Route::get('/blog-single', function () {
    return view('layouts.blog-single');
});


Route::prefix('offre-emplois')->name("offre_emplois.")->group(function () {
    Route::get('/create', [OffreEmploiController::class, 'create'])->name('create');

    Route::get('/create', [OffreEmploiController::class, 'create'])->name('create');

    Route::get('/localites/{id}', [OffreEmploiController::class, 'localite'])->name('localite');

    Route::get('/regions/{id}', [OffreEmploiController::class, 'region'])->name('region');


    // Afficher les détails d'une offre d'emploi
    Route::get('/{id}', [OffreEmploiController::class, 'show'])->name('show');

    // Afficher la liste des offres d'emploi
    Route::get('/', [OffreEmploiController::class, 'index'])->name('index');


    // Enregistrer une nouvelle offre d'emploi
    Route::post('/store', [OffreEmploiController::class, 'store'])->name('store');
    Route::get('/competences/{id}', [OffreEmploiController::class, 'competence'])->name('competence');


    Route::get('/offrecatuser/{id}', [OffreEmploiController::class, 'offrecatuser'])->name('offrecatuser');

    Route::get('/souscatuser/{id}', [OffreEmploiController::class, 'souscatuser'])->name('souscatuser');

    // Afficher le formulaire de modification d'une offre d'emploi
    Route::get('/{id}/edit', [OffreEmploiController::class, 'edit'])->name('edit');

    // Mettre à jour une offre d'emploi existante
    Route::post('/{id}', [OffreEmploiController::class, 'update'])->name('update');


    Route::get('/offrecat/{id}', [OffreEmploiController::class, 'offrecat'])->name('offrecat');

    Route::get('/souscat/{id}', [OffreEmploiController::class, 'souscat'])->name('souscat');

    // Afficher le formulaire de création d'une offre d'emploi


    // Supprimer une offre d'emploi existante
    Route::delete('/{id}', [OffreEmploiController::class, 'destroy'])->name('destroy');

    // Rechercher des offres d'emploi par mot-clé
    Route::get('/search/{keyword}', [OffreEmploiController::class, 'search'])->name('search');
});


Route::get('/contact', function () {
    return view('layouts.contact');
});
//About routes
Route::get('/team', function () {
    return view('layouts.team');
});
Route::get('/about', function () {
    return view('layouts.about');
});
Route::get('/testimonials', function () {
    return view('layouts.testimonials');
});
Route::prefix('messages')->name("messages.")->middleware('auth')->group(function () {
    // Display a listing of the resource
    Route::get('/index', [MessageController::class, 'index'])->name('index');

    // Show the form for creating a new resource
    Route::get('/create', [MessageController::class, 'create'])->name('create');

    // Store a newly created resource in storage
    Route::post('/store', [MessageController::class, 'store'])->name('store');

    // Display the specified resource
    Route::get('show/{id}', [MessageController::class, 'show'])->name('show');

    // Show the form for editing the specified resource
    Route::get('/{id}/edit', [MessageController::class, 'edit'])->name('edit');

    // Update the specified resource in storage
    Route::put('update/{id}', [MessageController::class, 'update'])->name('update');

    // Remove the specified resource from storage
    Route::delete('destroy/{id}', [MessageController::class, 'destroy'])->name('destroy');

    // Search for statut_candidature by name
    Route::get('/search', [MessageController::class, 'search'])->name('search');

    // Search for statut_candidature by id
    Route::get('/searchById', [MessageController::class, 'searchById'])->name('searchById');
});

Route::prefix('user')->name("user.")->group(
    function () {

        Route::get('/searchtype', [UserController::class, 'rechercheType'])->name('chercher');
        Route::get('/candidatureuser', [UserController::class, 'candidatureuser'])->name('candidatureuser');

        Route::get('/offreusershow/{id}', [UserController::class, 'offreusershow'])->name('offreusershow');

        Route::post('{id}/offreuserupdate', [UserController::class, 'offreuserupdate'])->name('offreuserupdate');

        Route::get('/offreuser', [UserController::class, 'offreuser'])->name('offreuser');

        Route::get('/usersearchoffre', [UserController::class, 'search'])->name('usersearchoffre');

        Route::post('/offreuserstore', [UserController::class, 'offreuserstore'])->name('offreuserstore');


        Route::post('/store', [UserController::class, 'store'])->name('store');


        Route::get('/create', [UserController::class, 'create'])->name('create');

        Route::get('/show/{id}', [UserController::class, 'presenter'])->name('show');

        Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit');

        Route::put('/update/{id}', [UserController::class, 'update'])->name('update');

        Route::delete('/destroy/{id}', [UserController::class, 'destroy'])->name('destroy');
    }
);
Route::prefix('candidature')->name("candidature.")->middleware('auth')->group(function () {


    Route::get('/index', [CandidatureController::class, 'index'])->name('index');
    Route::get('status/{id}', [CandidatureController::class, 'status'])->name('status');

    Route::get('show/{id}', [CandidatureController::class, 'show'])->name('show');

    Route::get('/create', [CandidatureController::class, 'create'])->name('create');

    Route::get('/{id}/edit', [CandidatureController::class, 'edit'])->name('edit');

    Route::get('/create2', [CandidatureController::class, 'create2'])->name('create2');

    Route::post('store/', [CandidatureController::class, 'store'])->name('store');


    Route::post('update/{id}', [CandidatureController::class, 'update'])->name('update');
    Route::delete('delete/{id}', [CandidatureController::class, 'destroy'])->name('destroy');


    Route::get('/search', [CandidatureController::class, 'search'])->name('search');
});
Route::get('/sous_categories/{id}', [CategorieController::class, 'getSousCategories']);



// route pour les vue de l'admin
Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {

    Route::get('/', [AdminController::class, 'index'])->name('index');

    Route::get('/404', [AdminController::class, 'Error404'])->name('error404');

    Route::get('/blank', [AdminController::class, 'blank'])->name('blank');

    Route::get('/buttons', [AdminController::class, 'buttons'])->name('buttons');

    Route::get('/cards', [AdminController::class, 'cards'])->name('cards');

    Route::get('/charts', [AdminController::class, 'charts'])->name('charts');

    Route::get('/forgot', [AdminController::class, 'forgot_Password'])->name('forgot');

    Route::get('/login', [AdminController::class, 'loginAdmin'])->name('login');

    Route::get('/register', [AdminController::class, 'register'])->name('register');

    Route::get('/tables', [AdminController::class, 'tables'])->name('tables');

    Route::get('/utilities_animation', [AdminController::class, 'utilities_animation'])->name('utilities.animation');

    Route::get('/utilities_border', [AdminController::class, 'utilities_border'])->name('utilities.border');

    Route::get('/utilities_color', [AdminController::class, 'utilities_color'])->name('utilities.color');

    Route::get('/utilities_other', [AdminController::class, 'utilities_other'])->name('utilities.other');
});
//ccompetences

Route::get('/dashboardcomp', [CompetenceController::class, 'index'])->name('dashboardcomp');
Route::post('/competences', [CompetenceController::class, 'stocker_competence'])->name('competences.store');

Route::get('/new_profil/{user_id}', [PorfileController::class, 'store'])->name('new.profil');

Route::get('/profile/view', function () {
    return view('profil_users.view');
})->name('photo.profil');
Route::prefix('notifications')->middleware('auth')->name("notification.")->group(function () {
    Route::get('/index', [NotificationController::class, 'index'])->name('index');
    Route::delete('/delete/{id}', [NotificationController::class, 'destroy'])->name('destroy');
});
Route::get('/experience/show/{experience}', [ExperienceController::class, 'show'])->name('experience.show');

Route::get('/profiluser', function () {
    return view('profil');
});
