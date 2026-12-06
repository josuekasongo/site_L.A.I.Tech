<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('type')->default('labo'); // 'labo' (R&D) ou 'atelier' (Fabrication/Prototypage)
            $table->string('category')->nullable(); // ex: 'IA & Robotique', 'Solaire', 'Menuiserie', 'Électronique'
            $table->string('client')->nullable();
            $table->date('date')->nullable();
            $table->text('description');
            $table->string('image')->nullable();
            $table->string('link')->nullable();
            $table->string('status')->default('Terminé'); // 'En cours', 'Terminé', 'En test'
            $table->integer('order')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
