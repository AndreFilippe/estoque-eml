@extends('layouts.app')

@section('title', 'Meu Caixa')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold">Gestão de Caixa</h4>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="mb-0 fw-bold">Caixa Atual</h6>
            </div>
            <div class="card-body">
                @if($activeSession)
                    <div class="alert alert-success d-flex align-items-center">
                        <i class="bi bi-unlock-fill fs-4 me-3"></i>
                        <div>
                            <h6 class="mb-0 fw-bold">Caixa Aberto</h6>
                            <small>Desde {{ \Carbon\Carbon::parse($activeSession->opened_at)->format('d/m/Y H:i') }}</small>
                        </div>
                    </div>
                    
                    <ul class="list-group list-group-flush mb-4">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Saldo Inicial</span>
                            <span class="fw-medium">R$ {{ number_format($activeSession->opening_balance, 2, ',', '.') }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Vendas Registradas</span>
                            <span class="fw-medium text-success">+ R$ {{ number_format($activeSession->expected_balance - $activeSession->opening_balance, 2, ',', '.') }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 border-bottom-0">
                            <span class="fw-bold">Saldo Esperado (Total)</span>
                            <span class="fw-bold fs-5 text-primary">R$ {{ number_format($activeSession->expected_balance, 2, ',', '.') }}</span>
                        </li>
                    </ul>

                    <div class="d-grid">
                        <a href="{{ route('cash.close.form') }}" class="btn btn-warning fw-medium">
                            <i class="bi bi-lock-fill me-2"></i> Fechar Caixa e Enviar Valores
                        </a>
                    </div>
                @else
                    <div class="alert alert-secondary d-flex align-items-center">
                        <i class="bi bi-lock-fill fs-4 me-3"></i>
                        <div>
                            <h6 class="mb-0 fw-bold">Caixa Fechado</h6>
                            <small>Você precisa abrir o caixa para registrar vendas.</small>
                        </div>
                    </div>

                    <form action="{{ route('cash.open') }}" method="POST" class="mt-4">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-medium">Fundo de Caixa (Saldo Inicial)</label>
                            <div class="input-group">
                                <span class="input-group-text">R$</span>
                                <input type="number" step="0.01" name="opening_balance" class="form-control" value="0.00" required>
                            </div>
                            <small class="text-muted">Dinheiro que você já tem no caixa para troco.</small>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary fw-medium">
                                <i class="bi bi-unlock-fill me-2"></i> Abrir Caixa
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="mb-0 fw-bold">Histórico de Caixas (Últimos dias)</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Data Abertura</th>
                                <th>Status</th>
                                <th>Enviado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($history as $session)
                            <tr>
                                <td>
                                    <div class="fw-medium">{{ \Carbon\Carbon::parse($session->opened_at)->format('d/m/Y') }}</div>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($session->opened_at)->format('H:i') }}</small>
                                </td>
                                <td>
                                    @if($session->status === 'open')
                                        <span class="badge bg-success">Aberto</span>
                                    @else
                                        <span class="badge bg-secondary">Fechado</span>
                                        <small class="d-block text-muted">{{ \Carbon\Carbon::parse($session->closed_at)->format('H:i') }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if($session->transfers->count() > 0)
                                        <span class="fw-bold">R$ {{ number_format($session->transfers->sum('amount'), 2, ',', '.') }}</span>
                                        @php $lastTransfer = $session->transfers->last(); @endphp
                                        <span class="badge bg-{{ $lastTransfer->status === 'confirmed' ? 'success' : ($lastTransfer->status === 'rejected' ? 'danger' : 'warning') }} d-block mt-1">
                                            {{ ucfirst($lastTransfer->status) }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('cash.show', $session) }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Nenhum histórico encontrado.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@if($activeSession && $activeSales->count() > 0)
<div class="card border-0 shadow-sm mt-4">
    <div class="card-header bg-white border-0 py-3">
        <h6 class="mb-0 fw-bold"><i class="bi bi-list-check me-2"></i> Vendas deste Caixa</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Hora</th>
                        <th>Cliente</th>
                        <th>Itens</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($activeSales as $sale)
                    <tr>
                        <td>{{ $sale->created_at->format('H:i') }}</td>
                        <td>{{ $sale->customer->name ?? 'Cliente Padrão' }}</td>
                        <td>
                            <ul class="list-unstyled mb-0 small">
                                @foreach($sale->items as $item)
                                <li>{{ $item->quantity }}x {{ $item->product->name }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="text-end fw-bold text-success">R$ {{ number_format($sale->total_amount, 2, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif
@endsection
