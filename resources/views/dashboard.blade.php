@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card p-3 h-100 border-0 shadow-sm">
            <div class="d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3 text-primary">
                    <i class="bi bi-box-seam fs-4"></i>
                </div>
                <div>
                    <h6 class="text-muted small mb-1">Total de SKUs</h6>
                    <h4 class="mb-0 fw-bold">{{ $totalProducts }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 h-100 border-0 shadow-sm">
            <div class="d-flex align-items-center">
                <div class="bg-dark bg-opacity-10 p-3 rounded-3 me-3 text-dark">
                    <i class="bi bi-building fs-4"></i>
                </div>
                <div>
                    <h6 class="text-muted small mb-1">Depósito Central</h6>
                    <h4 class="mb-0 fw-bold">{{ number_format($centralStockTotal, 0) }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 h-100 border-0 shadow-sm">
            <div class="d-flex align-items-center">
                <div class="bg-info bg-opacity-10 p-3 rounded-3 me-3 text-info">
                    <i class="bi bi-people fs-4"></i>
                </div>
                <div>
                    <h6 class="text-muted small mb-1">Com Vendedores</h6>
                    <h4 class="mb-0 fw-bold">{{ number_format($sellersStockTotal, 0) }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 h-100 border-0 shadow-sm">
            <div class="d-flex align-items-center">
                <div class="bg-success bg-opacity-10 p-3 rounded-3 me-3 text-success">
                    <i class="bi bi-cart-check fs-4"></i>
                </div>
                <div>
                    <h6 class="text-muted small mb-1">Vendas Totais</h6>
                    <h4 class="mb-0 fw-bold">{{ $totalSales }}</h4>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-0">
                <h6 class="mb-0 fw-bold">Fluxo de Estoque Recente</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Produto</th>
                                <th>Local</th>
                                <th>Tipo</th>
                                <th>Qtd</th>
                                <th>Data</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentMovements as $movement)
                            @php
                                $isTransfer = in_array($movement->origin, ['transfer', 'return']);
                            @endphp
                            <tr>
                                <td class="fw-medium">
                                    {{ $movement->product->name }}
                                    @if($movement->observation)
                                    <div class="text-muted" style="font-size: 0.65rem;">{{ $movement->observation }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if($movement->seller_id)
                                        <small class="badge border text-primary border-primary">Vendedor</small>
                                    @else
                                        <small class="badge border text-dark border-dark">Central</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $movement->type === 'entry' ? 'success' : ($movement->type === 'exit' ? 'danger' : 'warning') }} rounded-pill" style="font-size: 0.65rem;">
                                        @if($isTransfer) <i class="bi bi-arrow-left-right me-1"></i> @endif
                                        {{ strtoupper($movement->type) }}
                                    </span>
                                </td>
                                <td class="fw-bold">{{ $movement->quantity }}</td>
                                <td class="text-muted small">{{ $movement->created_at->format('d/m H:i') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold">Produtos com Estoque Baixo</h6>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($lowStockProducts as $product)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        {{ $product->name }}
                        <span class="badge bg-danger rounded-pill">{{ $product->stock }}</span>
                    </li>
                    @empty
                    <li class="list-group-item text-muted">Nenhum produto com estoque crítico.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
