@extends('layouts.app')

@section('title', 'Panel de Estudiante')

@section('navbar-class', 'navbar-dark bg-success')

@section('navbar-items')
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('estudiante.dashboard') }}">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="#">
            <i class="fas fa-flask"></i> Mis Semilleros
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('proyectos.index') }}">
            <i class="fas fa-project-diagram"></i> Mis Proyectos
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="#">
            <i class="fas fa-calendar-alt"></i> Eventos
        </a>
    </li>
@endsection

@section('content')
<style>
:root {
    --primary-green: #1B5E20;
    --secondary-green: #2E7D32;
    --accent-green: #388E3C;
    --light-green: #4CAF50;
    --bright-green: #66BB6A;
    --dark-green: #0D4F12;
    --forest-green: #1A4D1A;
    --emerald-green: #00695C;
    --pure-white: #ffffff;
    --soft-white: rgba(255, 255, 255, 0.9);
    --glass-green: rgba(27, 94, 32, 0.2);
    --glass-green-border: rgba(76, 175, 80, 0.4);
    --text-green: #1B5E20;
    --shadow-green: rgba(27, 94, 32, 0.4);
}

body {
    background: linear-gradient(-45deg, #1B5E20, #2E7D32, #388E3C, #4CAF50) !important;
    background-size: 400% 400% !important;
    animation: gradientShift 15s ease infinite !important;
    min-height: 100vh !important;
    margin: 0 !important;
    padding: 0 !important;
    overflow-x: hidden !important;
}

.main-content {
    padding: 0 !important;
    background: none !important;
}

@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.dashboard-wrapper {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    overflow-y: auto;
    padding-top: 80px;
    z-index: 1;
}

.navbar {
    background: linear-gradient(135deg, var(--primary-green), var(--secondary-green)) !important;
    backdrop-filter: blur(20px) !important;
    border-bottom: 2px solid var(--bright-green) !important;
    position: fixed !important;
    top: 0 !important;
    width: 100% !important;
    z-index: 1000 !important;
}

.dashboard-header {
    text-align: center;
    padding: 40px 20px;
    background: linear-gradient(135deg, var(--glass-green), rgba(46, 125, 50, 0.3));
    backdrop-filter: blur(20px);
    border: 2px solid var(--bright-green);
    border-radius: 20px;
    margin: 20px;
    box-shadow: 0 8px 32px var(--shadow-green);
    animation: slideInUp 0.8s ease-out;
}

.header-content {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 20px;
}

.header-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, var(--bright-green), var(--light-green));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    color: white;
    box-shadow: 0 10px 30px var(--shadow-green);
    animation: float 3s ease-in-out infinite;
    border: 3px solid var(--pure-white);
}

.dashboard-title {
    font-size: 3rem;
    font-weight: 700;
    background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin: 0;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
}

.welcome-banner {
    background: linear-gradient(135deg, var(--glass-green), rgba(56, 142, 60, 0.3));
    backdrop-filter: blur(20px);
    border: 2px solid var(--light-green);
    border-radius: 15px;
    padding: 20px;
    margin: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 8px 32px var(--shadow-green);
    animation: slideInUp 0.8s ease-out 0.2s both;
}

.welcome-content {
    display: flex;
    align-items: center;
    gap: 15px;
    color: var(--primary-green);
    font-size: 1.1rem;
    font-weight: 500;
}

.welcome-content i {
    font-size: 1.5rem;
    color: var(--bright-green);
}

.management-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 25px;
    padding: 20px;
    margin-bottom: 40px;
}

.management-item {
    background: linear-gradient(135deg, var(--glass-green), rgba(56, 142, 60, 0.25));
    backdrop-filter: blur(20px);
    border: 2px solid var(--light-green);
    border-radius: 20px;
    padding: 30px;
    text-align: center;
    transition: all 0.3s ease;
    box-shadow: 0 8px 32px var(--shadow-green);
    animation: slideInUp 0.8s ease-out calc(0.4s + var(--delay, 0s)) both;
}

.management-item:nth-child(1) { --delay: 0s; }
.management-item:nth-child(2) { --delay: 0.1s; }
.management-item:nth-child(3) { --delay: 0.2s; }
.management-item:nth-child(4) { --delay: 0.3s; }
.management-item:nth-child(5) { --delay: 0.4s; }
.management-item:nth-child(6) { --delay: 0.5s; }

.management-item:hover {
    transform: translateY(-15px) scale(1.03);
    box-shadow: 0 20px 50px var(--shadow-green);
    border-color: var(--bright-green);
    background: linear-gradient(135deg, rgba(76, 175, 80, 0.4), rgba(56, 142, 60, 0.35));
}

