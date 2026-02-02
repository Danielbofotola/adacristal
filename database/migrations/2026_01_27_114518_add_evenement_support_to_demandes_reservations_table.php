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
        Schema::table('demandes_reservations', function (Blueprint $table) {
            $table->foreignId('evenement_id')->nullable()->after('chambre_id')->constrained('evenements')->onDelete('cascade');
            $table->integer('nombre_participants')->nullable()->after('heure_fin');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('demandes_reservations', function (Blueprint $table) {
            $table->dropForeign(['evenement_id']);
            $table->dropColumn(['evenement_id', 'nombre_participants']);
        });
    }
};
