@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4><i class="fas fa-search"></i> Buscar Grupo por Cédula</h4>
                </div>
                <div class="card-body">
                    <form id="buscarGrupoForm">
                        @csrf
                        <div class="mb-3">
                            <label for="cedula" class="form-label">Número de Cédula:</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                <input type="text" class="form-control" id="cedula" name="cedula" 
                                       placeholder="Ingresa tu número de cédula" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Buscar Mi Grupo
                        </button>
                    </form>
                    
                    <div id="resultado" class="mt-4" style="display: none;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('buscarGrupoForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const cedula = document.getElementById('cedula').value;
    const resultado = document.getElementById('resultado');
    
    // Mostrar loading
    resultado.innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Buscando...</div>';
    resultado.style.display = 'block';
    
    fetch('/director/buscar-grupo', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ cedula: cedula })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const usuario = data.data.usuario;
            const grupo = data.data.grupo;
            
            let html = `
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5><i class="fas fa-user"></i> Información del Usuario</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Nombre:</strong> ${usuario.nombre}</p>
                                <p><strong>Cédula:</strong> ${usuario.cedula}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Email:</strong> ${usuario.email}</p>
                                <p><strong>Rol:</strong> <span class="badge bg-info">${usuario.rol}</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            if (grupo) {
                html += `
                    <div class="card mt-3">
                        <div class="card-header bg-warning text-dark">
                            <h5><i class="fas fa-users"></i> Información del Grupo/Semillero</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Nombre del Grupo:</strong> <span class="text-primary">${grupo.nombre}</span></p>
                                    <p><strong>Director:</strong> ${grupo.director}</p>
                                    <p><strong>Estado:</strong> <span class="badge ${grupo.activo === 'Activo' ? 'bg-success' : 'bg-danger'}">${grupo.activo}</span></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Fecha de Creación:</strong> ${grupo.fecha_creacion}</p>
                                    <p><strong>Descripción:</strong></p>
                                    <p class="text-muted">${grupo.descripcion || 'Sin descripción'}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            } else {
                html += `
                    <div class="alert alert-warning mt-3">
                        <i class="fas fa-exclamation-triangle"></i> 
                        <strong>Sin Grupo Asignado:</strong> Este usuario no pertenece a ningún semillero actualmente.
                    </div>
                `;
            }
            
            resultado.innerHTML = html;
        } else {
            resultado.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-times-circle"></i> ${data.error}
                </div>
            `;
        }
    })
    .catch(error => {
        resultado.innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> Error al realizar la búsqueda. Inténtalo nuevamente.
            </div>
        `;
    });
});
</script>
@endsection