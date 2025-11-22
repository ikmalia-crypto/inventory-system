<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;

class ReportController
{
    public function index()
    {
        $products = Product::with('stockMovements')->orderBy('name')->get();
        $movements = StockMovement::with('product', 'user')->orderBy('created_at', 'desc')->limit(200)->get();

        return view('inventory.reports.index', compact('products', 'movements'));
    }
}
