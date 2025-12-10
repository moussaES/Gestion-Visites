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
        Schema::create('visites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamp('date_arrivee');
            $table->timestamp('date_sortie')->nullable();
            $table->string('motif');
            $table->string('personne_rencontree');
            $table->enum('statut', ['EN_COURS', 'TERMINEE'])->default('EN_COURS');
            $table->timestamps();
            
            // Index pour améliorer les performances
            $table->index('statut');
            $table->index('date_arrivee');
            $table->index(['client_id', 'date_arrivee']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visites');
    }
};