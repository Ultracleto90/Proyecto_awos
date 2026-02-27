<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoComida extends Model
{
    // Le indicamos el nombre exacto de la tabla y su llave primaria
    protected $table = 'tb_tipo_comidas';
    protected $primaryKey = 'id_tipo_comida';

    protected $fillable = ['nombre_categoria'];

    // Relación: Un tipo de comida tiene muchas comidas
    public function comidas()
    {
        return $this->hasMany(Comida::class, 'id_tipo_comida', 'id_tipo_comida');
    }
}