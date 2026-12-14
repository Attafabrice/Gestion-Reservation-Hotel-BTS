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
        Schema::create('chambres', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique();
            $table->unsignedSmallInteger('etage')->nullable();
            $table->longText('description')->nullable();
            $table->unsignedSmallInteger('capacite')->nullable();
            $table->unsignedSmallInteger('surface')->nullable();
            $table->string('image');
            $table->foreignId('type_chambre_id')->constrained('type_chambres')->restrictOnDelete();
            $table->enum('statut', ['libre', 'occupee', 'maintenance'])->default('libre')->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chambres');
    }
};
