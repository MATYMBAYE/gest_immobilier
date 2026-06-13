<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contrats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->onDelete('cascade');
            $table->string('numero')->unique();
            $table->string('type'); // Contrat de Vente / Contrat de Bail
            $table->text('clauses_particulieres')->nullable();
            $table->string('statut')->default('Brouillon'); // Brouillon, Généré
            $table->timestamp('genere_le')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contrats');
    }
};