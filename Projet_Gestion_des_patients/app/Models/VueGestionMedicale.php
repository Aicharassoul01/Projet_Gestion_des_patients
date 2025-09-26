<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VueGestionMedicale extends Model
{
    protected $table = 'vuegestionmedicale'; // nom réel de ta vue dans MySQL
    public $timestamps = false;
    protected $primaryKey = null;
    public $incrementing = false;
}
