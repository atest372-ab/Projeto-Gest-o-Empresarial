<?php

namespace App\Http\Controllers;

use App\Models\Entity;
use App\Models\Tenant; // Importação adicionada para o Módulo 3
use Illuminate\Http\Request;
use Inertia\Inertia;

class EntityController extends Controller
{
    private function getActiveTenantId()
    {
        // Retorna o tenant da sessão ou o primeiro do utilizador como fallback de segurança
        return session('active_tenant_id') ?? auth()->user()->tenants->first()->id ?? null;
    }

    public function index(Request $request, $type)
    {
        $tenantId = $this->getActiveTenantId();

        // Filtra estritamente pelo tipo E pelo tenant ativo na sessão
        $entities = Entity::where('tenant_id', $tenantId)
            ->where('type', $type)
            ->orderBy('name')
            ->get();

        return Inertia::render('entities/Index', [
            'entities' => $entities,
            'type' => $type
        ]);
    }

    public function create(Request $request)
    {
        return Inertia::render('entities/Create', [
            'type' => $request->query('type', 'cliente')
        ]);
    }

    public function store(Request $request)
    {
        $tenantId = $this->getActiveTenantId();
        $tenant = Tenant::findOrFail($tenantId);

        // Regra do Módulo 3: Bloqueio do Plano Free Trial (Máx 3 Entidades)
        if ($tenant->plan_type === 'free_trial') {
            $currentCount = Entity::where('tenant_id', $tenantId)->count();
            if ($currentCount >= 3) {
                return redirect()->back()->with('error', 'Limite de 3 clientes/fornecedores atingido no Plano Free Trial. Efetue o upgrade para continuar a expandir!');
            }
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nif' => 'required|string|max:9',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'zip_code' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:255',
            'type' => 'required|in:cliente|fornecedor',
        ]);

        // Injeta automaticamente o ID do tenant ativo antes de salvar na base de dados
        Entity::create(array_merge($validated, ['tenant_id' => $tenantId]));

        return redirect()->route('entities.index', ['type' => $request->type])
            ->with('success', 'Registo criado com sucesso na organização ativa.');
    }

    public function edit($type, $id)
    {
        $tenantId = $this->getActiveTenantId();

        // Garante que o utilizador não consegue editar um ID de outro Tenant mudando a URL
        $entity = Entity::where('tenant_id', $tenantId)
            ->where('id', $id)
            ->firstOrFail();

        return Inertia::render('entities/Edit', [
            'entity' => $entity,
            'type' => $type
        ]);
    }

    public function update(Request $request, $id)
    {
        $tenantId = $this->getActiveTenantId();

        $entity = Entity::where('tenant_id', $tenantId)
            ->where('id', $id)
            ->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nif' => 'required|string|max:9',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'zip_code' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:255',
        ]);

        $entity->update($validated);

        return redirect()->route('entities.index', ['type' => $entity->type])
            ->with('success', 'Registo atualizado com sucesso.');
    }

    public function destroy($id)
    {
        $tenantId = $this->getActiveTenantId();

        $entity = Entity::where('tenant_id', $tenantId)
            ->where('id', $id)
            ->firstOrFail();

        $type = $entity->type;
        $entity->delete();

        return redirect()->route('entities.index', ['type' => $type])
            ->with('success', 'Registo removido com sucesso.');
    }
}