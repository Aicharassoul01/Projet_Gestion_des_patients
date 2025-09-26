<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TriggerController extends Controller
{
    public function index()
    {
        // Récupérer tous les triggers
        $triggers = DB::select("SHOW TRIGGERS");

        return view('triggers.index', compact('triggers'));
    }

    // Méthodes pour tester les triggers
    public function testRdv()
    {
        try {
            DB::table('rendez_vous')->insert([
                'patient_id' => 1,
                'date_rendez_vous' => now()->subDays(1), // date dans le passé pour déclencher le trigger
                'created_at' => now(),
                'updated_at' => now()
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Test du trigger rendez_vous effectué');
    }

    public function testOrdonnance()
    {
        try {
            DB::table('ordonnances')->insert([
                'patient_id' => 1,
                'medecin_id' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Test du trigger ordonnance effectué');
    }

    public function testPatientDelete()
    {
        try {
            DB::table('patients')->delete(1); // supprime le patient 1 pour tester le trigger
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Test du trigger suppression patient effectué');
    }
}
