@extends('layouts.app')

@section('title', 'Solicitar Reposição')

@section('content')
<div class="mb-4">
    <a href="{{ route('restock.index') }}" class="text-decoration-none text-muted">
        <i class="bi bi-arrow-left me-1"></i> Voltar para pedidos
    </a>
    <h4 class="fw-bold mt-2">Novo Pedido de Reposição</h4>
</div>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('restock.store') }}" method="POST" id="restockForm">
            @csrf
            
            <div class="mb-4">
                <label class="form-label fw-bold text-primary">Itens Solicitados</label>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle" id="itemsTable">
                        <thead class="table-light">
                            <tr>
                                <th width="60%">Produto</th>
                                <th width="30%">Quantidade</th>
                                <th width="10%" class="text-center">Ação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Linha Inicial -->
                            <tr>
                                <td>
                                    <select name="items[0][product_id]" class="form-select product-select" required>
                                        <option value="">Selecione o produto...</option>
                                        @foreach($products as $product)
                                        <option value="{{ $product->id }}">[{{ $product->sku }}] {{ $product->name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="number" step="0.01" name="items[0][quantity]" class="form-control" required min="0.01" placeholder="Qtd">
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-outline-danger remove-row" disabled>
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <button type="button" class="btn btn-sm btn-outline-success" id="addRowBtn">
                    <i class="bi bi-plus-circle me-1"></i> Adicionar Outro Produto
                </button>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold text-primary">Observação Geral (Opcional)</label>
                <textarea name="observation" class="form-control" rows="3" placeholder="Justifique a necessidade, se pertinente para o lote..."></textarea>
            </div>

            <hr class="my-4">
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary px-5 fw-bold">
                    <i class="bi bi-send-check me-2"></i> Enviar Pedidos ao Administrador
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let rowCount = 1;
    const tableBody = document.querySelector('#itemsTable tbody');
    const addRowBtn = document.getElementById('addRowBtn');

    // Opções de produto (pré-renderizadas)
    const productOptions = `
        <option value="">Selecione o produto...</option>
        @foreach($products as $product)
        <option value="{{ $product->id }}">[{{ $product->sku }}] {{ $product->name }}</option>
        @endforeach
    `;

    addRowBtn.addEventListener('click', function() {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <select name="items[${rowCount}][product_id]" class="form-select product-select" required>
                    ${productOptions}
                </select>
            </td>
            <td>
                <input type="number" step="0.01" name="items[${rowCount}][quantity]" class="form-control" required min="0.01" placeholder="Qtd">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger remove-row">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;
        tableBody.appendChild(tr);
        rowCount++;
        updateRemoveButtons();
    });

    tableBody.addEventListener('click', function(e) {
        if (e.target.closest('.remove-row')) {
            const btn = e.target.closest('.remove-row');
            if (!btn.disabled) {
                btn.closest('tr').remove();
                updateRemoveButtons();
            }
        }
    });

    function updateRemoveButtons() {
        const rows = tableBody.querySelectorAll('tr');
        const btns = tableBody.querySelectorAll('.remove-row');
        btns.forEach(btn => {
            btn.disabled = rows.length === 1; // Não permite remover a última linha
        });
    }
});
</script>
@endsection
