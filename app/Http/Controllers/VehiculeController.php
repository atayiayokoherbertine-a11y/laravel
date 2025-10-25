<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicule;

class VehiculeController extends Controller
{
    //  Afficher la page d’ajout
    public function ajout()
    {
        return view("ajout");
    }

    //  Enregistrer un nouveau véhicule
    public function enregistrer(Request $request)
    {
        $request->validate([
            'matriculation' => 'required|string|max:50',
            'marque' => 'required|string|max:100',
            'modele' => 'required|string|max:100',
            'couleur' => 'nullable|string|max:50',
            'annee' => 'nullable|integer',
            'kilometrage' => 'nullable|numeric',
            'carrosserie' => 'nullable|string|max:50',
            'energie' => 'nullable|string|max:50',
            'boite' => 'nullable|string|max:50',
        ]);

        Vehicule::create($request->only([
            'matriculation',
            'marque',
            'modele',
            'couleur',
            'annee',
            'kilometrage',
            'carrosserie',
            'energie',
            'boite'
        ]));

        return redirect()->route('Vehicules')->with('success', 'Véhicule ajouté avec succès.');
    }

    //  Afficher la liste des véhicules
    public function Vehicules()
    {
        $vehicules = Vehicule::all();
        return view('Vehicules', compact('vehicules'));
    }

    //  Supprimer un véhicule
    public function supprimer($id)
    {
        $vehicule = Vehicule::find($id);
        if ($vehicule) {
            $vehicule->delete();
        }

        return redirect()->route('Vehicules')->with('success', 'Véhicule supprimé avec succès.');
    }

    //  Afficher le formulaire de modification
    public function modifier($id)
    {
        $vehicule = Vehicule::findOrFail($id);
        return view('modifier', compact('vehicule'));
    }

    //  Sauvegarder les modifications
    public function save_vehicule(Request $request, $id)
    {
        $vehicule = Vehicule::findOrFail($id);

        $vehicule->update($request->only([
            'matriculation',
            'marque',
            'modele',
            'couleur',
            'annee',
            'kilometrage',
            'carrosserie',
            'energie',
            'boite'
        ]));

        //  Redirige vers la page d’ajout après modification
        return redirect()->route('ajout')->with('success', 'Véhicule modifié avec succès.');
    }
}
