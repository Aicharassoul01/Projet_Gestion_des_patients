<?php
namespace App\Http\Controllers;

use App\Models\Procedure;
use Illuminate\Http\Request;

class ProcedureController extends Controller
{
    // Affiche toutes les procédures
    public function index()
    {
        $procedures = Procedure::latest()->get(); // ← ici
        return view('procedure.index', compact('procedures'));
    }

    public function create()
    {
        return view('procedure.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id' => 'required|integer',
            'medecin_id' => 'required|integer',
            'nom'        => 'required|string|max:255',
            'description'=> 'nullable|string',
            'date'       => 'required|date',
        ]);

        Procedure::create($data);
        return redirect()->route('procedures.index')->with('success', 'Procédure créée avec succès.');
    }

    public function show(Procedure $procedure)
    {
        return view('procedures.show', compact('procedure'));
    }

    public function edit(Procedure $procedure)
    {
        return view('procedures.edit', compact('procedure'));
    }

    public function update(Request $request, Procedure $procedure)
    {
        $data = $request->validate([
            'patient_id' => 'required|integer',
            'medecin_id' => 'required|integer',
            'nom'        => 'required|string|max:255',
            'description'=> 'nullable|string',
            'date'       => 'required|date',
        ]);

        $procedure->update($data);
        return redirect()->route('procedures.index')->with('success', 'Procédure mise à jour.');
    }

    public function destroy(Procedure $procedure)
    {
        $procedure->delete();
        return redirect()->route('procedures.index')->with('success', 'Procédure supprimée.');
    }
}
