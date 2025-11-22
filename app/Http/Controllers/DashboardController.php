<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;

class DashboardController
{
    public function index()
    {
        $productCount = Product::count();
        $totalQuantity = Product::sum('quantity');
        $recent = StockMovement::with('product', 'user')->orderBy('created_at', 'desc')->limit(5)->get();

        return view('dashboard', compact('productCount', 'totalQuantity', 'recent'));
    }
}
