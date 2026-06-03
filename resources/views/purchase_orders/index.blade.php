@extends('layouts.app')

@section('title', 'Pedidos de Compra')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Gestão de Compras (Fornecedores)</h4>
    <a href="{{ route('purchase-orders.create') }}" class="btn btn-primary">
        <i class="bi bi-cart-plus me-2"></i> Novo Pedido de Compra
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>ID</th>
                        <th>Fornecedor</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Data</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td class="fw-medium">{{ $order->supplier->name }}</td>
                        <td>R$ {{ number_format($order->total_amount, 2, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-{{ $order->status === 'pending' ? 'warning' : ($order->status === 'received' ? 'success' : 'danger') }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td>{{ $order->created_at->format('d/m/Y') }}</td>
                        <td class="text-end">
                            <a href="{{ route('purchase-orders.show', $order) }}" class="btn btn-sm btn-outline-primary me-2">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if($order->status === 'pending')
                            <form action="{{ route('purchase-orders.receive', $order) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-success" title="Confirmar Recebimento">
                                    <i class="bi bi-check-circle"></i> Receber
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
        {{ $orders->links() }}
    </div>
</div>
@endsection
