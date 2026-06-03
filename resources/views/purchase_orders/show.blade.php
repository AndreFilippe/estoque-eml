@extends('layouts.app')

@section('title', 'Detalhes do Pedido de Compra')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <div>
        <a href="{{ route('purchase-orders.index') }}" class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left me-1"></i> Voltar para pedidos
        </a>
        <h4 class="fw-bold mt-2">Pedido de Compra #{{ $purchaseOrder->id }}</h4>
    </div>
    @if($purchaseOrder->status === 'pending')
    <form action="{{ route('purchase-orders.receive', $purchaseOrder) }}" method="POST">
        @csrf
        <button class="btn btn-success px-4">
            <i class="bi bi-check-circle me-2"></i> Confirmar Recebimento Total
        </button>
    </form>
    @endif
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted text-uppercase small fw-bold mb-3">Informações do Fornecedor</h6>
                <p class="mb-1 fw-bold fs-5">{{ $purchaseOrder->supplier->name }}</p>
                <p class="text-muted mb-0">{{ $purchaseOrder->supplier->email ?? 'Sem e-mail' }}</p>
                <p class="text-muted mb-0">{{ $purchaseOrder->supplier->phone ?? 'Sem telefone' }}</p>
                
                <hr>
                
                <h6 class="text-muted text-uppercase small fw-bold mb-2">Status do Pedido</h6>
                <span class="badge bg-{{ $purchaseOrder->status === 'pending' ? 'warning' : ($purchaseOrder->status === 'received' ? 'success' : 'danger') }} fs-6">
                    {{ ucfirst($purchaseOrder->status) }}
                </span>
                
                <h6 class="text-muted text-uppercase small fw-bold mt-4 mb-2">Valor Total</h6>
                <h3 class="fw-bold text-primary">R$ {{ number_format($purchaseOrder->total_amount, 2, ',', '.') }}</h3>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-0">
                <h6 class="mb-0 fw-bold">Itens Solicitados</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Produto</th>
                                <th class="text-center">Qtd Solicitada</th>
                                <th class="text-end">Preço Unit.</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($purchaseOrder->items as $item)
                            <tr>
                                <td>
                                    <div class="fw-medium">{{ $item->product->name }}</div>
                                    <small class="text-muted">SKU: {{ $item->product->sku }}</small>
                                </td>
                                <td class="text-center fw-bold">{{ number_format($item->quantity, 2, ',', '.') }}</td>
                                <td class="text-end">R$ {{ number_format($item->unit_price, 2, ',', '.') }}</td>
                                <td class="text-end fw-bold">R$ {{ number_format($item->quantity * $item->unit_price, 2, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-light fw-bold">
                            <tr>
                                <td colspan="3" class="text-end">TOTAL DO PEDIDO:</td>
                                <td class="text-end text-primary fs-5">R$ {{ number_format($purchaseOrder->total_amount, 2, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            @if($purchaseOrder->observation)
            <div class="card-footer bg-white border-top-0 p-4">
                <h6 class="text-muted text-uppercase small fw-bold mb-2">Observações</h6>
                <p class="mb-0 small">{{ $purchaseOrder->observation }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
