<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void{
       Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('code_reservation', 30)->unique();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('chambre_id')->constrained('chambres')->restrictOnDelete();
            $table->foreignId('type_reservation_id')->constrained('type_reservations')->restrictOnDelete();
            $table->date('date_debut');
            $table->date('date_fin');
            $table->time('heure_debut')->nullable();
            $table->time('heure_fin')->nullable();
            $table->unsignedInteger('nombre_jours')->nullable();
            $table->unsignedInteger('nombres_heures')->nullable();
            $table->unsignedInteger('prix_total');
            $table->enum('statut', ['en_attente', 'confirmee', 'annulee', 'terminee'])->default('en_attente');
            $table->timestamps();
            $table->softDeletes();
            $table->index(['chambre_id', 'statut', 'date_debut', 'date_fin'], 'reservations_disponibilite_idx');
            $table->index('statut');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
