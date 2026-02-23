<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Project;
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


        Project::create([
            'title' => 'ScolarTech Dashboard',
            'category' => 'Éducation',
            'image_url' => 'https://images.unsplash.com/photo-1510070112810-d4e9a46d9e91?q=80&w=2069',
            'description' => 'Système de gestion intégré pour une école primaire à Cocody. Gestion des notes et SMS aux parents.',
            'client_name' => 'Groupe Scolaire Excellence'
        ]);

        Project::create([
            'title' => 'Eco-Gest PME',
            'category' => 'Solution PME',
            'image_url' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=2015',
            'description' => 'Logiciel de facturation et de suivi de stock optimisé pour les commerces de gros.',
            'client_name' => 'Distribution CI'
        ]);
    }
}
