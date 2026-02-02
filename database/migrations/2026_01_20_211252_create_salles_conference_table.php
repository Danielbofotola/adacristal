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
        Schema::create('salles_conference', function (Blueprint $table) {
            $table->id();
            $table->string('nom_salle');
            $table->integer('capacite');
            $table->text('equipements')->nullable(); // Liste des équipements disponibles
            $table->decimal('prix_location', 8, 2);
            $table->boolean('disponibilite')->default(true);
            $table->text('photo_salle')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salles_conference');
    }
};
