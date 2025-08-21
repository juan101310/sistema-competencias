@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Buscar Aprendiz</h4>
                </div>
                <div class="card-body">
                    <form id="buscarForm">
                        <div class="mb-3">
                            <label for="cedula" class="form-label">Cédula:</label>
                            <input type="text" class="form-control" id="cedula" name="cedula" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Buscar</button>
                    </form>
                    
                    <div id="resultado" class="mt-3" style="display: none;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('buscarForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const cedula = document.getElementById('cedula').value;
    const resultado = document.getElementById('resultado');
    
    fetch('/director/buscar-cedula', {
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
            resultado.innerHTML = `
                <div class="alert alert-success">
                    <h5>${data.aprendiz.name}</h5>
                    <p><strong>Cédula:</strong> ${data.aprendiz.cedula}</p>
                    <p><strong>Email:</strong> ${data.aprendiz.email}</p>
                    <p><strong>Semillero:</strong> ${data.aprendiz.semillero}</p>
                </div>
            `;
        } else {
            resultado.innerHTML = `<div class="alert alert-danger">${data.error}</div>`;
        }
        resultado.style.display = 'block';
    })
    .catch(error => {
        resultado.innerHTML = `<div class="alert alert-danger">Error al buscar</div>`;
        resultado.style.display = 'block';
    });
});
</script>
@endsection