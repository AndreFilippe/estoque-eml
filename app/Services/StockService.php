<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StockService
{
    /**
     * Registra uma entrada de estoque.
     */
    public function entry(Product $product, float $quantity, string $origin = 'manual', ?string $observation = null, ?float $purchasePrice = null, ?int $sellerId = null): StockMovement
    {
        return $this->createMovement($product, $quantity, 'entry', $origin, $observation, $purchasePrice, $sellerId);
    }

    /**
     * Registra uma saída de estoque.
     */
    public function exit(Product $product, float $quantity, string $origin = 'manual', ?string $observation = null, ?float $purchasePrice = null, ?int $sellerId = null): StockMovement
    {
        // Aqui poderíamos validar se há estoque suficiente, dependendo da regra de negócio
        return $this->createMovement($product, $quantity, 'exit', $origin, $observation, $purchasePrice, $sellerId);
    }

    /**
     * Registra um ajuste de estoque (pode ser positivo ou negativo).
     */
    public function adjust(Product $product, float $quantity, string $origin = 'adjustment', ?string $observation = null, ?float $purchasePrice = null, ?int $sellerId = null): StockMovement
    {
        return $this->createMovement($product, $quantity, 'adjustment', $origin, $observation, $purchasePrice, $sellerId);
    }

    /**
     * Cria o registro de movimentação.
     */
    private function createMovement(Product $product, float $quantity, string $type, string $origin, ?string $observation, ?float $purchasePrice, ?int $sellerId): StockMovement
    {
        return DB::transaction(function () use ($product, $quantity, $type, $origin, $observation, $purchasePrice, $sellerId) {
            return StockMovement::create([
                'product_id' => $product->id,
                'quantity' => $quantity,
                'purchase_price' => $purchasePrice,
                'type' => $type,
                'origin' => $origin,
                'observation' => $observation,
                'seller_id' => $sellerId,
                'user_id' => Auth::id() ?? 1, // Quem realizou a ação
            ]);
        });
    }
}
