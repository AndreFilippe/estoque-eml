@extends('layouts.app')

@section('title', 'Editar Usuário')

@section('content')
<div class="mb-4">
    <a href="{{ route('users.index') }}" class="text-decoration-none text-muted">
        <i class="bi bi-arrow-left me-1"></i> Voltar para listagem
    </a>
    <h4 class="fw-bold mt-2">Editar Usuário: {{ $user->name }}</h4>
</div>

<div class="card" style="max-width: 600px;">
    <div class="card-body p-4">
        <form action="{{ route('users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-medium">Nome Completo</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-medium">E-mail</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-medium">Cargo/Permissão</label>
                <select name="role" id="role_select" class="form-select @error('role') is-invalid @enderror" required>
                    <option value="seller" {{ old('role', $user->role) === 'seller' ? 'selected' : '' }}>Vendedor</option>
                    <option value="manager" {{ old('role', $user->role) === 'manager' ? 'selected' : '' }}>Gerente</option>
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrador</option>
                </select>
                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div id="manager_sellers_box" class="mb-3" style="display: none;">
                <label class="form-label fw-medium text-primary">Vendedores Supervisionados</label>
                <div class="border rounded p-3 bg-light">
                    @php $selectedSellers = $user->managedSellers->pluck('id')->toArray(); @endphp
                    @foreach($sellers as $seller)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="sellers[]" value="{{ $seller->id }}" 
                            id="seller_{{ $seller->id }}" @checked(in_array($seller->id, $selectedSellers))>
                        <label class="form-check-label" for="seller_{{ $seller->id }}">
                            {{ $seller->name }} ({{ $seller->email }})
                        </label>
                    </div>
                    @endforeach
                </div>
                <small class="text-muted">Selecione quais vendedores este gerente poderá supervisionar.</small>
            </div>

            <script>
                document.getElementById('role_select').addEventListener('change', function() {
                    document.getElementById('manager_sellers_box').style.display = (this.value === 'manager') ? 'block' : 'none';
                });
                // Trigger initial state
                window.addEventListener('load', function() {
                    document.getElementById('role_select').dispatchEvent(new Event('change'));
                });
            </script>

            <hr class="my-4">
            
            <div class="alert alert-light border small text-muted">
                <i class="bi bi-info-circle me-1"></i> Deixe os campos de senha em branco caso não deseje alterá-la.
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-medium">Nova Senha</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Confirmar Nova Senha</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>
            </div>

            <div class="d-grid gap-2 mt-4">
                <button type="submit" class="btn btn-primary px-5">Atualizar Usuário</button>
            </div>
        </form>
    </div>
</div>
@endsection
