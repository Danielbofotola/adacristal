<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restaurant_menu_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_menu_id')->constrained('restaurant_menu')->cascadeOnDelete();
            $table->string('photo_path');
            $table->string('description')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurant_menu_photos');
    }
};
