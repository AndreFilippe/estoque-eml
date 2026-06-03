@extends('layouts.app')

@section('title', 'Nova Venda')

@section('content')
<div class="mb-4">
    <a href="{{ route('sales.index') }}" class="text-decoration-none text-muted">
        <i class="bi bi-arrow-left me-1"></i> Voltar para vendas
    </a>
    <h4 class="fw-bold mt-2">Realizar Nova Venda</h4>
</div>

<form action="{{ route('sales.store') }}" method="POST" id="sale-form">
    @csrf
    <div class="row g-4">
        <!-- Coluna da Esquerda: Itens da Venda -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">Itens da Venda</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label class="form-label">Selecionar Produto</label>
                            <select id="product-select" class="form-select">
                                <option value="">Escolha um produto...</option>
                                @foreach($products as $product)
                                <option value="{{ $product->id }}" data-price="{{ $product->price }}" data-name="{{ $product->name }}">
                                    {{ $product->name }} (Estoque: {{ $product->stock }}) - R$ {{ number_format($product->price, 2, ',', '.') }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Qtd</label>
                            <input type="number" id="product-qty" class="form-control" value="1" min="1">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button" id="add-item" class="btn btn-primary w-100">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="items-table">
                            <thead>
                                <tr>
                                    <th>Produto</th>
                                    <th>Preço Un.</th>
                                    <th>Qtd</th>
                                    <th>Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Itens adicionados via JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Coluna da Direita: Resumo e Cliente -->
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">Detalhes da Venda</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Cliente (Opcional)</label>
                        <select name="customer_id" class="form-select">
                            <option value="">Consumidor Final</option>
                            @foreach($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal:</span>
                        <span id="summary-subtotal">R$ 0,00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4">
                        <h5 class="fw-bold">Total:</h5>
                        <h5 class="fw-bold text-primary" id="summary-total">R$ 0,00</h5>
                    </div>

                    <button type="submit" class="btn btn-success w-100 py-3 fw-bold">
                        FINALIZAR VENDA
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    let items = [];
    const tableBody = document.querySelector('#items-table tbody');
    const productSelect = document.querySelector('#product-select');
    const productQty = document.querySelector('#product-qty');
    const summaryTotal = document.querySelector('#summary-total');
    const summarySubtotal = document.querySelector('#summary-subtotal');

    document.getElementById('add-item').addEventListener('click', () => {
        const selected = productSelect.options[productSelect.selectedIndex];
        if (!selected.value) return;

        const productId = selected.value;
        const name = selected.dataset.name;
        const price = parseFloat(selected.dataset.price);
        const qty = parseInt(productQty.value);

        items.push({ productId, name, price, qty });
        renderTable();
        productSelect.value = '';
        productQty.value = 1;
    });

    function renderTable() {
        tableBody.innerHTML = '';
        let total = 0;

        items.forEach((item, index) => {
            const subtotal = item.price * item.qty;
            total += subtotal;

            tableBody.innerHTML += `
                <tr>
                    <td>
                        ${item.name}
                        <input type="hidden" name="items[${index}][product_id]" value="${item.productId}">
                    </td>
                    <td>R$ ${item.price.toFixed(2).replace('.', ',')}</td>
                    <td>
                        <input type="number" name="items[${index}][quantity]" class="form-control form-control-sm" value="${item.qty}" style="width: 70px;" onchange="updateQty(${index}, this.value)">
                    </td>
                    <td>R$ ${subtotal.toFixed(2).replace('.', ',')}</td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-link text-danger" onclick="removeItem(${index})">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        });

        summaryTotal.innerText = `R$ ${total.toFixed(2).replace('.', ',')}`;
        summarySubtotal.innerText = `R$ ${total.toFixed(2).replace('.', ',')}`;
    }

    window.updateQty = (index, val) => {
        items[index].qty = parseInt(val);
        renderTable();
    };

    window.removeItem = (index) => {
        items.splice(index, 1);
        renderTable();
    };
</script>
@endsection
