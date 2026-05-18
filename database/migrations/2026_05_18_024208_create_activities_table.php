<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->date('date');
            $table->time('time');
            $table->integer('duration_minutes')->default(30);
            $table->foreignId('entity_id')->nullable()->constrained('entities')->onDelete('cascade');
            $table->string('activity_type'); // Ex: Reunião, Chamada (Alimentado por Configurações)
            $table->string('action_status'); // Ex: Agendado, Realizado
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Utilizador que agendou
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};