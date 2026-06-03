@extends('layouts.app')

@section('title', 'Nova Movimentação')

@section('content')
<div class="mb-4">
    <a href="{{ route('stock.index') }}" class="text-decoration-none text-muted">
        <i class="bi bi-arrow-left me-1"></i> Voltar para histórico
    </a>
    <h4 class="fw-bold mt-2">Registrar Movimentação</h4>
</div>

<div class="card" style="max-width: 700px;">
    <div class="card-body p-4">
        <form action="{{ route('stock.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-medium">Produto</label>
                    <select name="product_id" class="form-select @error('product_id') is-invalid @enderror" required>
                        <option value="">Selecione um produto...</option>
                        @foreach($products as $product)
                        <option value="{{ $product->id }}">[{{ $product->sku }}] {{ $product->name }} (Atual: {{ $product->stock }})</option>
                        @endforeach
                    </select>
                    @error('product_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-medium">Tipo de Movimento</label>
                    <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                        <option value="entry">Entrada (+)</option>
                        <option value="exit">Saída (-)</option>
                        <option value="adjustment">Ajuste</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-medium">Quantidade</label>
                    <input type="number" step="0.01" name="quantity" class="form-control @error('quantity') is-invalid @enderror" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-medium">Preço de Compra (Opcional)</label>
                    <div class="input-group">
                        <span class="input-group-text">R$</span>
                        <input type="number" step="0.01" name="purchase_price" class="form-control @error('purchase_price') is-invalid @enderror">
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label fw-medium">Origem/Motivo</label>
                    <input type="text" name="origin" class="form-control @error('origin') is-invalid @enderror" placeholder="Ex: Compra NF 123, Ajuste de Inventário..." required>
                </div>

                <div class="col-12">
                    <label class="form-label fw-medium">Observação (Opcional)</label>
                    <textarea name="observation" class="form-control" rows="3"></textarea>
                </div>

                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary px-5">Registrar</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
