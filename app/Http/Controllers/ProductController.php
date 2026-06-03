<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Book;
use App\Http\Requests\ProductRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('book');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        $products = $query->latest()->paginate(15)->appends($request->query());
        $categories = Product::select('category')->distinct()->whereNotNull('category')->pluck('category');

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(ProductRequest $request)
    {
        DB::transaction(function () use ($request) {
            $product = Product::create($request->validated());

            if ($request->type === 'book') {
                Book::create([
                    'product_id' => $product->id,
                    'author' => $request->author,
                    'isbn' => $request->isbn,
                    'publisher' => $request->publisher,
                    'year' => $request->year,
                ]);
            }
        });

        return redirect()->route('products.index')->with('success', 'Produto criado com sucesso.');
    }

    public function show(Product $product)
    {
        $product->load(['book', 'stockMovements.user']);

        // Estoque Central
        $centralStock = $product->stockForSeller(null);

        // Distruibuição de Estoques (Buscar todos os usuários que tiveram movimentação deste produto e têm saldo > 0)
        $userIdsWithMovements = \App\Models\StockMovement::where('product_id', $product->id)
            ->whereNotNull('seller_id')
            ->select('seller_id')
            ->distinct()
            ->pluck('seller_id');

        $usersStock = [];
        $users = \App\Models\User::whereIn('id', $userIdsWithMovements)->get();
        foreach ($users as $user) {
            $stock = $product->stockForSeller($user->id);
            if ($stock > 0) {
                $usersStock[] = [
                    'user' => $user,
                    'stock' => $stock
                ];
            }
        }

        // Histórico de Vendas
        $salesHistory = \App\Models\SaleItem::with(['sale.customer', 'sale.seller'])
            ->where('product_id', $product->id)
            ->latest()
            ->get();

        // Histórico de Compras (Reposições de Fornecedor)
        $purchaseHistory = \App\Models\PurchaseOrderItem::with(['purchaseOrder.supplier'])
            ->where('product_id', $product->id)
            ->latest()
            ->get();

        return view('products.show', compact('product', 'centralStock', 'usersStock', 'salesHistory', 'purchaseHistory'));
    }

    public function edit(Product $product)
    {
        $product->load('book');
        return view('products.edit', compact('product'));
    }

    public function update(ProductRequest $request, Product $product)
    {
        DB::transaction(function () use ($request, $product) {
            $product->update($request->validated());

            if ($request->type === 'book') {
                $product->book()->updateOrCreate(
                    ['product_id' => $product->id],
                    [
                        'author' => $request->author,
                        'isbn' => $request->isbn,
                        'publisher' => $request->publisher,
                        'year' => $request->year,
                    ]
                );
            } else {
                $product->book()->delete();
            }
        });

        return redirect()->route('products.index')->with('success', 'Produto atualizado com sucesso.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produto removido com sucesso.');
    }
}