.panel-icon {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: white;
    margin: 0 auto 20px;
    box-shadow: 0 10px 30px var(--shadow-green);
    animation: float 3s ease-in-out infinite;
    border: 3px solid var(--pure-white);
    background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
}

.panel-title {
    font-size: 1.4rem;
    font-weight: 600;
    color: var(--primary-green);
    margin-bottom: 15px;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
}

.panel-description {
    color: var(--secondary-green);
    margin-bottom: 25px;
    line-height: 1.6;
    font-size: 0.95rem;
}

.panel-button {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 25px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    border: 2px solid var(--bright-green);
    color: white;
    font-size: 0.9rem;
    box-shadow: 0 5px 15px var(--shadow-green);
    background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
}

.panel-button:hover {
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 10px 25px var(--shadow-green);
    border-color: var(--pure-white);
    color: white;
    background: linear-gradient(135deg, var(--bright-green), var(--light-green));
}

/* Partículas flotantes en tonos verdes */
.dashboard-wrapper::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: 
        radial-gradient(circle at 20% 80%, rgba(76, 175, 80, 0.3) 2px, transparent 2px),
        radial-gradient(circle at 80% 20%, rgba(27, 94, 32, 0.4) 2px, transparent 2px),
        radial-gradient(circle at 40% 40%, rgba(56, 142, 60, 0.2) 1px, transparent 1px);
    background-size: 100px 100px, 150px 150px, 80px 80px;
    animation: float 20s ease-in-out infinite;
    pointer-events: none;
    z-index: -1;
}

