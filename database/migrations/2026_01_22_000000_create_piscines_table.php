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
        Schema::create('piscines', function (Blueprint $table) {
            $table->id();
            $table->string('nom_piscine')->unique();
            $table->string('type_piscine')->nullable();
            $table->integer('capacite')->nullable();
            $table->decimal('prix_heure', 10, 2)->default(0);
            $table->text('description')->nullable();
            $table->enum('disponibilite', ['actif', 'inactif'])->default('actif');
            $table->timestamps();
        });

        Schema::create('piscine_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('piscine_id')->constrained('piscines')->onDelete('cascade');
            $table->string('photo_path');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('piscine_photos');
        Schema::dropIfExists('piscines');
    }
};
