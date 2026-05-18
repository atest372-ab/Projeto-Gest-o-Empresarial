<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    // Só cria a tabela se ela ainda não existir na base de dados
    if (!Schema::hasTable('company_settings')) {
        Schema::create('company_settings', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->text('encrypted_nif'); // Cifrado conforme a regra RGPD
            $table->text('encrypted_address')->nullable();
            $table->text('encrypted_postal_code')->nullable();
            $table->text('encrypted_locality')->nullable();
            $table->string('logo_path')->nullable(); 
            $table->timestamps();
        });
    }
}

    public function down(): void
    {
        Schema::dropIfExists('company_settings');
    }
};