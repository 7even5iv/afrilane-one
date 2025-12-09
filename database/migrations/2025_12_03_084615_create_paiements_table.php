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
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etudiant_info_id')->constrained('etudiant_infos')->onDelete('cascade');
            $table->integer('montant'); // Ex: 50000
            $table->string('type_paiement'); // Orange Money, Cash...
            $table->date('date_paiement');
            $table->string('reference_transaction')->nullable(); // ID de transaction OM/MOMO
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};
