<?php

namespace App\Services;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class SaleService
{
    protected StockService $stockService;
    protected CashService $cashService;

    public function __construct(StockService $stockService, CashService $cashService)
    {
        $this->stockService = $stockService;
        $this->cashService = $cashService;
    }

    /**
     * Processa uma venda completa.
     *
     * @param array $data ['customer_id' => int, 'items' => [['product_id' => int, 'quantity' => int, 'price' => float]]]
     */
    public function processSale(array $data): Sale
    {
        return DB::transaction(function () use ($data) {
            $activeSession = $this->cashService->getActiveSession();

            $sale = Sale::create([
                'customer_id' => $data['customer_id'] ?? null,
                'seller_id' => $data['seller_id'] ?? null,
                'cash_session_id' => $activeSession ? $activeSession->id : null,
                'total_amount' => 0, // Será atualizado após inserir os itens
                'status' => 'completed',
            ]);

            $totalAmount = 0;

            foreach ($data['items'] as $itemData) {
                $product = Product::findOrFail($itemData['product_id']);
                $quantity = $itemData['quantity'];
                $price = $itemData['price'] ?? $product->price;

                $saleItem = SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'is_consigned' => $itemData['is_consigned'] ?? false,
                ]);

                $totalAmount += ($quantity * $price);

                // Registra saída do estoque
                $this->stockService->exit(
                    $product,
                    $itemData['quantity'],
                    'sale',
                    "Venda #{$sale->id}",
                    null,
                    $sale->seller_id
                );
            }

            $sale->update(['total_amount' => $totalAmount]);

            if ($activeSession) {
                $this->cashService->updateExpectedBalance($activeSession, $totalAmount);
            }

            return $sale;
        });
    }

    /**
     * Cancela uma venda e devolve os itens ao estoque.
     */
    public function cancelSale(Sale $sale): void
    {
        DB::transaction(function () use ($sale) {
            if ($sale->status === 'cancelled') {
                return;
            }

            foreach ($sale->items as $item) {
                $this->stockService->entry(
                    $item->product,
                    $item->quantity,
                    'sale_cancel',
                    "Cancelamento da Venda #{$sale->id}",
                    null,
                    $sale->seller_id
                );
            }

            $sale->update(['status' => 'cancelled']);
        });
    }
}
