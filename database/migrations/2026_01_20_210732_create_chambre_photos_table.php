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
            Schema::create('chambre_photos', function (Blueprint $table) {
                $table->id();
                // Clé étrangère vers la table chambres
                $table->foreignId('chambre_id')->constrained('chambres')->onDelete('cascade');
                $table->string('chemin_fichier'); // Stockage du chemin de l'image
                $table->boolean('est_principale')->default(false); // Pour savoir quelle photo afficher en premier
                $table->integer('ordre_affichage')->default(0);
                $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chambre_photos');
    }
};
