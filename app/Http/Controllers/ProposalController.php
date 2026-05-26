<?php

namespace App\Http\Controllers;

use App\Models\Proposal;
use App\Models\Entity;
use App\Models\Product;
use App\Models\Tenant; // Importação adicionada para o Módulo 3
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ProposalController extends Controller
{
    public function index()
    {
        $tenantId = Auth::user()->tenant_id;

        return Inertia::render('Proposals/Index', [
            // Listagem restrita ao contexto da organização ativa
            'proposals' => Proposal::with('entity')
                ->where('tenant_id', $tenantId)
                ->latest()
                ->get()
        ]);
    }

    public function create()
    {
        $tenantId = Auth::user()->tenant_id;

        return Inertia::render('Proposals/Create', [
            // Clientes restritos ao tenant_id ativo
            'clients' => Entity::where('tenant_id', $tenantId)
                ->whereIn('type', ['cliente', 'ambos'])
                ->get(),
            // Produtos restritos ao tenant_id ativo
            'products' => Product::where('tenant_id', $tenantId)
                ->where('status', 'active')
                ->get()
        ]);
    }

    public function store(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;
        $tenant = Tenant::findOrFail($tenantId);

        // Regra do Módulo 3: Bloqueio do Plano Free Trial (Máx 3 Propostas)
        if ($tenant->plan_type === 'free_trial') {
            $currentCount = Proposal::where('tenant_id', $tenantId)->count();
            if ($currentCount >= 3) {
                return redirect()->back()->with('error', 'Limite de 3 propostas comerciais atingido. Faça o upgrade simulado para o Plano PRO e remova as restrições.');
            }
        }

        $validated = $request->validate([
            'entity_id' => [
                'required',
                // Validação de segurança: a entidade deve existir e pertencer ao tenant ativo
                'exists:entities,id,tenant_id,' . $tenantId
            ],
            'date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => [
                'required',
                // Validação de segurança: o produto deve existir e pertencer ao tenant ativo
                'exists:products,id,tenant_id,' . $tenantId
            ],
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated, $request, $tenantId) {
            // 1. Criar a Proposta com amarração explícita ao Tenant
            $proposal = Proposal::create([
                'number' => 'PROP-' . time(), 
                'tenant_id' => $tenantId, // Injeção de isolamento organizacional
                'entity_id' => $validated['entity_id'],
                'date' => $validated['date'],
                'expiry_date' => now()->addDays(30),
                'status' => 'draft',
                'total_amount' => 0 
            ]);

            $total = 0;

            // 2. Criar os Itens herdando o contexto de segurança
            foreach ($validated['items'] as $item) {
                // Como já validámos acima que o produto pertence ao tenant, podemos fazer o find diretamente
                $product = Product::find($item['product_id']);
                $subtotal = $product->price * $item['quantity'];
                $total += $subtotal;

                $proposal->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'tax_percent' => $product->tax,
                ]);
            }

            // 3. Atualizar o total da proposta
            $proposal->update(['total_amount' => $total]);
        });

        return redirect()->route('proposals.index')->with('success', 'Proposta criada!');
    }
}