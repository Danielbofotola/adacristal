<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('demandes_reservations', function (Blueprint $table) {
            $table->index('chambre_id');
            $table->index('statut');
            $table->index(['date_debut', 'date_fin']);
        });
    }

    public function down(): void
    {
        Schema::table('demandes_reservations', function (Blueprint $table) {
            $table->dropIndex(['chambre_id']);
            $table->dropIndex(['statut']);
            $table->dropIndex(['date_debut', 'date_fin']);
        });
    }
};
