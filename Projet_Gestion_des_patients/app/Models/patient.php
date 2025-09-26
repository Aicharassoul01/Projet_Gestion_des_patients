<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'date_naissance',
        'email',
        'telephone',
        'adresse',
    ];

    // Relations
    public function dossiers()
    {
        return $this->hasMany(Dossier_medical::class);
    }

    public function rendez_vous()
    {
        return $this->hasMany(Rendez_vous::class);
    }

    public function ordonnances()
    {
        return $this->hasMany(Ordenance::class);
    }
}

