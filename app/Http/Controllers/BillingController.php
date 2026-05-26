<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Tenant;
use App\Models\Entity;
use App\Models\Product;
use App\Models\Proposal;
use Carbon\Carbon;

class BillingController extends Controller
{
    /**
     * Exibe o Dashboard de Consumo e Faturação
     */
    public function index()
    {
        $tenantId = session('current_tenant_id');
        $tenant = Tenant::findOrFail($tenantId);

        // Contagens em tempo real
        $currentClients = Entity::where('tenant_id', $tenantId)->count();
        $currentProducts = Product::where('tenant_id', $tenantId)->count();
        $currentProposals = Proposal::where('tenant_id', $tenantId)->count();

        // Definição estrita de limites por Plano
        $isPro = $tenant->plan_type === 'pro';
        
        $limits = [
            'clients'   => $isPro ? 9999 : 3,
            'products'  => $isPro ? 9999 : 5,
            'proposals' => $isPro ? 9999 : 3,
        ];

        // Cálculo de dias restantes do Trial
        $daysLeft = 0;
        if ($tenant->trial_ends_at) {
            $trialEnd = Carbon::parse($tenant->trial_ends_at);
            if ($trialEnd->isFuture()) {
                $daysLeft = now()->diffInDays($trialEnd);
            }
        }

        return Inertia::render('Billing/Index', [
            'subscription' => [
                'plan_type'     => $tenant->plan_type, // 'free_trial' ou 'pro'
                'trial_ends_at' => $tenant->trial_ends_at,
                'days_left'     => $daysLeft,
                'is_pro'        => $isPro,
            ],
            'usage' => [
                'clients' => [
                    'current' => $currentClients,
                    'max'     => $limits['clients'],
                    'percent' => $isPro ? 0 : round(($currentClients / $limits['clients']) * 100)
                ],
                'products' => [
                    'current' => $currentProducts,
                    'max'     => $limits['products'],
                    'percent' => $isPro ? 0 : round(($currentProducts / $limits['products']) * 100)
                ],
                'proposals' => [
                    'current' => $currentProposals,
                    'max'     => $limits['proposals'],
                    'percent' => $isPro ? 0 : round(($currentProposals / $limits['proposals']) * 100)
                ],
            ]
        ]);
    }

    /**
     * Simula um Upgrade Pró-Rata para o Plano PRO
     */
    public function upgrade()
    {
        $tenantId = session('current_tenant_id');
        $tenant = Tenant::findOrFail($tenantId);

        // Ativa o plano Pro e limpa o trial_ends_at (ou define renovação)
        $tenant->update([
            'plan_type' => 'pro',
            'trial_ends_at' => null 
        ]);

        return redirect()->route('billing.index')->with('success', 'Upgrade para o Plano PRO executado com sucesso! Limites libertados.');
    }

    /**
     * Simula um Downgrade Automático para o Plano Free Trial
     */
    public function downgrade()
    {
        $tenantId = session('current_tenant_id');
        $tenant = Tenant::findOrFail($tenantId);

        // Retorna ao plano base com mais 14 dias de teste simulados
        $tenant->update([
            'plan_type' => 'free_trial',
            'trial_ends_at' => now()->addDays(14)
        ]);

        return redirect()->route('billing.index')->with('warning', 'Downgrade aplicado. Restrições do Plano Free Trial reativadas.');
    }
}