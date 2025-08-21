@extends('layouts.app')

@section('title', 'Panel de Directora de Semilleros')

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
    --text-white: #1B5E20; /* Cambiado a verde */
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
    background: linear-gradient(135deg, var(--primary-green), var(--secondary-green)); /* Cambiado a verde */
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
    color: var(--primary-green); /* Cambiado a verde */
    font-size: 1.1rem;
    font-weight: 500;
}

.welcome-content i {
    font-size: 1.5rem;
    color: var(--bright-green);
}

.current-time {
    color: var(--primary-green); /* Cambiado a verde */
    font-weight: 600;
    background: rgba(76, 175, 80, 0.3);
    padding: 8px 15px;
    border-radius: 10px;
    border: 1px solid var(--bright-green);
}

.stats-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    padding: 20px;
    margin-bottom: 20px;
}

.stat-item {
    background: linear-gradient(135deg, var(--glass-green), rgba(46, 125, 50, 0.25));
    backdrop-filter: blur(20px);
    border: 2px solid var(--light-green);
    border-radius: 20px;
    padding: 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: all 0.3s ease;
    box-shadow: 0 8px 32px var(--shadow-green);
    animation: slideInUp 0.8s ease-out calc(0.4s + var(--delay, 0s)) both;
}

.stat-item:nth-child(1) { --delay: 0s; }
.stat-item:nth-child(2) { --delay: 0.1s; }
.stat-item:nth-child(3) { --delay: 0.2s; }
.stat-item:nth-child(4) { --delay: 0.3s; }

.stat-item:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 15px 40px var(--shadow-green);
    border-color: var(--bright-green);
    background: linear-gradient(135deg, rgba(76, 175, 80, 0.4), rgba(56, 142, 60, 0.35));
}

