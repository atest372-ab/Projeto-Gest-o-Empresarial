<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Tenant;
use App\Models\Entity;
use App\Models\Product;
use App\Models\Proposal;

class DashboardController extends Controller
{
    public function index()
    {
        $tenantId = session('current_tenant_id');
        $tenant = Tenant::find($tenantId);

        // 🚀 Se não houver tenant ativo na sessão, injetamos dados vazios estruturados para evitar quebra de Props no Vue
        if (!$tenant) {
            return Inertia::render('Dashboard', [
                'tenant_name'        => 'Nenhum Workspace Ativo',
                'checklist'          => [],
                'checklist_progress' => 0,
                'stats' => [
                    'total_clients'   => 0,
                    'total_products'  => 0,
                    'total_proposals' => 0,
                    'proposals_value' => 0,
                ],
                'recent_proposals'   => []
            ]);
        }

        // Construção da Checklist Dinâmica com base em dados reais do Tenant
        $checklist = [
            [
                'id' => 'wizard',
                'title' => 'Configurar Identidade e Preferências',
                'description' => 'Complete o assistente de configuração inicial com as cores e moeda da empresa.',
                'completed' => isset($tenant->settings['branding']) && isset($tenant->settings['preferences']),
                'link' => route('onboarding.wizard'),
                'btn_text' => 'Abrir Wizard'
            ],
            [
                'id' => 'entity',
                'title' => 'Registar o Primeiro Cliente ou Fornecedor',
                'description' => 'Adicione uma entidade à base de dados para poder emitir documentos.',
                'completed' => Entity::where('tenant_id', $tenantId)->exists(),
                'link' => route('entities.create'),
                'btn_text' => 'Criar Entidade'
            ],
            [
                'id' => 'product',
                'title' => 'Adicionar o Primeiro Produto no Catálogo',
                'description' => 'Registe um produto ou serviço com preço base para usar nas propostas.',
                'completed' => Product::where('tenant_id', $tenantId)->exists(),
                'link' => route('products.create'),
                'btn_text' => 'Registar Produto'
            ],
            [
                'id' => 'proposal',
                'title' => 'Emitir a Primeira Proposta Comercial',
                'description' => 'Gere um rascunho de proposta para validar o isolamento do teu negócio.',
                'completed' => Proposal::where('tenant_id', $tenantId)->exists(),
                'link' => route('proposals.create'),
                'btn_text' => 'Gerar Proposta'
            ],
        ];

        // Calcular a percentagem de conclusão da Checklist
        $completedCount = collect($checklist)->where('completed', true)->count();
        $progressPercent = round(($completedCount / count($checklist)) * 100);

        // 📊 Agrupamento de Métricas Seguras respeitando o Isolamento de Dados (Módulo 3)
        $totalClients   = Entity::where('tenant_id', $tenantId)->count();
        $totalProducts  = Product::where('tenant_id', $tenantId)->count();
        $totalProposals = Proposal::where('tenant_id', $tenantId)->count();
        $proposalsValue = Proposal::where('tenant_id', $tenantId)->sum('total_amount');

        // ⏱️ Capturar as últimas 5 propostas emitidas neste Tenant com o relacionamento da Entidade carregado
        $recentProposals = Proposal::where('tenant_id', $tenantId)
            ->with('entity:id,name')
            ->latest()
            ->take(5)
            ->get();

        return Inertia::render('Dashboard', [
            'tenant_name'        => $tenant->name,
            'checklist'          => $checklist,
            'checklist_progress' => $progressPercent,
            'stats' => [
                'total_clients'   => $totalClients,
                'total_products'  => $totalProducts,
                'total_proposals' => $totalProposals,
                'proposals_value' => (float) $proposalsValue,
            ],
            'recent_proposals'   => $recentProposals
        ]);
    }
}