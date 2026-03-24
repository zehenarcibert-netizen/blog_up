<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Categorie;
use App\Models\Commentaire;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Utilisateurs ──
        $u1 = User::create([
            'name'     => 'Admin UP',
            'email'    => 'admin@univ-parakou.bj',
            'password' => Hash::make('password'),
        ]);
        $u2 = User::create([
            'name'     => 'Dr. Koffi Mensah',
            'email'    => 'koffi@univ-parakou.bj',
            'password' => Hash::make('password'),
        ]);

        // ── Catégories ──
        $cats = Categorie::insert([
            ['nom' => 'Actualités',    'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Recherche',     'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Vie étudiante', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Annonces',      'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'International', 'created_at' => now(), 'updated_at' => now()],
        ]);

        $c = Categorie::all();
$this->call([
    CategorieSeeder::class,
]);
        // ── Articles ──
        $a1 = Article::create([
            'titre'        => 'Rentrée académique 2024-2025 : Bienvenue à tous !',
            'contenu'      => "L'Université de Parakou ouvre ses portes à plus de 3 000 nouveaux étudiants pour l'année académique 2024-2025.\n\nLe Recteur a encouragé les étudiants à s'investir pleinement dans leur formation et à profiter des nombreuses opportunités offertes par l'université.\n\nCette année enregistre une augmentation de 12% des inscriptions par rapport à l'année précédente, témoignant de l'attractivité croissante de notre établissement.\n\nLes étudiants sont invités à consulter le portail universitaire pour toutes les informations relatives à leur inscription et aux emplois du temps.",
            'statut'       => 'publie',
            'user_id'      => $u1->id,
            'categorie_id' => $c[0]->id,
        ]);

        $a2 = Article::create([
            'titre'        => 'Publication scientifique internationale de l\'UP',
            'contenu'      => "Une équipe de chercheurs de l'Université de Parakou vient de publier une étude sur la biodiversité végétale du Nord-Bénin dans African Journal of Ecology.\n\nCette recherche de 3 ans a permis d'identifier 247 espèces végétales nouvelles dans la région du Borgou.\n\nPlusieurs de ces espèces présentent un potentiel médicinal important, ouvrant des perspectives prometteuses pour la médecine traditionnelle béninoise.\n\nLe Professeur Idrissou Adamou, directeur de l'équipe de recherche, souligne l'importance de cette découverte pour la préservation de la biodiversité africaine.",
            'statut'       => 'publie',
            'user_id'      => $u2->id,
            'categorie_id' => $c[1]->id,
        ]);

        $a3 = Article::create([
            'titre'        => 'Semaine culturelle 2024 : programme complet',
            'contenu'      => "La 5ème édition de la Semaine Culturelle de l'UP se tiendra du 20 au 25 novembre 2024.\n\nThème de cette année : « Identité culturelle et modernité en Afrique ».\n\nAu programme :\n- Expositions artistiques dans le hall principal\n- Concours de poésie et de slam\n- Soirées musicales traditionnelles\n- Dégustation de gastronomie béninoise\n- Conférences sur l'histoire du Bénin\n\nEntrée libre pour tous les étudiants et le personnel de l'université. Venez nombreux !",
            'statut'       => 'publie',
            'user_id'      => $u1->id,
            'categorie_id' => $c[2]->id,
        ]);

        // Brouillon — n'apparaît pas en public
        Article::create([
            'titre'        => 'Appel à candidatures : Bourses 2025 [BROUILLON]',
            'contenu'      => "Cet article est en brouillon, il ne s'affiche pas sur la page publique.",
            'statut'       => 'brouillon',
            'user_id'      => $u1->id,
            'categorie_id' => $c[3]->id,
        ]);

        // ── Commentaires ──
        Commentaire::create(['contenu' => 'Merci pour cette belle initiative !', 'user_id' => $u2->id, 'article_id' => $a1->id]);
        Commentaire::create(['contenu' => 'Félicitations à toute l\'équipe de recherche.', 'user_id' => $u1->id, 'article_id' => $a2->id]);
        Commentaire::create(['contenu' => 'J\'ai hâte d\'y participer !', 'user_id' => $u2->id, 'article_id' => $a3->id]);

        $this->command->info('✅ Base de données initialisée !');
        $this->command->info('   admin@univ-parakou.bj  / password');
        $this->command->info('   koffi@univ-parakou.bj  / password');
    }
    
}
