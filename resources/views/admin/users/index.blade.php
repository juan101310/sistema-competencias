@extends('layouts.app')

@section('title', 'Gestión de Usuarios')

@section('navbar-class', 'navbar-dark bg-success')

@section('navbar-items')
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('admin.users.index') }}">
            <i class="fas fa-users-cog"></i> Usuarios
        </a>
    </li>
@endsection

@section('content')
<style>
:root {
    --sena-green: #39A900;
    --sena-dark-green: #2E7D32;
    --sena-light-green: #4CAF50;
    --sena-orange: #FF8F00;
    --sena-white: #FFFFFF;
    --glass-bg: rgba(255, 255, 255, 0.1);
    --glass-border: rgba(255, 255, 255, 0.2);
    --shadow-color: rgba(57, 169, 0, 0.3);
}

body {
    background: linear-gradient(-45deg, #1B5E20, #2E7D32, #388E3C, #4CAF50) !important;
    background-size: 400% 400% !important;
    animation: gradientShift 15s ease infinite !important;
    min-height: 100vh !important;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important;
}

@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Partículas flotantes */
body::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: 
        radial-gradient(circle at 20% 80%, rgba(255, 255, 255, 0.1) 2px, transparent 2px),
        radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.15) 1px, transparent 1px),
        radial-gradient(circle at 40% 40%, rgba(57, 169, 0, 0.1) 1px, transparent 1px);
    background-size: 100px 100px, 150px 150px, 200px 200px;
    animation: particleFloat 20s linear infinite;
    pointer-events: none;
    z-index: 1;
}

@keyframes particleFloat {
    0% { transform: translateY(0px) rotate(0deg); }
    100% { transform: translateY(-100vh) rotate(360deg); }
}

.users-container {
    position: relative;
    z-index: 2;
    padding: 2rem;
    min-height: 100vh;
}

/* Header con glassmorphism */
.users-header {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 25px;
    padding: 2.5rem;
    margin-bottom: 2rem;
    box-shadow: 
        0 8px 32px rgba(57, 169, 0, 0.2),
        inset 0 1px 0 rgba(255, 255, 255, 0.3);
    position: relative;
    overflow: hidden;
}

.users-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--sena-green), var(--sena-light-green), var(--sena-orange));
    border-radius: 25px 25px 0 0;
}

.users-header h1 {
    color: white;
    font-weight: 700;
    font-size: 2.5rem;
    margin: 0;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    display: flex;
    align-items: center;
    gap: 1rem;
}

.users-header .btn {
    background: linear-gradient(135deg, var(--sena-green), var(--sena-light-green));
    border: none;
    color: white;
    padding: 0.75rem 2rem;
    border-radius: 50px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(57, 169, 0, 0.4);
}

.users-header .btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(57, 169, 0, 0.6);
    background: linear-gradient(135deg, var(--sena-light-green), var(--sena-green));
}

/* Alertas con glassmorphism */
.alert {
    background: rgba(255, 255, 255, 0.15) !important;
    backdrop-filter: blur(15px) !important;
    border: 1px solid rgba(255, 255, 255, 0.2) !important;
    border-radius: 20px !important;
    color: white !important;
    margin-bottom: 1.5rem !important;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1) !important;
}

.alert-success {
    border-left: 4px solid var(--sena-green) !important;
}

.alert-danger {
    border-left: 4px solid #dc3545 !important;
}

/* Tarjeta principal con glassmorphism */
.users-card {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 25px;
    box-shadow: 
        0 8px 32px rgba(57, 169, 0, 0.2),
        inset 0 1px 0 rgba(255, 255, 255, 0.3);
    overflow: hidden;
    position: relative;
}

.users-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--sena-green), var(--sena-light-green), var(--sena-orange));
}

.card-header {
    background: rgba(255, 255, 255, 0.1) !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.2) !important;
    padding: 1.5rem 2rem !important;
}

.card-header h5 {
    color: white;
    font-weight: 600;
    margin: 0;
    font-size: 1.3rem;
}

.card-body {
    padding: 2rem !important;
}

/* Tabla moderna */
.table {
    background: transparent !important;
    color: white !important;
    margin: 0 !important;
}

.table thead th {
    background: rgba(57, 169, 0, 0.8) !important;
    color: white !important;
    border: none !important;
    padding: 1rem !important;
    font-weight: 600 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    font-size: 0.9rem !important;
}

.table tbody tr {
    background: rgba(255, 255, 255, 0.05) !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
    transition: all 0.3s ease !important;
}

.table tbody tr:hover {
    background: rgba(255, 255, 255, 0.15) !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 4px 15px rgba(57, 169, 0, 0.3) !important;
}

.table tbody td {
    padding: 1rem !important;
    border: none !important;
    vertical-align: middle !important;
}

/* Badges modernos */
.badge {
    padding: 0.5rem 1rem !important;
    border-radius: 50px !important;
    font-weight: 600 !important;
    font-size: 0.8rem !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
}

