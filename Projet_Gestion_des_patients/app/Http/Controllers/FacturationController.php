<?php

namespace App\Http\Controllers;

use App\Models\Facturation;
use Illuminate\Http\Request;

class FacturationController extends Controller
{
    public function index()
    {
        $facturations = Facturation::latest()->get();
        return view('facturation.index', compact('facturations'));
    }

    public function create()
    {
        return view('facturation.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id'    => ['required','integer'],
            'montant'       => ['required','numeric'],
            'date_facture'  => ['required','date'],
            'description'   => ['nullable','string'],
            'statut'        => ['required','string','max:50'],
        ]);

        Facturation::create($data);
        return redirect()->route('facturations.index')->with('success', 'Facturation créée avec succès.');
    }

    public function show(Facturation $facturation)
    {
        return view('facturations.show', compact('facturation'));
    }

    public function edit(Facturation $facturation)
    {
        return view('facturations.edit', compact('facturation'));
    }

    public function update(Request $request, Facturation $facturation)
    {
        $data = $request->validate([
            'patient_id'    => ['required','integer'],
            'montant'       => ['required','numeric'],
            'date_facture'  => ['required','date'],
            'description'   => ['nullable','string'],
            'statut'        => ['required','string','max:50'],
        ]);

        $facturation->update($data);
        return redirect()->route('facturations.index')->with('success', 'Facturation mise à jour.');
    }

    public function destroy(Facturation $facturation)
    {
        $facturation->delete();
        return redirect()->route('facturations.index')->with('success', 'Facturation supprimée.');
    }
}
