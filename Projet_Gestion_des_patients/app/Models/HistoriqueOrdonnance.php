<?php

// Exemple : app/Models/HistoriqueOrdonnance.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoriqueOrdonnance extends Model
{
    protected $table = 'historique_ordonnances';
    public $timestamps = false;
}
