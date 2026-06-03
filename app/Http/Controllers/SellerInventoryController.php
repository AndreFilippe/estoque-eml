<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerInventoryController extends Controller
{
    /**
     * Exibe o estoque atual do vendedor logado.
     */
    public function index(Request $request)
    {
        $sellerId = $request->get('seller_id', Auth::id());

        // Controle de Permissão
        if (Auth::user()->isManager()) {
            $allowedSellers = Auth::user()->managedSellers->pluck('id')->toArray();
            if ($sellerId != Auth::id() && !in_array($sellerId, $allowedSellers)) {
                abort(403, 'Você não supervisiona este vendedor.');
            }
        } elseif (!Auth::user()->isAdmin() && $sellerId != Auth::id()) {
            abort(403);
        }

        $seller = User::findOrFail($sellerId);
        $products = Product::all()->map(function ($product) use ($sellerId) {
            $product->current_stock = $product->stockForSeller($sellerId);
            return $product;
        })->filter(function ($product) {
            return $product->current_stock > 0;
        });

        $managedSellers = Auth::user()->isManager() ? Auth::user()->managedSellers : [];

        return view('seller.inventory.index', compact('products', 'seller', 'managedSellers'));
    }
}
