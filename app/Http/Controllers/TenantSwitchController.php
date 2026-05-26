<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str; 
use App\Models\Tenant;

class TenantSwitchController extends Controller
{
    // 1. Rota para trocar o Tenant Ativo
    public function switch(Request $request)
    {
        $request->validate([
            'tenant_id' => 'required|exists:tenants,id'
        ]);

        /** @var \App\Models\User|null $user */
        $user = Auth::user(); 
        
        if ($user) {
            // Atualiza diretamente o tenant do utilizador para o MVP da apresentação
            $user->tenant_id = $request->tenant_id;
            $user->save();
        }

        // 🚀 Sincronizado com o DashboardController usando 'current_tenant_id'
        session(['current_tenant_id' => $request->tenant_id]);

        return redirect()->back()->with('success', 'Workspace alterado com sucesso!');
    }

    // 2. Rota rápida para criar um novo Tenant (Self-Service Onboarding simples)
    public function store(Request $request)
    {
        // 🚀 Adicionada a regra 'unique:tenants,name' para evitar o erro 500 do MySQL
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:tenants,name',
        ]);

        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        $tenant = Tenant::create([
            'name'     => $validated['name'],
            'slug'     => Str::slug($validated['name']),
            'owner_id' => $user ? $user->id : null,
        ]);
        
        session(['current_tenant_id' => $tenant->id]);

        return redirect()->back()->with('success', 'Novo Tenant criado e ativo!');
    }
}