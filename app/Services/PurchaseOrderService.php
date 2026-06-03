<?php

namespace App\Services;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use Illuminate\Support\Facades\DB;

class PurchaseOrderService
{
    protected StockService $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    /**
     * Cria um novo pedido de compra.
     */
    public function createOrder(array $data): PurchaseOrder
    {
        return DB::transaction(function () use ($data) {
            $order = PurchaseOrder::create([
                'supplier_id' => $data['supplier_id'],
                'observation' => $data['observation'] ?? null,
                'status' => 'pending',
                'total_amount' => 0
            ]);

            $total = 0;
            foreach ($data['items'] as $item) {
                PurchaseOrderItem::create([
                    'purchase_order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price']
                ]);
                $total += ($item['quantity'] * $item['unit_price']);
            }

            $order->update(['total_amount' => $total]);
            return $order;
        });
    }

    /**
     * Marca o pedido como recebido e alimenta o estoque central.
     */
    public function receiveOrder(PurchaseOrder $order): void
    {
        if ($order->status !== 'pending') return;

        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                $this->stockService->entry(
                    $item->product,
                    $item->quantity,
                    'purchase',
                    "Recebimento do Pedido de Compra #{$order->id}",
                    $item->unit_price,
                    null // Estoque Central
                );
            }

            $order->update(['status' => 'received']);
        });
    }
}
