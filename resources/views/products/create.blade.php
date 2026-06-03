@extends('layouts.app')

@section('title', 'Novo Produto')

@section('content')
<div class="mb-4">
    <a href="{{ route('products.index') }}" class="text-decoration-none text-muted">
        <i class="bi bi-arrow-left me-1"></i> Voltar para listagem
    </a>
    <h4 class="fw-bold mt-2">Cadastrar Novo Produto</h4>
</div>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('products.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-medium">Nome do Produto</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-medium">SKU (Código único)</label>
                    <input type="text" name="sku" class="form-control @error('sku') is-invalid @enderror" value="{{ old('sku') }}" required>
                    @error('sku') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-medium">Preço de Venda</label>
                    <div class="input-group">
                        <span class="input-group-text">R$</span>
                        <input type="number" step="0.01" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}" required>
                    </div>
                    @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-medium">Tipo de Produto</label>
                    <select name="type" id="product_type" class="form-select @error('type') is-invalid @enderror" required>
                        <option value="item" {{ old('type') == 'item' ? 'selected' : '' }}>Item Genérico</option>
                        <option value="book" {{ old('type') == 'book' ? 'selected' : '' }}>Livro</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Categoria</label>
                    <input type="text" name="category" class="form-control" value="{{ old('category') }}">
                </div>

                <!-- Campos de Livro (condicional) -->
                <div id="book_fields" class="row g-3 mt-1" style="{{ old('type') == 'book' ? '' : 'display: none;' }}">
                    <div class="col-md-6">
                        <label class="form-label fw-medium text-primary">Autor</label>
                        <input type="text" name="author" class="form-control border-primary" value="{{ old('author') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium text-primary">ISBN</label>
                        <input type="text" name="isbn" class="form-control border-primary" value="{{ old('isbn') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium text-primary">Editora</label>
                        <input type="text" name="publisher" class="form-control border-primary" value="{{ old('publisher') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-medium text-primary">Ano</label>
                        <input type="number" name="year" class="form-control border-primary" value="{{ old('year') }}">
                    </div>
                </div>

                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary px-5">Salvar Produto</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('product_type').addEventListener('change', function() {
        const bookFields = document.getElementById('book_fields');
        if (this.value === 'book') {
            bookFields.style.display = 'flex';
        } else {
            bookFields.style.display = 'none';
        }
    });
</script>
@endsection
