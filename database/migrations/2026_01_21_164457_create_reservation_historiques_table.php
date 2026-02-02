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
        Schema::create('reservation_historiques', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('demande_reservation_id');
            $table->string('action'); // 'created', 'updated', 'status_changed', 'deleted'
            $table->string('ancien_statut')->nullable();
            $table->string('nouveau_statut')->nullable();
            $table->text('description')->nullable();
            $table->string('utilisateur')->nullable();
            $table->json('ancien_donnees')->nullable();
            $table->json('nouveau_donnees')->nullable();
            $table->timestamps();
            
            $table->foreign('demande_reservation_id')->references('id')->on('demandes_reservations')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservation_historiques');
    }
};