@media (max-width: 768px) {
    .dashboard-title {
        font-size: 2rem;
    }
    
    .header-content {
        flex-direction: column;
        gap: 15px;
    }
    
    .welcome-banner {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
    
    .management-container {
        grid-template-columns: 1fr;
    }
    
    .dashboard-wrapper {
        padding-top: 70px;
    }
}
</style>

<div class="dashboard-wrapper">
    <!-- Header Principal -->
    <div class="dashboard-header">
        <div class="header-content">
            <div class="header-icon">
                <i class="fas fa-user-graduate"></i>
            </div>
            <h1 class="dashboard-title">Panel de Estudiante</h1>
        </div>
    </div>

    <!-- Mensaje de Bienvenida -->
    <div class="welcome-banner">
        <div class="welcome-content">
            <i class="fas fa-info-circle"></i>
            <span><strong>Bienvenido, {{ Auth::user()->name }}.</strong> Tienes el rol de {{ Auth::user()->role->nombre }}.</span>
        </div>
    </div>

    <!-- Paneles de Gestión -->
    <div class="management-container">
        <!-- Mis Semilleros -->
        <div class="management-item">
            <div class="panel-icon">
                <i class="fas fa-flask"></i>
            </div>
            <h3 class="panel-title">Mis Semilleros</h3>
            <p class="panel-description">Visualiza los semilleros a los que perteneces y participa activamente.</p>
            <a href="#" class="panel-button">
                <i class="fas fa-seedling"></i>
                Ver Semilleros
            </a>
        </div>

        <!-- Mis Proyectos -->
        <div class="management-item">
            <div class="panel-icon">
                <i class="fas fa-project-diagram"></i>
            </div>
            <h3 class="panel-title">Mis Proyectos</h3>
            <p class="panel-description">Visualiza los proyectos en los que participas y su estado actual.</p>
            <a href="{{ route('proyectos.index') }}" class="panel-button">
                <i class="fas fa-tasks"></i>
                Ver Proyectos
            </a>
        </div>

        <!-- Eventos -->
        <div class="management-item">
            <div class="panel-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <h3 class="panel-title">Eventos</h3>
            <p class="panel-description">Visualiza los próximos eventos y actividades programadas.</p>
            <a href="#" class="panel-button">
                <i class="fas fa-calendar-check"></i>
                Ver Eventos
            </a>
        </div>

        <!-- Mis Tareas -->
        <div class="management-item">
            <div class="panel-icon">
                <i class="fas fa-tasks"></i>
            </div>
            <h3 class="panel-title">Mis Tareas</h3>
            <p class="panel-description">Visualiza tus tareas pendientes y su estado de avance.</p>
            <a href="#" class="panel-button">
                <i class="fas fa-list-check"></i>
                Ver Tareas
            </a>
        </div>

        <!-- Mis Documentos -->
        <div class="management-item">
            <div class="panel-icon">
                <i class="fas fa-file-alt"></i>
            </div>
            <h3 class="panel-title">Mis Documentos</h3>
            <p class="panel-description">Accede a tus documentos y archivos importantes.</p>
            <a href="#" class="panel-button">
                <i class="fas fa-folder-open"></i>
                Ver Documentos
            </a>
        </div>

        <!-- Mi Perfil -->
        <div class="management-item">
            <div class="panel-icon">
                <i class="fas fa-user-cog"></i>
            </div>
            <h3 class="panel-title">Mi Perfil</h3>
            <p class="panel-description">Actualiza tu información personal y configuraciones.</p>
            <a href="#" class="panel-button">
                <i class="fas fa-edit"></i>
                Editar Perfil
            </a>
        </div>

        <!-- Buscar Grupo -->
        <div class="management-item">
            <div class="panel-icon">
                <i class="fas fa-search"></i>
            </div>
            <h3 class="panel-title">Buscar Grupo</h3>
            <p class="panel-description">Busca a qué grupo o semillero pertenece un aprendiz por su número de cédula.</p>
            <div style="margin-bottom: 20px;">
                <input type="text" id="cedulaBusqueda" placeholder="Ingresa número de cédula" 
                           style="width: 100%; padding: 10px; border: 2px solid var(--light-green); border-radius: 10px; 
                              background: rgba(255,255,255,0.9); content="<meta name="csrf-token" content="{{ csrf_token() }}">
                <button onclick="buscarGrupo()" class="panel-button" style="width: 100%; justify-content: center;">
                    <i class="fas fa-search"></i>
                    Buscar Grupo
                </button>
            </div>
            <div id="resultadoBusqueda" style="display: none; padding: 15px; background: rgba(76,175,80,0.2); 
                                                border-radius: 10px; border: 1px solid var(--light-green); 
                                                color: var(--primary-green); font-size: 14px;"></div>
        </div>
    </div>
</div>

<script>
function buscarGrupo() {
    const cedula = document.getElementById('cedulaBusqueda').value;
    const resultadoDiv = document.getElementById('resultadoBusqueda');
    
    if (!cedula) {
        resultadoDiv.innerHTML = `
            <div style="color: #d32f2f;">
                <i class="fas fa-exclamation-triangle"></i> Por favor ingresa una cédula
            </div>
        `;
        return;
    }

    // CORRECCIÓN: Usar URL absoluta con el dominio completo
    fetch('http://127.0.0.1:8000/director/buscar-grupo', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        },
        body: JSON.stringify({ cedula: cedula })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Error en la respuesta del servidor');
        }
        return response.json();
    })
    .then(data => {
        console.log('Respuesta:', data); // Para debug
        if (data.success) {
            const usuario = data.data.usuario;
            const grupo = data.data.grupo;
            
            let html = `
                <h5 style="color: var(--primary-green); margin-bottom: 10px;">
                    <i class="fas fa-user"></i> Información del Aprendiz
                </h5>
                <p><strong>Nombre:</strong> ${usuario.nombre}</p>
                <p><strong>Cédula:</strong> ${usuario.cedula}</p>
                <p><strong>Email:</strong> ${usuario.email}</p>
                <p><strong>Rol:</strong> ${usuario.rol}</p>
            `;
            
            if (grupo) {
                html += `
                    <hr style="margin: 15px 0; border-color: var(--light-green);">
                    <h5 style="color: var(--primary-green); margin-bottom: 10px;">
                        <i class="fas fa-users"></i> Información del Semillero
                    </h5>
                    <p><strong>Nombre:</strong> ${grupo.nombre}</p>
                    <p><strong>Descripción:</strong> ${grupo.descripcion}</p>
                    <p><strong>Director:</strong> ${grupo.director}</p>
                    <p><strong>Fecha de Creación:</strong> ${grupo.fecha_creacion}</p>
                    <p><strong>Estado:</strong> ${grupo.activo ? 'Activo' : 'Inactivo'}</p>
                `;
            } else {
                html += `<p><strong>Semillero:</strong> No asignado</p>`;
            }
            
            resultadoDiv.innerHTML = html;
        } else {
            resultadoDiv.innerHTML = `
                <div style="color: #d32f2f;">
                    <i class="fas fa-exclamation-triangle"></i> ${data.error || 'Usuario no encontrado'}
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        resultadoDiv.innerHTML = `
            <div style="color: #d32f2f;">
                <i class="fas fa-times-circle"></i> Error al realizar la búsqueda
            </div>
        `;
    });
}

// Permitir buscar con Enter
document.getElementById('cedulaBusqueda').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        buscarGrupo();
    }
});
</script>
@endsection