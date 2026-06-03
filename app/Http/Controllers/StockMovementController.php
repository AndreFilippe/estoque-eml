<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Services\StockService;
use App\Http\Requests\StockMovementRequest;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    protected StockService $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    public function index(Request $request)
    {
        $query = StockMovement::with(['product', 'user']);

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->input('product_id'));
        }

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        if ($request->filled('date_start')) {
            $query->whereDate('created_at', '>=', $request->input('date_start'));
        }

        if ($request->filled('date_end')) {
            $query->whereDate('created_at', '<=', $request->input('date_end'));
        }

        $movements = $query->latest()->paginate(20)->appends($request->query());
        $products = Product::orderBy('name')->get(['id', 'name', 'sku']);

        return view('stock.index', compact('movements', 'products'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();
        return view('stock.create', compact('products'));
    }

    public function store(StockMovementRequest $request)
    {
        $product = Product::findOrFail($request->product_id);
        
        $method = $request->type; // entry, exit, adjust
        if ($method === 'adjustment') $method = 'adjust';

        $this->stockService->$method(
            $product,
            $request->quantity,
            $request->origin,
            $request->observation,
            $request->purchase_price
        );

        return redirect()->route('stock.index')->with('success', 'Movimentação registrada com sucesso.');
    }
}
