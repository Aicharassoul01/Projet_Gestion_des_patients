<?php

namespace App\Http\Controllers;

use App\Models\Medecin;
use Illuminate\Http\Request;

class MedecinController extends Controller
{
    // Afficher la liste des médecins
    public function index()
    {
        $medecins = Medecin::all();
        return view('medecin.index', compact('medecins'));
    }

    // Formulaire d’ajout
    public function create()
    {
        return view('medecin.create');
    }

    // Enregistrer un médecin
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'specialite' => 'required|string|max:255',
            'email' => 'required|email|unique:medecins,email',
            'telephone' => 'nullable|string|max:20',
        ]);

        Medecin::create($request->all());

        return redirect()->route('medecin.index')->with('success', 'Médecin ajouté avec succès.');
    }

    // Afficher un médecin
    public function show(Medecin $medecin)
    {
        return view('medecin.show', compact('medecin'));
    }

    // Formulaire de modification
    public function edit(Medecin $medecin)
    {
        return view('medecin.edit', compact('medecin'));
    }

    // Mettre à jour un médecin
    public function update(Request $request, Medecin $medecin)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'specialite' => 'required|string|max:255',
            'email' => 'required|email|unique:medecins,email,' . $medecin->id,
            'telephone' => 'nullable|string|max:20',
        ]);

        $medecin->update($request->all());

        return redirect()->route('medecin.index')->with('success', 'Médecin modifié avec succès.');
    }

    // Supprimer un médecin
    public function destroy(Medecin $medecin)
    {
        $medecin->delete();
        return redirect()->route('medecin.index')->with('success', 'Médecin supprimé avec succès.');
    }
}
