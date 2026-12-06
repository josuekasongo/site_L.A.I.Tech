<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name')->nullable();
            $table->string('hero_badge')->nullable();
            $table->string('hero_title_line1')->nullable();
            $table->string('hero_title_line2')->nullable();
            $table->string('hero_subtitle')->nullable();
            $table->text('hero_description')->nullable();
            $table->json('hero_slides')->nullable();
            $table->string('phone')->nullable();
            $table->string('whatsapp_number')->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->string('full_address')->nullable();
            $table->string('opening_hours_weekdays')->nullable();
            $table->string('opening_hours_saturday')->nullable();
            $table->string('opening_status')->nullable();
            $table->text('footer_description')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('tiktok_url')->nullable();
            $table->timestamps();
        });

        DB::table('site_settings')->insert([
            'site_name' => 'L.A.I. TECH',
            'hero_badge' => 'Innovation et Technologie',
            'hero_title_line1' => 'Laboratoire et Atelier des',
            'hero_title_line2' => 'Innovations Technologiques',
            'hero_subtitle' => "« De l'idée à l'innovation, de l'innovation à la réalisation. »",
            'hero_description' => "Nous concevons, fabriquons et maintenons des solutions technologiques modernes, fiables et adaptées aux besoins des particuliers, des entreprises et des industries.",
            'hero_slides' => json_encode([
                'hero/hero_bg_1.jpg',
                'hero/hero_bg_2.jpg',
                'hero/hero_bg_3.jpg',
                'hero/hero_bg_4.jpg',
            ]),
            'phone' => '+243 993676906',
            'whatsapp_number' => '243993676906',
            'email' => 'laitech64@gmail.com',
            'address' => 'Goma, RDC',
            'full_address' => 'Goma, République Démocratique du Congo',
            'opening_hours_weekdays' => 'Lundi - Vendredi : 8h00 - 17h00',
            'opening_hours_saturday' => 'Samedi : 9h00 - 14h00',
            'opening_status' => 'Atelier ouvert aux visites',
            'footer_description' => 'Laboratoire et Atelier des Innovations Technologiques. Recherche, Conception, Prototypage et Maintenance.',
            'facebook_url' => null,
            'instagram_url' => null,
            'linkedin_url' => null,
            'tiktok_url' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
