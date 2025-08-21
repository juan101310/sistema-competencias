@extends('layouts.app')

@section('title', 'Panel de Director de Grupos')

@section('content')
<style>
:root {
    --primary-green: #1B5E20;
    --secondary-green: #2E7D32;
    --accent-green: #388E3C;
    --light-green: #4CAF50;
    --bright-green: #66BB6A;
    --glass-green: rgba(27, 94, 32, 0.2);
    --shadow-green: rgba(27, 94, 32, 0.4);
}

body {
    background: linear-gradient(-45deg, #1B5E20, #2E7D32, #388E3C, #4CAF50) !important;
    background-size: 400% 400% !important;
    animation: gradientShift 15s ease infinite !important;
    min-height: 100vh !important;
    margin: 0 !important;
    padding: 0 !important;
}

@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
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

.dashboard-title {
    font-size: 3rem;
    font-weight: 700;
    background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin: 0;
}

.welcome-banner {
    background: linear-gradient(135deg, var(--glass-green), rgba(56, 142, 60, 0.3));
    backdrop-filter: blur(20px);
    border: 2px solid var(--light-green);
    border-radius: 15px;
    padding: 20px;
    margin: 20px;
    text-align: center;
    box-shadow: 0 8px 32px var(--shadow-green);
    animation: slideInUp 0.8s ease-out 0.2s both;
}

.welcome-content {
    color: var(--primary-green);
    font-size: 1.2rem;
    font-weight: 600;
}

.management-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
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

.management-item:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 15px 40px var(--shadow-green);
    border-color: var(--bright-green);
}

.panel-icon {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    color: white;
    margin: 0 auto 20px;
    box-shadow: 0 8px 25px var(--shadow-green);
    border: 2px solid white;
    background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
}

.panel-title {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--primary-green);
    margin-bottom: 15px;
}

.panel-description {
    color: var(--primary-green);
    margin-bottom: 20px;
    font-size: 0.95rem;
    line-height: 1.4;
}

.panel-button {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 20px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    color: white;
    background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
    border: 2px solid var(--bright-green);
}

.panel-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px var(--shadow-green);
    color: white;
    text-decoration: none;
}

@media (max-width: 768px) {
    .dashboard-title {
        font-size: 2rem;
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
        <h1 class="dashboard-title">Panel de Director de Grupos</h1>
    </div>

    <!-- Mensaje de Bienvenida -->
    <div class="welcome-banner">
        <div class="welcome-content">
            <strong>Bienvenido, Director de Grupos.</strong> Gestiona tu semillero y proyectos de investigación.
        </div>
    </div>

    <!-- Paneles de Gestión -->
    <div class="management-container">
        <!-- Gestión de Aprendices -->
        <div class="management-item">
            <div class="panel-icon">
                <i class="fas fa-user-graduate"></i>
            </div>
            <h3 class="panel-title">Gestión de Aprendices</h3>
            <p class="panel-description">Administra los estudiantes de tu semillero.</p>
            <a href="{{ route('director.aprendices.index') }}" class="panel-button">
                <i class="fas fa-users-cog"></i>
                Gestionar Aprendices
            </a>
        </div>

        <!-- Proyectos del Semillero -->
        <div class="management-item">
            <div class="panel-icon">
                <i class="fas fa-project-diagram"></i>
            </div>
            <h3 class="panel-title">Proyectos del Semillero</h3>
            <p class="panel-description">Consulta los proyectos de tu semillero.</p>
            <a href="{{ route('director.proyectos.index') }}" class="panel-button">
                <i class="fas fa-eye"></i>
                Ver Proyectos
            </a>
        </div>

        <!-- Historial de Integrantes -->
        <div class="management-item">
            <div class="panel-icon">
                <i class="fas fa-history"></i>
            </div>
            <h3 class="panel-title">Historial de Integrantes</h3>
            <p class="panel-description">Consulta el historial de integrantes.</p>
            <a href="{{ route('director.historial') }}" class="panel-button">
                <i class="fas fa-list-alt"></i>
                Ver Historial
            </a>
        </div>

        <!-- Calendario de Eventos -->
        <div class="management-item">
            <div class="panel-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <h3 class="panel-title">Calendario de Eventos</h3>
            <p class="panel-description">Consulta eventos institucionales.</p>
            <a href="{{ route('director.calendario') }}" class="panel-button">
                <i class="fas fa-calendar"></i>
                Ver Calendario
            </a>
        </div>
    </div>
</div>
@endsection