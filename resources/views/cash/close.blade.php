@extends('layouts.app')

@section('title', 'Fechar Caixa')

@section('content')
<div class="mb-4">
    <a href="{{ route('cash.index') }}" class="text-decoration-none text-muted">
        <i class="bi bi-arrow-left me-1"></i> Voltar para o caixa
    </a>
    <h4 class="fw-bold mt-2">Fechamento de Caixa</h4>
</div>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="alert alert-info">
                    <h5 class="alert-heading fw-bold">Resumo do Dia</h5>
                    <p class="mb-0">Saldo Inicial: R$ {{ number_format($session->opening_balance, 2, ',', '.') }}</p>
                    <p class="mb-0">Vendas: R$ {{ number_format($session->expected_balance - $session->opening_balance, 2, ',', '.') }}</p>
                    <hr>
                    <h5 class="mb-0 fw-bold">Total Esperado: R$ {{ number_format($session->expected_balance, 2, ',', '.') }}</h5>
                </div>

                <form action="{{ route('cash.close') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Valor a Transferir para a Central</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">R$</span>
                            <input type="number" step="0.01" name="closing_balance" class="form-control form-control-lg text-primary fw-bold" value="{{ $session->expected_balance }}" required>
                        </div>
                        <div class="form-text">Informe o valor exato que você está transferindo/enviando para a gestão central.</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-danger">Comprovante de Transferência <i class="bi bi-asterisk" style="font-size: 0.5rem;"></i></label>
                        <input class="form-control @error('receipt') is-invalid @enderror" type="file" name="receipt" id="receipt" accept=".jpg,.jpeg,.png,.pdf">
                        @error('receipt')
                            <div class="invalid-feedback fw-bold">{{ $message }}</div>
                        @else
                            <div class="form-text">Obrigatório anexar o comprovante (PIX, depósito, etc) se o valor for maior que zero.</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning btn-lg fw-bold text-dark">
                            <i class="bi bi-lock-fill me-2"></i> Confirmar Fechamento
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
