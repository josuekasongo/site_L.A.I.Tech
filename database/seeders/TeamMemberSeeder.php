<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            // 5 Membres Fondateurs
            [
                'name' => 'MUCHANGA HAMULI SAMUEL',
                'role' => 'Membre Fondateur',
                'category' => 'fondateur',
                'bio' => "Associé cofondateur contribuant à l'organisation et au pilotage technique de tout ce qui concerne la construction, l'architecture et les domaines connexes.",
                'image' => '/assets/images/membres/samuel.jpg',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'MUGANGU BARAKA JOSUE',
                'role' => 'Membre Fondateur',
                'category' => 'fondateur',
                'bio' => "Associé cofondateur engagé dans la co-innovation et l'apport en capital intellectuel et technique.",
                'image' => '/assets/images/membres/josue_m.jpg',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'BAHATI KAJIBWAMI MOISE',
                'role' => 'Membre Fondateur',
                'category' => 'fondateur',
                'bio' => "Associé cofondateur contribuant à l'organisation et au pilotage technique de tout ce qui concerne la construction, l'architecture et les domaines connexes.",
                'image' => '/assets/images/membres/moise.jpg',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'ABA NZABABERA ELYSE',
                'role' => 'Membre Fondateur',
                'category' => 'fondateur',
                'bio' => "Associé cofondateur jouant un rôle clé dans la conception mécanique et l'implémentation des projets physiques.",
                'image' => '/assets/images/membres/elyse.jpg',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'BAHATI KASONGO JOSUE',
                'role' => 'Membre Fondateur',
                'category' => 'fondateur',
                'bio' => "Associé cofondateur assurant la coordination générale et la direction stratégique des innovations.",
                'image' => '/assets/images/membres/josue_b.jpg',
                'order' => 5,
                'is_active' => true,
            ],

            // Équipe Opérationnelle
            [
                'name' => 'Prince Malano',
                'role' => 'Directeur R&D (Pôle LAB)',
                'category' => 'equipe',
                'bio' => 'Spécialisé en conception de systèmes embarqués, logique numérique et validation de prototypes.',
                'image' => '/assets/images/membres/prince.jpg',
                'order' => 6,
                'is_active' => true,
            ],
            [
                'name' => 'Christian Mwamba',
                'role' => 'Responsable Atelier (Pôle WORKSHOP)',
                'category' => 'equipe',
                'bio' => 'Expert en impression 3D, usinage mécanique de précision, assemblage mécanique et soudure.',
                'image' => '/assets/images/membres/christian.jpg',
                'order' => 7,
                'is_active' => true,
            ],
            [
                'name' => 'Eliezer Kabulo',
                'role' => 'Ingénieur IoT et Réseaux',
                'category' => 'equipe',
                'bio' => 'En charge du déploiement des infrastructures connectées IoT, de la supervision cloud et réseau.',
                'image' => '/assets/images/membres/eliezer.jpg',
                'order' => 8,
                'is_active' => true,
            ],
            [
                'name' => 'Sarah Kasinga',
                'role' => 'Développeuse Fullstack & IA',
                'category' => 'equipe',
                'bio' => 'Développe les interfaces logicielles (web/mobile), le backend applicatif et les modèles d\'intelligence artificielle.',
                'image' => '/assets/images/membres/sarah.jpg',
                'order' => 9,
                'is_active' => true,
            ],
        ];

        foreach ($members as $data) {
            TeamMember::updateOrCreate(
                ['name' => $data['name']],
                $data
            );
        }
    }
}
