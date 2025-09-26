<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Procedure extends Model
{
    protected $table = 'procedures'; // nom de la table
    protected $fillable = ['nom', 'description', 'prix']; // colonnes modifiables
}
