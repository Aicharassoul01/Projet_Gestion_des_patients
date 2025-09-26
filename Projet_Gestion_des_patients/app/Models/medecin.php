<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medecin extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
         'prenom',
        'specialite',
        'email',
        'telephone',
    ];

    // Relations
    public function rendez_vous()
    {
        return $this->hasMany(Rendez_vous::class);
    }

    public function ordonnances()
    {
        return $this->hasMany(Ordenance::class);
    }
}
