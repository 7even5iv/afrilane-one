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
        Schema::create('interventions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->foreignId('technicien_id')->constrained('users')->onDelete('cascade'); // Le technicien est un User
            $table->string('titre'); // Ex: Installation Fibre
            $table->text('description');
            $table->enum('statut', ['planifie', 'en_cours', 'termine', 'valide'])->default('planifie');
            $table->dateTime('date_debut');
            $table->dateTime('date_fin')->nullable();
            $table->text('signature_client_path')->nullable(); // Image de la signature
            $table->text('rapport_pdf_path')->nullable(); // Lien du PDF final
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interventions');
    }
};
