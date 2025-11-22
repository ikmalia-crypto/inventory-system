<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class StockController
{
    public function index()
    {
        return view('inventory.stock.index');
    }
    public function inForm()
    {
        $products = Product::orderBy('name')->get();
        return view('inventory.stock.in', compact('products'));
    }

    public function outForm()
    {
        $products = Product::orderBy('name')->get();
        return view('inventory.stock.out', compact('products'));
    }

    public function storeIn(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string',
        ]);

        $product = Product::findOrFail($data['product_id']);
        $product->quantity += (int)$data['quantity'];
        $product->save();

        StockMovement::create([
            'product_id' => $product->id,
            'type' => 'in',
            'quantity' => $data['quantity'],
            'note' => $data['note'] ?? null,
            'user_id' => auth()->id() ?? null,
        ]);

        return redirect('/inventory/stock/in')->with('success', 'Stok masuk berhasil dicatat.');
    }

    public function storeOut(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string',
        ]);

        $product = Product::findOrFail($data['product_id']);

        if ($product->quantity < $data['quantity']) {
            return back()->withErrors(['quantity' => 'Not enough stock'])->with('error', 'Stok tidak cukup.');
        }

        $product->quantity -= (int)$data['quantity'];
        $product->save();

        StockMovement::create([
            'product_id' => $product->id,
            'type' => 'out',
            'quantity' => $data['quantity'],
            'note' => $data['note'] ?? null,
            'user_id' => auth()->id() ?? null,
        ]);

        return redirect('/inventory/stock/out')->with('success', 'Stok keluar berhasil dicatat.');
    }
}
