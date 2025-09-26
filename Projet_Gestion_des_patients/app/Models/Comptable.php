<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comptable extends Model
{
    use HasFactory;

    // Table (facultatif si le nom suit la convention "comptables")
    // protected $table = 'comptables';

    // Champs autorisés à l'insertion ou mise à jour
    protected $fillable = [
        'nom',
        'email',
        'telephone',
        'salaire',
    ];
}

