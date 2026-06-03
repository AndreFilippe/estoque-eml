<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\Product;
use App\Services\PurchaseOrderService;
use Illuminate\Http\Request;

class PurchaseOrderController extends Controller
{
    protected PurchaseOrderService $purchaseOrderService;

    public function __construct(PurchaseOrderService $purchaseOrderService)
    {
        $this->purchaseOrderService = $purchaseOrderService;
    }

    public function index()
    {
        $orders = PurchaseOrder::with('supplier')->latest()->paginate(15);
        return view('purchase_orders.index', compact('orders'));
    }

    public function create(Request $request)
    {
        $suppliers = Supplier::orderBy('name')->get();
        $products = Product::orderBy('name')->get();
        
        // Se vier de um pedido de reposição, pré-selecionar produto e quantidade
        $preProductId = $request->get('product_id');
        $preQuantity = $request->get('quantity');

        return view('purchase_orders.create', compact('suppliers', 'products', 'preProductId', 'preQuantity'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'observation' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $this->purchaseOrderService->createOrder($data);

        return redirect()->route('purchase-orders.index')->with('success', 'Pedido de compra criado com sucesso.');
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load(['supplier', 'items.product']);
        return view('purchase_orders.show', compact('purchaseOrder'));
    }

    public function receive(PurchaseOrder $purchaseOrder)
    {
        $this->purchaseOrderService->receiveOrder($purchaseOrder);
        return redirect()->route('purchase-orders.index')->with('success', 'Mercadorias recebidas e estoque central atualizado.');
    }
}
