<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Proposal;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    // Listagem Unificada de Encomendas (Clientes ou Fornecedores)
    public function index(string $type): Response
    {
        // Converte o parâmetro da URL para o enum guardado na BD ('cliente' ou 'fornecedor')
        $dbType = $type === 'clientes' ? 'cliente' : 'fornecedor';

        $orders = Order::with('client')
            ->where('type', $dbType)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return Inertia::render('Orders/Index', [
            'orders' => $orders,
            'currentType' => $type // 'clientes' ou 'fornecedores'
        ]);
    }

    // Converter Proposta em Encomenda
    public function convertFromProposal(Proposal $proposal)
    {
        $nextNumber = 'ENC-' . date('Y') . '-' . str_pad((Order::max('id') + 1), 4, '0', STR_PAD_LEFT);

        $order = Order::create([
            'order_number' => $nextNumber,
            'issue_date' => now(),
            'entity_id' => $proposal->entity_id,
            'type' => 'cliente', // Propostas convertidas geram sempre encomendas de clientes
            'status' => 'rascunho',
            'subtotal' => $proposal->subtotal ?? $proposal->total_value,
            'tax_amount' => $proposal->tax_amount ?? 0,
            'total_amount' => $proposal->total_value,
        ]);

        // Duplica as linhas dos artigos associados
        if ($proposal->relationLoaded('items') || isset($proposal->items)) {
            foreach ($proposal->items as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price_at_time' => $item->price,
                    'tax_rate' => $item->tax_rate ?? 23.00,
                    'total' => $item->total ?? ($item->quantity * $item->price),
                ]);
            }
        }

        return redirect()->route('orders.index', ['type' => 'clientes'])->with('success', 'Proposta convertida em Encomenda com sucesso!');
    }
}