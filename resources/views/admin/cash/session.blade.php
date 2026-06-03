@extends('layouts.app')

@section('title', 'Detalhes da Sessão de Caixa')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.cash.index') }}" class="text-decoration-none text-muted">
        <i class="bi bi-arrow-left me-1"></i> Voltar para Caixas
    </a>
    <h4 class="fw-bold mt-2">Sessão #{{ $session->id }} - {{ $session->user->name }}</h4>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted fw-bold mb-3">Resumo da Sessão</h6>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Abertura</span>
                    <span>{{ \Carbon\Carbon::parse($session->opened_at)->format('d/m/Y H:i') }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Fechamento</span>
                    <span>{{ $session->closed_at ? \Carbon\Carbon::parse($session->closed_at)->format('d/m/Y H:i') : 'Em andamento' }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Status</span>
                    <span class="badge bg-{{ $session->status === 'open' ? 'success' : 'secondary' }}">
                        {{ ucfirst($session->status) }}
                    </span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 bg-light">
            <div class="card-body">
                <h6 class="text-muted fw-bold mb-3">Valores (Dinheiro Vivo)</h6>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Fundo Inicial</span>
                    <span>R$ {{ number_format($session->opening_balance, 2, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total de Vendas</span>
                    <span class="text-success">+ R$ {{ number_format($session->expected_balance - $session->opening_balance, 2, ',', '.') }}</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between fw-bold fs-5">
                    <span>Saldo Esperado</span>
                    <span class="text-primary">R$ {{ number_format($session->expected_balance, 2, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted fw-bold mb-3">Transferências Realizadas</h6>
                @forelse($session->transfers as $transfer)
                    <div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-light rounded">
                        <div>
                            <span class="fw-bold d-block">R$ {{ number_format($transfer->amount, 2, ',', '.') }}</span>
                            <small class="text-muted">{{ \Carbon\Carbon::parse($transfer->created_at)->format('d/m/Y H:i') }}</small>
                        </div>
                        <div>
                            <span class="badge bg-{{ $transfer->status === 'confirmed' ? 'success' : ($transfer->status === 'rejected' ? 'danger' : 'warning') }} mb-1 d-block">
                                {{ ucfirst($transfer->status) }}
                            </span>
                            <a href="{{ route('admin.cash.show', $transfer) }}" class="btn btn-sm btn-link p-0">Ver Comprovante</a>
                        </div>
                    </div>
                @empty
                    <p class="text-muted mb-0 small">Nenhuma transferência vinculada a esta sessão.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3">
        <h6 class="mb-0 fw-bold"><i class="bi bi-cart-check me-2"></i> Origem do Dinheiro (Vendas da Sessão)</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>ID Venda</th>
                        <th>Data/Hora</th>
                        <th>Cliente</th>
                        <th>Itens Vendidos</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $sale)
                    <tr>
                        <td class="text-muted">#{{ $sale->id }}</td>
                        <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $sale->customer->name ?? 'Cliente Padrão' }}</td>
                        <td>
                            <ul class="list-unstyled mb-0 small">
                                @foreach($sale->items as $item)
                                <li>{{ $item->quantity }}x {{ $item->product->name }} (R$ {{ number_format($item->price, 2, ',', '.') }})</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="text-end fw-bold text-success">R$ {{ number_format($sale->total_amount, 2, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Nenhuma venda registrada nesta sessão.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
