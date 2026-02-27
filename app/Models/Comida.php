<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comida extends Model
{
    // Le indicamos el nombre exacto de la tabla y su llave primaria
    protected $table = 'tb_comidas';
    protected $primaryKey = 'id_comida';

    protected $fillable = ['nombre_comida', 'costo', 'detalle_comida', 'id_tipo_comida'];

    // Relación: Una comida pertenece a un tipo de comida
    public function tipo()
    {
        return $this->belongsTo(TipoComida::class, 'id_tipo_comida', 'id_tipo_comida');
    }
}