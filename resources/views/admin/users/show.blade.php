@extends('layouts.app')

@section('title', 'Detalles del Usuario')

@section('navbar-class', 'navbar-dark bg-success')

@section('navbar-items')
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.users.index') }}">
            <i class="fas fa-users-cog"></i> Usuarios
        </a>
    </li>
@endsection

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-user"></i> Detalles del Usuario</h1>
        <div>
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning me-2">
                <i class="fas fa-edit"></i> Editar
            </a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Información Personal</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-3"><strong>ID:</strong></div>
                        <div class="col-sm-9">{{ $user->id }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-3"><strong>Nombre:</strong></div>
                        <div class="col-sm-9">{{ $user->name }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-3"><strong>Email:</strong></div>
                        <div class="col-sm-9">{{ $user->email }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-3"><strong>Rol:</strong></div>
                        <div class="col-sm-9">
                            <span class="badge bg-{{ $user->role->nombre === 'Administrador' ? 'danger' : ($user->role->nombre === 'Director' ? 'warning' : 'info') }} fs-6">
                                {{ $user->role->nombre }}
                            </span>
                            <br><small class="text-muted">{{ $user->role->descripcion }}</small>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-3"><strong>Fecha de Registro:</strong></div>
                        <div class="col-sm-9">{{ $user->created_at->format('d/m/Y H:i:s') }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-3"><strong>Última Actualización:</strong></div>
                        <div class="col-sm-9">{{ $user->updated_at->format('d/m/Y H:i:s') }}</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <!-- Información adicional según el rol -->
            @if($user->role->nombre === 'Director')
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Semilleros Dirigidos</h5>
                    </div>
                    <div class="card-body">
                        @if($user->semillerosComoDirector->count() > 0)
                            <ul class="list-group list-group-flush">
                                @foreach($user->semillerosComoDirector as $semillero)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        {{ $semillero->nombre }}
                                        <span class="badge bg-primary rounded-pill">{{ $semillero->proyectos->count() }} proyectos</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted mb-0">No tiene semilleros asignados</p>
                        @endif
                    </div>
                </div>
            @endif
            
            @if($user->role->nombre === 'Administrador')
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Eventos Creados</h5>
                    </div>
                    <div class="card-body">
                        @if($user->eventosCreados->count() > 0)
                            <p class="mb-0">Total de eventos creados: <strong>{{ $user->eventosCreados->count() }}</strong></p>
                        @else
                            <p class="text-muted mb-0">No ha creado eventos</p>
                        @endif
                    </div>
                </div>
            @endif
            
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">Acciones</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Editar Usuario
                        </a>
                        @if($user->id !== Auth::id())
                            <button type="button" class="btn btn-danger" 
                                    onclick="confirmDelete({{ $user->id }}, '{{ $user->name }}')">
                                <i class="fas fa-trash"></i> Eliminar Usuario
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmación para eliminar -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmar Eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de que deseas eliminar al usuario <strong id="userName"></strong>?</p>
                <p class="text-danger"><small>Esta acción no se puede deshacer.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(userId, userName) {
    document.getElementById('userName').textContent = userName;
    document.getElementById('deleteForm').action = `/admin/users/${userId}`;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
@endsection