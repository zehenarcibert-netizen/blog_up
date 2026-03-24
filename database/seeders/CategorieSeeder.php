<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categorie;

class CategorieSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Technologie',
            'Programmation',
            'Intelligence artificielle',
            'Éducation',
            'Business',
            'Entrepreneuriat',
            'Santé',
            'Sport',
            'Culture',
            'Divertissement',
            'Actualités',
            'Tutoriels'
        ];

        foreach ($categories as $cat) {
            Categorie::firstOrCreate([
                'nom' => $cat
            ]);
        }
    }
}
