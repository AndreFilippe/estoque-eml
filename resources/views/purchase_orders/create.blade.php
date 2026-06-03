@extends('layouts.app')

@section('title', 'Novo Pedido de Compra')

@section('content')
<div class="mb-4">
    <a href="{{ route('purchase-orders.index') }}" class="text-decoration-none text-muted">
        <i class="bi bi-arrow-left me-1"></i> Voltar para pedidos
    </a>
    <h4 class="fw-bold mt-2">Registrar Compra a Fornecedor</h4>
</div>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('purchase-orders.store') }}" method="POST">
            @csrf
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-medium">Fornecedor</label>
                    <select name="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror" required>
                        <option value="">Selecione o fornecedor...</option>
                        @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Observação</label>
                    <input type="text" name="observation" class="form-control" placeholder="Ex: Referente ao pedido de reposição do vendedor X">
                </div>
            </div>

            <h6 class="fw-bold mb-3">Itens do Pedido</h6>
            <div class="table-responsive">
                <table class="table table-bordered align-middle" id="items-table">
                    <thead class="bg-light">
                        <tr>
                            <th style="width: 40%;">Produto</th>
                            <th style="width: 20%;">Quantidade</th>
                            <th style="width: 20%;">Preço Unit.</th>
                            <th style="width: 20%;">Total</th>
                            <th style="width: 50px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <select name="items[0][product_id]" class="form-select" required>
                                    <option value="">Selecionar...</option>
                                    @foreach($products as $product)
                                    <option value="{{ $product->id }}" @selected($preProductId == $product->id)>{{ $product->name }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="number" step="0.01" name="items[0][quantity]" class="form-control qty-input" value="{{ $preQuantity ?? 1 }}" required>
                            </td>
                            <td>
                                <input type="number" step="0.01" name="items[0][unit_price]" class="form-control price-input" value="0.00" required>
                            </td>
                            <td>
                                <input type="text" class="form-control row-total" value="0,00" readonly>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <button type="button" class="btn btn-sm btn-outline-secondary mt-2" id="add-item">
                <i class="bi bi-plus-lg me-1"></i> Adicionar Item
            </button>

            <div class="d-grid gap-2 mt-5">
                <button type="submit" class="btn btn-primary px-5">Finalizar Pedido de Compra</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let rowCount = 1;

        // Adicionar nova linha
        document.getElementById('add-item').addEventListener('click', function() {
            const tbody = document.querySelector('#items-table tbody');
            const newRow = tbody.rows[0].cloneNode(true);
            
            // Limpar valores e atualizar nomes
            const select = newRow.querySelector('select');
            select.name = `items[${rowCount}][product_id]`;
            select.value = "";
            
            const qty = newRow.querySelector('.qty-input');
            qty.name = `items[${rowCount}][quantity]`;
            qty.value = "1";
            
            const price = newRow.querySelector('.price-input');
            price.name = `items[${rowCount}][unit_price]`;
            price.value = "0.00";
            
            const total = newRow.querySelector('.row-total');
            total.value = "0,00";

            tbody.appendChild(newRow);
            rowCount++;
            updateTotal();
        });

        // Remover linha
        document.addEventListener('click', function(e) {
            if (e.target.closest('.remove-row')) {
                const rows = document.querySelectorAll('#items-table tbody tr');
                if (rows.length > 1) {
                    e.target.closest('tr').remove();
                }
            }
        });

        // Atualizar totais ao mudar inputs
        document.addEventListener('input', function(e) {
            if (e.target.classList.contains('qty-input') || e.target.classList.contains('price-input')) {
                const row = e.target.closest('tr');
                const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
                const price = parseFloat(row.querySelector('.price-input').value) || 0;
                const total = qty * price;
                row.querySelector('.row-total').value = total.toLocaleString('pt-BR', { minimumFractionDigits: 2 });
            }
        });
    });
</script>
@endsection
