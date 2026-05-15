<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('app.products.index', compact('products'));
    }

    public function create()
    {
        return view('app.products.create');
    }

    public function store(ProductRequest $request)
    {
        try {
            Product::create($request->validated() + ['active' => (bool) $request->boolean('active', true)]);
            return redirect()->route('products.index')->with('success', 'Produto cadastrado com sucesso.');
        } catch (\Throwable $e) {
            Log::error('Erro ao cadastrar produto', ['error' => $e->getMessage()]);
            return back()->withInput()->with('danger', 'Não foi possível cadastrar o produto.');
        }
    }

    public function edit(Product $product)
    {
        return view('app.products.edit', compact('product'));
    }

    public function update(ProductRequest $request, Product $product)
    {
        try {
            $product->update($request->validated() + ['active' => (bool) $request->boolean('active')]);
            return redirect()->route('products.index')->with('success', 'Produto atualizado com sucesso.');
        } catch (\Throwable $e) {
            Log::error('Erro ao atualizar produto', ['error' => $e->getMessage()]);
            return back()->withInput()->with('danger', 'Não foi possível atualizar o produto.');
        }
    }

    public function destroy(Product $product)
    {
        if ($product->saleItems()->exists()) {
            return back()->with('warning', 'Produto vinculado a vendas e não pode ser excluído.');
        }

        try {
            $product->delete();
            return back()->with('success', 'Produto excluído com sucesso.');
        } catch (\Throwable $e) {
            Log::error('Erro ao excluir produto', ['error' => $e->getMessage()]);
            return back()->with('danger', 'Não foi possível excluir o produto.');
        }
    }
}
