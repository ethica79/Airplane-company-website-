<?php

namespace Database\Seeders;

use App\Models\Airport;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AirportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Création des 4 aéroports
        $airports = [
            [
                'name' => 'Paris Charles de Gaulle',
                'code' => 'CDG',
            ],
            [
                'name' => 'São Paulo Guarulhos',
                'code' => 'GRU',
            ],
            [
                'name' => 'Los Angeles International',
                'code' => 'LAX',
            ],
            [
                'name' => 'Beijing Capital International',
                'code' => 'PEK',
            ],
        ];

        // Insertion des aéroports dans la base de données
        foreach ($airports as $airport) {
            Airport::create($airport);
        }
    }
}
