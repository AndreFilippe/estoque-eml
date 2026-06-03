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
        $user = auth()->user();
        $isAdmin = $user->isAdmin();

        $totalProducts = Product::count();
        
        $totalSalesQuery = Sale::where('status', 'completed');
        if (!$isAdmin) {
            $totalSalesQuery->where('seller_id', $user->id);
        }
        $totalSales = $totalSalesQuery->count();
        
        // Estoque Central (seller_id = null)
        $centralStockTotal = 0;
        if ($isAdmin) {
            $centralStockTotal = StockMovement::whereNull('seller_id')
                ->selectRaw("SUM(CASE WHEN type = 'entry' THEN quantity WHEN type = 'exit' THEN -quantity ELSE quantity END) as total")
                ->value('total') ?? 0;
        }

        // Estoque em Vendedores (seller_id != null)
        $sellersStockTotalQuery = StockMovement::whereNotNull('seller_id')
            ->selectRaw("SUM(CASE WHEN type = 'entry' THEN quantity WHEN type = 'exit' THEN -quantity ELSE quantity END) as total");
        if (!$isAdmin) {
            $sellersStockTotalQuery->where('seller_id', $user->id);
        }
        $sellersStockTotal = $sellersStockTotalQuery->value('total') ?? 0;

        $recentMovementsQuery = StockMovement::with(['product', 'seller'])->latest();
        if (!$isAdmin) {
            $recentMovementsQuery->where('seller_id', $user->id);
        }
        $recentMovements = $recentMovementsQuery->take(8)->get();

        if ($isAdmin) {
            $lowStockProducts = Product::all()->filter(fn($p) => $p->stockForSeller(null) < 10)->take(5);
        } else {
            $lowStockProducts = Product::all()->filter(fn($p) => $p->stockForSeller($user->id) < 10)->take(5);
        }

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
