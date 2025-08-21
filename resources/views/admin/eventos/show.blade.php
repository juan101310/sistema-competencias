@extends('layouts.app')

@section('title', 'Detalles del Evento')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ $evento->nombre }}</h3>
                    <div class="float-right">
                        <a href="{{ route('admin.eventos.edit', $evento) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <a href="{{ route('admin.eventos.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h5>Información del Evento</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Nombre:</strong></td>
                                    <td>{{ $evento->nombre }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Tipo:</strong></td>
                                    <td>
                                        <span class="badge badge-info">{{ $evento->tipo }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Descripción:</strong></td>
                                    <td>{{ $evento->descripcion }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Fecha de Inicio:</strong></td>
                                    <td>{{ $evento->fecha_inicio ? $evento->fecha_inicio->format('d/m/Y H:i') : 'No definida' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Fecha de Fin:</strong></td>
                                    <td>{{ $evento->fecha_fin ? $evento->fecha_fin->format('d/m/Y H:i') : 'No definida' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Ubicación:</strong></td>
                                    <td>{{ $evento->ubicacion }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Semillero Responsable:</strong></td>
                                    <td>
                                        @if($evento->semillero)
                                            <a href="{{ route('admin.semilleros.show', $evento->semillero) }}">
                                                {{ $evento->semillero->nombre }}
                                            </a>
                                        @else
                                            <span class="text-muted">No asignado</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Visibilidad:</strong></td>
                                    <td>
                                        @if($evento->publico)
                                            <span class="badge badge-success">Público</span>
                                        @else
                                            <span class="badge badge-warning">Privado</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Creado por:</strong></td>
                                    <td>
                                        @if($evento->creador)
                                            {{ $evento->creador->name }}
                                        @else
                                            <span class="text-muted">Usuario no disponible</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Fecha de Creación:</strong></td>
                                    <td>{{ $evento->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                @if($evento->updated_at != $evento->created_at)
                                <tr>
                                    <td><strong>Última Actualización:</strong></td>
                                    <td>{{ $evento->updated_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Estado del Evento</h5>
                                </div>
                                <div class="card-body">
                                    @php
                                        $now = now();
                                        $inicio = $evento->fecha_inicio;
                                        $fin = $evento->fecha_fin;
                                    @endphp
                                    
                                    @if($inicio && $fin)
                                        @if($now < $inicio)
                                            <span class="badge badge-primary badge-lg">Próximo</span>
                                            <p class="mt-2">Faltan {{ $now->diffForHumans($inicio, true) }}</p>
                                        @elseif($now >= $inicio && $now <= $fin)
                                            <span class="badge badge-success badge-lg">En Curso</span>
                                            <p class="mt-2">Termina en {{ $now->diffForHumans($fin, true) }}</p>
                                        @else
                                            <span class="badge badge-secondary badge-lg">Finalizado</span>
                                            <p class="mt-2">Terminó {{ $fin->diffForHumans() }}</p>
                                        @endif
                                    @else
                                        <span class="badge badge-warning badge-lg">Sin fechas</span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h5 class="mb-0">Acciones</h5>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('admin.eventos.edit', $evento) }}" class="btn btn-warning">
                                            <i class="fas fa-edit"></i> Editar Evento
                                        </a>
                                        <button type="button" class="btn btn-danger" 
                                                onclick="confirmDelete({{ $evento->id }}, '{{ $evento->nombre }}')">
                                            <i class="fas fa-trash"></i> Eliminar Evento
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmación de eliminación -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmar Eliminación</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de que deseas eliminar el evento <strong id="eventName"></strong>?</p>
                <p class="text-danger">Esta acción no se puede deshacer.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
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
function confirmDelete(eventId, eventName) {
    document.getElementById('eventName').textContent = eventName;
    document.getElementById('deleteForm').action = `/admin/eventos/${eventId}`;
    $('#deleteModal').modal('show');
}
</script>
@endsection