<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Producto extends Model{
    protected $table = 'productos';
    protected $fillable = ['nombre', 'descripcion', 'modelo', 'precio', 'imagen', 'destacado', 'activo', 'categoria_id', 'marca_id'];
    protected $casts = [ 'precio' => 'decimal:2', 'destacado' => 'boolean', 'activo' => 'boolean'];

    public function categoria(){
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function marca(){
        return $this->belongsTo(Marca::class, 'marca_id');
    }

    public function comentarios(){
        return $this->hasMany(Comentario::class, 'producto_id');
    }

    //funcion que filtra los activos
    public function scopeVisibles($query){
        return $query->where('activo', true)
        ->whereHas('marca', fn($q) => $q->where('activo', true))
        ->whereHas('categoria', function($q){
            $q->where('activo', true)
            ->whereHas('padre', fn($p) => $p->where('activo', true));
        });
    }


}