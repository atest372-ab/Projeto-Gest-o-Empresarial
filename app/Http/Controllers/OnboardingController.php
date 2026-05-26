<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class OnboardingController extends Controller
{
    /**
     * Exibe o ecrã do Wizard de Onboarding
     */
    public function index(Request $request)
    {
        // Obtém o tenant atual da sessão
        $tenantId = session('current_tenant_id');
        $tenant = \App\Models\Tenant::find($tenantId);

        if (!$tenant) {
            return redirect()->route('dashboard')->with('error', 'Nenhum Workspace ativo encontrado.');
        }

        return Inertia::render('Onboarding/Wizard', [
            'tenant' => [
                'id' => $tenant->id,
                'name' => $tenant->name,
                'settings' => $tenant->settings ?? [],
            ]
        ]);
    }

    /**
     * Guarda as configurações do Wizard no campo JSON
     */
    public function save(Request $request)
    {
        $tenantId = session('current_tenant_id');
        $tenant = \App\Models\Tenant::findOrFail($tenantId);

        // Validação flexível para os passos do Wizard
        $validated = $request->validate([
            'branding.primary_color' => 'nullable|string|max:7',
            'branding.logo_url'      => 'nullable|url',
            'preferences.language'   => 'required|string|in:pt,en,es',
            'preferences.timezone'   => 'required|string',
            'preferences.currency'   => 'required|string|max:3',
        ]);

        // Atualiza a coluna settings (JSON castado para array no modelo)
        $tenant->settings = array_merge($tenant->settings ?? [], $validated);
        $tenant->save();

        return redirect()->route('dashboard')->with('success', 'Configuração inicial concluída com sucesso!');
    }
}