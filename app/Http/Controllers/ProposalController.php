<?php

namespace App\Http\Controllers;

use App\Models\Proposal;
use App\Models\Entity;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ProposalController extends Controller
{
    public function index()
    {
        return Inertia::render('Proposals/Index', [
            'proposals' => Proposal::with('entity')->latest()->get()
        ]);
    }

    public function create()
    {
        return Inertia::render('Proposals/Create', [
            'clients' => Entity::whereIn('type', ['cliente', 'ambos'])->get(),
            'products' => Product::where('status', 'active')->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'entity_id' => 'required|exists:entities,id',
            'date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated, $request) {
            // 1. Criar a Proposta
            $proposal = Proposal::create([
                'number' => 'PROP-' . time(), // Gerador simples de número
                'entity_id' => $validated['entity_id'],
                'date' => $validated['date'],
                'expiry_date' => now()->addDays(30),
                'status' => 'draft',
                'total_amount' => 0 // Calcularemos abaixo
            ]);

            $total = 0;

            // 2. Criar os Itens
            foreach ($validated['items'] as $item) {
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