<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Firma;

class FirmySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $firmy = [
            ['nazwa' => 'Firma A'],
            ['nazwa' => 'Firma B'],
            ['nazwa' => 'Firma C'],
        ];

        foreach($firmy as $firma)
        {
            Firma::create($firma);
        }
    }
}
