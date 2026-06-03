<?php

namespace App\Services;

use App\Models\CashSession;
use App\Models\CashTransfer;
use App\Models\Sale;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CashService
{
    /**
     * Obtém a sessão de caixa ativa do usuário logado.
     */
    public function getActiveSession()
    {
        return CashSession::where('user_id', Auth::id())
            ->where('status', 'open')
            ->first();
    }

    /**
     * Abre uma nova sessão de caixa.
     */
    public function open(float $openingBalance): CashSession
    {
        return CashSession::create([
            'user_id' => Auth::id(),
            'opening_balance' => $openingBalance,
            'expected_balance' => $openingBalance,
            'status' => 'open',
            'opened_at' => now()
        ]);
    }

    /**
     * Fecha a sessão de caixa e registra a transferência.
     */
    public function close(CashSession $session, float $closingBalance, $receiptFile = null): void
    {
        DB::transaction(function () use ($session, $closingBalance, $receiptFile) {
            $session->update([
                'closing_balance' => $closingBalance,
                'status' => 'closed',
                'closed_at' => now()
            ]);

            if ($closingBalance > 0) {
                $path = $receiptFile ? $receiptFile->store('receipts', 'public') : null;
                
                CashTransfer::create([
                    'cash_session_id' => $session->id,
                    'amount' => $closingBalance,
                    'receipt_path' => $path,
                    'status' => 'pending'
                ]);
            }
        });
    }

    /**
     * Atualiza o saldo esperado da sessão ativa.
     */
    public function updateExpectedBalance(CashSession $session, float $amount): void
    {
        $session->increment('expected_balance', $amount);
    }
}
