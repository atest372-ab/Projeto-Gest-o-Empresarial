<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique(); // Para navegação/URL 
            $table->foreignId('owner_id')->constrained('users')->onDelete('cascade'); // Dono do Tenant

            // Configurações independentes (Branding/Preferências) em JSON
            $table->json('settings')->nullable();

            // Subscrição de Planos Básico
            $table->string('plan_type')->default('free_trial');
            $table->timestamp('trial_ends_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
