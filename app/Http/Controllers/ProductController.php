<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Tenant; // Importação adicionada para o Módulo 3
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductController extends Controller
{
    private function getActiveTenantId()
    {
        $activeTenantId = session('active_tenant_id');
        if ($activeTenantId) {
            return $activeTenantId;
        }

        $user = auth()->user();
        if (! $user) {
            return null;
        }

        if (isset($user->tenant_id)) {
            return $user->tenant_id;
        }

        if (method_exists($user, 'tenant')) {
            $tenant = $user->tenant()->first();
            return $tenant ? $tenant->id : null;
        }

        if (method_exists($user, 'tenants')) {
            $tenant = $user->tenants()->first();
            return $tenant ? $tenant->id : null;
        }

        return null;
    }

    public function index()
    {
        $tenantId = $this->getActiveTenantId();

        // Filtra os produtos estritamente pela organização ativa
        $products = Product::where('tenant_id', $tenantId)
            ->orderBy('name')
            ->get();

        return Inertia::render('products/Index', [
            'products' => $products
        ]);
    }

    public function store(Request $request)
    {
        $tenantId = $this->getActiveTenantId();
        $tenant = Tenant::findOrFail($tenantId);

        // Regra do Módulo 3: Bloqueio do Plano Free Trial (Máx 5 Produtos)
        if ($tenant->plan_type === 'free_trial') {
            $currentCount = Product::where('tenant_id', $tenantId)->count();
            if ($currentCount >= 5) {
                return redirect()->back()->with('error', 'Limite de 5 produtos no catálogo atingido no Plano Free Trial. Liberte o inventário total com o Plano PRO!');
            }
        }

        // Corrigido para as colunas reais da migração de produtos
        $validated = $request->validate([
            'reference'   => 'required|string|max:255|unique:products,reference',
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'tax'         => 'nullable|integer|min:0',
            'status'      => 'nullable|string|in:active,inactive',
        ]);

        Product::create(array_merge($validated, ['tenant_id' => $tenantId]));

        return redirect()->route('products.index')
            ->with('success', 'Artigo adicionado ao catálogo da organização.');
    }

    public function update(Request $request, Product $product)
    {
        // Validação de segurança em linha para garantir isolamento
        if ($product->tenant_id !== $this->getActiveTenantId()) {
            abort(403, 'Ação não autorizada.');
        }

        // Corrigido para as colunas reais da migração de produtos
        $validated = $request->validate([
            'reference'   => 'required|string|max:255|unique:products,reference,' . $product->id,
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'tax'         => 'nullable|integer|min:0',
            'status'      => 'nullable|string|in:active,inactive',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Artigo atualizado com sucesso.');
    }

    public function destroy(Product $product)
    {
        if ($product->tenant_id !== $this->getActiveTenantId()) {
            abort(403, 'Ação não autorizada.');
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Artigo removido com sucesso.');
    }
}