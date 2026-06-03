@extends('layouts.app')

@section('title', 'Detalhes da Venda')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <div>
        <a href="{{ route('sales.index') }}" class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left me-1"></i> Voltar para histórico
        </a>
        <h4 class="fw-bold mt-2">Venda #{{ $sale->id }}</h4>
    </div>
    <div>
        @if($sale->status === 'completed' && !auth()->user()->isAdmin())
        <form action="{{ route('sales.destroy', $sale) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-outline-danger" onclick="return confirm('Cancelar esta venda e estornar o estoque?')">
                <i class="bi bi-x-circle me-1"></i> Cancelar Venda
            </button>
        </form>
        @endif
        <button class="btn btn-outline-secondary ms-2" onclick="window.print()">
            <i class="bi bi-printer me-1"></i> Imprimir
        </button>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold">Informações da Venda</h6>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">Status</span>
                        <span class="badge bg-{{ $sale->status === 'completed' ? 'success' : 'danger' }}">
                            {{ ucfirst($sale->status) }}
                        </span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">Data</span>
                        <span class="fw-medium">{{ $sale->created_at->format('d/m/Y H:i') }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">Vendedor</span>
                        <span class="fw-medium">{{ $sale->seller->name ?? 'Admin/Sistema' }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">Cliente</span>
                        <span class="fw-medium">{{ $sale->customer->name ?? 'Consumidor Final' }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between py-3">
                        <span class="fw-bold fs-5">Total</span>
                        <span class="fw-bold fs-5 text-primary">R$ {{ number_format($sale->total_amount, 2, ',', '.') }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold">Itens Vendidos</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Produto</th>
                                <th>Preço Un.</th>
                                <th>Qtd</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sale->items as $item)
                            <tr>
                                <td>
                                    <div class="fw-medium">{{ $item->product->name }}</div>
                                    <small class="text-muted">{{ $item->product->sku }}</small>
                                </td>
                                <td>R$ {{ number_format($item->price, 2, ',', '.') }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td class="text-end fw-bold">R$ {{ number_format($item->price * $item->quantity, 2, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-light">
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Total da Venda</td>
                                <td class="text-end fw-bold text-primary fs-5">R$ {{ number_format($sale->total_amount, 2, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
