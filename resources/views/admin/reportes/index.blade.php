@extends('layouts.app')

@section('title', 'Reportes del Sistema')

@section('content')
<style>
:root {
    --sena-green-1: #1a5f1a;
    --sena-green-2: #2d7a2d;
    --sena-green-3: #39A900;
    --sena-green-4: #4bc20a;
    --sena-green-5: #7dd87d;
    --sena-white-1: #ffffff;
    --sena-white-2: #f8f9fa;
    --sena-white-3: #e9ecef;
    --sena-white-4: #dee2e6;
    --sena-white-5: #ced4da;
}

body {
    background: linear-gradient(135deg, var(--sena-green-1) 0%, var(--sena-green-2) 25%, var(--sena-green-3) 50%, var(--sena-green-4) 75%, var(--sena-green-5) 100%);
    min-height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    position: relative;
    overflow-x: hidden;
}

.navbar {
    background: rgba(255, 255, 255, 0.1) !important;
    backdrop-filter: blur(20px);
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
}

.reportes-header {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.25) 0%, rgba(255, 255, 255, 0.1) 100%);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    color: white;
    position: relative;
    overflow: hidden;
    animation: slideInDown 0.8s ease-out;
}

.reportes-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, rgba(57, 169, 0, 0.1) 0%, rgba(75, 194, 10, 0.1) 100%);
    z-index: -1;
}

.reportes-header h1 {
    font-size: 2.5rem;
    font-weight: 700;
    margin: 0;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
}

.reportes-header p {
    font-size: 1.1rem;
    margin: 0.5rem 0 0 0;
    opacity: 0.9;
}

.reporte-card {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.25) 0%, rgba(255, 255, 255, 0.1) 100%);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    overflow: hidden;
    position: relative;
    animation: fadeInUp 0.8s ease-out;
    color: white;
    height: 100%;
}

.reporte-card:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 20px 40px rgba(57, 169, 0, 0.3);
    border-color: rgba(57, 169, 0, 0.5);
}

.reporte-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--sena-green-3), var(--sena-green-4));
    z-index: 1;
}

.reporte-card .card-body {
    background: transparent;
    color: white;
    padding: 2rem;
    text-align: center;
    position: relative;
    z-index: 2;
}

.reporte-icon {
    background: linear-gradient(135deg, rgba(57, 169, 0, 0.3) 0%, rgba(75, 194, 10, 0.3) 100%);
    border-radius: 50%;
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    transition: all 0.3s ease;
}

.reporte-card:hover .reporte-icon {
    transform: scale(1.1) rotate(5deg);
    background: linear-gradient(135deg, rgba(57, 169, 0, 0.5) 0%, rgba(75, 194, 10, 0.5) 100%);
}

.reporte-icon i {
    font-size: 2rem;
    color: white;
}

.reporte-card h5 {
    color: white;
    font-weight: 600;
    margin-bottom: 1rem;
    font-size: 1.3rem;
}

.reporte-card p {
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 1.5rem;
    line-height: 1.6;
}

.btn-glassmorphism {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.2) 0%, rgba(255, 255, 255, 0.1) 100%);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: white;
    border-radius: 10px;
    padding: 0.75rem 1.5rem;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 500;
}

.btn-glassmorphism:hover {
    background: linear-gradient(135deg, rgba(57, 169, 0, 0.8) 0%, rgba(75, 194, 10, 0.8) 100%);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(57, 169, 0, 0.4);
    color: white;
    text-decoration: none;
}

.btn-glassmorphism.btn-primary {
    background: linear-gradient(135deg, rgba(57, 169, 0, 0.8) 0%, rgba(75, 194, 10, 0.8) 100%);
}

.btn-glassmorphism.btn-primary:hover {
    background: linear-gradient(135deg, rgba(57, 169, 0, 1) 0%, rgba(75, 194, 10, 1) 100%);
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(57, 169, 0, 0.5);
}

