<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perfil extends Model
{
    protected $table = 'perfiles';
    protected $fillable = ['nombre', 'activo'];
    protected $casts = ['activo' => 'boolean'];

    public function secciones(){
        return $this->belongsToMany(Seccion::class, 'perfil_seccion', 'perfil_id', 'seccion_id');
    }

    public function usuarios(){
        return $this->hasMany(Usuario::class, 'perfil_id');
    }

}
