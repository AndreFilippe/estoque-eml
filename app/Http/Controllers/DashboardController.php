<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalSales = Sale::where('status', 'completed')->count();
        
        // Estoque Central (seller_id = null)
        $centralStockTotal = StockMovement::whereNull('seller_id')
            ->selectRaw("SUM(CASE WHEN type = 'entry' THEN quantity WHEN type = 'exit' THEN -quantity ELSE quantity END) as total")
            ->value('total') ?? 0;

        // Estoque em Vendedores (seller_id != null)
        $sellersStockTotal = StockMovement::whereNotNull('seller_id')
            ->selectRaw("SUM(CASE WHEN type = 'entry' THEN quantity WHEN type = 'exit' THEN -quantity ELSE quantity END) as total")
            ->value('total') ?? 0;

        $recentMovements = StockMovement::with(['product', 'seller'])->latest()->take(8)->get();
        $lowStockProducts = Product::all()->filter(fn($p) => $p->stock < 10)->take(5);

        return view('dashboard', compact(
            'totalProducts',
            'totalSales',
            'centralStockTotal',
            'sellersStockTotal',
            'recentMovements',
            'lowStockProducts'
        ));
    }
}
