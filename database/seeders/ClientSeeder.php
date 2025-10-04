<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;
use App\Models\Entreprise;
use Faker\Factory as Faker;

class ClientSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('fr_FR');

        $entreprises = Entreprise::all();

        foreach ($entreprises as $entreprise) {
            for ($i = 0; $i < rand(3, 7); $i++) {
                Client::create([
                    'nom' => $faker->name,
                    'email' => $faker->safeEmail,
                    'telephone' => $faker->phoneNumber,
                    'entreprise_id' => $entreprise->id,
                ]);
            }
        }
    }
}
