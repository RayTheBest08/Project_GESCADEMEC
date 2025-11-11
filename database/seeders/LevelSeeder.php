<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Level;

class LevelSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            ['name' => 'A1', 'default_fee' => 120000, 'description' => 'Débutant'],
            ['name' => 'A2', 'default_fee' => 130000, 'description' => 'Élémentaire'],
            ['name' => 'B1', 'default_fee' => 150000, 'description' => 'Intermédiaire'],
            ['name' => 'B2', 'default_fee' => 170000, 'description' => 'Intermédiaire avancé'],
            ['name' => 'C1', 'default_fee' => 200000, 'description' => 'Avancé'],
        ];
        foreach ($levels as $l) Level::firstOrCreate(['name' => $l['name']], $l);
    }
}
