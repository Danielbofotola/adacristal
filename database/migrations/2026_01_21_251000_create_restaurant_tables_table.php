<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restaurant_tables', function (Blueprint $table) {
            $table->id();
            $table->string('numero_table')->unique();
            $table->string('intitule')->nullable();
            $table->integer('capacite');
            $table->enum('localisation', ['interieur', 'exterieur', 'terrasse'])->default('interieur');
            $table->boolean('disponibilite')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurant_tables');
    }
};
