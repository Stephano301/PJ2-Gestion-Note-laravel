<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Création de la table notes
     */
    public function up(): void
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->id();

            // Clé étrangère → relation One-to-Many
            $table->foreignId('etudiant_id')
                  ->constrained('etudiants')
                  ->onDelete('cascade');   // Si on supprime l'étudiant, ses notes sont supprimées aussi

            $table->string('matiere', 100);                      // Nom de la matière
            $table->decimal('note', 4, 2);                       // Note ex: 14.50 (max 20.00)
            $table->unsignedTinyInteger('coefficient')->default(1); // Coefficient 1, 2, 3...
            $table->date('date_note');                            // Date de l'évaluation
            $table->timestamps();
        });
    }

    /**
     * Suppression de la table
     */
    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};