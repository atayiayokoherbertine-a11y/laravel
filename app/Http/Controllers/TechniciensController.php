<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Techniciens;

class TechniciensController extends Controller
{
    // ✅ Page d’ajout + liste sur la même page
    public function technicien()
    {
        $techniciens = Techniciens::all();
        return view('technicien', compact('techniciens'));
    }

    // ✅ Liste seule
    public function liste_technicien()
    {
        $techniciens = Techniciens::all();
        return view('liste_technicien', compact('techniciens'));
    }

    public function enregistrer_technicien(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'speciale' => 'required|string|max:255',
        ]);

        // Enregistrement
        Techniciens::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'speciale' => $request->speciale,
        ]);

        // ✅ Redirection vers la liste des techniciens
        return redirect()->route('liste_technicien')->with('success', 'Technicien ajouté avec succès !');
    }

    // ✅ Modifier
    public function modifier_technicien($id)
    {
        $technicien = Techniciens::findOrFail($id);
        return view('modifier_technicien', compact('technicien'));
    }

    // ✅ Sauvegarder la modification
    public function save_technicien(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'speciale' => 'required|string|max:255',
        ]);

        $technicien = Techniciens::findOrFail($id);
        $technicien->update([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'speciale' => $request->specialite,
        ]);

        return redirect()->route('liste_technicien')->with('success', 'Technicien modifié avec succès !');
    }

    // ✅ Supprimer
    public function supprimer_technicien($id)
    {
        $technicien = Techniciens::findOrFail($id);
        $technicien->delete();

        return redirect()->back()->with('success', 'Technicien supprimé avec succès !');
    }
}
