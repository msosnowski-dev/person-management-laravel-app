<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Miejscowosc;

class MiejscowosciSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $miejscowosci = [
            ['nazwa' => 'Toruń'],
            ['nazwa' => 'Warszawa'],
            ['nazwa' => 'Kraków'],
            ['nazwa' => 'Gdańska'],
            ['nazwa' => 'Poznań'],
            ['nazwa' => 'Szczecin'],
        ];

        foreach($miejscowosci as $miejscowosc)
        {
            Miejscowosc::create($miejscowosc);
        }
    }
}
