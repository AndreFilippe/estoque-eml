<?php

namespace App\Http\Controllers;

use App\Models\CashTransfer;
use App\Models\CashSession;
use Illuminate\Http\Request;

class AdminCashController extends Controller
{
    public function index()
    {
        // Caixa Central: Soma de todas as transferências confirmadas
        $centralBalance = CashTransfer::where('status', 'confirmed')->sum('amount');
        
        // Histórico de Transferências (Prestação de contas pendente/fechada)
        $transfers = CashTransfer::with(['session.user'])->latest()->paginate(10, ['*'], 'transfers_page');
        
        // Todas as Sessões de Caixa (Abertas e Fechadas)
        $sessions = CashSession::with('user')->withCount('transfers')->latest()->paginate(10, ['*'], 'sessions_page');
        
        return view('admin.cash.index', compact('transfers', 'sessions', 'centralBalance'));
    }

    public function show(CashTransfer $transfer)
    {
        $transfer->load('session.user');
        
        $sales = \App\Models\Sale::with(['items.product'])
            ->where('cash_session_id', $transfer->cash_session_id)
            ->latest()
            ->get();
            
        return view('admin.cash.show', compact('transfer', 'sales'));
    }

    public function updateStatus(Request $request, CashTransfer $transfer)
    {
        $request->validate([
            'status' => 'required|in:confirmed,rejected',
            'admin_observation' => 'nullable|string'
        ]);

        $transfer->update([
            'status' => $request->status,
            'admin_observation' => $request->admin_observation
        ]);

        return redirect()->route('admin.cash.index')->with('success', 'Status da transferência atualizado.');
    }

    public function session(CashSession $session)
    {
        // Carrega o usuário da sessão, os itens das transferências e as vendas feitas nesta sessão
        $session->load(['user', 'transfers']);
        
        $sales = \App\Models\Sale::with(['items.product'])
            ->where('cash_session_id', $session->id)
            ->latest()
            ->get();
            
        return view('admin.cash.session', compact('session', 'sales'));
    }
}
