<?php

namespace App\Http\Controllers;

use App\Models\Entity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;

class EntityController extends Controller
{
    public function index(string $type)
    {
        // Usa os Scopes que criámos no Model de manhã
        $entities = Entity::query()
            ->when($type === 'cliente', fn($q) => $q->clients())
            ->when($type === 'fornecedor', fn($q) => $q->providers())
            ->orderBy('name')
            ->get();

        return Inertia::render('entities/Index', [
            'entities' => $entities,
            'type' => $type
        ]);
    }

    public function create(Request $request)
    {
        $type = $request->query('type', 'cliente');
        
        return Inertia::render('entities/Create', [
            'type' => $type
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type'         => 'required|in:cliente,fornecedor',
            'name'         => 'required|string|max:255',
            'nif'          => 'required|string|max:20',
            'email'        => 'nullable|email|max:255',
            'address'      => 'nullable|string|max:255',
            'postal_code'  => 'nullable|string|max:10',
            'city'         => 'nullable|string|max:255',
            'phone'        => 'nullable|string|max:20',
            'gdpr_consent' => 'required|boolean',
        ]);

        // Lógica de numeração: Pega no último número e soma 1
        $lastNumber = Entity::max('number') ?? 1000;
        $validated['number'] = $lastNumber + 1;

        Entity::create($validated);

        return Redirect::to("/entities/{$request->type}")
            ->with('success', ucfirst($request->type) . ' criado com sucesso!');
    }

    public function edit(string $type, int $id)
    {
        $entity = Entity::findOrFail($id);

        return Inertia::render('entities/Edit', [
            'entity' => $entity,
            'type' => $type
        ]);
    }

    public function update(Request $request, int $id)
    {
        $entity = Entity::findOrFail($id);

        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'nif'          => 'required|string|max:20',
            'email'        => 'nullable|email|max:255',
            'address'      => 'nullable|string|max:255',
            'postal_code'  => 'nullable|string|max:10',
            'city'         => 'nullable|string|max:255',
            'phone'        => 'nullable|string|max:20',
            'gdpr_consent' => 'required|boolean',
        ]);

        $entity->update($validated);

        return Redirect::route('entities.index', ['type' => $entity->type])
            ->with('success', ucfirst($entity->type) . ' atualizado com sucesso!');
    }

    public function show(string $type, int $id)
    {
        $entity = Entity::with('contacts')->findOrFail($id);

        return Inertia::render('entities/Show', [
            'entity' => $entity,
            'type' => $type
        ]);
    }
}