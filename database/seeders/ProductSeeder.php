<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'title' => 'Kit d\'Initiation Arduino Complet',
                'category' => 'electronique',
                'description' => 'Idéal pour débuter en robotique. Comprend carte Arduino Uno, capteurs, LED, câbles et manuel en français.',
                'price' => '45.000 FC',
                'badge' => 'Populaire',
                'stock_status' => 'En stock',
                'is_featured' => true,
                'is_active' => true,
                'order' => 1,
            ],
            [
                'title' => 'Module ESP32 NodeMCU Wi-Fi et BT',
                'category' => 'electronique',
                'description' => 'Microcontrôleur ultra-puissant doté de connexions sans fil. Idéal pour vos projets d\'Internet des Objets (IoT).',
                'price' => '12.500 FC',
                'badge' => 'IoT',
                'stock_status' => 'En stock',
                'is_featured' => true,
                'is_active' => true,
                'order' => 2,
            ],
            [
                'title' => 'Panneau Solaire Monocristallin 150W',
                'category' => 'elec',
                'description' => 'Rendement optimal même en cas de faible ensoleillement. Cellules de haute qualité, résistant aux intempéries.',
                'price' => '180.000 FC',
                'badge' => '-10%',
                'stock_status' => 'En stock',
                'is_featured' => true,
                'is_active' => true,
                'order' => 3,
            ],
            [
                'title' => 'Multimètre Numérique Automatique',
                'category' => 'elec',
                'description' => 'Pour mesurer tension, courant, résistance et continuité. Écran rétroéclairé, boîtier anti-choc et sondes incluses.',
                'price' => '65.000 FC',
                'badge' => 'Pro',
                'stock_status' => 'En stock',
                'is_featured' => false,
                'is_active' => true,
                'order' => 4,
            ],
            [
                'title' => 'Routeur Wi-Fi Haute Puissance 4G/5G',
                'category' => 'info',
                'description' => 'Couverture longue portée avec antennes à gain élevé. Compatible tout opérateur avec port SIM intégré.',
                'price' => '120.000 FC',
                'badge' => 'Réseau',
                'stock_status' => 'En stock',
                'is_featured' => false,
                'is_active' => true,
                'order' => 5,
            ],
            [
                'title' => 'Bobine Filament PLA Pro 1.75mm (1kg)',
                'category' => 'proto',
                'description' => 'Filament de qualité supérieure pour imprimantes 3D. Excellente adhérence sans déformation thermique (plusieurs coloris).',
                'price' => '55.000 FC',
                'badge' => '3D Print',
                'stock_status' => 'En stock',
                'is_featured' => false,
                'is_active' => true,
                'order' => 6,
            ],
            [
                'title' => 'Pack de Capteurs pour Bâtiment Intelligent',
                'category' => 'construction',
                'description' => 'Détecteur de présence PIR, capteur d\'inondation, détecteur de fumée et thermostat connecté.',
                'price' => '95.000 FC',
                'badge' => 'Smart Home',
                'stock_status' => 'En stock',
                'is_featured' => true,
                'is_active' => true,
                'order' => 7,
            ],
            [
                'title' => 'Moteur Pas-à-Pas Nema 17 Haute Précision',
                'category' => 'meca',
                'description' => 'Couple élevé de 4.2 kg.cm, idéal pour imprimantes 3D, machines CNC et axes robotiques.',
                'price' => '28.000 FC',
                'badge' => 'Robotics',
                'stock_status' => 'En stock',
                'is_featured' => false,
                'is_active' => true,
                'order' => 8,
            ],
            [
                'title' => 'Kit Peinture et Finition Technique',
                'category' => 'vitrine',
                'description' => 'Apprêt spécial plastique et métal, peintures techniques haute résistance pour vos boîtiers et prototypes.',
                'price' => '38.000 FC',
                'badge' => 'Finition',
                'stock_status' => 'En stock',
                'is_featured' => false,
                'is_active' => true,
                'order' => 9,
            ],
        ];

        foreach ($products as $data) {
            Product::updateOrCreate(
                ['title' => $data['title']],
                $data
            );
        }
    }
}
