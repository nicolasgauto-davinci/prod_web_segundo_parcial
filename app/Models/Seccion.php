<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seccion extends Model
{
    protected $table = 'secciones';
    protected $fillable = ['nombre', 'clave'];

    public function perfiles(){
        return $this->belongsToMany(Perfil::class, 'perfil_seccion', 'seccion_id', 'perfil_id');
    }

}
