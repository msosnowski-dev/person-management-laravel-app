<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\OddzialFirmy;

class OddzialyFirmySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $oddzialy_firmy = [
            ['nazwa' => 'Oddział A1', 'firma_id' => 1],
            ['nazwa' => 'Oddział A2', 'firma_id' => 1],
            ['nazwa' => 'Oddział B1', 'firma_id' => 2],
            ['nazwa' => 'Oddział B2', 'firma_id' => 2],
            ['nazwa' => 'Oddział C1', 'firma_id' => 3],
            ['nazwa' => 'Oddział C2', 'firma_id' => 3],
        ];

        foreach($oddzialy_firmy as $oddzial_firmy) 
        {
            OddzialFirmy::create($oddzial_firmy);
        }
    }
}
