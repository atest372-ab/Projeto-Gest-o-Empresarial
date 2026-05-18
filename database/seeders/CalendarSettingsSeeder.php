<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CalendarType;
use App\Models\CalendarAction;

class CalendarSettingsSeeder extends Seeder
{
    public function run(): void
    {
        // Seed de Tipos com cores associadas para os eventos do FullCalendar
        CalendarType::updateOrCreate(['name' => 'Reunião Presencial'], ['color' => '#10b981']); // Verde
        CalendarType::updateOrCreate(['name' => 'Videoconferência / Teams'], ['color' => '#3b82f6']); // Azul
        CalendarType::updateOrCreate(['name' => 'Chamada Telefónica'], ['color' => '#f59e0b']); // Amarelo
        CalendarType::updateOrCreate(['name' => 'Email / Prospeção'], ['color' => '#6366f1']); // Roxo

        // Seed de Ações do Calendário
        CalendarAction::updateOrCreate(['name' => 'Apresentação Comercial']);
        CalendarAction::updateOrCreate(['name' => 'Negociação de Proposta']);
        CalendarAction::updateOrCreate(['name' => 'Suporte Técnico / Pós-Venda']);
        CalendarAction::updateOrCreate(['name' => 'Revisão de Requisitos']);
    }
}