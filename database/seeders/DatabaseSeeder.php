<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Chambre;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Créer des chambres de test
        Chambre::create([
            'numero_chambre' => '101',
            'type_chambre' => 'Chambre Simple',
            'capacite' => 1,
            'prix_nuit' => 50.00,
            'description' => 'Chambre simple confortable',
            'disponibilite' => true,
        ]);

        Chambre::create([
            'numero_chambre' => '102',
            'type_chambre' => 'Chambre Double',
            'capacite' => 2,
            'prix_nuit' => 80.00,
            'description' => 'Chambre double spacieuse',
            'disponibilite' => true,
        ]);

        Chambre::create([
            'numero_chambre' => '103',
            'type_chambre' => 'Suite',
            'capacite' => 4,
            'prix_nuit' => 150.00,
            'description' => 'Suite luxe avec vue',
            'disponibilite' => false,
        ]);
    }
}
