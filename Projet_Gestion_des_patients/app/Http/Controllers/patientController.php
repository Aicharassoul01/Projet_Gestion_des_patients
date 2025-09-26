<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    // Afficher la liste des patients
    public function index()
    {
        $patients = Patient::all();
        return view('patient.index', compact('patients'));
    }

    // Formulaire d’ajout
    public function create()
    {
        return view('patient.create');
    }

    // Enregistrer un patient
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'date_naissance' => 'required|date',
            'email' => 'nullable|email|unique:patients,email',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
        ]);

        Patient::create($request->all());

        return redirect()->route('patient.index')->with('success', 'Patient ajouté avec succès.');
    }

    // Afficher un patient
    public function show(Patient $patient)
    {
        return view('patient.show', compact('patient'));
    }

    // Formulaire de modification
    public function edit(Patient $patient)
    {
        return view('patient.edit', compact('patient'));
    }

    // Mettre à jour un patient
    public function update(Request $request, Patient $patient)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'date_naissance' => 'required|date',
            'email' => 'nullable|email|unique:patients,email,' . $patient->id,
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
        ]);

        $patient->update($request->all());

        return redirect()->route('patient.index')->with('success', 'Patient modifié avec succès.');
    }

    // Supprimer un patient
    public function destroy(Patient $patient)
    {
        $patient->delete();
        return redirect()->route('patient.index')->with('success', 'Patient supprimé avec succès.');
    }

   
}


