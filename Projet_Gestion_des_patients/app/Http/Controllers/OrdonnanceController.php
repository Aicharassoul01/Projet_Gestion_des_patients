<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ordonnance;

class OrdonnanceController extends Controller
{
    public function index()
    {
        $ordonnances = Ordonnance::all();
        return view('ordonnance.index', compact('ordonnances'));
    }

    public function create()
    {
        return view('ordonnance.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient' => 'required|string',
            'medicament' => 'required|string',
            'posologie' => 'required|string',
            'date' => 'required|date',
        ]);

        Ordonnance::create($request->all());
        return redirect()->route('ordonnance.index')->with('success', 'Ordonnance ajoutée !');
    }

    public function show(Ordonnance $ordonnance)
    {
        return view('ordonnance.show', compact('ordonnance'));
    }

    public function edit(Ordonnance $ordonnance)
    {
        return view('ordonnance.edit', compact('ordonnance'));
    }

    public function update(Request $request, Ordonnance $ordonnance)
    {
        $request->validate([
            'patient' => 'required|string',
            'medicament' => 'required|string',
            'posologie' => 'required|string',
            'date' => 'required|date',
        ]);

        $ordonnance->update($request->all());
        return redirect()->route('ordonnance.index')->with('success', 'Ordonnance modifiée !');
    }

    public function destroy(Ordonnance $ordonnance)
    {
        $ordonnance->delete();
        return redirect()->route('ordonnance.index')->with('success', 'Ordonnance supprimée !');
    }
   

}
