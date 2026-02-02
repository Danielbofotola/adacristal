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
        Schema::create('restaurant_menu', function (Blueprint $table) {
            $table->id();
            $table->string('nom_article');
            $table->text('description')->nullable();
            $table->decimal('prix', 8, 2);
            $table->enum('type', ['entree', 'plat', 'dessert', 'boisson', 'cocktail']);
            $table->string('photo_article')->nullable();
            $table->boolean('est_disponible')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('restaurant_menu');
    }
};
