@extends('layouts.app')

@section('title', 'Editar Evento')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Editar Evento: {{ $evento->nombre }}</h3>
                    <a href="{{ route('admin.eventos.index') }}" class="btn btn-secondary float-right">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>
                
                <form action="{{ route('admin.eventos.update', $evento) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nombre">Nombre del Evento *</label>
                                    <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                                           id="nombre" name="nombre" value="{{ old('nombre', $evento->nombre) }}" required>
                                    @error('nombre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tipo">Tipo de Evento *</label>
                                    <select class="form-control @error('tipo') is-invalid @enderror" id="tipo" name="tipo" required>
                                        <option value="">Seleccionar tipo</option>
                                        <option value="Conferencia" {{ old('tipo', $evento->tipo) == 'Conferencia' ? 'selected' : '' }}>Conferencia</option>
                                        <option value="Taller" {{ old('tipo', $evento->tipo) == 'Taller' ? 'selected' : '' }}>Taller</option>
                                        <option value="Reunión" {{ old('tipo', $evento->tipo) == 'Reunión' ? 'selected' : '' }}>Reunión</option>
                                        <option value="Presentación" {{ old('tipo', $evento->tipo) == 'Presentación' ? 'selected' : '' }}>Presentación</option>
                                        <option value="Otro" {{ old('tipo', $evento->tipo) == 'Otro' ? 'selected' : '' }}>Otro</option>
                                    </select>
                                    @error('tipo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="descripcion">Descripción *</label>
                            <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                      id="descripcion" name="descripcion" rows="4" required>{{ old('descripcion', $evento->descripcion) }}</textarea>
                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="fecha_inicio">Fecha y Hora de Inicio *</label>
                                    <input type="datetime-local" class="form-control @error('fecha_inicio') is-invalid @enderror" 
                                           id="fecha_inicio" name="fecha_inicio" 
                                           value="{{ old('fecha_inicio', $evento->fecha_inicio ? $evento->fecha_inicio->format('Y-m-d\TH:i') : '') }}" required>
                                    @error('fecha_inicio')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="fecha_fin">Fecha y Hora de Fin *</label>
                                    <input type="datetime-local" class="form-control @error('fecha_fin') is-invalid @enderror" 
                                           id="fecha_fin" name="fecha_fin" 
                                           value="{{ old('fecha_fin', $evento->fecha_fin ? $evento->fecha_fin->format('Y-m-d\TH:i') : '') }}" required>
                                    @error('fecha_fin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="ubicacion">Ubicación *</label>
                                    <input type="text" class="form-control @error('ubicacion') is-invalid @enderror" 
                                           id="ubicacion" name="ubicacion" value="{{ old('ubicacion', $evento->ubicacion) }}" required>
                                    @error('ubicacion')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="semillero_id">Semillero Responsable *</label>
                                    <select class="form-control @error('semillero_id') is-invalid @enderror" id="semillero_id" name="semillero_id" required>
                                        <option value="">Seleccionar semillero</option>
                                        @foreach($semilleros as $semillero)
                                            <option value="{{ $semillero->id }}" 
                                                {{ old('semillero_id', $evento->semillero_id) == $semillero->id ? 'selected' : '' }}>
                                                {{ $semillero->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('semillero_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="publico" name="publico" value="1" 
                                       {{ old('publico', $evento->publico) ? 'checked' : '' }}>
                                <label class="form-check-label" for="publico">
                                    Evento público (visible para todos los usuarios)
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Actualizar Evento
                        </button>
                        <a href="{{ route('admin.eventos.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection