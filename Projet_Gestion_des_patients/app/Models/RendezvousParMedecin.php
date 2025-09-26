<?php

// Exemple : app/Models/ RendezvousParMedecin.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class  RendezvousParMedecin extends Model
{
    protected $table = ' rendezvous_parmedecins';
    public $timestamps = false;
}

