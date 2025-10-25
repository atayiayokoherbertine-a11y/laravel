<?php

use App\Models\Vehicule;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VehiculeController;
use App\Http\Controllers\ReparationsController;
use App\Http\Controllers\TechniciensController;
use App\Models\Techniciens;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/Vehicules', [VehiculeController::class,'Vehicules'])->name('Vehicules');

Route::post('/enregistrer', [VehiculeController::class,"enregistrer"])->name('enregistrer');

Route::get('supprimer/{id}', [VehiculeController::class,"supprimer"])->name("supprimer_vehicule");

Route::get("modifier/{id}", [VehiculeController::class,"modifier"])->name('modifier_vehicule');

Route::post("save_Vehicule/{id}" ,[VehiculeController::class,"save_Vehicule"])->name("save_Vehicule");


Route::get('/ajout', [VehiculeController::class,'ajout'])->name('ajout');

// Page d’ajout
Route::get('/technicien', [TechniciensController::class, 'technicien'])->name('technicien');

// Liste seule
Route::get('/liste_technicien', [TechniciensController::class, 'liste_technicien'])->name('liste_technicien');

// Ajouter (POST)
Route::post('/enregistrer_technicien', [TechniciensController::class, 'enregistrer_technicien'])->name('enregistrer_technicien');

// Modifier
Route::get('/modifier_technicien/{id}', [TechniciensController::class, 'modifier_technicien'])->name('modifier_technicien');
Route::post('/save_technicien/{id}', [TechniciensController::class, 'save_technicien'])->name('save_technicien');

// Supprimer
Route::get('/supprimer_technicien/{id}', [TechniciensController::class, 'supprimer_technicien'])->name('supprimer_technicien');



// Formulaire d’ajout
Route::get('/reparation', [ReparationsController::class, 'reparation'])->name('reparation');

// Liste
Route::get('/liste_reparation', [ReparationsController::class, 'liste_reparation'])->name('liste_reparation');

// Enregistrer
Route::post('/enregistrer_reparation', [ReparationsController::class, 'enregistrer_reparation'])->name('enregistrer_reparation');

// Modifier
Route::get('/modifier_reparation/{id}', [ReparationsController::class, 'modifier_reparation'])->name('modifier_reparation');
Route::post('/save_reparation/{id}', [ReparationsController::class, 'save_reparation'])->name('save_reparation');

// Supprimer
Route::get('/supprimer_reparation/{id}', [ReparationsController::class, 'supprimer_reparation'])->name('supprimer_reparation');

Route::get('/liste_reparation', [ReparationsController::class, 'liste_reparation'])->name('liste_reparation');
