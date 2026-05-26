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
        $tenantId = Auth::user()->tenant_id;

        // Carrega apenas as atividades pertencentes à organização ativa
        $activities = CalendarActivity::with(['entity', 'type', 'action'])
            ->where('tenant_id', $tenantId)
            ->where('user_id', Auth::id())
            ->get();

        // Dados auxiliares globais e entidades estritamente filtradas pelo tenant_id ativo
        $types = CalendarType::all();
        $actions = CalendarAction::all();
        $entities = Entity::select('id', 'name', 'type')
            ->where('tenant_id', $tenantId)
            ->get();

        return Inertia::render('Calendar/Index', [
            'events' => $activities,
            'calendarTypes' => $types,
            'calendarActions' => $actions,
            'entities' => $entities
        ]);
    }

    public function store(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required',
            'duration' => 'required|integer|min:5',
            'entity_id' => [
                'nullable',
                // Garante que a entidade selecionada realmente pertence à organização ativa
                'exists:entities,id,tenant_id,' . $tenantId
            ],
            'calendar_type_id' => 'nullable|exists:calendar_types,id',
            'calendar_action_id' => 'nullable|exists:calendar_actions,id',
            'share_with' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['tenant_id'] = $tenantId; // Injeção de segurança forçada

        CalendarActivity::create($validated);

        return redirect()->back()->with('success', 'Atividade agendada com sucesso!');
    }
}