.reportes-container {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.25) 0%, rgba(255, 255, 255, 0.1) 100%);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    animation: slideInUp 0.8s ease-out 0.2s both;
}

/* Floating Particles */
.reportes-wrapper::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: 
        radial-gradient(circle at 20% 80%, rgba(57, 169, 0, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(75, 194, 10, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 40% 40%, rgba(125, 216, 125, 0.1) 0%, transparent 50%);
    animation: float 20s ease-in-out infinite;
    pointer-events: none;
    z-index: -1;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    33% { transform: translateY(-20px) rotate(120deg); }
    66% { transform: translateY(20px) rotate(240deg); }
}

@keyframes slideInDown {
    from {
        opacity: 0;
        transform: translateY(-50px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(50px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (max-width: 768px) {
    .reportes-header h1 {
        font-size: 2rem;
    }
    
    .reportes-header {
        padding: 1.5rem;
        text-align: center;
    }
    
    .reportes-container {
        padding: 1rem;
    }
    
    .reporte-card {
        margin-bottom: 1rem;
    }
}
</style>

<div class="reportes-wrapper">
    <div class="container-fluid py-4">
        <!-- Header Premium con Glassmorphism -->
        <div class="reportes-header">
            <div class="text-center">
                <h1><i class="fas fa-chart-bar me-3"></i>Reportes del Sistema</h1>
                <p>Visualiza estadísticas y análisis detallados del sistema</p>
            </div>
        </div>

        <!-- Contenedor de Reportes con Glassmorphism -->
        <div class="reportes-container">
            <div class="row justify-content-center">
                <!-- Reporte de Proyectos por Fase -->
                <div class="col-lg-6 col-md-8 mb-4">
                    <div class="reporte-card">
                        <div class="card-body">
                            <div class="reporte-icon">
                                <i class="fas fa-project-diagram"></i>
                            </div>
                            <h5 class="card-title">Proyectos por Fase</h5>
                            <p class="card-text">Visualiza el estado de avance de todos los proyectos organizados por fases. Obtén insights sobre el progreso general y identifica cuellos de botella.</p>
                            <a href="{{ route('admin.reportes.proyectos-por-fase') }}" class="btn-glassmorphism btn-primary">
                                <i class="fas fa-chart-bar"></i> Ver Reporte
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Espacio para futuros reportes -->
                <div class="col-lg-6 col-md-8 mb-4">
                    <div class="reporte-card">
                        <div class="card-body">
                            <div class="reporte-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <h5 class="card-title">Participación por Semillero</h5>
                            <p class="card-text">Analiza la participación y actividad de los diferentes semilleros de investigación. Identifica los grupos más activos y productivos.</p>
                            <a href="#" class="btn-glassmorphism" style="opacity: 0.7; cursor: not-allowed;">
                                <i class="fas fa-chart-pie"></i> Próximamente
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-md-8 mb-4">
                    <div class="reporte-card">
                        <div class="card-body">
                            <div class="reporte-icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <h5 class="card-title">Eventos y Actividades</h5>
                            <p class="card-text">Revisa las estadísticas de eventos realizados, asistencia y impacto en la comunidad académica del SENA.</p>
                            <a href="#" class="btn-glassmorphism" style="opacity: 0.7; cursor: not-allowed;">
                                <i class="fas fa-chart-line"></i> Próximamente
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-md-8 mb-4">
                    <div class="reporte-card">
                        <div class="card-body">
                            <div class="reporte-icon">
                                <i class="fas fa-trophy"></i>
                            </div>
                            <h5 class="card-title">Logros y Resultados</h5>
                            <p class="card-text">Consulta los logros obtenidos, proyectos completados exitosamente y reconocimientos institucionales.</p>
                            <a href="#" class="btn-glassmorphism" style="opacity: 0.7; cursor: not-allowed;">
                                <i class="fas fa-medal"></i> Próximamente
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection