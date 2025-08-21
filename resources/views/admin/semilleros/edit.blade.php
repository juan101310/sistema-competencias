@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Header Card -->
            <div class="card border-0 shadow-lg mb-4" style="background: linear-gradient(135deg, var(--sena-green) 0%, var(--sena-green-dark) 100%);">
                <div class="card-body text-white p-4">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle me-3">
                            <i class="fas fa-edit fa-2x"></i>
                        </div>
                        <div>
                            <h2 class="mb-1 fw-bold">Editar Semillero</h2>
                            <p class="mb-0 opacity-90">Modifica la información del semillero: {{ $semillero->nombre }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Card -->
            <div class="card border-0 shadow-lg">
                <div class="card-body p-5">
                    <form action="{{ route('admin.semilleros.update', $semillero) }}" method="POST" id="semilleroForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <!-- Nombre del Semillero -->
                            <div class="col-md-12 mb-4">
                                <label for="nombre" class="form-label fw-semibold text-dark">
                                    <i class="fas fa-tag text-success me-2"></i>Nombre del Semillero
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('nombre') is-invalid @enderror" 
                                       id="nombre" 
                                       name="nombre" 
                                       value="{{ old('nombre', $semillero->nombre) }}"
                                       placeholder="Ingrese el nombre del semillero"
                                       required>
                                @error('nombre')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Descripción -->
                            <div class="col-md-12 mb-4">
                                <label for="descripcion" class="form-label fw-semibold text-dark">
                                    <i class="fas fa-align-left text-success me-2"></i>Descripción
                                </label>
                                <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                          id="descripcion" 
                                          name="descripcion" 
                                          rows="4"
                                          placeholder="Describe los objetivos y alcance del semillero"
                                          required>{{ old('descripcion', $semillero->descripcion) }}</textarea>
                                @error('descripcion')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Director -->
                            <div class="col-md-6 mb-4">
                                <label for="director_id" class="form-label fw-semibold text-dark">
                                    <i class="fas fa-user-tie text-success me-2"></i>Director
                                </label>
                                <select class="form-select form-select-lg @error('director_id') is-invalid @enderror" 
                                        id="director_id" 
                                        name="director_id" 
                                        required>
                                    <option value="">Seleccione un director</option>
                                    @foreach($directores as $director)
                                        <option value="{{ $director->id }}" 
                                                {{ old('director_id', $semillero->director_id) == $director->id ? 'selected' : '' }}>
                                            {{ $director->name }} - {{ $director->email }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('director_id')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Fecha de Creación -->
                            <div class="col-md-6 mb-4">
                                <label for="fecha_creacion" class="form-label fw-semibold text-dark">
                                    <i class="fas fa-calendar-alt text-success me-2"></i>Fecha de Creación
                                </label>
                                <input type="date" 
                                       class="form-control form-control-lg @error('fecha_creacion') is-invalid @enderror" 
                                       id="fecha_creacion" 
                                       name="fecha_creacion" 
                                       value="{{ old('fecha_creacion', $semillero->fecha_creacion->format('Y-m-d')) }}"
                                       required>
                                @error('fecha_creacion')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Estado Activo -->
                            <div class="col-md-12 mb-4">
                                <label class="form-label fw-semibold text-dark">
                                    <i class="fas fa-toggle-on text-success me-2"></i>Estado
                                </label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           id="activo" 
                                           name="activo" 
                                           value="1"
                                           {{ old('activo', $semillero->activo) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-medium" for="activo">
                                        Semillero Activo
                                    </label>
                                </div>
                                <small class="text-muted">Un semillero activo puede recibir nuevos proyectos e integrantes</small>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex gap-3 justify-content-end">
                                    <a href="{{ route('admin.semilleros.index') }}" 
                                       class="btn btn-outline-secondary btn-lg px-4">
                                        <i class="fas fa-times me-2"></i>Cancelar
                                    </a>
                                    <button type="submit" class="btn btn-success btn-lg px-4">
                                        <i class="fas fa-save me-2"></i>Actualizar Semillero
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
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

.form-control:focus,
.form-select:focus {
    border-color: var(--sena-green);
    box-shadow: 0 0 0 0.2rem rgba(56, 142, 60, 0.25);
}

.form-check-input:checked {
    background-color: var(--sena-green);
    border-color: var(--sena-green);
}

.btn-success {
    background: linear-gradient(135deg, var(--sena-green) 0%, var(--sena-green-dark) 100%);
    border: none;
    transition: all 0.3s ease;
}

.btn-success:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(56, 142, 60, 0.3);
}

.card {
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Form validation
    const form = document.getElementById('semilleroForm');
    
    form.addEventListener('submit', function(e) {
        const nombre = document.getElementById('nombre').value.trim();
        const descripcion = document.getElementById('descripcion').value.trim();
        const director = document.getElementById('director_id').value;
        
        if (!nombre || !descripcion || !director) {
            e.preventDefault();
            alert('Por favor, complete todos los campos requeridos.');
            return false;
        }
    });
    
    // Auto-resize textarea
    const textarea = document.getElementById('descripcion');
    textarea.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });
});
</script>
@endsection