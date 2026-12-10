<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $table = 'usuarios';
    protected $fillable = ['nombre', 'email', 'password', 'perfil_id', 'activo'];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['activo' => 'boolean','password' => 'hashed'];

    public function perfil(){
        return $this->belongsTo(Perfil::class, 'perfil_id');
    }

    public function puedeAccederAlPanel():bool{
        return $this->activo && $this->perfil !== null && $this->perfil->activo;
    }

    public function tienePermiso(string $claveSeccion):bool{
        if (!$this->puedeAccederAlPanel()) {
            return false;
        }

        return $this->perfil->secciones->contains('clave', $claveSeccion);
    }

}
