@extends('layouts.app')

@section('title', 'Proyectos del Semillero - Director de Grupos')

@section('content')
<style>
:root {
    --primary-white: #FFFFFF;
    --secondary-white: #F8F9FA;
    --accent-gray: #E9ECEF;
    --light-gray: #DEE2E6;
    --dark-gray: #495057;
    --glass-white: rgba(255, 255, 255, 0.25);
    --glass-light: rgba(255, 255, 255, 0.15);
    --glass-green: rgba(40, 167, 69, 0.25);
    --light-green: rgba(40, 167, 69, 0.3);
    --primary-green: #28A745;
    --secondary-green: #20C997;
    --shadow-light: rgba(0, 0, 0, 0.1);
    --shadow-green: rgba(40, 167, 69, 0.2);
    --green-accent: #28A745;
}

body {
    background: linear-gradient(-45deg, rgba(40, 167, 69, 0.1), rgba(32, 201, 151, 0.1), #E9ECEF, rgba(40, 167, 69, 0.15)) !important;
    background-size: 400% 400% !important;
    animation: gradientShift 15s ease infinite !important;
    min-height: 100vh !important;
}

@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.content-wrapper {
    padding: 20px;
    margin-top: 80px;
}

.header-section {
    background: linear-gradient(135deg, var(--glass-green), rgba(40, 167, 69, 0.3));
    backdrop-filter: blur(20px);
    border: 2px solid var(--primary-green);
    border-radius: 20px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 8px 32px var(--shadow-green);
}

.page-title {
    font-size: 2.5rem;
    font-weight: 700;
    background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin: 0;
    text-align: center;
}

.semillero-info {
    text-align: center;
    color: var(--primary-green);
    font-size: 1.1rem;
    margin-top: 10px;
    font-weight: 600;
}

.projects-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 25px;
    margin-bottom: 30px;
}

.project-card {
    background: linear-gradient(135deg, var(--glass-green), rgba(40, 167, 69, 0.1));
    backdrop-filter: blur(20px);
    border: 2px solid var(--light-green);
    border-radius: 20px;
    padding: 25px;
    transition: all 0.3s ease;
    box-shadow: 0 8px 32px var(--shadow-green);
}

.project-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px var(--shadow-green);
    border-color: var(--primary-green);
}

.project-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 15px;
}

.project-title {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--dark-gray);
    margin: 0;
    flex: 1;
}

.project-status {
    padding: 6px 12px;
    border-radius: 15px;
    font-size: 0.85rem;
    font-weight: 600;
    margin-left: 10px;
}

