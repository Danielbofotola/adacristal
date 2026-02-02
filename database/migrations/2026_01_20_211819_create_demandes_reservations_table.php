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
            Schema::create('demandes_reservations', function (Blueprint $table) {
                $table->id();
                $table->string('nom_client');
                $table->string('email_client');
                $table->string('telephone_client');
                
                // Type de service (Hôtel ou Salle de Conférence)
                $table->enum('type_service', ['hotel', 'conference', 'restaurant', 'club']);
                
                // Références optionnelles selon le service choisi
                $table->unsignedBigInteger('chambre_id')->nullable();
                $table->unsignedBigInteger('salle_id')->nullable();
                
                // Dates précises pour éviter les erreurs de chevauchement
                $table->date('date_debut'); 
                $table->date('date_fin')->nullable(); // Pour l'hôtel (date de départ)
                
                $table->text('message_client')->nullable();
                $table->enum('statut', ['en_attente', 'confirme', 'annule'])->default('en_attente');
                
                // Contraintes de clés étrangères
                $table->foreign('chambre_id')->references('id')->on('chambres')->onDelete('set null');
                $table->foreign('salle_id')->references('id')->on('salles_conference')->onDelete('set null');
                
                $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demandes_reservations');
    }
};
