<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Controle Estoque') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar {
            min-height: 100vh;
            background: #212529;
            color: white;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 0.8rem 1.5rem;
            border-radius: 0;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.1);
            border-left: 4px solid #0d6efd;
        }
        .navbar {
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            background: white !important;
        }
        .card {
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075);
            border-radius: 0.75rem;
        }
        .btn-primary {
            border-radius: 0.5rem;
            padding: 0.5rem 1.25rem;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse p-0">
                <div class="p-4">
                    <h4 class="text-white fw-bold mb-0 fs-5">Controle Estoque <span class="text-primary">Open</span></h4>
                </div>
                <div class="position-sticky">
                    <ul class="nav flex-column mt-3">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="bi bi-speedometer2 me-2"></i> Dashboard
                            </a>
                        </li>
                        
                        @if(auth()->user()->isAdmin())
                        <div class="small text-uppercase text-muted fw-bold mt-3 mb-2 ps-3" style="font-size: 0.7rem;">Gestão Central</div>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                                <i class="bi bi-people-fill me-2"></i> Usuários
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                                <i class="bi bi-box-seam me-2"></i> Produtos
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('stock.*') ? 'active' : '' }}" href="{{ route('stock.index') }}">
                                <i class="bi bi-arrow-left-right me-2"></i> Estoque Central
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('purchase-orders.index') }}" class="nav-link {{ request()->routeIs('purchase-orders.*') ? 'active' : '' }}">
                                <i class="bi bi-cart-check me-2"></i> Compras
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.cash.index') }}" class="nav-link {{ request()->routeIs('admin.cash.*') ? 'active' : '' }}">
                                <i class="bi bi-safe me-2"></i> Caixas (Vendedores)
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('restock.index') }}" class="nav-link {{ request()->routeIs('restock.*') ? 'active' : '' }}">
                                <i class="bi bi-arrow-repeat me-2"></i> Aprovar Reposições
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.audits.index') }}" class="nav-link {{ request()->routeIs('admin.audits.*') ? 'active' : '' }}">
                                <i class="bi bi-shield-lock me-2"></i> Auditoria de Dados
                            </a>
                        </li>
                        @endif
                        
                        @if(!auth()->user()->isAdmin())
                        <div class="small text-uppercase text-muted fw-bold mt-3 mb-2 ps-3" style="font-size: 0.7rem;">Vendedor</div>
                        
                        <li class="nav-item">
                            <a href="{{ route('cash.index') }}" class="nav-link {{ request()->routeIs('cash.*') ? 'active' : '' }}">
                                <i class="bi bi-wallet2 me-2"></i> Meu Caixa
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('seller.inventory') }}" class="nav-link {{ request()->routeIs('seller.inventory') ? 'active' : '' }}">
                                <i class="bi bi-shield-check me-2"></i> Meu Estoque
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('restock.index') }}" class="nav-link {{ request()->routeIs('restock.*') ? 'active' : '' }}">
                                <i class="bi bi-arrow-repeat me-2"></i> Reposições
                            </a>
                        </li>
                        @endif
                        
                        <div class="small text-uppercase text-muted fw-bold mt-3 mb-2 ps-3" style="font-size: 0.7rem;">Operacional</div>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}" href="{{ route('sales.index') }}">
                                <i class="bi bi-cart3 me-2"></i> Vendas
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">
                                <i class="bi bi-people me-2"></i> Clientes
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}" href="{{ route('suppliers.index') }}">
                                <i class="bi bi-truck me-2"></i> Fornecedores
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 p-0">
                <nav class="navbar navbar-expand-lg navbar-light px-4 py-3">
                    <div class="container-fluid">
                        <span class="navbar-brand mb-0 h1 text-muted fs-6">@yield('title', 'Painel')</span>
                        <div class="ms-auto d-flex align-items-center">
                            <span class="me-3 text-muted">{{ Auth::user()->name ?? 'Usuário' }}</span>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="btn btn-outline-danger btn-sm">Sair</button>
                            </form>
                        </div>
                    </div>
                </nav>

                <div class="p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Previne duplo clique e adiciona um visual de "Carregando" em todos os formulários
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    if (form.classList.contains('is-submitting')) {
                        e.preventDefault();
                        return;
                    }
                    
                    // Respeita a validação nativa do HTML5
                    if (!form.checkValidity()) {
                        return;
                    }

                    form.classList.add('is-submitting');
                    
                    // Pega botões que são de submit
                    const submitBtns = form.querySelectorAll('button[type="submit"], button:not([type]), input[type="submit"]');
                    
                    submitBtns.forEach(btn => {
                        btn.disabled = true;
                        
                        if (btn.tagName.toLowerCase() === 'button') {
                            // Preserva a largura do botão se possível e adiciona o spinner
                            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Processando...';
                        } else if (btn.tagName.toLowerCase() === 'input') {
                            btn.value = 'Processando...';
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>
