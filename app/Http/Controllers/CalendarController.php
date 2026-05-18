<?php

namespace App\Http\Controllers;

use App\Models\CalendarActivity;
use App\Models\CalendarType;
use App\Models\CalendarAction;
use App\Models\Entity;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    public function index(): Response
    {
        // Carrega todas as atividades com os respetivos relacionamentos para o FullCalendar
        $activities = CalendarActivity::with(['entity', 'type', 'action'])
            ->where('user_id', Auth::id())
            ->get();

        // Dados auxiliares para popular os seletores (Selects) do formulário de agendamento
        $types = CalendarType::all();
        $actions = CalendarAction::all();
        $entities = Entity::select('id', 'name', 'type')->get();

        return Inertia::render('Calendar/Index', [
            'events' => $activities,
            'calendarTypes' => $types,
            'calendarActions' => $actions,
            'entities' => $entities
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required',
            'duration' => 'required|integer|min:5',
            'entity_id' => 'nullable|exists:entities,id',
            'calendar_type_id' => 'nullable|exists:calendar_types,id',
            'calendar_action_id' => 'nullable|exists:calendar_actions,id',
            'share_with' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();

        CalendarActivity::create($validated);

        return redirect()->back()->with('success', 'Atividade agendada com sucesso!');
    }
}