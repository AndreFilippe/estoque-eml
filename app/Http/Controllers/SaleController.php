<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\Customer;
use App\Services\SaleService;
use App\Http\Requests\SaleRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\CashService;

class SaleController extends Controller
{
    protected SaleService $saleService;
    protected CashService $cashService;

    public function __construct(SaleService $saleService, CashService $cashService)
    {
        $this->saleService = $saleService;
        $this->cashService = $cashService;
    }

    public function index(Request $request)
    {
        $query = Sale::with(['customer', 'seller']);

        if (!Auth::user()->isAdmin()) {
            $query->where('seller_id', Auth::id());
        }

        if ($request->filled('sale_id')) {
            $query->where('id', $request->input('sale_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('date_start')) {
            $query->whereDate('created_at', '>=', $request->input('date_start'));
        }

        if ($request->filled('date_end')) {
            $query->whereDate('created_at', '<=', $request->input('date_end'));
        }

        $sales = $query->latest()->paginate(15)->appends($request->query());
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        if (!$this->cashService->getActiveSession()) {
            return redirect()->route('cash.index')->with('error', 'Você precisa abrir o caixa antes de realizar uma venda.');
        }

        $products = Product::orderBy('name')->get();
        $customers = Customer::orderBy('name')->get();
        return view('sales.create', compact('products', 'customers'));
    }

    public function store(SaleRequest $request)
    {
        if (!$this->cashService->getActiveSession()) {
            return redirect()->route('cash.index')->with('error', 'Você precisa abrir o caixa antes de realizar uma venda.');
        }

        $this->saleService->processSale(array_merge($request->validated(), [
            'seller_id' => Auth::id()
        ]));
        return redirect()->route('sales.index')->with('success', 'Venda realizada com sucesso.');
    }

    public function show(Sale $sale)
    {
        if (!Auth::user()->isAdmin() && $sale->seller_id !== Auth::id()) {
            abort(403, 'Acesso não autorizado a esta venda.');
        }

        $sale->load(['customer', 'items.product']);
        return view('sales.show', compact('sale'));
    }

    public function destroy(Sale $sale)
    {
        if (!Auth::user()->isAdmin() && $sale->seller_id !== Auth::id()) {
            abort(403, 'Acesso não autorizado para cancelar esta venda.');
        }

        $this->saleService->cancelSale($sale);
        return redirect()->route('sales.index')->with('success', 'Venda cancelada e estoque devolvido.');
    }
}
