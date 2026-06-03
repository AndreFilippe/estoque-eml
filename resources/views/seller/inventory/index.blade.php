@extends('layouts.app')

@section('title', 'Meu Estoque')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Estoque: {{ $seller->name }}</h4>
        <small class="text-muted">Visualizando saldo disponível para venda</small>
    </div>
    <div class="d-flex gap-2">
        @if(auth()->user()->isManager() && $managedSellers->count() > 0)
        <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                Trocar Vendedor
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('seller.inventory', ['seller_id' => auth()->id()]) }}">Meu Estoque</a></li>
                @foreach($managedSellers as $mSeller)
                <li><a class="dropdown-item" href="{{ route('seller.inventory', ['seller_id' => $mSeller->id]) }}">{{ $mSeller->name }}</a></li>
                @endforeach
            </ul>
        </div>
        @endif
        <a href="{{ route('restock.create') }}" class="btn btn-primary">
            <i class="bi bi-cart-plus me-2"></i> Pedir Reposição
        </a>
    </div>
</div>

<div class="row row-cols-1 row-cols-md-3 g-4">
    @forelse($products as $product)
    <div class="col">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-light p-3 rounded me-3">
                        <i class="bi bi-box text-primary fs-4"></i>
                    </div>
                    <div>
                        <h6 class="card-title mb-0 fw-bold">{{ $product->name }}</h6>
                        <small class="text-muted">SKU: {{ $product->sku }}</small>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted d-block small">Saldo Atual</span>
                        <span class="fs-4 fw-bold {{ $product->current_stock < 5 ? 'text-danger' : 'text-success' }}">
                            {{ $product->current_stock }}
                        </span>
                    </div>
                    <div class="text-end">
                        <span class="text-muted d-block small">Preço</span>
                        <span class="fw-medium">R$ {{ number_format($product->price, 2, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white border-0 py-3">
                <a href="{{ route('sales.create', ['product_id' => $product->id]) }}" class="btn btn-sm btn-outline-primary w-100">
                    <i class="bi bi-tag me-1"></i> Vender este item
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info py-4 text-center">
            <i class="bi bi-info-circle fs-3 d-block mb-2"></i>
            Você não possui nenhum item em seu estoque no momento.
            <br>
            <a href="{{ route('restock.create') }}" class="alert-link">Clique aqui para pedir reposição.</a>
        </div>
    </div>
    @endforelse
</div>
@endsection
