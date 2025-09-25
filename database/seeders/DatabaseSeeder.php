<?php

namespace Database\Seeders;

use App\Models\Compania;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       

        User::factory()->create([
            'name' => 'Cristian',
            'email' => 'cristianfloresmer@gmail.com',
            'password' => bcrypt('12341234'), // Cambia 'password' por la contraseña que desees
        ]);
        Compania::factory()->create();

        $this->call(DestinosSeeder::class);
    }
}
