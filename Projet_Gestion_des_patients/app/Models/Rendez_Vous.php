<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rendez_Vous extends Model
{
    use HasFactory;

    // Ajoute cette ligne pour indiquer le nom exact de la table
    protected $table = 'rendez_vous'; // <- mets ici le nom exact dans ta base de données

    protected $fillable = [
        'patient_id',
        'medecin_id',
        'date_heure',
        'motif',
    ];
}
