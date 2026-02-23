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
            $table->string('title');        // Nom du projet (ex: ScolarTech v1)
            $table->string('category');     // Catégorie (Éducation, PME, Web)
            $table->string('image_url');    // Lien vers l'image de présentation
            $table->text('description');    // Ce que le projet a apporté au client
            $table->string('client_name');  // Nom du client à Abidjan ou ailleurs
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
