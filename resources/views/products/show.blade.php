@extends('layouts.app')

@section('title', 'Dashboard do Produto')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <div>
        <a href="{{ route('products.index') }}" class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left me-1"></i> Voltar para listagem
        </a>
        <h4 class="fw-bold mt-2 mb-0">{{ $product->name }}</h4>
        <p class="text-muted small mb-0">{{ $product->sku }} | {{ $product->category ?? 'Sem Categoria' }}</p>
    </div>
    <div>
        <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-primary">
            <i class="bi bi-pencil me-1"></i> Editar
        </a>
    </div>
</div>

<ul class="nav nav-tabs mb-4" id="productTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active fw-medium" id="resumo-tab" data-bs-toggle="tab" data-bs-target="#resumo" type="button" role="tab">
            <i class="bi bi-box-seam me-1"></i> Resumo & Estoques
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-medium" id="vendas-tab" data-bs-toggle="tab" data-bs-target="#vendas" type="button" role="tab">
            <i class="bi bi-cart-check me-1"></i> Histórico de Vendas
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-medium" id="compras-tab" data-bs-toggle="tab" data-bs-target="#compras" type="button" role="tab">
            <i class="bi bi-truck me-1"></i> Histórico de Compras
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-medium" id="movimentos-tab" data-bs-toggle="tab" data-bs-target="#movimentos" type="button" role="tab">
            <i class="bi bi-arrow-left-right me-1"></i> Todas as Movimentações
        </button>
    </li>
</ul>

<div class="tab-content" id="productTabsContent">
    <!-- ABA 1: RESUMO E ESTOQUES -->
    <div class="tab-pane fade show active" id="resumo" role="tabpanel">
        <div class="row">
            <div class="col-md-4">
                <div class="card mb-4 border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold">Informações Gerais</h6>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between py-3">
                                <span class="text-muted">Preço Base</span>
                                <span class="fw-bold text-success fs-5">R$ {{ number_format($product->price, 2, ',', '.') }}</span>
                            </li>
                            @if($product->type === 'book' && $product->book)
                                <li class="list-group-item bg-light text-muted small fw-bold text-uppercase">Detalhes do Livro</li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span class="text-muted">Autor</span>
                                    <span class="fw-medium text-end">{{ $product->book->author }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span class="text-muted">ISBN</span>
                                    <span class="fw-medium">{{ $product->book->isbn }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span class="text-muted">Editora</span>
                                    <span class="fw-medium text-end">{{ $product->book->publisher ?? '-' }} ({{ $product->book->year ?? '-' }})</span>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold">Distribuição de Estoque</h6>
                        <a href="{{ route('stock.create', ['product_id' => $product->id]) }}" class="btn btn-sm btn-primary">
                            Transferir/Ajustar
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Localização / Responsável</th>
                                    <th>Tipo de Perfil</th>
                                    <th class="text-end">Quantidade Disponível</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Estoque Central -->
                                <tr class="table-primary">
                                    <td class="fw-bold"><i class="bi bi-building me-2"></i> Estoque Central (Matriz)</td>
                                    <td><span class="badge bg-primary">Administração</span></td>
                                    <td class="text-end fw-bold fs-5">{{ $centralStock }}</td>
                                </tr>
                                
                                <!-- Estoque dos Vendedores -->
                                @forelse($usersStock as $uStock)
                                <tr>
                                    <td class="fw-medium"><i class="bi bi-person me-2"></i> {{ $uStock['user']->name }}</td>
                                    <td>
                                        <span class="badge bg-secondary">{{ ucfirst($uStock['user']->role) }}</span>
                                    </td>
                                    <td class="text-end fw-bold text-success">{{ $uStock['stock'] }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">Nenhum estoque alocado para vendedores no momento.</td>
                                </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-light">
                                <tr>
                                    <td colspan="2" class="text-end fw-bold text-uppercase">Estoque Físico Total</td>
                                    <td class="text-end fw-bold fs-4">{{ $centralStock + collect($usersStock)->sum('stock') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ABA 2: VENDAS -->
    <div class="tab-pane fade" id="vendas" role="tabpanel">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Data/Hora</th>
                                <th>ID Venda</th>
                                <th>Vendedor</th>
                                <th>Cliente</th>
                                <th>Quantidade</th>
                                <th class="text-end">Valor Un. Vendido</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($salesHistory as $saleItem)
                            <tr>
                                <td>{{ $saleItem->created_at->format('d/m/Y H:i') }}</td>
                                <td><a href="{{ route('sales.show', $saleItem->sale_id) }}">#{{ $saleItem->sale_id }}</a></td>
                                <td>{{ $saleItem->sale->seller->name ?? 'Sistema' }}</td>
                                <td>{{ $saleItem->sale->customer->name ?? 'Consumidor Final' }}</td>
                                <td class="fw-bold">{{ $saleItem->quantity }}</td>
                                <td class="text-end text-success">R$ {{ number_format($saleItem->price, 2, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center py-4 text-muted">Nenhuma venda registrada para este produto.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ABA 3: COMPRAS -->
    <div class="tab-pane fade" id="compras" role="tabpanel">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Data Pedido</th>
                                <th>Pedido de Compra</th>
                                <th>Fornecedor</th>
                                <th>Qtd Solicitada</th>
                                <th>Custo Unitário</th>
                                <th>Status do Pedido</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($purchaseHistory as $purchaseItem)
                            <tr>
                                <td>{{ $purchaseItem->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <a href="{{ route('purchase-orders.show', $purchaseItem->purchase_order_id) }}">
                                        PO-{{ str_pad($purchaseItem->purchase_order_id, 4, '0', STR_PAD_LEFT) }}
                                    </a>
                                </td>
                                <td>{{ $purchaseItem->purchaseOrder->supplier->name ?? 'Fornecedor Excluído' }}</td>
                                <td class="fw-bold text-primary">{{ $purchaseItem->quantity }}</td>
                                <td>R$ {{ number_format($purchaseItem->unit_price, 2, ',', '.') }}</td>
                                <td>
                                    <span class="badge bg-{{ $purchaseItem->purchaseOrder->status === 'received' ? 'success' : 'warning' }}">
                                        {{ ucfirst($purchaseItem->purchaseOrder->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center py-4 text-muted">Nenhuma compra registrada para este produto.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ABA 4: MOVIMENTAÇÕES AVULSAS -->
    <div class="tab-pane fade" id="movimentos" role="tabpanel">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Data</th>
                                <th>Tipo</th>
                                <th>Operador/Usuário</th>
                                <th>Quantidade</th>
                                <th>Origem -> Destino</th>
                                <th>Observações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($product->stockMovements as $movement)
                            <tr>
                                <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <span class="badge bg-{{ $movement->type === 'entry' ? 'success' : ($movement->type === 'exit' ? 'danger' : 'info') }}">
                                        {{ ucfirst($movement->type) }}
                                    </span>
                                </td>
                                <td>{{ $movement->user->name ?? 'Sistema' }}</td>
                                <td class="fw-bold">{{ $movement->quantity }}</td>
                                <td class="small">
                                    <span class="text-muted">{{ $movement->origin ?? '-' }}</span> 
                                    <i class="bi bi-arrow-right mx-1"></i> 
                                    <span class="text-primary">{{ $movement->destination ?? '-' }}</span>
                                </td>
                                <td class="small text-muted">{{ $movement->reference_note ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center py-4 text-muted">Nenhuma movimentação detalhada registrada.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
