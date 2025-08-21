@extends('layouts.app')

@section('title', $proyecto->titulo)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-project-diagram"></i> {{ $proyecto->titulo }}</h1>
        <div>
            <a href="{{ route('proyectos.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver a Proyectos
            </a>
            @if(Auth::user()->role->nombre != 'Estudiante')
                <a href="{{ route('proyectos.edit', $proyecto) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Editar
                </a>
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Información del Proyecto</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="fw-bold">Descripción:</h6>
                        <p>{{ $proyecto->descripcion }}</p>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <h6 class="fw-bold">Semillero:</h6>
                            <p>{{ $proyecto->semillero->nombre }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6 class="fw-bold">Estado:</h6>
                            <p>
                                @if($proyecto->activo)
                                    <span class="badge bg-success">Activo</span>
                                @else
                                    <span class="badge bg-danger">Inactivo</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6 class="fw-bold">Fecha de Inicio:</h6>
                            <p>{{ $proyecto->fecha_inicio->format('d/m/Y') }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6 class="fw-bold">Fecha de Finalización:</h6>
                            <p>
                                @if($proyecto->fecha_fin)
                                    {{ $proyecto->fecha_fin->format('d/m/Y') }}
                                @else
                                    <span class="text-muted">No definida</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-tasks"></i> Fases del Proyecto</h5>
                    @if(Auth::user()->role->nombre != 'Estudiante')
                        <a href="{{ route('fases.create', $proyecto) }}" class="btn btn-sm btn-light">
                            <i class="fas fa-plus"></i> Nueva Fase
                        </a>
                    @endif
                </div>
                <div class="card-body">
                    @if($proyecto->fases->isEmpty())
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> No hay fases definidas para este proyecto.
                        </div>
                    @else
                        <div class="timeline">
                            @foreach($proyecto->fases as $fase)
                                <div class="timeline-item">
                                    <div class="timeline-marker {{ $fase->id == $proyecto->fase_actual_id ? 'bg-success' : 'bg-secondary' }}"></div>
                                    <div class="timeline-content mb-4">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h5 class="mb-0">
                                                {{ $fase->nombre }}
                                                @if($fase->id == $proyecto->fase_actual_id)
                                                    <span class="badge bg-success">Fase Actual</span>
                                                @endif
                                            </h5>
                                            @if(Auth::user()->role->nombre != 'Estudiante')
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('fases.edit', $fase) }}" class="btn btn-sm btn-warning">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    @if($fase->id != $proyecto->fase_actual_id)
                                                        <form action="{{ route('fases.destroy', $fase) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar esta fase?')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                        <p class="mb-0">{{ $fase->descripcion }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        @if(Auth::user()->role->nombre != 'Estudiante' && $proyecto->faseActual && $proyecto->faseActual->orden < $proyecto->fases->max('orden'))
                            <div class="mt-3">
                                <form action="{{ route('proyectos.avanzar-fase', $proyecto) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success" onclick="return confirm('¿Estás seguro de avanzar a la siguiente fase?')">
                                        <i class="fas fa-arrow-right"></i> Avanzar a la Siguiente Fase
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-line"></i> Progreso del Proyecto</h5>
                </div>
                <div class="card-body">
                    @if($proyecto->fases->isEmpty())
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> No hay fases definidas para calcular el progreso.
                        </div>
                    @else
                        @php
                            $totalFases = $proyecto->fases->count();
                            $faseActualOrden = $proyecto->faseActual ? $proyecto->faseActual->orden : 0;
                            $progreso = $totalFases > 0 ? ($faseActualOrden / $totalFases) * 100 : 0;
                        @endphp
                        
                        <h6 class="text-center mb-3">Progreso General: {{ round($progreso) }}%</h6>
                        <div class="progress mb-4" style="height: 25px;">
                            <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" role="progressbar" style="width: {{ $progreso }}%;" aria-valuenow="{{ $progreso }}" aria-valuemin="0" aria-valuemax="100">
                                {{ round($progreso) }}%
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="fw-bold">Fase Actual:</h6>
                                <p>{{ $proyecto->faseActual ? $proyecto->faseActual->nombre : 'Sin fase' }}</p>
                            </div>
                            <div>
                                <h6 class="fw-bold">Total de Fases:</h6>
                                <p>{{ $totalFases }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="fas fa-users"></i> Integrantes del Proyecto</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Funcionalidad de integrantes en desarrollo.
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
<style>
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    
    .timeline-item {
        position: relative;
    }
    
    .timeline-marker {
        position: absolute;
        left: -30px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        top: 5px;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: -20px;
        top: 0;
        height: 100%;
        width: 2px;
        background-color: #dee2e6;
    }
</style>
@endsection