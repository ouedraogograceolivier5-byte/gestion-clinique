<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdministrateurController;
use App\Http\Controllers\MedecinController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\SecretaireController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('accueil');
});

//Routes Administrateur (protegees par isAdministrateur)
Route::middleware(['auth','isAdministrateur'])
    ->prefix('administrateur')
    ->group(function () {
        //Tableau de bord
        Route::get('/dashboard',[AdministrateurController::class,'dashboard'])
            ->name('administrateur.dashboard');

    //Gestion des utilisateurs
    Route::get('/utilisateurs',[AdministrateurController::class,'indexUtilisateurs'])->name('administrateur.utilisateurs');

    Route::get('/utilisateurs/create',[AdministrateurController::class,'createUtilisateur'])->name('administrateur.utilisateurs.create');

    Route::post('/utilisateurs',[AdministrateurController::class,'storeUtilisateur'])->name('administrateur.utilisateurs.store');

    Route::delete('/utilisateurs/{id}',[AdministrateurController::class, 'destroyUtilisateur'])->name('administrateur.utilisateurs.destroy');

    //Gestion des services
    Route::get('/services',[AdministrateurController::class, 'indexServices'])->name('administrateur.services');
});

// Pour Médecin
Route::middleware(['auth', 'isMedecin'])
    ->prefix('medecin')
    ->group(function () {
        Route::get('/dashboard', [MedecinController::class, 'dashboard'])
             ->name('medecin.dashboard');
    });

// Pour Secrétaire
Route::middleware(['auth', 'isSecretaire'])
    ->prefix('secretaire')
    ->group(function () {
        Route::get('/dashboard', [SecretaireController::class, 'dashboard'])
             ->name('secretaire.dashboard');
    });

// Pour Patient
Route::middleware(['auth', 'isPatient'])
    ->prefix('patient')
    ->group(function () {
        Route::get('/dashboard', [PatientController::class, 'dashboard'])
             ->name('patient.dashboard');
    });

/*Route::middleware(['auth','verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});*/

require __DIR__.'/auth.php';

