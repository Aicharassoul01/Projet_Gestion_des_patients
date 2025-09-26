<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    

    public function admin()
    {
        return view('dashboards.admin'); // ton dashboard Admin
    }

    public function medecin()
    {
        return view('dashboards.medecin'); // dashboard Médecin
    }

    public function patient()
    {
        return view('dashboards.patient'); // dashboard Patient
    }

    public function switchRole($role)
    {
        switch ($role) {
            case 'medecin':
                return redirect()->route('medecin.dashboard');
            case 'patient':
                return redirect()->route('patient.dashboard');
            default:
                return redirect()->route('admin.dashboard');
        }
    }
}


