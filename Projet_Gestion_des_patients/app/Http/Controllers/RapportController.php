<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RapportController extends Controller
{
    public function index()
    {
        return view('rapport.index'); // --> Cela correspond au chemin du fichier Blade
    }
}
