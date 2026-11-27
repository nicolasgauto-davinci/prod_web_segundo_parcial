<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Categoria extends Model{
    protected $table = 'categorias';
    protected $fillable = ['nombre', 'activo', 'categoria_padre_id'];
    protected $casts = ['activo' => 'boolean'];

    public function padre(){
        return $this->belongsTo(Categoria::class, 'categoria_padre_id');
    }

    public function subcategorias(){
        return $this->hasMany(Categoria::class, 'categoria_padre_id');
    }

    public function productos(){
        return $this->hasMany(Producto::class, 'categoria_id');
    }
}