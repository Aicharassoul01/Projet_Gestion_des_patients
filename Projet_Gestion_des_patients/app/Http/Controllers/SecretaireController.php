<?php

namespace App\Http\Controllers;

use App\Models\Secretaire;
use Illuminate\Http\Request;

class SecretaireController extends Controller
{
    // Afficher la liste des secrétaires
    public function index()
    {
        $secretaires = Secretaire::all();
        return view('secretaire.index', compact('secretaires'));
    }

    // Formulaire d’ajout
    public function create()
    {
        return view('secretaire.create');
    }

    // Enregistrer une secrétaire
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:secretaires,email',
            'telephone' => 'nullable|string|max:20',
        ]);

        Secretaire::create($request->all());

        return redirect()->route('secretaire.index')->with('success', 'Secrétaire ajoutée avec succès.');
    }

    // Afficher une secrétaire
    public function show(Secretaire $secretaire)
    {
        return view('secretaire.show', compact('secretaire'));
    }

    // Formulaire de modification
    public function edit(Secretaire $secretaire)
    {
        return view('secretaire.edit', compact('secretaire'));
    }

    // Mettre à jour une secrétaire
    public function update(Request $request, Secretaire $secretaire)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:secretaires,email,' . $secretaire->id,
            'telephone' => 'nullable|string|max:20',
        ]);

        $secretaire->update($request->all());

        return redirect()->route('secretaire.index')->with('success', 'Secrétaire modifiée avec succès.');
    }

    // Supprimer une secrétaire
    public function destroy(Secretaire $secretaire)
    {
        $secretaire->delete();
        return redirect()->route('secretaire.index')->with('success', 'Secrétaire supprimée avec succès.');
    }
}
