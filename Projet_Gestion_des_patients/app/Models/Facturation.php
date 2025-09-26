<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facturation extends Model
{
    protected $fillable = [
        'patient_id','diagnostic','traitement','notes','date_ouverture'
    ];
}
