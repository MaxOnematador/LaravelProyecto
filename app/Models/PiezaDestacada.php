<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PiezaDestacada extends Model
{
    use HasFactory;

    // Nombre de la tabla (opcional si sigue la convención)
    protected $table = 'piezas_destacadas';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'titulo',
        'imagen',
        'descripcion',
        'precio'
    ];
}