.status-activo {
    background: linear-gradient(135deg, var(--green-accent), #20C997);
    color: white;
}

.status-pausado {
    background: linear-gradient(135deg, #FFC107, #FF8F00);
    color: white;
}

.status-finalizado {
    background: linear-gradient(135deg, #6C757D, #495057);
    color: white;
}

.project-description {
    color: var(--dark-gray);
    margin-bottom: 15px;
    line-height: 1.5;
}

.project-meta {
    background: rgba(40, 167, 69, 0.05);
    padding: 15px;
    border-radius: 10px;
    border: 1px solid var(--light-green);
    margin-bottom: 15px;
}

.project-phase {
    background: rgba(40, 167, 69, 0.2);
    border: 2px solid var(--primary-green);
    border-radius: 10px;
    padding: 10px;
    margin-bottom: 15px;
    text-align: center;
}

.empty-state {
    text-align: center;
    color: var(--primary-green);
    padding: 60px 20px;
    background: linear-gradient(135deg, var(--glass-green), rgba(40, 167, 69, 0.1));
    backdrop-filter: blur(20px);
    border: 2px solid var(--light-green);
    border-radius: 20px;
    box-shadow: 0 8px 32px var(--shadow-green);
}

.phase-title {
    font-weight: 600;
    color: var(--green-accent);
    margin: 0;
}

.project-team {
    margin-bottom: 15px;
}

.team-title {
    font-weight: 600;
    color: var(--dark-gray);
    margin-bottom: 8px;
    font-size: 0.9rem;
}

.team-members {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
}

.member-badge {
    background: linear-gradient(135deg, #E9ECEF, #DEE2E6);
    color: var(--dark-gray);
    padding: 4px 8px;
    border-radius: 10px;
    font-size: 0.8rem;
    font-weight: 500;
}

.project-actions {
    display: flex;
    gap: 10px;
    justify-content: center;
}

.btn-action {
    padding: 8px 15px;
    border-radius: 20px;
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.btn-view {
    background: linear-gradient(135deg, #2196F3, #1976D2);
    color: white;
    border-color: #64B5F6;
}

.btn-action:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    color: white;
    text-decoration: none;
}

.empty-state {
    text-align: center;
    color: var(--dark-gray);
    padding: 60px 20px;
    background: linear-gradient(135deg, var(--glass-white), var(--glass-light));
    backdrop-filter: blur(20px);
    border: 2px solid var(--accent-gray);
    border-radius: 20px;
    box-shadow: 0 8px 32px var(--shadow-light);
}

.btn-back {
    background: linear-gradient(135deg, var(--green-accent), #20C997);
    color: white;
    border: 2px solid var(--green-accent);
    border-radius: 25px;
    padding: 12px 25px;
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.btn-back:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(40, 167, 69, 0.3);
    color: white;
    text-decoration: none;
}

@media (max-width: 768px) {
    .page-title {
        font-size: 2rem;
    }
    
    .projects-grid {
        grid-template-columns: 1fr;
    }
    
    .project-meta {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="content-wrapper">
    <!-- Header -->
    <div class="header-section">
        <h1 class="page-title">Proyectos del Semillero</h1>
        @if($semillero)
            <p class="semillero-info">
                <strong>Semillero:</strong> {{ $semillero->nombre }}
            </p>
        @endif
    </div>

    <!-- Proyectos -->
    @if($proyectos->count() > 0)
        <div class="projects-grid">
            @foreach($proyectos as $proyecto)
                <div class="project-card">
                    <div class="project-header">
                        <h3 class="project-title">{{ $proyecto->titulo }}</h3>
                        <span class="project-status status-{{ strtolower($proyecto->estado) }}">
                            {{ ucfirst($proyecto->estado) }}
                        </span>
                    </div>
                    
                    <p class="project-description">
                        {{ Str::limit($proyecto->descripcion, 120) }}
                    </p>
                    
                    <div class="project-meta">
                        <div class="meta-item">
                            <span class="meta-label">Fecha Inicio:</span><br>
                            {{ $proyecto->fecha_inicio ? $proyecto->fecha_inicio->format('d/m/Y') : 'No definida' }}
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Fecha Fin:</span><br>
                            {{ $proyecto->fecha_fin ? $proyecto->fecha_fin->format('d/m/Y') : 'No definida' }}
                        </div>
                    </div>
                    
                    @if($proyecto->faseActual)
                        <div class="project-phase">
                            <p class="phase-title">
                                <i class="fas fa-tasks"></i> {{ $proyecto->faseActual->nombre }}
                            </p>
                        </div>
                    @endif
                    
                    <div class="project-team">
                        <div class="team-title">
                            <i class="fas fa-users"></i> Integrantes ({{ $proyecto->integrantes->count() }})
                        </div>
                        <div class="team-members">
                            @forelse($proyecto->integrantes->take(3) as $integrante)
                                <span class="member-badge">{{ $integrante->name }}</span>
                            @empty
                                <span class="member-badge">Sin integrantes</span>
                            @endforelse
                            @if($proyecto->integrantes->count() > 3)
                                <span class="member-badge">+{{ $proyecto->integrantes->count() - 3 }} más</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="project-actions">
                        <a href="{{ route('proyectos.show', $proyecto) }}" class="btn-action btn-view">
                            <i class="fas fa-eye"></i> Ver Detalles
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-project-diagram" style="font-size: 4rem; margin-bottom: 20px; opacity: 0.5;"></i>
            <h4>No hay proyectos en este semillero</h4>
            <p>Los proyectos aparecerán aquí cuando sean asignados al semillero.</p>
        </div>
    @endif

    <!-- Botón de regreso -->
    <div class="text-center" style="margin-top: 30px;">
        <a href="{{ route('director.dashboard') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Volver al Dashboard
        </a>
    </div>
</div>
@endsection