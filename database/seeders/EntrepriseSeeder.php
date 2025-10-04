<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Entreprise;
use Faker\Factory as Faker;

class EntrepriseSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('fr_FR');

        for ($i = 0; $i < 10; $i++) {
            Entreprise::create([
                'nom' => $faker->company,
                'email' => $faker->companyEmail,
                'telephone' => $faker->phoneNumber,
            ]);
        }
    }
}
