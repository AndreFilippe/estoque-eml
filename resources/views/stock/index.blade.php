@extends('layouts.app')

@section('title', 'Movimentações de Estoque')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Histórico de Movimentações</h4>
    <a href="{{ route('stock.create') }}" class="btn btn-primary">
        <i class="bi bi-arrow-left-right me-2"></i> Nova Movimentação
    </a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('stock.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label text-muted small fw-bold">Produto</label>
                <select name="product_id" class="form-select">
                    <option value="">Todos os Produtos</option>
                    @foreach($products as $prod)
                        <option value="{{ $prod->id }}" {{ request('product_id') == $prod->id ? 'selected' : '' }}>
                            {{ $prod->name }} ({{ $prod->sku }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label text-muted small fw-bold">Tipo</label>
                <select name="type" class="form-select">
                    <option value="">Todos</option>
                    <option value="entry" {{ request('type') == 'entry' ? 'selected' : '' }}>Entrada</option>
                    <option value="exit" {{ request('type') == 'exit' ? 'selected' : '' }}>Saída</option>
                    <option value="adjustment" {{ request('type') == 'adjustment' ? 'selected' : '' }}>Ajuste</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label text-muted small fw-bold">Data Início</label>
                <input type="date" name="date_start" class="form-control" value="{{ request('date_start') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label text-muted small fw-bold">Data Fim</label>
                <input type="date" name="date_end" class="form-control" value="{{ request('date_end') }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100 fw-bold">
                    <i class="bi bi-funnel me-2"></i> Filtrar
                </button>
            </div>
            @if(request()->hasAny(['product_id', 'type', 'date_start', 'date_end']))
                <div class="col-12 mt-2">
                    <a href="{{ route('stock.index') }}" class="text-danger small text-decoration-none">
                        <i class="bi bi-x-circle me-1"></i> Limpar filtros
                    </a>
                </div>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>ID</th>
                        <th>Produto</th>
                        <th>Localização</th>
                        <th>Tipo</th>
                        <th>Qtd</th>
                        <th>Origem</th>
                        <th>Data</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($movements as $movement)
                    <tr>
                        <td class="text-muted small">#{{ $movement->id }}</td>
                        <td class="fw-medium">{{ $movement->product->name }}</td>
                        <td>
                            @if($movement->seller_id)
                                <span class="badge border text-primary border-primary">
                                    <i class="bi bi-person me-1"></i> {{ $movement->seller->name }}
                                </span>
                            @else
                                <span class="badge border text-dark border-dark">
                                    <i class="bi bi-building me-1"></i> Central
                                </span>
                            @endif
                        </td>
                        <td>
                            @php
                                $isTransfer = in_array($movement->origin, ['transfer', 'return']);
                                $typeColor = $movement->type === 'entry' ? 'success' : ($movement->type === 'exit' ? 'danger' : 'warning');
                            @endphp
                            <span class="badge bg-{{ $typeColor }} d-flex align-items-center justify-content-center" style="width: fit-content; padding: 0.5em 0.8em;">
                                @if($isTransfer)
                                    <i class="bi bi-arrow-left-right me-1"></i>
                                @endif
                                {{ ucfirst($movement->type) }}
                            </span>
                        </td>
                        <td class="fw-bold">{{ $movement->quantity }}</td>
                        <td>
                            <span class="text-muted small d-block">
                                @if($isTransfer)
                                    <span class="text-primary fw-bold"><i class="bi bi-shuffle"></i> Transferência</span>
                                @else
                                    {{ ucfirst($movement->origin) }}
                                @endif
                            </span>
                            @if($movement->observation)
                            <small class="text-dark d-inline-block" style="font-size: 0.75rem;">
                                {{ $movement->observation }}
                            </small>
                            @endif
                        </td>
                        <td class="small">{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-light" data-bs-toggle="tooltip" title="{{ $movement->observation }}">
                                <i class="bi bi-info-circle"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white py-3">
        {{ $movements->links() }}
    </div>
</div>
@endsection
