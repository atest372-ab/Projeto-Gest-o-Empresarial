<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('calendar_activities')) {
            Schema::create('calendar_activities', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->date('date');
                $table->time('time');
                $table->integer('duration'); // Em minutos
                
                // Campos de partilha/conhecimento exigidos pelo guião
                $table->string('share_with')->nullable(); 
                $table->text('notes')->nullable(); 

                // Relacionamentos estruturais do ERP
                $table->foreignId('entity_id')->nullable()->constrained('entities')->onDelete('set null');
                $table->foreignId('calendar_type_id')->nullable()->constrained('calendar_types')->onDelete('set null');
                $table->foreignId('calendar_action_id')->nullable()->constrained('calendar_actions')->onDelete('set null');
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); 
                
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('calendar_activities');
    }
};