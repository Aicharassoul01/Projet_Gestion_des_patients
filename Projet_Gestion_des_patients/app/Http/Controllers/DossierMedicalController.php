<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use Illuminate\Http\Request;

class DossierMedicalController extends Controller
{
    public function index()
    {
        $dossiers = Dossier::latest()->get();
        return view('dossiermedical.index', compact('dossiers'));
    }

    public function create()
    {
        return view('dossiermedical.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id'     => ['required','integer'],
            'diagnostic'     => ['required','string','max:255'],
            'traitement'     => ['nullable','string'],
            'notes'          => ['nullable','string'],
            'date_ouverture' => ['required','date'],
        ]);

        Dossier::create($data);
        return redirect()->route('dossiermedical.index')->with('success', 'Dossier créé avec succès.');
    }

    public function show(Dossier $dossier)
    {
        return view('dossiermedical.show', compact('dossier'));
    }

    public function edit(Dossier $dossier)
    {
        return view('dossiermedical.edit', compact('dossier'));
    }

    public function update(Request $request, Dossier $dossier)
    {
        $data = $request->validate([
            'patient_id'     => ['required','integer'],
            'diagnostic'     => ['required','string','max:255'],
            'traitement'     => ['nullable','string'],
            'notes'          => ['nullable','string'],
            'date_ouverture' => ['required','date'],
        ]);

        $dossier->update($data);
        return redirect()->route('dossiermedical.index')->with('success', 'Dossier mis à jour.');
    }

    public function destroy(Dossier $dossier)
    {
        $dossier->delete();
        return redirect()->route('dossiermedical.index')->with('success', 'Dossier supprimé.');
    }
}
