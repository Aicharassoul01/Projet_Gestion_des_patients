<?php

namespace App\Http\Controllers;

use App\Models\VueGestionMedicale;
use Illuminate\Http\Request;


class VueGestionMedicaleController extends Controller
{
    public function index()
    {
        // On récupère toutes les données depuis la vue SQL
        $vues = VueGestionMedicale::all();

        // On les envoie à la vue
        return view('vuegestionmedicale.index', compact('vues'));
    }

    public function create()
    {
        return view('vuegestionmedicale.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'description' => 'nullable'
        ]);

        VueGestionMedicale::create($request->all());
        return redirect()->route('vuegestionmedicale.index')->with('success', 'Vue créée avec succès');
    }

    public function show($id)
    {
        $vue = VueGestionMedicale::findOrFail($id);
        return view('vuegestionmedicale.show', compact('vue'));
    }

    public function edit($id)
    {
        $vue = VueGestionMedicale::findOrFail($id);
        return view('vuegestionmedicale.edit', compact('vue'));
    }

    public function update(Request $request, $id)
    {
        $vue = VueGestionMedicale::findOrFail($id);
        $vue->update($request->all());
        return redirect()->route('vuegestionmedicale.index')->with('success', 'Vue mise à jour');
    }

    public function destroy($id)
    {
        $vue = VueGestionMedicale::findOrFail($id);
        $vue->delete();
        return redirect()->route('vuegestionmedicale.index')->with('success', 'Vue supprimée');
    }
}
