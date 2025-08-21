@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <!-- Header Card -->
        <div class="col-12 mb-4">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, var(--sena-green) 0%, var(--sena-green-dark) 100%);">
                <div class="card-body text-white p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="icon-circle me-3">
                                <i class="fas fa-seedling fa-2x"></i>
                            </div>
                            <div>
                                <h2 class="mb-1 fw-bold">{{ $semillero->nombre }}</h2>
                                <p class="mb-0 opacity-90">Información detallada del semillero</p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.semilleros.edit', $semillero) }}" 
                               class="btn btn-light btn-sm">
                                <i class="fas fa-edit me-1"></i>Editar
                            </a>
                            <a href="{{ route('admin.semilleros.index') }}" 
                               class="btn btn-outline-light btn-sm">
                                <i class="fas fa-arrow-left me-1"></i>Volver
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Information Cards -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-lg h-100">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle text-success me-2"></i>Información General
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-muted small">NOMBRE</label>
                            <p class="fs-5 mb-0">{{ $semillero->nombre }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-muted small">ESTADO</label>
                            <p class="mb-0">
                                @if($semillero->activo)
                                    <span class="badge bg-success fs-6">
                                        <i class="fas fa-check-circle me-1"></i>Activo
                                    </span>
                                @else
                                    <span class="badge bg-danger fs-6">
                                        <i class="fas fa-times-circle me-1"></i>Inactivo
                                    </span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-muted small">DIRECTOR</label>
                            <p class="mb-0">
                                <i class="fas fa-user-tie text-success me-2"></i>
                                {{ $semillero->director->name }}
                            </p>
                            <small class="text-muted">{{ $semillero->director->email }}</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-muted small">FECHA DE CREACIÓN</label>
                            <p class="mb-0">
                                <i class="fas fa-calendar-alt text-success me-2"></i>
                                {{ $semillero->fecha_creacion->format('d/m/Y') }}
                            </p>
                            <small class="text-muted">{{ $semillero->fecha_creacion->diffForHumans() }}</small>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold text-muted small">DESCRIPCIÓN</label>
                            <p class="text-justify">{{ $semillero->descripcion }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Card -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-lg h-100">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-bar text-success me-2"></i>Estadísticas
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-12 mb-3">
                            <div class="stat-item">
                                <div class="stat-number text-success">{{ $semillero->proyectos->count() }}</div>
                                <div class="stat-label">Proyectos</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-item">
                                <div class="stat-number text-primary">{{ $semillero->proyectos->where('estado', 'Activo')->count() }}</div>
                                <div class="stat-label">Activos</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-item">
                                <div class="stat-number text-warning">{{ $semillero->proyectos->where('estado', 'Finalizado')->count() }}</div>
                                <div class="stat-label">Finalizados</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Projects Table -->
        @if($semillero->proyectos->count() > 0)
        <div class="col-12">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-white border-0">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-project-diagram text-success me-2"></i>Proyectos del Semillero
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0 fw-semibold">Proyecto</th>
                                    <th class="border-0 fw-semibold">Fase Actual</th>
                                    <th class="border-0 fw-semibold">Estado</th>
                                    <th class="border-0 fw-semibold">Integrantes</th>
                                    <th class="border-0 fw-semibold">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($semillero->proyectos as $proyecto)
                                <tr>
                                    <td>
                                        <div>
                                            <strong>{{ $proyecto->nombre }}</strong>
                                            <br>
                                            <small class="text-muted">{{ Str::limit($proyecto->descripcion, 50) }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($proyecto->faseActual)
                                            <span class="badge bg-info">{{ $proyecto->faseActual->nombre }}</span>
                                        @else
                                            <span class="badge bg-secondary">Sin fase</span>
                                        @endif
                                    </td>
                                    <td>
                                        @switch($proyecto->estado)
                                            @case('Activo')
                                                <span class="badge bg-success">{{ $proyecto->estado }}</span>
                                                @break
                                            @case('Finalizado')
                                                <span class="badge bg-primary">{{ $proyecto->estado }}</span>
                                                @break
                                            @case('Suspendido')
                                                <span class="badge bg-warning">{{ $proyecto->estado }}</span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary">{{ $proyecto->estado }}</span>
                                        @endswitch
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark">
                                            <i class="fas fa-users me-1"></i>{{ $proyecto->integrantes->count() }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.proyectos.show', $proyecto) }}" 
                                           class="btn btn-sm btn-outline-success">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="col-12">
            <div class="card border-0 shadow-lg">
                <div class="card-body text-center py-5">
                    <i class="fas fa-project-diagram fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No hay proyectos registrados</h5>
                    <p class="text-muted">Este semillero aún no tiene proyectos asociados.</p>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<style>
.icon-circle {
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(10px);
}

.stat-item {
    padding: 1rem;
    border-radius: 10px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    margin-bottom: 1rem;
}

.stat-number {
    font-size: 2rem;
    font-weight: bold;
    line-height: 1;
}

.stat-label {
    font-size: 0.875rem;
    color: #6c757d;
    font-weight: 500;
    margin-top: 0.25rem;
}

.card {
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
}

.table-hover tbody tr:hover {
    background-color: rgba(56, 142, 60, 0.05);
}
</style>
@endsection