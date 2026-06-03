<?php

namespace App\Http\Controllers;

use App\Services\CashService;
use App\Models\CashSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CashController extends Controller
{
    protected CashService $cashService;

    public function __construct(CashService $cashService)
    {
        $this->cashService = $cashService;
    }

    public function index()
    {
        $activeSession = $this->cashService->getActiveSession();
        $activeSales = collect();

        if ($activeSession) {
            $activeSales = \App\Models\Sale::with('items.product', 'customer')
                ->where('cash_session_id', $activeSession->id)
                ->latest()
                ->get();
        }

        $history = CashSession::where('user_id', Auth::id())->latest()->paginate(10);
        return view('cash.index', compact('activeSession', 'activeSales', 'history'));
    }

    public function show(CashSession $session)
    {
        if ($session->user_id !== Auth::id()) {
            abort(403, 'Acesso não autorizado a este caixa.');
        }

        $session->load('transfers');
        $sales = \App\Models\Sale::with('items.product', 'customer')
            ->where('cash_session_id', $session->id)
            ->latest()
            ->get();

        return view('cash.show', compact('session', 'sales'));
    }

    public function open(Request $request)
    {
        $request->validate(['opening_balance' => 'required|numeric|min:0']);
        $this->cashService->open($request->opening_balance);
        return redirect()->route('cash.index')->with('success', 'Caixa aberto com sucesso!');
    }

    public function showCloseForm()
    {
        $session = $this->cashService->getActiveSession();
        if (!$session) {
            return redirect()->route('cash.index')->with('error', 'Nenhum caixa aberto.');
        }
        return view('cash.close', compact('session'));
    }

    public function close(Request $request)
    {
        $request->validate([
            'closing_balance' => 'required|numeric|min:0',
            'receipt' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120'
        ]);

        $session = $this->cashService->getActiveSession();
        if (!$session) {
            return redirect()->route('cash.index')->with('error', 'Nenhum caixa aberto.');
        }

        $receiptFile = $request->file('receipt');
        
        // Se o valor de fechamento (que será enviado) for maior que 0, exigir comprovante.
        // Aqui assumimos que closing_balance é o valor em dinheiro/transferência que ele está enviando.
        // Ou seja, ele está prestando contas de X valor.
        if ($request->closing_balance > 0 && !$receiptFile) {
             return back()->withErrors(['receipt' => 'O comprovante de transferência é obrigatório.'])->withInput();
        }

        $this->cashService->close($session, $request->closing_balance, $receiptFile);
        return redirect()->route('cash.index')->with('success', 'Caixa fechado e transferência registrada!');
    }
}
