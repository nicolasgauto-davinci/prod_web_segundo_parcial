<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Comentario extends Model{
    protected $table = 'comentarios';
    protected $fillable = ['email', 'comentario', 'ranking', 'ip', 'aprobado', 'fecha_creacion', 'producto_id'];
    protected $casts = ['aprobado' => 'boolean', 'fecha_creacion' => 'datetime'];

    public function producto(){
        return $this->belongsTo(Producto::class, 'producto_id');
    }
}