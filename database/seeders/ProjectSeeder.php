<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            // Projets Pôle LABO (R&D)
            [
                'title' => 'Interrupteur Crépusculaire Intelligent',
                'type' => 'labo',
                'category' => 'L.A.I Smart - Domotique',
                'status' => 'Tests Électroniques',
                'description' => "Système intelligent détectant la luminosité ambiante pour allumer/éteindre automatiquement l'éclairage avec mode de dérogation manuel et gestion des seuils paramétrables.",
                'image' => '/assets/images/projet_crepusculaire.png',
                'order' => 1,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Station Météo Connectée IoT',
                'type' => 'labo',
                'category' => 'L.A.I Smart - Agro/Météo',
                'status' => 'Conception Firmware',
                'description' => 'Dispositif de mesure de température, humidité, pression atmosphérique et vitesse du vent transmettant les données en temps réel via réseau LoRa et 4G.',
                'image' => '/assets/images/expertise_energie.png',
                'order' => 2,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Module de Gestion Énergétique Hybride',
                'type' => 'labo',
                'category' => 'L.A.I Smart - Énergie',
                'status' => 'Modélisation CAO',
                'description' => 'Système de commutation automatique ultra-rapide entre énergie solaire photovoltaïque, réseau public et groupe électrogène avec monitoring sur application mobile.',
                'image' => '/assets/images/expertise_elec.png',
                'order' => 3,
                'is_featured' => false,
                'is_active' => true,
            ],

            // Projets Pôle ATELIER (Fabrication & Prototypage)
            [
                'title' => 'Boîtier Électronique Robuste Étanche IP66',
                'type' => 'atelier',
                'category' => 'Impression 3D & Usinage',
                'status' => 'Production Série',
                'description' => 'Conception et impression 3D de boîtiers industriels étanches en PETG renforcé pour la protection des circuits de commande en extérieur.',
                'image' => '/assets/images/expertise_3d.png',
                'order' => 4,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Châssis de Drone et Robot Mobile Tout-Terrain',
                'type' => 'atelier',
                'category' => 'Robotique & Mécanique',
                'status' => 'Assemblage Final',
                'description' => 'Usinage CNC et assemblage d\'une structure robotique tout-terrain en aluminium et fibre de verre conçue pour l\'inspection industrielle et l\'agriculture.',
                'image' => '/assets/images/expertise_robo.png',
                'order' => 5,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Table de Travail Connectée & Mobilier Technique',
                'type' => 'atelier',
                'category' => 'Menuiserie & Agencement',
                'status' => 'Livré',
                'description' => 'Mobilier d\'atelier sur mesure intégrant des goulottes d\'alimentation électrique sécurisées, éclairage LED orientable et support d\'instruments de mesure.',
                'image' => '/assets/images/expertise_menuiserie.png',
                'order' => 6,
                'is_featured' => false,
                'is_active' => true,
            ],
        ];

        foreach ($projects as $data) {
            Project::updateOrCreate(
                ['title' => $data['title']],
                $data
            );
        }
    }
}
