@extends('layouts.app')

@section('title', 'Reporte de Proyectos por Fase')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Reporte de Proyectos por Fase</h3>
                    <a href="{{ route('admin.reportes.index') }}" class="btn btn-secondary float-right">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>
                
                <!-- Estadísticas Generales -->
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-info"><i class="fas fa-project-diagram"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Proyectos</span>
                                    <span class="info-box-number">{{ $estadisticas['total_proyectos'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-success"><i class="fas fa-check-circle"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Completados</span>
                                    <span class="info-box-number">{{ $estadisticas['proyectos_completados'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-warning"><i class="fas fa-clock"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Retrasados</span>
                                    <span class="info-box-number">{{ $estadisticas['proyectos_retrasados'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-primary"><i class="fas fa-seedling"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Semilleros Activos</span>
                                    <span class="info-box-number">{{ $estadisticas['semilleros_activos'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tabla de Proyectos -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Proyecto</th>
                                    <th>Semillero</th>
                                    <th>Fase Actual</th>
                                    <th>Progreso</th>
                                    <th>Estado</th>
                                    <th>Fecha Inicio</th>
                                    <th>Fecha Fin Estimada</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reporteData as $proyecto)
                                <tr>
                                    <td>{{ $proyecto->id }}</td>
                                    <td>{{ $proyecto->titulo }}</td>
                                    <td>{{ $proyecto->semillero_nombre }}</td>
                                    <td>{{ $proyecto->fase_actual ?? 'Sin fase' }}</td>
                                    <td>
                                        <div class="progress">
                                            <div class="progress-bar" role="progressbar" 
                                                 style="width: {{ $proyecto->porcentaje_completado ?? 0 }}%" 
                                                 aria-valuenow="{{ $proyecto->porcentaje_completado ?? 0 }}" 
                                                 aria-valuemin="0" aria-valuemax="100">
                                                {{ $proyecto->porcentaje_completado ?? 0 }}%
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $badgeClass = match($proyecto->estado_proyecto) {
                                                'Completado' => 'badge-success',
                                                'Retrasado' => 'badge-danger',
                                                'En progreso avanzado' => 'badge-info',
                                                'En progreso medio' => 'badge-warning',
                                                'En progreso inicial' => 'badge-secondary',
                                                default => 'badge-light'
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">{{ $proyecto->estado_proyecto }}</span>
                                    </td>
                                    <td>{{ $proyecto->fecha_inicio ? \Carbon\Carbon::parse($proyecto->fecha_inicio)->format('d/m/Y') : '-' }}</td>
                                    <td>{{ $proyecto->fecha_fin ? \Carbon\Carbon::parse($proyecto->fecha_fin)->format('d/m/Y') : '-' }}</td> {{-- Corregido: era fecha_fin_estimada --}}
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">No hay proyectos registrados</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection