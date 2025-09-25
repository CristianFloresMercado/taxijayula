<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Compania>
 */
class CompaniaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            
            'nombre' => 'Taxi Hayula',
            'historia' => 'Taxi Jayula nació como una alternativa para brindar un servicio de transporte seguro, confiable y cercano a la comunidad. En la región existía un monopolio en los servicios de taxi, lo que limitaba las opciones de los pasajeros y afectaba a los conductores independientes. Fue así como seis chóferes decidieron unirse y formar un sindicato propio, donde cada uno trabaja con su vehículo y genera sus propios ingresos. De esta manera, Taxi Jayula se consolidó como una empresa que fomenta la independencia, la colaboración y la atención personalizada a sus clientes.',
            'mision' => 'Brindar un servicio de transporte seguro, accesible y de calidad a la comunidad, garantizando comodidad y confianza en cada viaje, al mismo tiempo que ofrecemos a los chóferes la oportunidad de trabajar de manera independiente y justa.',
            'vision' => 'Ser la empresa de transporte más reconocida en la región, destacando por la confianza, la responsabilidad y la cercanía con nuestros clientes, al mismo tiempo que fortalecemos el crecimiento y bienestar de nuestros conductores.',
            'telefono' => '74530141',
            'direccion' => 'San Cristóbal, Sud Chichas, Potosí - Bolivia',
            'email' => $this->faker->unique()->safeEmail(),
            'fotoequipo' => 'https://www.rdn.com.py/wp-content/uploads/2019/07/grupodetaxistas.jpg',
            'mapa' => 'https://goo.gl/maps/abc123', // Puedes poner un link real a Google Maps
            'user_id' => User::factory(),
        ];
    }
}
