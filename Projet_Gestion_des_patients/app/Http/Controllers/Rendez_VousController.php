<?php

namespace App\Http\Controllers;

use App\Models\Rendez_Vous;
use Illuminate\Http\Request;

class Rendez_VousController extends Controller
{
    public function index()
    {
        $rendez_vous = Rendez_Vous::latest()->get();
        return view('rendez_vous.index', compact('rendez_vous'));
    }

    public function create()
    {
        return view('rendez_vous.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id' => 'required|integer',
            'medecin_id' => 'required|integer',
            'date_heure' => 'required|date',
            'motif'      => 'nullable|string|max:255',
        ]);

        Rendez_Vous::create($data);
        return redirect()->route('rendez_vous.index')->with('success', 'Rendez-vous ajouté !');
    }

    // Ajoute aussi show, edit, update, destroy si besoin

    
    

}
