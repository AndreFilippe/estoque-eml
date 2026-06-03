@extends('layouts.app')

@section('title', 'Vendas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Histórico de Vendas</h4>
    @if(!auth()->user()->isAdmin())
    <a href="{{ route('sales.create') }}" class="btn btn-primary">
        <i class="bi bi-cart-plus me-2"></i> Nova Venda
    </a>
    @endif
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('sales.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-2">
                <label class="form-label text-muted small fw-bold">ID da Venda</label>
                <input type="number" name="sale_id" class="form-control" placeholder="Ex: 15" value="{{ request('sale_id') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label text-muted small fw-bold">Status</label>
                <select name="status" class="form-select">
                    <option value="">Todos</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Concluída</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelada</option>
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
            @if(request()->hasAny(['sale_id', 'status', 'date_start', 'date_end']))
                <div class="col-12 mt-2">
                    <a href="{{ route('sales.index') }}" class="text-danger small text-decoration-none">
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
                        <th>Vendedor</th>
                        <th>Cliente</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th>Data</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sales as $sale)
                    <tr>
                        <td class="text-muted">#{{ $sale->id }}</td>
                        <td>{{ $sale->seller->name ?? 'Admin/Sistema' }}</td>
                        <td class="fw-medium">{{ $sale->customer->name ?? 'Consumidor Final' }}</td>
                        <td>
                            <span class="badge bg-{{ $sale->status === 'completed' ? 'success' : 'danger' }}">
                                {{ ucfirst($sale->status) }}
                            </span>
                        </td>
                        <td class="fw-bold">R$ {{ number_format($sale->total_amount, 2, ',', '.') }}</td>
                        <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-end">
                            <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-outline-info me-1">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if($sale->status === 'completed' && !auth()->user()->isAdmin())
                            <form action="{{ route('sales.destroy', $sale) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Cancelar esta venda e estornar o estoque?')">
                                    <i class="bi bi-x-circle"></i>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white py-3">
        {{ $sales->links() }}
    </div>
</div>
@endsection
