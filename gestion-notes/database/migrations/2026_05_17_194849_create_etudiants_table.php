<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Création de la table etudiants
     */
    public function up(): void
    {
        Schema::create('etudiants', function (Blueprint $table) {
            $table->id();                                          // Clé primaire auto-incrémentée
            $table->string('nom', 100);                           // Nom de famille
            $table->string('prenom', 100);                        // Prénom
            $table->string('email', 150)->unique();               // Email unique
            $table->string('telephone', 20)->nullable();          // Téléphone (optionnel)
            $table->date('date_naissance')->nullable();           // Date de naissance (optionnel)
            $table->text('adresse')->nullable();                  // Adresse (optionnel)
            $table->timestamps();                                 // created_at + updated_at
        });
    }

    /**
     * Suppression de la table
     */
    public function down(): void
    {
        Schema::dropIfExists('etudiants');
    }
};