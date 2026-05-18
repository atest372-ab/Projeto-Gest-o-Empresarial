<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index()
    {
        return Inertia::render('settings/products/Index', [
            'products' => Product::latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reference' => 'required|unique:products,reference',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'tax' => 'required|integer',
            'status' => 'required|in:active,inactive',
        ]);

        Product::create($validated);

        return back()->with('success', 'Artigo criado com sucesso!');
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'tax' => 'required|integer',
            'status' => 'required|in:active,inactive',
        ]);

        $product->update($validated);

        return back()->with('success', 'Artigo atualizado!');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Artigo eliminado!');
    }
}