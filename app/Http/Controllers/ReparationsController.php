<?php

namespace App\Http\Controllers;

use App\Models\Reparations;
use App\Models\Vehicule;
use App\Models\Techniciens;
use Illuminate\Http\Request;

class ReparationsController extends Controller
{
    // Page : liste des réparations
    public function liste_reparation()
    {
        $reparations = Reparations::with(['vehicule', 'technicien'])->latest()->get();
        return view('liste_reparations', compact('reparations')); //  cohérent avec la vue
    }
    public function supprimer($id)
{
    $vehicule = Vehicule::findOrFail($id);
    $vehicule->delete();

    return redirect()->route('liste_vehicule')->with('success', 'Véhicule supprimé avec succès.');
}


    //  Page : formulaire d’ajout d’une réparation
    public function reparation()
    {
        $vehicules = Vehicule::all();
        $techniciens = Techniciens::all();
        return view('reparations', compact('vehicules', 'techniciens')); //  singular
    }

    //  Action : enregistrer une nouvelle réparation
    public function enregistrer_reparation(Request $request)
    {
        $validated = $request->validate([
            'vehicule_id' => 'required|exists:vehicules,id',
            'technicien_id' => 'required|exists:techniciens,id',
            'date' => 'required|date',
            'duree_main_oeuvre' => 'required|numeric|min:0',
            'objet_reparation' => 'required|string|max:255',
        ]);

        Reparations::create($validated);

        return redirect()->route('liste_reparation')->with('success', 'Réparation ajoutée avec succès.');
    }

    //  Page : modifier une réparation existante
    public function modifier_reparation($id)
    {
        $reparation = Reparations::findOrFail($id); // une seule réparation
        $vehicules = Vehicule::all();
        $techniciens = Techniciens::all();

        return view('modifier_reparation', compact('reparation', 'vehicules', 'techniciens'));
    }

    //  Action : sauvegarder la modification
    public function save_reparation(Request $request, $id)
    {
        $validated = $request->validate([
            'vehicule_id' => 'required|exists:vehicules,id',
            'technicien_id' => 'required|exists:techniciens,id',
            'date' => 'required|date',
            'duree_main_oeuvre' => 'required|numeric|min:0',
            'objet_reparation' => 'required|string|max:255',
        ]);

        $reparation = Reparations::findOrFail($id);
        $reparation->update($validated);

        return redirect()->route('liste_reparation')->with('success', 'Réparation mise à jour avec succès.');
    }
    //  Action : supprimer une réparation
    public function supprimer_reparation($id)
    {
        $reparation = Reparations::findOrFail($id);
        $reparation->delete();

        return redirect()->route('liste_reparation')->with('success', 'Réparation supprimée avec succès.');
    }
}
