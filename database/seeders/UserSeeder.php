<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash; // Importez la façade Hash
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Supprime tous les utilisateurs existants avant d'en ajouter de nouveaux (optionnel, pour un environnement propre)
        DB::table('users')->delete();

        // Ajout de l'utilisateur administrateur/de test pour la connexion
        DB::table('users')->insert([
            'name' => 'Admin Test',
            'email' => 'admin@exemple.com', // L'EMAIL de connexion
            'email_verified_at' => now(),
            
            
            // Le mot de passe 'password' chiffré
            'password' => Hash::make('password'), 
            
            'remember_token' => Str::random(10),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}