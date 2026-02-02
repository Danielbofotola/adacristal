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
            $table->foreignId('piscine_id')->nullable()->constrained('piscines')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('demandes_reservations', function (Blueprint $table) {
            $table->dropForeignIdFor('Piscine', 'piscine_id');
            $table->dropColumn('piscine_id');
        });
    }
};
