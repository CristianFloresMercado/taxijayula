<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Destino;

class DestinosSeeder extends Seeder
{
    public function run(): void
    {
        $destinos = [
            // 🚖 Carreras fuera de San Cristóbal
            ['lugar_salida' => 'Retén', 'lugar_llegada' => 'San Cristóbal', 'preciodiurno' => 10],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Retén – Culpina K', 'preciodiurno' => 30],
            ['lugar_salida' => 'Retén', 'lugar_llegada' => 'Culpina K', 'preciodiurno' => 20],
            ['lugar_salida' => 'Retén', 'lugar_llegada' => 'Vila Vila', 'preciodiurno' => 30],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Culpina K', 'preciodiurno' => 25],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Vila Vila', 'preciodiurno' => 20],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Iscay Uno', 'preciodiurno' => 80],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Wit’u Esquina', 'preciodiurno' => 10],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Alota', 'preciodiurno' => 120],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Vilama', 'preciodiurno' => 180],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Cerro Gordo', 'preciodiurno' => 250],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Uyuni', 'preciodiurno' => 250],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Mirador (ida y vuelta)', 'preciodiurno' => 250],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Chullunkani', 'preciodiurno' => 30],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Montes Claros al fondo', 'preciodiurno' => 30],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Montes Claros al medio', 'preciodiurno' => 20],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Casa de campo de Doña Pilar', 'preciodiurno' => 10],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Estuquería Pampa', 'preciodiurno' => 10],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Ichupampa', 'preciodiurno' => 30],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Relleno', 'preciodiurno' => 10],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Qenayani', 'preciodiurno' => 20],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Campo Anda Luz', 'preciodiurno' => 10],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Puente de Madera', 'preciodiurno' => 20],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Jatun Mayu', 'preciodiurno' => 20],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Río Iscay Uno', 'preciodiurno' => 20],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Pozos', 'preciodiurno' => 15],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Pabellones', 'preciodiurno' => 100],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Mulatos', 'preciodiurno' => 70],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Casa de Campo de Natividad', 'preciodiurno' => 50],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Campo Vicente Calcina', 'preciodiurno' => 65],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Campo Santusa Ramos', 'preciodiurno' => 40],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Cruce Río Grande', 'preciodiurno' => 60],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Serena Vinto', 'preciodiurno' => 80],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Estación Eléctrica', 'preciodiurno' => 15],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Río Grande', 'preciodiurno' => 250],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Colcha K', 'preciodiurno' => 400],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Colchani', 'preciodiurno' => 400],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Pista', 'preciodiurno' => 10],
            ['lugar_salida' => 'Pista', 'lugar_llegada' => 'Retén', 'preciodiurno' => 10],

            // 🚍 Viajes interdepartamentales
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Oruro', 'preciodiurno' => 700],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Potosí', 'preciodiurno' => 700],
            ['lugar_salida' => 'San Cristóbal', 'lugar_llegada' => 'Tupiza', 'preciodiurno' => 750],
        ];

        foreach ($destinos as $destino) {
            Destino::create([
                'lugar_salida'   => $destino['lugar_salida'],
                'lugar_llegada'  => $destino['lugar_llegada'],
                'tiempoestimado' => null,
                'preciodiurno'   => $destino['preciodiurno'],
                'precionocturno' => null,
                'preciodelivery' => null,
                'mapa'           => null,
                'foto_salida'    => null,
                'foto_llegada'   => null,
                'user_id'        => 1, // ⚠️ Asegúrate de que exista un usuario con ID=1
            ]);
        }
    }
}
