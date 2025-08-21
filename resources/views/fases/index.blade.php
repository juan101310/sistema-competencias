@extends('layouts.app')

@section('title', 'Fases del Proyecto')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-tasks"></i> Fases del Proyecto: {{ $proyecto->titulo }}</h1>
        <div>
            <a href="{{ route('proyectos.show', $proyecto) }}" class="btn btn-secondary me-2">
                <i class="fas fa-arrow-left"></i> Volver al Proyecto
            </a>
            @if(Auth::user()->role->nombre != 'Estudiante')
                <a href="{{ route('fases.create', $proyecto) }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Nueva Fase
                </a>
            @endif
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-info-circle"></i> Información del Proyecto</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Semillero:</strong> {{ $proyecto->semillero->nombre }}</p>
                    <p><strong>Fecha de Inicio:</strong> {{ $proyecto->fecha_inicio->format('d/m/Y') }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Estado:</strong> {{ $proyecto->estado }}</p>
                    <p><strong>Fecha de Fin:</strong> 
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

    @if($fases->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> No hay fases definidas para este proyecto.
        </div>
    @else
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-tasks"></i> Fases del Proyecto</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Orden</th>
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Fecha Inicio</th>
                                <th>Fecha Fin</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($fases as $fase)
                                <tr class="{{ $proyecto->fase_actual_id == $fase->id ? 'table-primary' : '' }}">
                                    <td>{{ $fase->orden }}</td>
                                    <td>{{ $fase->nombre }}</td>
                                    <td>{{ Str::limit($fase->descripcion, 50) }}</td>
                                    <td>
                                        @if($fase->fecha_inicio)
                                            {{ $fase->fecha_inicio->format('d/m/Y') }}
                                        @else
                                            <span class="text-muted">No definida</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($fase->fecha_fin)
                                            {{ $fase->fecha_fin->format('d/m/Y') }}
                                        @else
                                            <span class="text-muted">No definida</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($fase->completada)
                                            <span class="badge bg-success">Completada</span>
                                        @elseif($proyecto->fase_actual_id == $fase->id)
                                            <span class="badge bg-primary">Actual</span>
                                        @else
                                            <span class="badge bg-secondary">Pendiente</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if(Auth::user()->role->nombre != 'Estudiante')
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('fases.edit', $fase) }}" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                @if(!$fase->completada && $proyecto->fase_actual_id == $fase->id)
                                                    <form action="{{ route('fases.completar', $fase) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('¿Estás seguro de marcar esta fase como completada?')">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                                @if($proyecto->fase_actual_id != $fase->id)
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
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
@endsection