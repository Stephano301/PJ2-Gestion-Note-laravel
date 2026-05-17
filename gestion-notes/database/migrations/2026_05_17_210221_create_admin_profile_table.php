<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_profile', function (Blueprint $table) {
            $table->id();
            $table->string('nom')->default('Administrateur');
            $table->string('email')->default('admin@gestion-notes.com');
            $table->string('photo')->nullable(); // chemin de la photo
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_profile');
    }
};