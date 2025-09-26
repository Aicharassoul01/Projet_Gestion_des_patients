<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // admin, medecin, secretaire, comptable
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Vérification de rôle
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isMedecin()
    {
        return $this->role === 'medecin';
    }

    public function isSecretaire()
    {
        return $this->role === 'secretaire';
    }

    public function isComptable()
    {
        return $this->role === 'comptable';
    }

}


