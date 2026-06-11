<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
       Schema::create('clients', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade'); 
    $table->foreignId('agent_id')->nullable()->constrained('users')->onDelete('set null'); 
    $table->string('nom');
    $table->string('prenom')->nullable();
    $table->string('email')->unique();
    $table->string('telephone')->nullable();
    $table->string('adresse')->nullable();
    $table->string('type_pref')->nullable();
    $table->decimal('budget_min', 12, 2)->nullable();
    $table->decimal('budget_max', 12, 2)->nullable();
    $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
