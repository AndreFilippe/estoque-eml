@extends('layouts.app')

@section('title', 'Caixa Central e Conferência')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold">Gestão do Caixa Central</h4>
    <p class="text-muted">Visão geral do dinheiro arrecadado e conferência de caixas dos vendedores.</p>
</div>

<!-- Resumo do Caixa Central -->
<div class="row mb-5">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-primary text-white h-100">
            <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                <i class="bi bi-bank mb-3" style="font-size: 3rem;"></i>
                <h6 class="text-white-50 text-uppercase fw-bold mb-1">Saldo do Caixa Central</h6>
                <h2 class="fw-bold mb-0">R$ {{ number_format($centralBalance, 2, ',', '.') }}</h2>
                <small class="text-white-50 mt-2 text-center">Soma de todas as transferências confirmadas e recebidas da equipe.</small>
            </div>
        </div>
    </div>
</div>

<ul class="nav nav-tabs mb-4" id="cashTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active fw-medium" id="transfers-tab" data-bs-toggle="tab" data-bs-target="#transfers" type="button" role="tab">
            <i class="bi bi-receipt me-1"></i> Prestações de Contas
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-medium" id="sessions-tab" data-bs-toggle="tab" data-bs-target="#sessions" type="button" role="tab">
            <i class="bi bi-person-video2 me-1"></i> Monitoramento de Caixas
        </button>
    </li>
</ul>

<div class="tab-content" id="cashTabsContent">
    <!-- Aba de Transferências -->
    <div class="tab-pane fade show active" id="transfers" role="tabpanel">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Vendedor</th>
                                <th>Data Fechamento</th>
                                <th>Valor Declarado</th>
                                <th>Status</th>
                                <th class="text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transfers as $transfer)
                            <tr>
                                <td class="fw-medium">
                                    <i class="bi bi-person me-1"></i> {{ $transfer->session->user->name }}
                                </td>
                                <td>{{ \Carbon\Carbon::parse($transfer->session->closed_at)->format('d/m/Y H:i') }}</td>
                                <td class="fw-bold text-primary">R$ {{ number_format($transfer->amount, 2, ',', '.') }}</td>
                                <td>
                                    <span class="badge bg-{{ $transfer->status === 'confirmed' ? 'success' : ($transfer->status === 'rejected' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($transfer->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.cash.show', $transfer) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye me-1"></i> Conferir
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center py-4 text-muted">Nenhuma prestação de contas no histórico.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white py-3">
                {{ $transfers->links() }}
            </div>
        </div>
    </div>

    <!-- Aba de Sessões -->
    <div class="tab-pane fade" id="sessions" role="tabpanel">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Sessão ID</th>
                                <th>Vendedor</th>
                                <th>Abertura</th>
                                <th>Status</th>
                                <th>Vendas (Dinheiro Esperado)</th>
                                <th class="text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sessions as $session)
                            <tr>
                                <td class="text-muted">#{{ $session->id }}</td>
                                <td class="fw-medium">{{ $session->user->name }}</td>
                                <td>{{ \Carbon\Carbon::parse($session->opened_at)->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($session->status === 'open')
                                        <span class="badge bg-success">Aberto</span>
                                    @else
                                        <span class="badge bg-secondary">Fechado</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="fw-bold">R$ {{ number_format($session->expected_balance - $session->opening_balance, 2, ',', '.') }}</span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.cash.session', $session) }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-list-check me-1"></i> Ver Vendas
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center py-4 text-muted">Nenhuma sessão de caixa encontrada.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white py-3">
                {{ $sessions->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
