<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabela para os Tipos de Atividade
        if (!Schema::hasTable('calendar_types')) {
            Schema::create('calendar_types', function (Blueprint $table) {
                $table->id();
                $table->string('name'); 
                $table->string('color')->default('#3b82f6'); 
                $table->timestamps();
            });
        }

        // 2. Tabela para as Ações do Calendário
        if (!Schema::hasTable('calendar_actions')) {
            Schema::create('calendar_actions', function (Blueprint $table) {
                $table->id();
                $table->string('name'); 
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('calendar_actions');
        Schema::dropIfExists('calendar_types');
    }
};