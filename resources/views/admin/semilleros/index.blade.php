@extends('layouts.app')

@section('content')
<style>
    :root {
        --primary-green: #2e7d32;
        --secondary-green: #4caf50;
        --accent-green: #66bb6a;
        --dark-green: #1b5e20;
        --light-green: #81c784;
        --success-green: #4caf50;
        --warning-orange: #ff9800;
        --danger-red: #f44336;
        --info-blue: #2196f3;
        --white: #ffffff;
        --light-gray: #f8f9fa;
        --medium-gray: #6c757d;
        --dark-gray: #343a40;
        --glass-bg: rgba(255, 255, 255, 0.25);
        --glass-border: rgba(255, 255, 255, 0.18);
        --shadow-light: rgba(0, 0, 0, 0.1);
        --shadow-medium: rgba(0, 0, 0, 0.15);
        --shadow-dark: rgba(0, 0, 0, 0.25);
    }

    body {
        background: linear-gradient(135deg, var(--primary-green) 0%, var(--secondary-green) 50%, var(--accent-green) 100%);
        min-height: 100vh;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        position: relative;
        overflow-x: hidden;
    }

    .navbar {
        background: var(--glass-bg) !important;
        backdrop-filter: blur(20px);
        border-bottom: 1px solid var(--glass-border);
        box-shadow: 0 8px 32px var(--shadow-light);
    }

    .dashboard-header {
        background: linear-gradient(135deg, var(--glass-bg), rgba(255, 255, 255, 0.1));
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: 25px;
        padding: 3rem 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 20px 60px var(--shadow-medium);
        position: relative;
        overflow: hidden;
        animation: slideInDown 0.8s ease-out;
    }

    .dashboard-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 50%, transparent 70%);
        animation: shimmer 3s infinite;
    }

    .dashboard-header h1 {
        color: var(--white);
        font-weight: 800;
        font-size: 3rem;
        text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3);
        margin-bottom: 0.5rem;
        position: relative;
        z-index: 2;
    }

    .dashboard-header p {
        color: rgba(255, 255, 255, 0.9);
        font-size: 1.3rem;
        font-weight: 500;
        margin-bottom: 0;
        position: relative;
        z-index: 2;
    }

    .welcome-banner {
        background: linear-gradient(135deg, var(--glass-bg), rgba(255, 255, 255, 0.15));
        backdrop-filter: blur(15px);
        border: 1px solid var(--glass-border);
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 15px 45px var(--shadow-light);
        animation: fadeInUp 0.8s ease-out 0.2s both;
    }

    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: linear-gradient(135deg, var(--glass-bg), rgba(255, 255, 255, 0.1));
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 15px 45px var(--shadow-light);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
        animation: fadeInUp 0.8s ease-out both;
    }

    .stat-card:nth-child(1) { animation-delay: 0.1s; }
    .stat-card:nth-child(2) { animation-delay: 0.2s; }
    .stat-card:nth-child(3) { animation-delay: 0.3s; }
    .stat-card:nth-child(4) { animation-delay: 0.4s; }

    .stat-card:hover {
        transform: translateY(-10px) scale(1.05);
        box-shadow: 0 25px 70px var(--shadow-medium);
        border-color: rgba(255, 255, 255, 0.3);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .stat-card:hover::before {
        left: 100%;
    }

    .stat-content {
        position: relative;
        z-index: 2;
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--white);
        text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3);
        margin-bottom: 0.5rem;
        display: block;
    }

    .stat-label {
        color: rgba(255, 255, 255, 0.9);
        font-size: 1rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .stat-icon {
        position: absolute;
        top: 1.5rem;
        right: 1.5rem;
        font-size: 2.5rem;
        opacity: 0.3;
        z-index: 1;
    }

    .search-card {
        background: linear-gradient(135deg, var(--glass-bg), rgba(255, 255, 255, 0.1));
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 15px 45px var(--shadow-light);
        animation: fadeInUp 0.8s ease-out 0.5s both;
    }

    .semillero-card {
        background: linear-gradient(135deg, var(--glass-bg), rgba(255, 255, 255, 0.1));
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: 20px;
        box-shadow: 0 15px 45px var(--shadow-light);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        overflow: hidden;
        margin-bottom: 1.5rem;
        position: relative;
        animation: fadeInUp 0.8s ease-out both;
    }

    .semillero-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 25px 70px var(--shadow-medium);
        border-color: rgba(255, 255, 255, 0.3);
    }

    .semillero-header {
        background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
        color: var(--white);
        padding: 2rem;
        position: relative;
        overflow: hidden;
    }

    .semillero-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 50%, transparent 70%);
        animation: shimmer 3s infinite;
    }

    .semillero-header h5,
    .semillero-header p {
        position: relative;
        z-index: 2;
        color: var(--white) !important;
        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
    }

    .card-body {
        padding: 2rem;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
    }

    .estado-badge {
        padding: 0.625rem 1.25rem;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.8rem;
        text-transform: uppercase;
        border: 2px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(10px);
        position: relative;
        z-index: 2;
    }

    .estado-activo {
        background: linear-gradient(135deg, var(--success-green), #66bb6a);
        color: var(--white);
        box-shadow: 0 5px 15px rgba(76, 175, 80, 0.3);
    }

    .estado-inactivo {
        background: linear-gradient(135deg, var(--danger-red), #ef5350);
        color: var(--white);
        box-shadow: 0 5px 15px rgba(244, 67, 54, 0.3);
    }

    .btn {
        border-radius: 15px;
        font-weight: 600;
        padding: 0.75rem 1.5rem;
        transition: all 0.3s ease;
        border: none;
        backdrop-filter: blur(10px);
        position: relative;
        overflow: hidden;
    }

    .btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .btn:hover::before {
        left: 100%;
    }

    .btn-light {
        background: rgba(255, 255, 255, 0.9);
        color: var(--primary-green);
        box-shadow: 0 8px 25px rgba(255, 255, 255, 0.2);
    }

    .btn-light:hover {
        background: var(--white);
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(255, 255, 255, 0.3);
    }

    .btn-outline-primary {
        background: rgba(33, 150, 243, 0.1);
        border: 2px solid var(--info-blue);
        color: var(--info-blue);
    }

    .btn-outline-primary:hover {
        background: var(--info-blue);
        color: var(--white);
        transform: translateY(-3px);
    }

    .btn-outline-warning {
        background: rgba(255, 152, 0, 0.1);
        border: 2px solid var(--warning-orange);
        color: var(--warning-orange);
    }

    .btn-outline-warning:hover {
        background: var(--warning-orange);
        color: var(--white);
        transform: translateY(-3px);
    }

    .btn-outline-danger {
        background: rgba(244, 67, 54, 0.1);
        border: 2px solid var(--danger-red);
        color: var(--danger-red);
    }

    .btn-outline-danger:hover {
        background: var(--danger-red);
        color: var(--white);
        transform: translateY(-3px);
    }

    .btn-outline-success {
        background: rgba(76, 175, 80, 0.1);
        border: 2px solid var(--success-green);
        color: var(--success-green);
    }

    .btn-outline-success:hover {
        background: var(--success-green);
        color: var(--white);
        transform: translateY(-3px);
    }

    .form-control, .form-select {
        background: rgba(255, 255, 255, 0.9);
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 15px;
        padding: 0.75rem 1rem;
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
        background: var(--white);
        border-color: var(--secondary-green);
        box-shadow: 0 0 0 0.2rem rgba(76, 175, 80, 0.25);
    }

    .input-group-text {
        background: rgba(255, 255, 255, 0.9);
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 15px 0 0 15px;
        backdrop-filter: blur(10px);
    }

    .alert {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: 15px;
        box-shadow: 0 10px 30px var(--shadow-light);
    }

    .dashboard-wrapper {
        position: relative;
        z-index: 1;
    }

    .dashboard-wrapper::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: 
            radial-gradient(circle at 20% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 40% 40%, rgba(255, 255, 255, 0.05) 0%, transparent 50%);
        pointer-events: none;
        z-index: -1;
        animation: float 6s ease-in-out infinite;
    }

    @keyframes slideInDown {
        from {
            opacity: 0;
            transform: translateY(-50px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes shimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }

    @media (max-width: 768px) {
        .dashboard-header {
            padding: 2rem 1rem;
            margin: -1rem -1rem 2rem -1rem;
        }

        .dashboard-header h1 {
            font-size: 2rem;
        }

        .dashboard-header p {
            font-size: 1rem;
        }

        .stats-container {
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .stat-card {
            padding: 1.5rem;
        }

        .stat-number {
            font-size: 2rem;
        }

        .btn {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
    }
</style>

<div class="dashboard-wrapper">
    <div class="dashboard-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="mb-0">
                        <i class="fas fa-flask me-3"></i>
                        Gestión de Semilleros de Investigación
                    </h1>
                    <p class="mb-0 mt-2">Administra todos los semilleros institucionales del SENA</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="{{ route('admin.semilleros.create') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-plus me-2"></i>Nuevo Semillero
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Estadísticas Rápidas -->
    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-content">
                <span class="stat-number">{{ $semilleros->where('activo', true)->count() }}</span>
                <span class="stat-label">Activos</span>
            </div>
            <i class="fas fa-check-circle stat-icon text-success"></i>
        </div>
        <div class="stat-card">
            <div class="stat-content">
                <span class="stat-number">{{ $semilleros->where('activo', false)->count() }}</span>
                <span class="stat-label">Inactivos</span>
            </div>
            <i class="fas fa-times-circle stat-icon text-danger"></i>
        </div>
        <div class="stat-card">
            <div class="stat-content">
                <span class="stat-number">{{ $semilleros->count() }}</span>
                <span class="stat-label">Total</span>
            </div>
            <i class="fas fa-flask stat-icon text-primary"></i>
        </div>
        <div class="stat-card">
            <div class="stat-content">
                <span class="stat-number">{{ $semilleros->sum(function($s) { return $s->proyectos->count(); }) }}</span>
                <span class="stat-label">Proyectos</span>
            </div>
            <i class="fas fa-users stat-icon text-info"></i>
        </div>
    </div>

    <!-- Filtros y Búsqueda -->
    <div class="search-card">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text" class="form-control" 
                           placeholder="Buscar semilleros por nombre, director o descripción..." 
                           id="searchInput">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select" id="estadoFilter">
                    <option value="">Todos los estados</option>
                    <option value="1">Activos</option>
                    <option value="0">Inactivos</option>
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-outline-success w-100" onclick="clearFilters()">
                    <i class="fas fa-refresh me-2"></i>Limpiar Filtros
                </button>
            </div>
        </div>
    </div>

    <!-- Lista de Semilleros -->
    <div class="row" id="semillerosContainer">
        @forelse($semilleros as $semillero)
            <div class="col-lg-6 mb-4 semillero-item"
                 data-nombre="{{ strtolower($semillero->nombre) }}"
                 data-director="{{ strtolower($semillero->director->name ?? '') }}"
                 data-descripcion="{{ strtolower($semillero->descripcion) }}"
                 data-estado="{{ $semillero->activo ? '1' : '0' }}">
                <div class="semillero-card">
                    <div class="semillero-header">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <h5 class="mb-2">
                                    <i class="fas fa-flask me-2"></i>
                                    {{ $semillero->nombre }}
                                </h5>
                                <p class="mb-0">
                                    <i class="fas fa-user me-1"></i>
                                    Director: {{ $semillero->director->name ?? 'Sin asignar' }}
                                </p>
                            </div>
                            <span class="estado-badge estado-{{ $semillero->activo ? 'activo' : 'inactivo' }}">
                                {{ $semillero->activo ? 'Activo' : 'Inactivo' }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <p class="text-white mb-3">{{ Str::limit($semillero->descripcion, 120) }}</p>
                        
                        <div class="row text-center mb-3">
                            <div class="col-6">
                                <h6 class="text-white mb-0 fw-bold">{{ $semillero->proyectos->count() }}</h6>
                                <small class="text-white-50">Proyectos</small>
                            </div>
                            <div class="col-6">
                                <h6 class="text-white mb-0 fw-bold">{{ $semillero->proyectos->where('activo', true)->count() }}</h6>
                                <small class="text-white-50">Activos</small>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.semilleros.show', $semillero) }}" 
                               class="btn btn-outline-primary btn-sm flex-fill">
                                <i class="fas fa-eye me-1"></i>Ver
                            </a>
                            <a href="{{ route('admin.semilleros.edit', $semillero) }}" 
                               class="btn btn-outline-warning btn-sm flex-fill">
                                <i class="fas fa-edit me-1"></i>Editar
                            </a>
                            <form action="{{ route('admin.semilleros.destroy', $semillero) }}" 
                                  method="POST" class="d-inline flex-fill">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm w-100"
                                        onclick="return confirm('¿Estás seguro de eliminar este semillero?')">
                                    <i class="fas fa-trash me-1"></i>Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-flask text-white" style="font-size: 4rem; opacity: 0.7;"></i>
                    <h4 class="text-white mt-3">No hay semilleros registrados</h4>
                    <p class="text-white-50">Comienza creando tu primer semillero de investigación</p>
                    <a href="{{ route('admin.semilleros.create') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-plus me-2"></i>Crear Primer Semillero
                    </a>
                </div>
            </div>
        @endforelse
    </div>
</div>

<script>
// Funcionalidad de búsqueda y filtros
document.getElementById('searchInput').addEventListener('input', filterSemilleros);
document.getElementById('estadoFilter').addEventListener('change', filterSemilleros);

function filterSemilleros() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const estadoFilter = document.getElementById('estadoFilter').value;
    const items = document.querySelectorAll('.semillero-item');
    
    items.forEach(item => {
        const nombre = item.dataset.nombre;
        const director = item.dataset.director;
        const descripcion = item.dataset.descripcion;
        const estado = item.dataset.estado;
        
        const matchesSearch = nombre.includes(searchTerm) || 
                            director.includes(searchTerm) || 
                            descripcion.includes(searchTerm);
        const matchesEstado = estadoFilter === '' || estado === estadoFilter;
        
        if (matchesSearch && matchesEstado) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

function clearFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('estadoFilter').value = '';
    filterSemilleros();
}
</script>
@endsection