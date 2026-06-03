@extends('layouts.app')

@section('title', 'Pedidos de Reposição')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Pedidos de Reposição</h4>
    @if(!auth()->user()->isAdmin())
    <a href="{{ route('restock.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i> Novo Pedido
    </a>
    @endif
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>ID</th>
                        <th>Vendedor</th>
                        <th>Produto</th>
                        <th>Qtd Pedida</th>
                        <th>Status</th>
                        <th>Data</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $req)
                    <tr>
                        <td>#{{ $req->id }}</td>
                        <td>{{ $req->user->name }}</td>
                        <td class="fw-medium">{{ $req->product->name }}</td>
                        <td>{{ $req->quantity }}</td>
                        <td>
                            <span class="badge bg-{{ $req->status === 'pending' ? 'warning' : ($req->status === 'approved' ? 'success' : 'danger') }}">
                                {{ ucfirst($req->status) }}
                            </span>
                        </td>
                        <td>{{ $req->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-end">
                            @if($req->status === 'pending')
                                @if(auth()->user()->isAdmin())
                                <div class="d-flex justify-content-end gap-2">
                                    @php
                                        $centralStock = $req->product->stockForSeller(null);
                                        $canApprove = $centralStock >= $req->quantity;
                                    @endphp

                                    @if($canApprove)
                                    <form action="{{ route('restock.approve', $req) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-sm btn-success" title="Aprovar e Transferir">
                                            <i class="bi bi-check-lg"></i> Aprovar
                                        </button>
                                    </form>
                                    @else
                                    <a href="{{ route('purchase-orders.create', ['product_id' => $req->product_id, 'quantity' => $req->quantity]) }}" 
                                       class="btn btn-sm btn-warning" title="Sem estoque! Solicitar compra ao fornecedor">
                                        <i class="bi bi-cart-plus"></i> Solicitar Compra
                                    </a>
                                    @endif

                                    <form action="{{ route('restock.reject', $req) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-danger" title="Rejeitar">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </form>
                                </div>
                                @else
                                <span class="badge bg-light text-warning border">Aguardando</span>
                                @endif
                            @else
                            <span class="text-muted small">Processado</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white py-3">
        {{ $requests->links() }}
    </div>
</div>
@endsection
