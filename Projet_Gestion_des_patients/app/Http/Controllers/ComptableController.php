<?php

namespace App\Http\Controllers;

use App\Models\Comptable;
use Illuminate\Http\Request;

class ComptableController extends Controller
{
    // Afficher la liste des comptables
    public function index()
    {
        $comptables = Comptable::all();
        return view('comptable.index', compact('comptables'));
    }

    // Formulaire d'ajout
    public function create()
    {
        return view('comptable.create');
    }

    // Enregistrer un comptable
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:comptables,email',
            'telephone' => 'nullable|string|max:20',
        ]);

        Comptable::create($request->all());

        return redirect()->route('comptable.index')->with('success', 'Comptable ajouté avec succès.');
    }

    // Afficher un comptable
    public function show(Comptable $comptable)
    {
        return view('comptable.show', compact('comptable'));
    }

    // Formulaire de modification
    public function edit(Comptable $comptable)
    {
        return view('comptable.edit', compact('comptable'));
    }

    // Mettre à jour un comptable
    public function update(Request $request, Comptable $comptable)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:comptables,email,' . $comptable->id,
            'telephone' => 'nullable|string|max:20',
        ]);

        $comptable->update($request->all());

        return redirect()->route('comptable.index')->with('success', 'Comptable modifié avec succès.');
    }

    // Supprimer un comptable
    public function destroy(Comptable $comptable)
    {
        $comptable->delete();
        return redirect()->route('comptable.index')->with('success', 'Comptable supprimé avec succès.');
    }
}

