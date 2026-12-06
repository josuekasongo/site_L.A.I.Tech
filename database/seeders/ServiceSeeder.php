<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title' => 'Informatique',
                'slug' => 'informatique',
                'icon' => '💻',
                'image' => '/assets/images/expertise_info.png',
                'description' => "Développement de logiciels sur mesure (Web, Mobile, Desktop), administration système et intégration d'algorithmes d'Intelligence Artificielle.",
                'key_points' => [
                    'Applications Web, Mobile et Desktop',
                    'Intelligence Artificielle et Machine Learning',
                    'Base de données et Cloud',
                    'Administration système',
                ],
                'order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Électricité et Électronique',
                'slug' => 'electricite-electronique',
                'icon' => '⚡',
                'image' => '/assets/images/expertise_elec.png',
                'description' => 'Installations électriques professionnelles, conception de circuits imprimés PCB sur mesure, intégration de capteurs et maintenance industrielle.',
                'key_points' => [
                    'Installations électriques',
                    'Conception de circuits PCB',
                    'Mesures et capteurs intelligents',
                    'Maintenance électrique',
                ],
                'order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Robotique et Systèmes Embarqués',
                'slug' => 'robotique-embarquee',
                'icon' => '🤖',
                'image' => '/assets/images/expertise_robo.png',
                'description' => 'Programmation de microcontrôleurs (Arduino, ESP32, STM32), conception de robots autonomes et intégration de drones pour applications civiles.',
                'key_points' => [
                    'Arduino / ESP32 / Raspberry Pi',
                    'Création de robots autonomes',
                    'Drones et systèmes mobiles',
                    'Automatisation et Microprogrammation',
                ],
                'order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Menuiserie',
                'slug' => 'menuiserie',
                'icon' => '🪵',
                'image' => '/assets/images/expertise_menuiserie.png',
                'description' => "Conception et fabrication d'ouvrages en bois sur mesure : meubles, portes, fenêtres et agencement intérieur avec des matériaux de qualité et un savoir-faire artisanal.",
                'key_points' => [
                    'Meubles et mobilier sur mesure',
                    'Portes et fenêtres en bois',
                    'Agencement et décoration intérieure',
                    'Fabrication de charpentes',
                ],
                'order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Domotique et Bâtiment Intelligent',
                'slug' => 'domotique',
                'icon' => '🏠',
                'image' => '/assets/images/expertise_domotique.png',
                'description' => "Automatisation résidentielle et tertiaire, gestion intelligente de l'énergie, serrures connectées et contrôle d'accès à distance.",
                'key_points' => [
                    "Contrôle d'éclairage et ouvrants",
                    'Sécurité et vidéosurveillance IP',
                    'Gestion thermique intelligente',
                    'Scénarios personnalisés',
                ],
                'order' => 5,
                'is_active' => true,
            ],
            [
                'title' => 'Énergies Renouvelables',
                'slug' => 'energies-renouvelables',
                'icon' => '☀️',
                'image' => '/assets/images/expertise_energie.png',
                'description' => 'Dimensionnement, fourniture et installation de kits solaires photovoltaïques, éoliennes miniatures et stockage sur batteries lithium.',
                'key_points' => [
                    'Systèmes solaires autonomes et hybrides',
                    'Dimensionnement de parcs photovoltaïques',
                    'Solutions de pompage solaire',
                    "Maintenance d'onduleurs",
                ],
                'order' => 6,
                'is_active' => true,
            ],
            [
                'title' => 'Télécommunications et Réseaux',
                'slug' => 'telecom-reseaux',
                'icon' => '📡',
                'image' => '/assets/images/expertise_telecom.png',
                'description' => "Déploiement d'infrastructures réseaux filaires et sans fil, fibre optique, liaisons radio point-à-point et sécurité réseau.",
                'key_points' => [
                    'Câblage structuré et fibre optique',
                    'Réseaux Wi-Fi longue portée',
                    'Téléphonie VoIP et interphonie',
                    'Cybersécurité de base et pare-feu',
                ],
                'order' => 7,
                'is_active' => true,
            ],
            [
                'title' => 'Impression 3D et Prototypage Rapide',
                'slug' => 'impression-3d',
                'icon' => '🖨️',
                'image' => '/assets/images/expertise_3d.png',
                'description' => 'Modélisation CAO 3D, fabrication additive FDM/SLA de pièces fonctionnelles, boîtiers personnalisés et outillage d\'atelier.',
                'key_points' => [
                    'Modélisation 3D (SolidWorks, Fusion 360)',
                    'Impression filament et résine',
                    'Boîtiers électroniques sur mesure',
                    'Prototypage itératif rapide',
                ],
                'order' => 8,
                'is_active' => true,
            ],
            [
                'title' => 'Mécanique et Usinage',
                'slug' => 'mecanique-usinage',
                'icon' => '⚙️',
                'image' => '/assets/images/expertise_mecanique.png',
                'description' => 'Conception mécanique, usinage, découpe laser et soudure pour la réalisation de structures solides et de mécanismes sur mesure.',
                'key_points' => [
                    'Conception de structures mécaniques',
                    'Découpe et gravure laser CNC',
                    'Assemblage et soudure de précision',
                    'Maintenance mécanique',
                ],
                'order' => 9,
                'is_active' => true,
            ],
            [
                'title' => 'Maintenance et SAV',
                'slug' => 'maintenance-sav',
                'icon' => '🔧',
                'image' => '/assets/images/expertise_sav.png',
                'description' => 'Diagnostic approfondi, réparation de cartes électroniques, maintenance préventive et curative de systèmes technologiques complexes.',
                'key_points' => [
                    'Diagnostic électronique au banc',
                    'Réparation multi-marques',
                    'Contrats de maintenance préventive',
                    'Support technique et assistance',
                ],
                'order' => 10,
                'is_active' => true,
            ],
        ];

        foreach ($services as $data) {
            Service::updateOrCreate(
                ['title' => $data['title']],
                $data
            );
        }
    }
}