.stat-content {
    color: var(--primary-green);
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 5px;
    background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.stat-label {
    font-size: 1rem;
    color: var(--primary-green);
    font-weight: 600;
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    color: white;
    animation: pulse 2s ease-in-out infinite;
    border: 2px solid var(--pure-white);
}

.stat-green .stat-icon {
    background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
}

.stat-blue .stat-icon {
    background: linear-gradient(135deg, var(--accent-green), var(--light-green));
}

.stat-orange .stat-icon {
    background: linear-gradient(135deg, var(--forest-green), var(--emerald-green));
}

.stat-cyan .stat-icon {
    background: linear-gradient(135deg, var(--secondary-green), var(--bright-green));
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
    animation: slideInUp 0.8s ease-out calc(0.6s + var(--delay, 0s)) both;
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
}

.panel-icon.green {
    background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
}

.panel-icon.blue {
    background: linear-gradient(135deg, var(--accent-green), var(--light-green));
}

.panel-icon.orange {
    background: linear-gradient(135deg, var(--forest-green), var(--emerald-green));
}

.panel-icon.cyan {
    background: linear-gradient(135deg, var(--secondary-green), var(--bright-green));
}

.panel-icon.gray {
    background: linear-gradient(135deg, var(--dark-green), var(--primary-green));
}

.panel-icon.dark {
    background: linear-gradient(135deg, var(--forest-green), var(--dark-green));
}

.panel-title {
    font-size: 1.4rem;
    font-weight: 600;
    color: var(--primary-green); /* Cambiado a verde */
    margin-bottom: 15px;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
}

.panel-description {
    color: rgba(255, 255, 255, 0.9);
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
}

.btn-green {
    background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
}

.btn-blue {
    background: linear-gradient(135deg, var(--accent-green), var(--light-green));
}

.btn-orange {
    background: linear-gradient(135deg, var(--forest-green), var(--emerald-green));
}

.btn-cyan {
    background: linear-gradient(135deg, var(--secondary-green), var(--bright-green));
}

.btn-gray {
    background: linear-gradient(135deg, var(--dark-green), var(--primary-green));
}

.btn-dark {
    background: linear-gradient(135deg, var(--forest-green), var(--dark-green));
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
    
    .stats-container {
        grid-template-columns: 1fr;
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
                <i class="fas fa-tachometer-alt"></i>
            </div>
            <h1 class="dashboard-title">Panel de Directora de Semilleros</h1>
        </div>
    </div>

    <!-- Mensaje de Bienvenida -->
    <div class="welcome-banner">
        <div class="welcome-content">
            <i class="fas fa-info-circle"></i>
            <span><strong>Bienvenida, Directora.</strong> Gestiona todos los semilleros, proyectos y eventos institucionales.</span>
        </div>
        <div class="current-time">
            <span id="current-time">miércoles, 20 de agosto de 2025, 02:12:43 p. m.</span>
        </div>
    </div>

    <!-- Estadísticas Principales -->
    <div class="stats-container">
        <div class="stat-item stat-green">
            <div class="stat-content">
                <div class="stat-number">{{ App\Models\Semillero::count() }}</div>
                <div class="stat-label">Semilleros</div>
            </div>
            <div class="stat-icon">
                <i class="fas fa-seedling"></i>
            </div>
        </div>
        
        <div class="stat-item stat-blue">
            <div class="stat-content">
                <div class="stat-number">{{ App\Models\Proyecto::count() }}</div>
                <div class="stat-label">Proyectos</div>
            </div>
            <div class="stat-icon">
                <i class="fas fa-project-diagram"></i>
            </div>
        </div>
        
        <div class="stat-item stat-orange">
            <div class="stat-content">
                <div class="stat-number">{{ App\Models\Evento::where('fecha_inicio', '>=', now())->count() }}</div>
                <div class="stat-label">Eventos Próximos</div>
            </div>
            <div class="stat-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
        </div>
        
        <div class="stat-item stat-cyan">
            <div class="stat-content">
                <div class="stat-number">{{ App\Models\User::count() }}</div>
                <div class="stat-label">Directores</div>
            </div>
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>

    <!-- Paneles de Gestión -->
    <div class="management-container">
        <!-- Gestión de Semilleros -->
        <div class="management-item">
            <div class="panel-icon green">
                <i class="fas fa-seedling"></i>
            </div>
            <h3 class="panel-title">Gestión de Semilleros</h3>
            <p class="panel-description">CRUD completo de grupos de semilleros de investigación.</p>
            <a href="{{ route('admin.semilleros.index') }}" class="panel-button btn-green">
                <i class="fas fa-cog"></i>
                Gestionar Semilleros
            </a>
        </div>

        <!-- Proyectos de Investigación -->
        <div class="management-item">
            <div class="panel-icon blue">
                <i class="fas fa-project-diagram"></i>
            </div>
            <h3 class="panel-title">Proyectos de Investigación</h3>
            <p class="panel-description">Consulta y gestiona todos los proyectos institucionales.</p>
            <a href="{{ route('proyectos.index') }}" class="panel-button btn-blue">
                <i class="fas fa-eye"></i>
                Ver Proyectos
            </a>
        </div>

        <!-- Calendario Institucional -->
        <div class="management-item">
            <div class="panel-icon orange">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <h3 class="panel-title">Calendario Institucional</h3>
            <p class="panel-description">Publica eventos visibles para todos los grupos.</p>
            <a href="{{ route('admin.eventos.index') }}" class="panel-button btn-orange">
                <i class="fas fa-calendar"></i>
                Gestionar Eventos
            </a>
        </div>

        <!-- Reportes por Fases -->
        <div class="management-item">
            <div class="panel-icon cyan">
                <i class="fas fa-chart-bar"></i>
            </div>
            <h3 class="panel-title">Reportes por Fases</h3>
            <p class="panel-description">Genera reportes del estado de avance de proyectos.</p>
            <a href="{{ route('admin.reportes.index') }}" class="panel-button btn-cyan">
                <i class="fas fa-file-alt"></i>
                Ver Reportes
            </a>
        </div>

        <!-- Gestión de Usuarios -->
        <div class="management-item">
            <div class="panel-icon gray">
                <i class="fas fa-users-cog"></i>
            </div>
            <h3 class="panel-title">Gestión de Usuarios</h3>
            <p class="panel-description">Administra usuarios y asignación de roles.</p>
            <a href="{{ route('admin.users.index') }}" class="panel-button btn-gray">
                <i class="fas fa-user-plus"></i>
                Gestionar Usuarios
            </a>
        </div>
        
            </a>
        </div>
    </div>
</div>

<script>
// Reloj en tiempo real
function updateTime() {
    const now = new Date();
    const options = {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: true
    };
    
    const timeString = now.toLocaleDateString('es-ES', options);
    document.getElementById('current-time').textContent = timeString;
}

setInterval(updateTime, 1000);
updateTime();
</script>
@endsection