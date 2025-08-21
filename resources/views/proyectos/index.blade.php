@extends('layouts.app')

@section('title', 'Proyectos')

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

    .projects-table-container {
        background: linear-gradient(135deg, var(--glass-bg), rgba(255, 255, 255, 0.1));
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: 25px;
        padding: 2rem;
        box-shadow: 0 20px 60px var(--shadow-medium);
        position: relative;
        overflow: hidden;
        animation: fadeInUp 0.8s ease-out 0.3s both;
    }

    .projects-table-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.05) 50%, transparent 70%);
        animation: shimmer 4s infinite;
        pointer-events: none;
    }

    .table {
        background: transparent;
        color: var(--white);
        margin-bottom: 0;
        position: relative;
        z-index: 2;
    }

    .table thead th {
        background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
        color: var(--white);
        border: none;
        padding: 1.2rem 1rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.9rem;
        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
        position: relative;
    }

    .table thead th:first-child {
        border-radius: 15px 0 0 0;
    }

    .table thead th:last-child {
        border-radius: 0 15px 0 0;
    }

    .table tbody tr {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: none;
        transition: all 0.3s ease;
    }

    .table tbody tr:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px var(--shadow-light);
    }

    .table tbody td {
        border: none;
        padding: 1.2rem 1rem;
        color: var(--white);
        font-weight: 500;
        vertical-align: middle;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
    }

    .badge {
        padding: 0.5rem 1rem;
        border-radius: 25px;
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .bg-success {
        background: linear-gradient(135deg, var(--success-green), #66bb6a) !important;
        box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
    }

    .bg-danger {
        background: linear-gradient(135deg, var(--danger-red), #ef5350) !important;
        box-shadow: 0 4px 15px rgba(244, 67, 54, 0.3);
    }

    .bg-info {
        background: linear-gradient(135deg, var(--info-blue), #42a5f5) !important;
        box-shadow: 0 4px 15px rgba(33, 150, 243, 0.3);
    }

    .bg-secondary {
        background: linear-gradient(135deg, var(--medium-gray), #78909c) !important;
        box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
    }

    .btn {
        border-radius: 12px;
        font-weight: 600;
        padding: 0.6rem 1.2rem;
        transition: all 0.3s ease;
        border: none;
        backdrop-filter: blur(10px);
        position: relative;
        overflow: hidden;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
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

    .btn-primary {
        background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
        color: var(--white);
        box-shadow: 0 8px 25px rgba(46, 125, 50, 0.3);
        border: 2px solid rgba(255, 255, 255, 0.2);
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, var(--secondary-green), var(--accent-green));
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(46, 125, 50, 0.4);
    }

    .btn-sm {
        padding: 0.4rem 0.8rem;
        font-size: 0.8rem;
        border-radius: 8px;
    }

    .btn-info {
        background: linear-gradient(135deg, var(--info-blue), #42a5f5);
        color: var(--white);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .btn-info:hover {
        background: linear-gradient(135deg, #42a5f5, #64b5f6);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(33, 150, 243, 0.4);
    }

    .btn-warning {
        background: linear-gradient(135deg, var(--warning-orange), #ffb74d);
        color: var(--white);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .btn-warning:hover {
        background: linear-gradient(135deg, #ffb74d, #ffcc02);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(255, 152, 0, 0.4);
    }

    .btn-danger {
        background: linear-gradient(135deg, var(--danger-red), #ef5350);
        color: var(--white);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .btn-danger:hover {
        background: linear-gradient(135deg, #ef5350, #f44336);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(244, 67, 54, 0.4);
    }

    .btn-group .btn {
        margin-right: 0.3rem;
    }

    .btn-group .btn:last-child {
        margin-right: 0;
    }

    .alert {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: 15px;
        box-shadow: 0 10px 30px var(--shadow-light);
        color: var(--white);
        padding: 1.5rem;
        margin-bottom: 2rem;
        animation: fadeInUp 0.8s ease-out 0.2s both;
    }

    .alert-info {
        border-left: 4px solid var(--info-blue);
    }

    .text-muted {
        color: rgba(255, 255, 255, 0.7) !important;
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

        .projects-table-container {
            padding: 1rem;
            border-radius: 15px;
        }

        .table thead th,
        .table tbody td {
            padding: 0.8rem 0.5rem;
            font-size: 0.9rem;
        }

        .btn {
            padding: 0.4rem 0.8rem;
            font-size: 0.8rem;
        }

        .btn-group {
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
        }

        .btn-group .btn {
            margin-right: 0;
        }
    }
</style>

<div class="dashboard-wrapper">
    <div class="dashboard-header">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="fas fa-project-diagram me-3"></i> Proyectos</h1>
                    <p class="mb-0">Gestión completa de proyectos de investigación</p>
                </div>
                @if(Auth::user()->role->nombre != 'Estudiante')
                    <a href="{{ route('proyectos.create') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus me-2"></i> Nuevo Proyecto
                    </a>
                @endif
            </div>
        </div>
    </div>

    @if($proyectos->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i> No hay proyectos disponibles.
        </div>
    @else
        <div class="projects-table-container">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th><i class="fas fa-file-alt me-2"></i>Título</th>
                            <th><i class="fas fa-flask me-2"></i>Semillero</th>
                            <th><i class="fas fa-tasks me-2"></i>Fase Actual</th>
                            <th><i class="fas fa-calendar-alt me-2"></i>Fecha Inicio</th>
                            <th><i class="fas fa-calendar-check me-2"></i>Fecha Fin</th>
                            <th><i class="fas fa-toggle-on me-2"></i>Estado</th>
                            <th><i class="fas fa-cogs me-2"></i>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($proyectos as $proyecto)
                            <tr>
                                <td>
                                    <strong>{{ $proyecto->titulo }}</strong>
                                </td>
                                <td>
                                    <i class="fas fa-flask me-1 text-success"></i>
                                    {{ $proyecto->semillero->nombre }}
                                </td>
                                <td>
                                    @if($proyecto->faseActual)
                                        <span class="badge bg-info">
                                            <i class="fas fa-flag me-1"></i>
                                            {{ $proyecto->faseActual->nombre }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-question me-1"></i>
                                            Sin fase
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <i class="fas fa-calendar me-1 text-info"></i>
                                    {{ $proyecto->fecha_inicio->format('d/m/Y') }}
                                </td>
                                <td>
                                    @if($proyecto->fecha_fin)
                                        <i class="fas fa-calendar-check me-1 text-warning"></i>
                                        {{ $proyecto->fecha_fin->format('d/m/Y') }}
                                    @else
                                        <span class="text-muted">
                                            <i class="fas fa-minus me-1"></i>
                                            No definida
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($proyecto->activo)
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i>
                                            Activo
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            <i class="fas fa-times-circle me-1"></i>
                                            Inactivo
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('proyectos.show', $proyecto) }}" class="btn btn-sm btn-info" title="Ver proyecto">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if(Auth::user()->role->nombre != 'Estudiante')
                                            <a href="{{ route('proyectos.edit', $proyecto) }}" class="btn btn-sm btn-warning" title="Editar proyecto">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('proyectos.destroy', $proyecto) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" 
                                                        onclick="return confirm('¿Estás seguro de eliminar este proyecto?')"
                                                        title="Eliminar proyecto">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection