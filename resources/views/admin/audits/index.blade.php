@extends('layouts.app')

@section('title', 'Auditoria de Dados')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Logs de Auditoria</h4>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Data</th>
                        <th>Usuário</th>
                        <th>Ação</th>
                        <th>Modelo (ID)</th>
                        <th>IP / Navegador</th>
                        <th>Valores Alterados</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($audits as $audit)
                    <tr>
                        <td class="text-nowrap">{{ $audit->created_at->format('d/m/Y H:i:s') }}</td>
                        <td>{{ $audit->user ? $audit->user->name : 'Sistema' }}</td>
                        <td>
                            <span class="badge bg-{{ $audit->event === 'created' ? 'success' : ($audit->event === 'deleted' ? 'danger' : 'warning') }}">
                                {{ strtoupper($audit->event) }}
                            </span>
                        </td>
                        <td>
                            <small class="text-muted">{{ class_basename($audit->auditable_type) }}</small><br>
                            <strong>#{{ $audit->auditable_id }}</strong>
                        </td>
                        <td>
                            <small>{{ $audit->ip_address }}</small><br>
                            <small class="text-muted text-truncate" style="max-width: 150px; display: inline-block;" title="{{ $audit->user_agent }}">{{ $audit->user_agent }}</small>
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#auditModal{{ $audit->id }}">
                                Ver Detalhes
                            </button>

                            <!-- Modal -->
                            <div class="modal fade" id="auditModal{{ $audit->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Detalhes da Auditoria #{{ $audit->id }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <h6>Valores Antigos</h6>
                                                    <pre class="bg-light p-2 rounded"><code>{{ json_encode($audit->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
                                                </div>
                                                <div class="col-md-6">
                                                    <h6>Novos Valores</h6>
                                                    <pre class="bg-light p-2 rounded"><code>{{ json_encode($audit->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
                                                </div>
                                            </div>
                                            <hr>
                                            <small class="text-muted">URL Acessada: {{ $audit->url }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white py-3">
        {{ $audits->links() }}
    </div>
</div>
@endsection
