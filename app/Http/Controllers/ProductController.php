<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController
{
    public function index()
    {
        $products = Product::orderBy('name')->get();
        return view('inventory.products.index', compact('products'));
    }

    public function create()
    {
        return view('inventory.products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'sku' => 'nullable|string|unique:products,sku',
            'name' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric',
        ]);

        $data['quantity'] = 0;

        Product::create($data);

        return redirect('/inventory/products')->with('success', 'Produk berhasil dibuat.');
    }

    public function edit(Product $product)
    {
        return view('inventory.products.edit', compact('product'));
    }

    public function show(Product $product)
    {
        $movements = $product->stockMovements()->latest()->with('user')->take(10)->get();
        return view('inventory.products.show', compact('product', 'movements'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'sku' => 'nullable|string|unique:products,sku,'.$product->id,
            'name' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric',
        ]);

        $product->update($data);

        return redirect('/inventory/products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect('/inventory/products')->with('success', 'Produk berhasil dihapus.');
    }
}
