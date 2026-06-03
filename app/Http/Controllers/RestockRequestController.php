<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\RestockRequest;
use App\Models\User;
use App\Services\TransferService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RestockRequestController extends Controller
{
    protected TransferService $transferService;

    public function __construct(TransferService $transferService)
    {
        $this->transferService = $transferService;
    }

    /**
     * Lista os lotes de reposição.
     */
    public function index()
    {
        $query = RestockRequest::with(['product', 'user'])
            ->orderByDesc('created_at');

        if (!Auth::user()->isAdmin()) {
            $query->where('user_id', Auth::id());
        }

        $requests = $query->paginate(15);

        return view('seller.restock.index', compact('requests'));
    }

    /**
     * Mostra os detalhes de um lote específico.
     */
    public function showBatch($batchId)
    {
        $requests = RestockRequest::with(['product', 'user'])
            ->where('batch_id', $batchId);

        if (!Auth::user()->isAdmin()) {
            $requests->where('user_id', Auth::id());
        }

        $requests = $requests->get();

        if ($requests->isEmpty()) {
            abort(404);
        }

        return view('seller.restock.show', compact('requests', 'batchId'));
    }

    /**
     * Aprova o pedido e o envia para trânsito (Admin).
     */
    public function approve(RestockRequest $restockRequest)
    {
        if ($restockRequest->status !== 'pending') {
            return back()->with('error', 'Este pedido já foi processado.');
        }

        $centralStock = $restockRequest->product->stockForSeller(null);
        if ($centralStock < $restockRequest->quantity) {
            return back()->with('error', 'Estoque central insuficiente para o produto ' . $restockRequest->product->name . '.');
        }

        // Saída da matriz para trânsito
        $this->transferService->dispatchToSeller(
            $restockRequest->product,
            $restockRequest->quantity,
            $restockRequest->user,
            "Aprovação do pedido #{$restockRequest->id} (Lote: {$restockRequest->batch_id})"
        );

        $restockRequest->update(['status' => 'approved']);

        return back()->with('success', 'Pedido aprovado e enviado para o vendedor (Em Trânsito).');
    }

    /**
     * Rejeita o pedido (Admin) com justificativa.
     */
    public function reject(Request $request, RestockRequest $restockRequest)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:1000'
        ]);

        $restockRequest->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason
        ]);
        return back()->with('success', 'Pedido rejeitado com sucesso.');
    }

    /**
     * Confirma o recebimento do pedido (Vendedor).
     */
    public function receive(RestockRequest $restockRequest)
    {
        if ($restockRequest->status !== 'approved' || $restockRequest->user_id !== Auth::id()) {
            return back()->with('error', 'Ação não permitida.');
        }

        // Entrada no estoque do vendedor
        $this->transferService->receiveBySeller(
            $restockRequest->product,
            $restockRequest->quantity,
            $restockRequest->user,
            "Recebimento do pedido #{$restockRequest->id} (Lote: {$restockRequest->batch_id})"
        );

        $restockRequest->update(['status' => 'completed']);

        return back()->with('success', 'Estoque recebido e adicionado à sua conta com sucesso.');
    }
}