.bg-danger { background: linear-gradient(135deg, #dc3545, #c82333) !important; }
.bg-warning { background: linear-gradient(135deg, #ffc107, #e0a800) !important; }
.bg-info { background: linear-gradient(135deg, #17a2b8, #138496) !important; }
.bg-primary { background: linear-gradient(135deg, var(--sena-green), var(--sena-light-green)) !important; }

/* Botones de acción */
.btn-group .btn {
    border-radius: 10px !important;
    margin: 0 2px !important;
    padding: 0.5rem 0.75rem !important;
    transition: all 0.3s ease !important;
    backdrop-filter: blur(10px) !important;
    border: 1px solid rgba(255, 255, 255, 0.2) !important;
}

.btn-outline-info {
    background: rgba(23, 162, 184, 0.2) !important;
    color: #17a2b8 !important;
}

.btn-outline-info:hover {
    background: #17a2b8 !important;
    color: white !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 4px 15px rgba(23, 162, 184, 0.4) !important;
}

.btn-outline-warning {
    background: rgba(255, 193, 7, 0.2) !important;
    color: #ffc107 !important;
}

.btn-outline-warning:hover {
    background: #ffc107 !important;
    color: #212529 !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 4px 15px rgba(255, 193, 7, 0.4) !important;
}

.btn-outline-danger {
    background: rgba(220, 53, 69, 0.2) !important;
    color: #dc3545 !important;
}

.btn-outline-danger:hover {
    background: #dc3545 !important;
    color: white !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 4px 15px rgba(220, 53, 69, 0.4) !important;
}

/* Modal moderno */
.modal-content {
    background: rgba(255, 255, 255, 0.95) !important;
    backdrop-filter: blur(20px) !important;
    border: 1px solid rgba(255, 255, 255, 0.2) !important;
    border-radius: 20px !important;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3) !important;
}

.modal-header {
    border-bottom: 1px solid rgba(0, 0, 0, 0.1) !important;
    background: linear-gradient(135deg, var(--sena-green), var(--sena-light-green)) !important;
    color: white !important;
    border-radius: 20px 20px 0 0 !important;
}

.modal-footer {
    border-top: 1px solid rgba(0, 0, 0, 0.1) !important;
}

/* Responsive */
@media (max-width: 768px) {
    .users-container {
        padding: 1rem;
    }
    
    .users-header {
        padding: 1.5rem;
        text-align: center;
    }
    
    .users-header h1 {
        font-size: 2rem;
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .table-responsive {
        border-radius: 15px;
        overflow: hidden;
    }
}
</style>

<div class="users-container">
    <!-- Header Principal -->
    <div class="users-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <h1>
                <i class="fas fa-users-cog"></i>
                Gestión de Usuarios
            </h1>
            <a href="{{ route('admin.users.create') }}" class="btn">
                <i class="fas fa-user-plus me-2"></i>
                Crear Usuario
            </a>
        </div>
    </div>

    <!-- Alertas -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Tarjeta Principal -->
    <div class="users-card">
        <div class="card-header">
            <h5>
                <i class="fas fa-list me-2"></i>
                Lista de Usuarios del Sistema
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag me-1"></i> ID</th>
                            <th><i class="fas fa-user me-1"></i> Nombre</th>
                            <th><i class="fas fa-envelope me-1"></i> Email</th>
                            <th><i class="fas fa-user-tag me-1"></i> Rol</th>
                            <th><i class="fas fa-calendar me-1"></i> Registro</th>
                            <th><i class="fas fa-cogs me-1"></i> Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td><strong>{{ $user->id }}</strong></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-2">
                                            <i class="fas fa-user-circle fa-lg text-success"></i>
                                        </div>
                                        <div>
                                            <strong>{{ $user->name }}</strong>
                                            @if($user->id === Auth::id())
                                                <span class="badge bg-primary ms-1">Tú</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <i class="fas fa-envelope me-1 text-info"></i>
                                    {{ $user->email }}
                                </td>
                                <td>
                                    <span class="badge bg-{{ $user->role->nombre === 'Administrador' ? 'danger' : ($user->role->nombre === 'Director' ? 'warning' : 'info') }}">
                                        <i class="fas fa-{{ $user->role->nombre === 'Administrador' ? 'crown' : ($user->role->nombre === 'Director' ? 'user-tie' : 'graduation-cap') }} me-1"></i>
                                        {{ $user->role->nombre }}
                                    </span>
                                </td>
                                <td>
                                    <i class="fas fa-calendar-alt me-1 text-warning"></i>
                                    {{ $user->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline-info" title="Ver Detalles">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-outline-warning" title="Editar Usuario">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if($user->id !== Auth::id())
                                            <button type="button" class="btn btn-outline-danger" title="Eliminar Usuario" 
                                                    onclick="confirmDelete({{ $user->id }}, '{{ $user->name }}')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-users fa-3x mb-3 opacity-50"></i>
                                        <h5>No hay usuarios registrados</h5>
                                        <p>Comienza creando el primer usuario del sistema</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmación para eliminar -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Confirmar Eliminación
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center py-3">
                    <i class="fas fa-user-times fa-3x text-danger mb-3"></i>
                    <p class="fs-5">¿Estás seguro de que deseas eliminar al usuario <strong id="userName" class="text-danger"></strong>?</p>
                    <p class="text-muted">
                        <i class="fas fa-exclamation-circle me-1"></i>
                        Esta acción no se puede deshacer.
                    </p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>
                    Cancelar
                </button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i>
                        Eliminar Usuario
                    </button>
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