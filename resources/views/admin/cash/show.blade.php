@extends('layouts.app')

@section('title', 'Detalhes da Prestação de Contas')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.cash.index') }}" class="text-decoration-none text-muted">
        <i class="bi bi-arrow-left me-1"></i> Voltar para conferência
    </a>
    <h4 class="fw-bold mt-2">Conferência de Transferência</h4>
</div>

<div class="row g-4">
    <div class="col-md-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted text-uppercase small fw-bold mb-3">Informações da Sessão</h6>
                
                <div class="mb-3">
                    <span class="text-muted d-block small">Vendedor</span>
                    <span class="fw-medium fs-5"><i class="bi bi-person me-1"></i> {{ $transfer->session->user->name }}</span>
                </div>
                
                <div class="mb-3">
                    <span class="text-muted d-block small">Período</span>
                    <span class="fw-medium">{{ \Carbon\Carbon::parse($transfer->session->opened_at)->format('d/m/Y H:i') }} até {{ \Carbon\Carbon::parse($transfer->session->closed_at)->format('d/m/Y H:i') }}</span>
                </div>
                
                <hr>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Fundo Inicial</span>
                    <span>R$ {{ number_format($transfer->session->opening_balance, 2, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Vendas Registradas</span>
                    <span class="text-success">+ R$ {{ number_format($transfer->session->expected_balance - $transfer->session->opening_balance, 2, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between fw-bold fs-5 mt-3 pt-3 border-top">
                    <span>Valor Transferido</span>
                    <span class="text-primary">R$ {{ number_format($transfer->amount, 2, ',', '.') }}</span>
                </div>

                @if($transfer->status === 'pending')
                <form action="{{ route('admin.cash.update-status', $transfer) }}" method="POST" class="mt-4 pt-3 border-top">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Observação / Justificativa</label>
                        <textarea name="admin_observation" class="form-control" rows="2" placeholder="Opcional. Preencha em caso de divergência."></textarea>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" name="status" value="confirmed" class="btn btn-success flex-grow-1 fw-bold">
                            <i class="bi bi-check-circle me-1"></i> Confirmar
                        </button>
                        <button type="submit" name="status" value="rejected" class="btn btn-outline-danger flex-grow-1 fw-bold">
                            <i class="bi bi-x-circle me-1"></i> Rejeitar
                        </button>
                    </div>
                </form>
                @else
                <div class="mt-4 pt-3 border-top">
                    <span class="text-muted d-block small mb-1">Status Atual</span>
                    <span class="badge bg-{{ $transfer->status === 'confirmed' ? 'success' : 'danger' }} fs-6">
                        {{ ucfirst($transfer->status) }}
                    </span>
                    
                    @if($transfer->admin_observation)
                    <div class="mt-3 p-3 bg-light rounded">
                        <span class="fw-bold d-block small mb-1">Observação do Admin:</span>
                        {{ $transfer->admin_observation }}
                    </div>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="mb-0 fw-bold">Comprovante de Transferência</h6>
            </div>
            <div class="card-body text-center bg-light d-flex align-items-center justify-content-center" style="min-height: 400px;">
                @if($transfer->receipt_path)
                    @php $ext = pathinfo($transfer->receipt_path, PATHINFO_EXTENSION); @endphp
                    @if(in_array(strtolower($ext), ['jpg', 'jpeg', 'png']))
                        <img src="{{ asset('storage/' . $transfer->receipt_path) }}" class="img-fluid rounded shadow-sm" style="max-height: 600px;" alt="Comprovante">
                    @else
                        <div class="text-center">
                            <i class="bi bi-file-earmark-pdf fs-1 text-danger"></i>
                            <p class="mt-2 fw-medium">Comprovante em PDF</p>
                            <a href="{{ asset('storage/' . $transfer->receipt_path) }}" target="_blank" class="btn btn-outline-primary">
                                Abrir Documento
                            </a>
                        </div>
                    @endif
                @else
                    <div class="text-muted">
                        <i class="bi bi-image text-secondary opacity-50 mb-2" style="font-size: 3rem;"></i>
                        <p>Nenhum comprovante anexado.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mt-4">
    <div class="card-header bg-white border-0 py-3">
        <h6 class="mb-0 fw-bold"><i class="bi bi-cart-check me-2"></i> Origem do Dinheiro (Vendas da Sessão)</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>ID Venda</th>
                        <th>Data/Hora</th>
                        <th>Cliente</th>
                        <th>Itens Vendidos</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $sale)
                    <tr>
                        <td class="text-muted">#{{ $sale->id }}</td>
                        <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $sale->customer->name ?? 'Cliente Padrão' }}</td>
                        <td>
                            <ul class="list-unstyled mb-0 small">
                                @foreach($sale->items as $item)
                                <li>{{ $item->quantity }}x {{ $item->product->name }} (R$ {{ number_format($item->price, 2, ',', '.') }})</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="text-end fw-bold text-success">R$ {{ number_format($sale->total_amount, 2, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Nenhuma venda registrada nesta sessão.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
