<?php

namespace App\Services;

use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TransferService
{
    protected StockService $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    /**
     * Retira o estoque da Central (Envia para o Vendedor).
     */
    public function dispatchToSeller(Product $product, float $quantity, User $seller, ?string $observation = null)
    {
        return DB::transaction(function () use ($product, $quantity, $seller, $observation) {
            $obs = $observation ? "($observation)" : "";
            $this->stockService->exit($product, $quantity, 'transfer', "TRANSFERÊNCIA ENVIADA (Em trânsito): Central -> {$seller->name} {$obs}", null, null);
        });
    }

    /**
     * Dá entrada no estoque do Vendedor (Confirma recebimento).
     */
    public function receiveBySeller(Product $product, float $quantity, User $seller, ?string $observation = null)
    {
        return DB::transaction(function () use ($product, $quantity, $seller, $observation) {
            $obs = $observation ? "($observation)" : "";
            $this->stockService->entry($product, $quantity, 'transfer', "TRANSFERÊNCIA RECEBIDA: Central -> {$seller->name} {$obs}", null, $seller->id);
        });
    }

    /**
     * Retorna estoque do Vendedor para o Central.
     */
    public function returnToCentral(Product $product, float $quantity, User $seller, ?string $observation = null)
    {
        return DB::transaction(function () use ($product, $quantity, $seller, $observation) {
            $obs = $observation ? "($observation)" : "";

            // 1. Saída do Estoque do Vendedor
            $this->stockService->exit($product, $quantity, 'return', "DEVOLUÇÃO ENVIADA: {$seller->name} -> Central {$obs}", null, $seller->id);

            // 2. Entrada no Estoque Central
            $this->stockService->entry($product, $quantity, 'return', "DEVOLUÇÃO RECEBIDA: {$seller->name} -> Central {$obs}", null, null);
        });
    }
}
