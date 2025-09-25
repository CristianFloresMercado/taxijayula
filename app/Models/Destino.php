<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destino extends Model
{
    /** @use HasFactory<\Database\Factories\DestinoFactory> */
    use HasFactory;
    protected $fillable = [
        'lugar_salida',
        'lugar_llegada',
        'tiempoestimado',
        'preciodiurno',
        'precionocturno',
        'preciodelivery',
        'foto_salida',
        'foto_llegada',
        'mapa',
        'user_id',
    ];

}
