<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('nom_entreprise'); // Ex: Hôtel Sawa
            $table->string('contact_personne'); // Nom du gérant
            $table->string('telephone');
            $table->string('adresse');
            $table->string('localisation_gps')->nullable(); // "4.0511, 9.7679"
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
