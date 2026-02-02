<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salle_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('salle_id')->constrained('salles_conference')->cascadeOnDelete();
            $table->string('photo_path');
            $table->string('description')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salle_photos');
    }
};
